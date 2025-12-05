<?php

namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Service;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function userDashboard()
    {
        $user = auth()->user();
        
        $upcomingReservations = Reservation::where('user_id', $user->id)
            ->where('reservation_date', '>=', now()->toDateString())
            ->orderBy('reservation_date', 'asc')
            ->take(5)
            ->get();

        $pastReservations = Reservation::where('user_id', $user->id)
            ->where('reservation_date', '<', now()->toDateString())
            ->orderBy('reservation_date', 'desc')
            ->take(10)
            ->get();

        $stats = [
            'total_reservations' => Reservation::where('user_id', $user->id)->count(),
            'completed_reservations' => Reservation::where('user_id', $user->id)->where('status', 'completed')->count(),
            'pending_reservations' => Reservation::where('user_id', $user->id)->where('status', 'pending')->count(),
        ];

        return view('dashboard.user', compact('upcomingReservations', 'pastReservations', 'stats'));
    }

    public function adminDashboard()
    {
        $reservationsThisMonth = Reservation::whereMonth('created_at', now()->month)->count();
        $incomeThisMonth = Reservation::whereMonth('created_at', now()->month)
            ->where('status', 'completed')
            ->sum('price');

        $topService = Service::withCount('reservations')
            ->orderBy('reservations_count', 'desc')
            ->first();

        $pendingReservations = Reservation::where('status', 'pending')
            ->orderBy('reservation_date', 'asc')
            ->take(10)
            ->get();

        $chartData = $this->getChartData();

        $stats = [
            'total_reservations' => Reservation::count(),
            'total_users' => \App\Models\User::where('role', 'user')->count(),
            'total_services' => Service::count(),
            'reservations_this_month' => $reservationsThisMonth,
            'income_this_month' => $incomeThisMonth,
            'pending_count' => Reservation::where('status', 'pending')->count(),
        ];

        return view('dashboard.admin', compact('stats', 'pendingReservations', 'topService', 'chartData'));
    }

    private function getChartData()
    {
        $months = [];
        $counts = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = now()->subMonths($i);
            $months[] = $date->format('M Y');
            
            $count = Reservation::whereMonth('created_at', $date->month)
                ->whereYear('created_at', $date->year)
                ->count();
            $counts[] = $count;
        }

        return ['months' => $months, 'counts' => $counts];
    }
}
