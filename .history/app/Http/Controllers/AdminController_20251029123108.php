<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function dashboard() {
        // Total Appointments Statistics
        $totalAppointments = Appointment::count();
        $completedAppointments = Appointment::where('bookingstat', 'Completed')->count();
        $pendingAppointments = Appointment::where('bookingstat', 'Pending')->count();
        $confirmedAppointments = Appointment::where('bookingstat', 'Confirmed')->count();
        $cancelledAppointments = Appointment::where('bookingstat', 'Cancelled')->count();

        // Revenue Statistics
        $totalRevenue = Appointment::where('pay_stat', 'Paid')->sum('pay_amount');
        $paidAppointments = Appointment::where('pay_stat', 'Paid')->count();
        $unpaidAppointments = Appointment::whereIn('pay_stat', ['Unpaid', 'Pending'])->count();
        $pendingPayments = Appointment::whereIn('pay_stat', ['Unpaid', 'Pending'])->sum('pay_amount');

        // Time-based Statistics
        $todayAppointments = Appointment::whereDate('date', Carbon::today())->count();
        $monthAppointments = Appointment::whereMonth('date', Carbon::now()->month)
            ->whereYear('date', Carbon::now()->year)
            ->count();

        // Customer Statistics
        $totalCustomers = User::where('role', 'Customer')->count();

        // Check if staff (false for admin dashboard)
        $isStaff = Auth::user()->role == 'Staff';

        // Monthly Revenue (Last 6 months)
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $revenue = Appointment::where('pay_stat', 'Paid')
                ->whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->sum('pay_amount');

            $monthlyRevenue[] = [
                'month' => $date->format('M Y'),
                'revenue' => (float) $revenue
            ];
        }

        // Daily Appointments (Last 7 days)
        $dailyAppointments = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = Appointment::whereDate('date', $date->toDateString())->count();

            $dailyAppointments[] = [
                'date' => $date->format('D, M d'),
                'count' => $count
            ];
        }

        // Top Services
        $topServices = Service::select(
                'services.id',
                'services.name',
                'services.details',
                'services.price',
                'services.duration',
                'services.category_id',
                'services.type',
                'services.image_01'
            )
            ->selectRaw('COUNT(appointments.id) as booking_count')
            ->selectRaw('SUM(CASE WHEN appointments.pay_stat = "Paid" THEN appointments.pay_amount ELSE 0 END) as total_revenue')
            ->leftJoin('appointments', 'services.id', '=', 'appointments.service_id')
            ->groupBy(
                'services.id',
                'services.name',
                'services.details',
                'services.price',
                'services.duration',
                'services.category_id',
                'services.type',
                'services.image_01'
            )
            ->orderBy('booking_count', 'desc')
            ->limit(5)
            ->get();

        // Recent Appointments
        $recentAppointments = Appointment::with(['user', 'staff', 'service'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        return view('admin.index', compact(
            'totalAppointments',
            'completedAppointments',
            'pendingAppointments',
            'confirmedAppointments',
            'cancelledAppointments',
            'totalRevenue',
            'paidAppointments',
            'unpaidAppointments',
            'todayAppointments',
            'monthAppointments',
            'totalCustomers',
            'pendingPayments',
            'isStaff',
            'monthlyRevenue',
            'dailyAppointments',
            'topServices',
            'recentAppointments'
        ));
    }

    public function index() {
        return view('admin.administrator.index',[
            'admins' => User::where('id', '!=', Auth::user()->id)
                ->where('role', 'Admin')
                ->orderBy('name', 'asc')
                ->get()
        ]);
    }

    public function create() {
        return view('admin.administrator.create');
    }

    public function store() {
        $attributes = $this->validateAdmin(new User());
        $attributes['role'] = 'Admin'; // Automatically set role to Admin
        User::create($attributes);

        return redirect('/admin/administrator')->with('success', 'Successfully registered admin');
    }
    public function show() {
        return view('admin.profile', [
            'user' => Auth::user(),
            'path' => Auth::user()->role == 'Staff' ? 'staff' : strtolower(Auth::user()->role)
        ]);
    }

    public function editProfile() {
        return view('admin.profile-edit', [
            'user' => Auth::user(),
            'path' => Auth::user()->role == 'Staff' ? 'staff' : strtolower(Auth::user()->role)
        ]);
    }

    public function updateProfile(Request $request) {
        $user = Auth::user();

        $attributes = $request->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['required', 'max:20'],
            'image' => ['nullable', 'image', 'max:2048'] // 2MB max
        ]);

        // Handle image upload if present
        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($user->image && Storage::disk('public')->exists($user->image)) {
                Storage::disk('public')->delete($user->image);
            }

            $imagePath = $request->file('image')->store('profile', 'public');
            $attributes['image'] = $imagePath;
        }

        $user->update($attributes);

        $path = $user->role == 'Staff' ? 'staff' : strtolower($user->role);

        return redirect("/{$path}/profile")->with('success', 'Profile updated successfully');
    }

    public function edit(User $admin) {
        if (request()->is('*password*')) {
            return view('admin.password', [
                'path' => Auth::user()->role == 'Staff' ? 'staff' : strtolower(Auth::user()->role)
            ]);
        }
        else {
            return view('admin.administrator.edit', [
                'admin' => $admin
            ]);
        }
    }

    public function update(User $admin) {
        App::setLocale('en');
        if (request()->is('*password*')) {
            $attributes = $this->validatePassword(Auth::user());
            Auth::user()->update($attributes);
            return back()->with('success', 'Successfully update new password');
        }
        else {
            $attributes = $this->validateAdmin($admin);
            $admin->update($attributes);
            return back()->with('success', 'Successfully update admin');
        }
    }

    public function destroy(User $admin)
    {
        $admin->delete();

        return back()->with('success', 'Successfully delete admin');
    }

    protected function validateAdmin(User $admin): array
    {
        return request()->validate([
            'name' => ['required', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($admin->id)],
            'phone' => ['required', 'max:20'],
            'password' => ['sometimes', 'required', 'confirmed', 'min:3', 'max:255']
        ]);
    }

    protected function validatePassword(User $admin): array
    {
        return request()->validate([
            'password' => ['required', 'confirmed', 'min:3', 'max:255']
        ]);
    }
}
