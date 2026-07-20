<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LearningMaterial;
use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\Request;

class AdminDashboardController extends Controller
{
    public function index()
    {
        // 1. Hitung jumlah user
        $totalUsers = User::count();
        if ($totalUsers === 0) {
            $totalUsers = User::count();
        }

        // 2. Hitung pembayaran pending
        $pendingPaymentsCount = Payment::where('status', 'pending')->count();

        // 3. Hitung jumlah materi
        $totalMaterials = LearningMaterial::count();

        // 4. Hitung total pendapatan (status approved)
        $totalRevenue = Payment::where('status', 'approved')->sum('amount');

        // 5. Ambil 7 pembayaran terbaru
        $recentPayments = Payment::with(['user', 'package'])
            ->latest()
            ->take(7)
            ->get();

        // 6. Hitung pendapatan per bulan (12 bulan tahun ini)
        $currentYear = (int) date('Y');
        $paymentsThisYear = Payment::where('status', 'approved')
            ->whereYear('created_at', $currentYear)
            ->get();

        $monthlyData = [];
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        foreach ($months as $num => $label) {
            $totalMonth = $paymentsThisYear->filter(function ($p) use ($num) {
                return (int) $p->created_at->format('m') === $num;
            })->sum('amount');

            $monthlyData[] = [
                'month' => $label,
                'total' => (float) $totalMonth,
            ];
        }

        // 7. Hitung pendapatan per paket
        $approvedPayments = Payment::with('package')
            ->where('status', 'approved')
            ->get();

        $packageRevenue = $approvedPayments->groupBy('package_id')->map(function ($group) {
            $first = $group->first();
            $packageName = $first && $first->package ? ($first->package->name ?? $first->package->display_name) : 'Paket N/A';
            return [
                'package_name' => $packageName,
                'total_revenue' => (float) $group->sum('amount'),
                'total_sales' => $group->count(),
            ];
        })->values();

        // 8. Hitung pendapatan per tahun
        $allApprovedPayments = Payment::where('status', 'approved')->get();
        $yearlyRevenue = $allApprovedPayments->groupBy(function ($p) {
            return $p->created_at->format('Y');
        })->map(function ($group, $year) {
            return [
                'year' => $year,
                'total' => (float) $group->sum('amount'),
            ];
        })->sortByDesc('year')->values();

        // 9. Hitung pendapatan bulan ini
        $thisMonthRevenue = Payment::where('status', 'approved')
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->sum('amount');

        return view('admin.dashboard', compact(
            'totalUsers',
            'pendingPaymentsCount',
            'totalMaterials',
            'totalRevenue',
            'recentPayments',
            'monthlyData',
            'packageRevenue',
            'yearlyRevenue',
            'thisMonthRevenue',
            'currentYear'
        ));
    }
}
