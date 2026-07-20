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

        // 2. Hitung pembayaran pending
        $pendingPayments = Payment::where('status', 'pending')->count();

        // 3. Hitung jumlah materi
        $totalMaterials = LearningMaterial::count();

        // 4. Hitung total pendapatan (status approved)
        $totalRevenue = Payment::where('status', 'approved')->sum('amount');

        // 5. Hitung pendapatan bulan ini
        $monthlyRevenue = Payment::where('status', 'approved')
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->sum('amount');

        // 6. Ambil 7 pembayaran terbaru
        $recentPayments = Payment::with(['user', 'package'])
            ->latest()
            ->take(7)
            ->get();

        // 7. Hitung pendapatan per bulan (12 bulan tahun ini)
        $currentYear = (int) date('Y');
        $paymentsThisYear = Payment::where('status', 'approved')
            ->whereYear('created_at', $currentYear)
            ->get();

        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr', 5 => 'Mei', 6 => 'Jun',
            7 => 'Jul', 8 => 'Agu', 9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
        ];

        $monthlyLabels = [];
        $monthlyValues = [];

        foreach ($months as $num => $label) {
            $totalMonth = $paymentsThisYear->filter(function ($p) use ($num) {
                return (int) $p->created_at->format('m') === $num;
            })->sum('amount');

            $monthlyLabels[] = $label;
            $monthlyValues[] = (float) $totalMonth;
        }

        $monthlyRevenueChart = [
            'labels' => $monthlyLabels,
            'data'   => $monthlyValues,
        ];

        // 8. Hitung pendapatan per paket
        $approvedPayments = Payment::with('package')
            ->where('status', 'approved')
            ->get();

        $packageGrouped = $approvedPayments->groupBy('package_id');
        $pkgLabels = [];
        $pkgData = [];

        foreach ($packageGrouped as $packageId => $group) {
            $first = $group->first();
            $pkgName = $first && $first->package ? ($first->package->display_name ?? $first->package->name) : 'Paket N/A';
            $pkgLabels[] = $pkgName;
            $pkgData[] = (float) $group->sum('amount');
        }

        // Jika belum ada data transaksi per paket, beri default label
        if (empty($pkgLabels)) {
            $pkgLabels = ['Belum ada transaksi'];
            $pkgData = [0];
        }

        $packageRevenueChart = [
            'labels' => $pkgLabels,
            'data'   => $pkgData,
        ];

        return view('admin.dashboard', compact(
            'totalUsers',
            'pendingPayments',
            'totalMaterials',
            'totalRevenue',
            'monthlyRevenue',
            'recentPayments',
            'monthlyRevenueChart',
            'packageRevenueChart'
        ));
    }
}
