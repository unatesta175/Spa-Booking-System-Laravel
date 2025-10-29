<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Appointment;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index() {
        $staffId = Auth::id();

        // Total Appointments Statistics (for this staff member)
        $totalAppointments = Appointment::where('staff_id', $staffId)->count();
        $completedAppointments = Appointment::where('staff_id', $staffId)
            ->where('bookingstat', 'Completed')
            ->count();
        $pendingAppointments = Appointment::where('staff_id', $staffId)
            ->where('bookingstat', 'Pending')
            ->count();
        $confirmedAppointments = Appointment::where('staff_id', $staffId)
            ->where('bookingstat', 'Confirmed')
            ->count();
        $cancelledAppointments = Appointment::where('staff_id', $staffId)
            ->where('bookingstat', 'Cancelled')
            ->count();

        // Revenue Statistics (for this staff member)
        $totalRevenue = Appointment::where('staff_id', $staffId)
            ->where('pay_stat', 'Paid')
            ->sum('pay_amount');
        $paidAppointments = Appointment::where('staff_id', $staffId)
            ->where('pay_stat', 'Paid')
            ->count();
        $unpaidAppointments = Appointment::where('staff_id', $staffId)
            ->whereIn('pay_stat', ['Unpaid', 'Pending'])
            ->count();
        $pendingPayments = Appointment::where('staff_id', $staffId)
            ->whereIn('pay_stat', ['Unpaid', 'Pending'])
            ->sum('pay_amount');

        // Time-based Statistics (for this staff member)
        $todayAppointments = Appointment::where('staff_id', $staffId)
            ->whereDate('date', Carbon::today())
            ->count();
        $monthAppointments = Appointment::where('staff_id', $staffId)
            ->whereMonth('date', Carbon::now()->month)
            ->whereYear('date', Carbon::now()->year)
            ->count();

        // Customer Statistics (total in system, not filtered by staff)
        $totalCustomers = User::where('role', 'Customer')->count();

        // Check if staff (true for staff dashboard)
        $isStaff = true;

        // Monthly Revenue (Last 6 months) - for this staff member
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $revenue = Appointment::where('staff_id', $staffId)
                ->where('pay_stat', 'Paid')
                ->whereMonth('date', $date->month)
                ->whereYear('date', $date->year)
                ->sum('pay_amount');

            $monthlyRevenue[] = [
                'month' => $date->format('M Y'),
                'revenue' => (float) $revenue
            ];
        }

        // Daily Appointments (Last 7 days) - for this staff member
        $dailyAppointments = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $count = Appointment::where('staff_id', $staffId)
                ->whereDate('date', $date->toDateString())
                ->count();

            $dailyAppointments[] = [
                'date' => $date->format('D, M d'),
                'count' => $count
            ];
        }

        // Top Services (for this staff member)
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
            ->leftJoin('appointments', function($join) use ($staffId) {
                $join->on('services.id', '=', 'appointments.service_id')
                     ->where('appointments.staff_id', '=', $staffId);
            })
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

        // Recent Appointments (for this staff member)
        $recentAppointments = Appointment::with(['user', 'staff', 'service'])
            ->where('staff_id', $staffId)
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
}



