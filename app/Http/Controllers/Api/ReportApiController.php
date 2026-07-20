<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LearningMaterial;
use App\Models\Package;
use App\Models\Payment;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class ReportApiController extends Controller
{
    public function summary(Request $request)
    {
        $totalUsers = User::where('role', 'user')->count();
        if ($totalUsers === 0) {
            $totalUsers = User::count();
        }

        $pendingPaymentsCount = Payment::where('status', 'pending')->count();
        $totalMaterials = LearningMaterial::count();
        $totalRevenue = Payment::where('status', 'approved')->sum('amount');
        $thisMonthRevenue = Payment::where('status', 'approved')
            ->whereMonth('created_at', date('m'))
            ->whereYear('created_at', date('Y'))
            ->sum('amount');

        $currentYear = (int) ($request->input('year', date('Y')));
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
                'month_number' => $num,
                'total' => (float) $totalMonth,
            ];
        }

        $approvedPayments = Payment::with('package')
            ->where('status', 'approved')
            ->get();

        $packageRevenue = $approvedPayments->groupBy('package_id')->map(function ($group) {
            $first = $group->first();
            $packageName = $first && $first->package ? ($first->package->name ?? $first->package->display_name) : 'Paket N/A';
            return [
                'package_id' => $first ? $first->package_id : null,
                'package_name' => $packageName,
                'total_revenue' => (float) $group->sum('amount'),
                'total_sales' => $group->count(),
            ];
        })->values();

        $recentPayments = Payment::with(['user', 'package'])
            ->latest()
            ->take(7)
            ->get()
            ->map(function ($p) {
                return [
                    'id' => $p->id,
                    'user_name' => $p->user->name ?? 'User N/A',
                    'package_name' => $p->package->name ?? ($p->package->display_name ?? 'Paket N/A'),
                    'amount' => (float) $p->amount,
                    'formatted_amount' => $p->formatted_amount,
                    'status' => $p->status,
                    'status_label' => $p->status_label,
                    'created_at' => $p->created_at->format('Y-m-d H:i:s'),
                ];
            });

        return response()->json([
            'status' => 'success',
            'data' => [
                'total_users' => $totalUsers,
                'pending_payments' => $pendingPaymentsCount,
                'total_materials' => $totalMaterials,
                'total_revenue' => (float) $totalRevenue,
                'this_month_revenue' => (float) $thisMonthRevenue,
                'monthly_revenue' => $monthlyData,
                'package_revenue' => $packageRevenue,
                'recent_payments' => $recentPayments,
            ]
        ]);
    }

    public function downloadPdf(Request $request)
    {
        $query = Payment::with(['user', 'package'])->latest();

        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        if ($request->filled('package_id') && $request->package_id !== 'all') {
            $query->where('package_id', $request->package_id);
        }

        $selectedMonth = $request->input('month', date('m'));
        $selectedYear = $request->input('year', date('Y'));

        if ($selectedMonth !== 'all') {
            $query->whereMonth('created_at', $selectedMonth);
        }

        if ($selectedYear !== 'all') {
            $query->whereYear('created_at', $selectedYear);
        }

        $payments = $query->get();

        $totalTransactions = $payments->count();
        $totalRevenue = $payments->where('status', 'approved')->sum('amount');
        $approvedCount = $payments->where('status', 'approved')->count();
        $pendingCount = $payments->where('status', 'pending')->count();
        $rejectedCount = $payments->where('status', 'rejected')->count();

        $packageBreakdown = $payments->groupBy('package_id')->map(function ($group) {
            $first = $group->first();
            $name = $first && $first->package ? ($first->package->name ?? $first->package->display_name) : 'Tanpa Paket';
            return [
                'name' => $name,
                'total_transactions' => $group->count(),
                'approved_transactions' => $group->where('status', 'approved')->count(),
                'total_amount' => (float) $group->where('status', 'approved')->sum('amount'),
            ];
        })->values();

        $monthNames = [
            '1' => 'Januari', '2' => 'Februari', '3' => 'Maret', '4' => 'April',
            '5' => 'Mei', '6' => 'Juni', '7' => 'Juli', '8' => 'Agustus',
            '9' => 'September', '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
            'all' => 'Semua Bulan'
        ];

        $periodLabel = ($monthNames[$selectedMonth] ?? 'Semua Bulan') . ' ' . ($selectedYear === 'all' ? 'Semua Tahun' : $selectedYear);

        $pdf = Pdf::loadView('admin.reports.pdf', compact(
            'payments',
            'totalTransactions',
            'totalRevenue',
            'approvedCount',
            'pendingCount',
            'rejectedCount',
            'packageBreakdown',
            'periodLabel'
        ))->setPaper('a4', 'portrait');

        $fileName = 'Laporan_Pembayaran_' . str_replace(' ', '_', $periodLabel) . '.pdf';

        return $pdf->download($fileName);
    }
}
