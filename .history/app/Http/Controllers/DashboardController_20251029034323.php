<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $isStaff = $user->role == 'Staff';

        // Base query for appointments
        $appointmentsQuery = Appointment::query();

        // Filter for staff - only their appointments
        if ($isStaff) {
            $appointmentsQuery->where('staff_id', $user->id);
        }

        // Total Appointments
        $totalAppointments = (clone $appointmentsQuery)->count();

        // Appointments by Status
        $pendingAppointments = (clone $appointmentsQuery)->where('bookingstat', 'Pending')->count();
        $confirmedAppointments = (clone $appointmentsQuery)->where('bookingstat', 'Confirmed')->count();
        $completedAppointments = (clone $appointmentsQuery)->where('bookingstat', 'Completed')->count();
        $cancelledAppointments = (clone $appointmentsQuery)->where('bookingstat', 'Cancelled')->count();

        // Revenue Statistics
        $totalRevenue = (clone $appointmentsQuery)
            ->where('pay_stat', 'Paid')
            ->sum('pay_amount');

        $pendingPayments = (clone $appointmentsQuery)
            ->where('pay_stat', 'Unpaid')
            ->sum('pay_amount');

        // Today's Appointments
        $todayAppointments = (clone $appointmentsQuery)
            ->whereDate('date', Carbon::today())
            ->count();

        // This Month's Appointments
        $monthAppointments = (clone $appointmentsQuery)
            ->whereYear('date', Carbon::now()->year)
            ->whereMonth('date', Carbon::now()->month)
            ->count();

        // Total Customers (for admin only)
        $totalCustomers = $isStaff ? 0 : User::where('role', 'User')->count();

        // Top 5 Services
        $topServicesQuery = Service::select('services.id', 'services.name', 'services.price', DB::raw('COUNT(appointments.id) as booking_count'), DB::raw('SUM(appointments.pay_amount) as total_revenue'))
            ->leftJoin('appointments', 'services.id', '=', 'appointments.service_id');

        if ($isStaff) {
            $topServicesQuery->where('appointments.staff_id', $user->id);
        }

        $topServices = $topServicesQuery
            ->groupBy('services.id', 'services.name', 'services.price')
            ->orderBy('booking_count', 'desc')
            ->limit(5)
            ->get();

        // Monthly Revenue (Last 6 months)
        $monthlyRevenue = [];
        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);
            $query = Appointment::where('pay_stat', 'Paid')
                ->whereYear('date', $month->year)
                ->whereMonth('date', $month->month);

            if ($isStaff) {
                $query->where('staff_id', $user->id);
            }

            $monthlyRevenue[] = [
                'month' => $month->format('M Y'),
                'revenue' => $query->sum('pay_amount')
            ];
        }

        // Appointments by Status (for pie chart)
        $appointmentsByStatus = [
            ['status' => 'Pending', 'count' => $pendingAppointments],
            ['status' => 'Confirmed', 'count' => $confirmedAppointments],
            ['status' => 'Completed', 'count' => $completedAppointments],
            ['status' => 'Cancelled', 'count' => $cancelledAppointments],
        ];

        // Recent Appointments (Last 10)
        $recentAppointments = (clone $appointmentsQuery)
            ->with(['user', 'service', 'staff'])
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Payment Statistics
        $paidAppointments = (clone $appointmentsQuery)->where('pay_stat', 'Paid')->count();
        $unpaidAppointments = (clone $appointmentsQuery)->where('pay_stat', 'Unpaid')->count();

        // Daily Appointments (Last 7 days)
        $dailyAppointments = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $query = Appointment::whereDate('date', $date);

            if ($isStaff) {
                $query->where('staff_id', $user->id);
            }

            $dailyAppointments[] = [
                'date' => $date->format('D'),
                'count' => $query->count()
            ];
        }

        return view('admin.index', compact(
            'totalAppointments',
            'pendingAppointments',
            'confirmedAppointments',
            'completedAppointments',
            'cancelledAppointments',
            'totalRevenue',
            'pendingPayments',
            'todayAppointments',
            'monthAppointments',
            'totalCustomers',
            'topServices',
            'monthlyRevenue',
            'appointmentsByStatus',
            'recentAppointments',
            'paidAppointments',
            'unpaidAppointments',
            'dailyAppointments',
            'isStaff'
        ));
    }
}
