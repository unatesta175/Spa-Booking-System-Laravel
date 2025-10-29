<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Models\User;
use Illuminate\Http\Request;
use App\Models\Appointment;
use Illuminate\Support\Facades\Log;
use App\Services\ToyyibPayService;


//test    http://127.0.0.1:8000/appointment/67/callback?status_id=1&billcode=abc123xyz&order_id=ORD67
class AppointmentController extends Controller
{
    public function index(){
        $appointments = Appointment::with(['service', 'staff', 'user'])
            ->where('user_id', auth()->id())
            ->orderBy('date', 'desc')
            ->get();

        return view('public.appointment.index', compact('appointments'));
    }

    // Admin and Staff - View appointments
    public function adminIndex(){
        $user = auth()->user();

        // Staff can only see their own appointments, Admin can see all
        if ($user->role == 'Staff') {
            $appointments = Appointment::with(['service', 'staff', 'user'])
                ->where('staff_id', $user->id)
                ->orderBy('date', 'desc')
                ->orderBy('starttime', 'desc')
                ->get();
        } else {
            // Admin sees all appointments
            $appointments = Appointment::with(['service', 'staff', 'user'])
                ->orderBy('date', 'desc')
                ->orderBy('starttime', 'desc')
                ->get();
        }

        $path = $user->role == 'Staff' ? 'staff' : strtolower($user->role);

        return view('admin.appointment.index', compact('appointments', 'path'));
    }

    // Admin and Staff - Update appointment booking status
    public function updateStatus(Request $request, Appointment $appointment){
        $user = auth()->user();

        // Staff can only update their own appointments
        if ($user->role == 'Staff' && $appointment->staff_id != $user->id) {
            abort(403, 'Unauthorized action.');
        }

        $validated = $request->validate([
            'bookingstat' => 'required|in:Pending,Confirmed,Check In,Check Out,Completed,Cancelled'
        ]);

        $appointment->update([
            'bookingstat' => $validated['bookingstat']
        ]);

        $path = $user->role == 'Staff' ? 'staff' : strtolower($user->role);

        return redirect("/{$path}/appointments")->with('success', 'Appointment status updated successfully');
    }

    // Admin and Staff - Initiate payment for customer
    public function adminProcessPayment(Appointment $appointment)
    {
        $user = auth()->user();

        // Staff can only process payment for their own appointments
        if ($user->role == 'Staff' && $appointment->staff_id != $user->id) {
            abort(403, 'Unauthorized action.');
        }

        // Check if already paid
        if ($appointment->pay_stat === 'Paid') {
            $path = $user->role == 'Staff' ? 'staff' : strtolower($user->role);
            return redirect("/{$path}/appointments")->with('error', 'This appointment has already been paid.');
        }

        // Fetch client details
        $client = User::findOrFail($appointment->user_id);

        // Create payment using ToyyibPayService
        $result = $this->createPayment($appointment, $client);

        if ($result['success'] ?? false) {
            Log::info('Admin/Staff redirecting to ToyyibPay', [
                'billcode' => $result['billcode'],
                'admin_user' => $user->name
            ]);
            return redirect($result['url']);
        }

        $path = $user->role == 'Staff' ? 'staff' : strtolower($user->role);
        return redirect("/{$path}/appointments")->with('error', $result['message'] ?? 'Failed to create payment. Please try again.');
    }

    public function create(Service $service){

        $services = Service::all();
        return view('public.appointment.create' ,
        compact('services','service'));
    }

    public function getAppointmentDetails(Request $request)
    {
        // Validate incoming request


        // Fetch the service details
        $service = Service::find($request->servicev1);
        if (!$service) {
            return response()->json(['error' => 'Service not found'], 404);
        }

        // Fetch the client details
        $client = User::find($request->clientv1);
        if (!$client) {
            return response()->json(['error' => 'Client not found'], 404);
        }

        // Fetch the staff details
        $staff = User::find($request->staffv1);
        if (!$staff) {
            return response()->json(['error' => 'Staff not found'], 404);
        }

        // Prepare the formatted duration
        $formattedDuration = $service->getFormattedDurationAttribute30();

        // Return the partial view with the required variables
        return view('public.appointment.partials.details', compact('service', 'client', 'staff', 'formattedDuration'));
    }

    public function getAppointmentTimeslots(Request $request)
    {

        // Validate the incoming request data


        // Fetch existing appointments (exclude cancelled ones)
        $existingAppointments = Appointment::where('date', $request->date)
            ->where('staff_id', $request->staff)
            ->whereNotIn('bookingstat', ['Cancelled'])
            ->get();

        // Fetch the selected service details
        $service = Service::find($request->service);
        if ($service) {
            $duration = $service->duration + 30; // Duration of each appointment in minutes
        } else {
            return redirect()->back()->with('error', 'Service not found');
        }

        // Define the time parameters
        $cleanup = 0; // Time gap between appointments in minutes
        $start = "10:00"; // Start time for appointments
        $end = "19:00"; // End time for appointments

        // Get available timeslots
        $timeslots = $this->getAvailableTimeslots($duration, $cleanup, $start, $end, $existingAppointments);

        // Return the partial view with the required variables
        return view('public.appointment.partials.timeslots', compact('timeslots', 'request'));
    }

    private function formatDuration($minutes)
    {
        $hours = floor($minutes / 60);
        $remainingMinutes = $minutes % 60;

        $output = '';

        if ($hours > 0) {
            $output .= $hours . ' Jam';
            if ($remainingMinutes > 0) {
                $output .= ' ' . $remainingMinutes . ' Minit';
            }
        } else {
            $output .= $remainingMinutes . ' Minit';
        }

        return $output;
    }

    /**

     */
    private function getAvailableTimeslots($duration, $cleanup, $start, $end, $existingAppointments)
    {
        // Convert start and end times to timestamps
        $startTime = strtotime($start);
        $endTime = strtotime($end);
        $slots = [];

        for ($currentTime = $startTime; $currentTime < $endTime; $currentTime += ($duration + $cleanup) * 60) {
            $endTimeSlot = $currentTime + $duration * 60;
            $overlap = false;

            foreach ($existingAppointments as $appointment) {
                $bookingStartTime = strtotime($appointment->starttime);
                $bookingEndTime = $bookingStartTime + $appointment->duration * 60;

                // Proper overlap detection: Two time ranges overlap if one starts before the other ends
                // Slot overlaps with booking if: (slot_start < booking_end) AND (slot_end > booking_start)
                if ($currentTime < $bookingEndTime && $endTimeSlot > $bookingStartTime) {
                    $overlap = true;
                    break;
                }
            }

            $slots[] = [
                'timeslot' => date('H:i', $currentTime) . ' - ' . date('H:i', $endTimeSlot),
                'overlap' => $overlap,
            ];
        }

        return $slots;
    }

    public function store(Request $request)
{
    Log::info('Appointment booking initiated', ['request' => $request->all()]);

    $validated = $request->validate([
        'client' => 'required|exists:users,id',
        'date' => 'required|date',
        'staff' => 'required|exists:users,id',
        'service' => 'required|exists:services,id',
        'timeslot' => 'required',
        'starttime' => 'required',
        'endtime' => 'required',
    ]);
    Log::info('Request validated successfully.');

    // Fetch service details
    $service = Service::findOrFail($request->service);
    Log::info('Service fetched successfully', ['service' => $service->toArray()]);

    $duration = $service->duration + 30; // Duration calculation
    $pay_amount = 1.00; // Set all prices to RM 1.00

    // Fetch client details
    $client = User::findOrFail($request->client);
    Log::info('Client fetched successfully', ['client' => $client->toArray()]);

    // Check for overlapping bookings using proper time-based detection
    $newStartTime = strtotime($request->starttime);
    $newEndTime = strtotime($request->endtime);

    $existingBookings = Appointment::where('date', $request->date)
        ->where('staff_id', $request->staff)
        ->whereNotIn('bookingstat', ['Cancelled'])
        ->get();

    foreach ($existingBookings as $booking) {
        $bookingStartTime = strtotime($booking->starttime);
        $bookingEndTime = $bookingStartTime + $booking->duration * 60;

        // Check if times overlap: (new_start < booking_end) AND (new_end > booking_start)
        if ($newStartTime < $bookingEndTime && $newEndTime > $bookingStartTime) {
            Log::warning('Attempted to book overlapping slot.', [
                'request' => $request->all(),
                'conflicting_booking' => $booking->toArray()
            ]);
            return redirect()->back()->withErrors(['message' => 'This time slot overlaps with an existing appointment. Please choose another time slot.']);
        }
    }

    // Create the appointment
    $appointment = new Appointment();
    $appointment->appointment_id = $this->generateBookingId();
    $appointment->timeslot = $request->timeslot;
    $appointment->date = $request->date;
    $appointment->starttime = $request->starttime;
    $appointment->endtime = $request->endtime;
    $appointment->duration = $duration;
    $appointment->bookingstat = 'Pending';
    $appointment->pay_amount = $pay_amount;
    $appointment->pay_stat = 'Unpaid';
    $appointment->user_id = $request->client;
    $appointment->service_id = $request->service;
    $appointment->staff_id = $request->staff;

    $appointment->save();
    Log::info('Appointment saved successfully.', ['appointment' => $appointment->toArray()]);

    return redirect()->route('appointment.index')->with('success', 'Appointment booked successfully! Please proceed with payment.');
}

protected function generateBookingId()
{
    $latestId = Appointment::max('id') + 1;
    $bookingId = 'KB' . str_pad($latestId, 8, '0', STR_PAD_LEFT);
    Log::info('Generated booking ID', ['bookingId' => $bookingId]);

    return $bookingId;
}

protected function createPayment(Appointment $appointment, User $client)
{
    $toyyibpay = new ToyyibPayService();
    return $toyyibpay->createBill($appointment, $client);
}

public function cancel(Appointment $appointment)
{
    // Check if the appointment belongs to the authenticated user
    if ($appointment->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    // Only allow cancellation if not yet paid
    if ($appointment->pay_stat === 'Paid') {
        return redirect()->back()->with('error', 'Cannot cancel a paid appointment. Please contact support.');
    }

    // Only allow cancellation if booking is still pending
    if ($appointment->bookingstat !== 'Pending') {
        return redirect()->back()->with('error', 'Only pending appointments can be cancelled.');
    }

    $appointment->bookingstat = 'Cancelled';
    $appointment->save();

    Log::info('Appointment cancelled', ['appointment_id' => $appointment->id]);

    return redirect()->back()->with('success', 'Appointment cancelled successfully.');
}

public function processPayment(Appointment $appointment)
{
    // Check if the appointment belongs to the authenticated user
    if ($appointment->user_id !== auth()->id()) {
        abort(403, 'Unauthorized action.');
    }

    // Check if already paid
    if ($appointment->pay_stat === 'Paid') {
        return redirect()->back()->with('error', 'This appointment has already been paid.');
    }

    // Fetch client details
    $client = User::findOrFail($appointment->user_id);

    // Create payment using ToyyibPayService
    $result = $this->createPayment($appointment, $client);

    if ($result['success'] ?? false) {
        Log::info('Redirecting to ToyyibPay', ['billcode' => $result['billcode']]);
        return redirect($result['url']);
    }

    return redirect()->back()->with('error', $result['message'] ?? 'Failed to create payment. Please try again.');
}

public function paymentCallback(Request $request, Appointment $appointment)
{
    $toyyibpay = new ToyyibPayService();

    Log::info('ToyyibPay callback received', [
        'appointment_id' => $appointment->id,
        'appointment_code' => $appointment->appointment_id,
        'callback_data' => $request->all()
    ]);

    // Verify callback - check billcode matches appointment
    if (!$toyyibpay->verifyCallback($request->all(), $appointment->billcode)) {
        Log::warning('Invalid ToyyibPay callback', [
            'data' => $request->all(),
            'appointment_billcode' => $appointment->billcode
        ]);
        return redirect()->route('appointment.index')
            ->with('error', 'Invalid payment callback. Please contact support if payment was deducted.');
    }

    // Get payment status from ToyyibPay
    $statusId = (int) $request->input('status_id');
    $billCode = $request->input('billcode');
    $transactionId = $request->input('transaction_id', 'N/A');

    Log::info('Processing payment callback', [
        'appointment_id' => $appointment->id,
        'status_id' => $statusId,
        'billcode' => $billCode,
        'transaction_id' => $transactionId
    ]);

    // Handle payment status
    // Status 1 = Success
    // Status 2 = Pending
    // Status 3 = Failed/Cancelled
    if ($toyyibpay->isPaymentSuccessful($statusId)) {
        // Payment successful
        $appointment->pay_stat = 'Paid';
        $appointment->bookingstat = 'Confirmed';
        $appointment->pay_datetime = now();
        $appointment->billcode = $billCode;
        $appointment->save();

        Log::info('Payment completed successfully', [
            'appointment_id' => $appointment->id,
            'appointment_code' => $appointment->appointment_id,
            'transaction_id' => $transactionId,
            'amount' => $appointment->pay_amount
        ]);

        return redirect()->route('appointment.index')
            ->with('success', 'Payment successful! Your appointment is confirmed. Appointment ID: ' . $appointment->appointment_id);
    }
    elseif ($statusId == 2) {
        // Payment pending
        Log::info('Payment pending', [
            'appointment_id' => $appointment->id,
            'billcode' => $billCode
        ]);

        return redirect()->route('appointment.index')
            ->with('info', 'Payment is pending. We will update your appointment once payment is confirmed.');
    }
    else {
        // Payment failed or cancelled (status_id = 3 or other)
        // Mark appointment as cancelled
        $appointment->bookingstat = 'Cancelled';
        $appointment->save();

        Log::warning('Payment cancelled - Appointment cancelled', [
            'appointment_id' => $appointment->id,
            'appointment_code' => $appointment->appointment_id,
            'status_id' => $statusId,
            'billcode' => $billCode
        ]);

        return redirect()->route('appointment.index')
            ->with('error', 'Payment was cancelled. Your appointment has been cancelled. You can create a new appointment if needed.');
    }
}


}
