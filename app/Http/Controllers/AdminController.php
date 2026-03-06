<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;
use App\Models\Trainer;
use Carbon\Carbon;

class AdminController extends Controller
{
    public function index()
    {
        $today = Carbon::today();

        // ===== SUMMARY CARDS =====
        $todaysMoney = Member::where('payment_status', 'Accepted')
            ->whereDate('payment_date', $today)
            ->sum('total_amount');

        $todaysUsers = Member::whereDate('created_at', $today)
            ->orWhereDate('payment_date', $today)
            ->count();

        $totalStaffs = Trainer::count();
        $totalSales = Member::where('payment_status', 'Accepted')->sum('total_amount');

        // ===== GRAPH: Monthly Earnings (Dynamic Start Month) =====
        $acceptedPayments = Member::where('payment_status', 'Accepted')
            ->whereNotNull('payment_date')
            ->selectRaw('DATE_FORMAT(payment_date, "%Y-%m") as month, SUM(total_amount) as total')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        $labels = $acceptedPayments->map(function ($item) {
            return Carbon::createFromFormat('Y-m', $item->month)->format('M Y');
        })->toArray();

        $monthlyEarnings = $acceptedPayments->pluck('total')->toArray();

        // ===== GRAPH: Member Completed Tasks =====
        $completedTasks = Member::where('payment_status', 'Accepted')
            ->whereNotNull('payment_date')
            ->selectRaw('DATE_FORMAT(payment_date, "%Y-%m") as month, COUNT(*) as total')
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get();

        $memberTasks = [];
        foreach ($acceptedPayments as $payment) {
            $taskCount = $completedTasks->firstWhere('month', $payment->month)->total ?? 0;
            $memberTasks[] = $taskCount;
        }

        // Convert to arrays to avoid JSON or array_values issues
        $memberTasks = array_values($memberTasks);

        return view('admin.dashboard', compact(
            'todaysMoney',
            'todaysUsers',
            'totalStaffs',
            'totalSales',
            'labels',
            'monthlyEarnings',
            'memberTasks'
        ));
    }
}
