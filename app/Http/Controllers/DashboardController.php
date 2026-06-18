<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Service;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Core stats
        $totalTransactions = Transaction::count();
        $totalCustomers = Customer::count();
        $totalServices = Service::count();
        $totalRevenue = Transaction::where('payment_status', 'paid')->sum('total_price');

        // Today's stats
        $todayTransactions = Transaction::whereDate('created_at', Carbon::today())->count();
        $todayRevenue = Transaction::whereDate('created_at', Carbon::today())
            ->where('payment_status', 'paid')
            ->sum('total_price');

        // Status breakdown
        $statusCounts = [
            'antrian' => Transaction::where('status', 'antrian')->count(),
            'dicuci' => Transaction::where('status', 'dicuci')->count(),
            'disetrika' => Transaction::where('status', 'disetrika')->count(),
            'siap diambil' => Transaction::where('status', 'siap diambil')->count(),
            'diambil' => Transaction::where('status', 'diambil')->count(),
        ];

        // Real transaction activity (last 5 days) for Card 1 Chart
        $activityData = [];
        $maxDailyCount = 1;
        // First find max daily count to scale chart correctly
        for ($i = 4; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Transaction::whereDate('created_at', $date)->count();
            if ($count > $maxDailyCount) {
                $maxDailyCount = $count;
            }
        }

        for ($i = 4; $i >= 0; $i--) {
            $date = Carbon::today()->subDays($i);
            $count = Transaction::whereDate('created_at', $date)->count();
            $activityData[] = [
                'label' => $date->translatedFormat('D'), // Mon, Tue, etc.
                'count' => $count,
                'height_percent' => max(15, ($count / $maxDailyCount) * 100) // minimum 15% height for visibility
            ];
        }

        // Recent transactions (latest 5) with status filters
        $statusFilter = request('status');
        $query = Transaction::with(['customer.user', 'service']);
        if ($statusFilter && in_array($statusFilter, ['antrian', 'dicuci', 'disetrika', 'siap diambil', 'diambil'])) {
            $query->where('status', $statusFilter);
        }
        $recentTransactions = $query->latest()->take(5)->get();

        // Pending payments
        $pendingPayments = Transaction::where('payment_status', 'pending')->count();

        return view('dashboard', compact(
            'totalTransactions',
            'totalCustomers',
            'totalServices',
            'totalRevenue',
            'todayTransactions',
            'todayRevenue',
            'statusCounts',
            'recentTransactions',
            'pendingPayments',
            'statusFilter',
            'activityData'
        ));
    }
}
