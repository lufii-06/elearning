<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Package;
use App\Models\Payment;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class AdminReportController extends Controller
{
    public function index(Request $request)
    {
        $query = Payment::with(['user', 'package'])->latest();

        // Filter status (default 'all' or specific)
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter package
        if ($request->filled('package_id') && $request->package_id !== 'all') {
            $query->where('package_id', $request->package_id);
        }

        // Filter month & year
        $selectedMonth = $request->input('month', date('m'));
        $selectedYear = $request->input('year', date('Y'));

        if ($selectedMonth !== 'all') {
            $query->whereMonth('created_at', $selectedMonth);
        }

        if ($selectedYear !== 'all') {
            $query->whereYear('created_at', $selectedYear);
        }

        $payments = $query->get();

        // Metrics for output report
        $totalTransactions = $payments->count();
        $totalRevenue = $payments->where('status', 'approved')->sum('amount');
        $approvedCount = $payments->where('status', 'approved')->count();
        $pendingCount = $payments->where('status', 'pending')->count();
        $rejectedCount = $payments->where('status', 'rejected')->count();

        // Breakdown per package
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

        $packages = Package::all();
        $availableYears = Payment::selectRaw('YEAR(created_at) as year')
            ->distinct()
            ->pluck('year')
            ->filter()
            ->sortDesc()
            ->values();

        if ($availableYears->isEmpty()) {
            $availableYears = collect([(int) date('Y')]);
        }

        return view('admin.reports.index', compact(
            'payments',
            'totalTransactions',
            'totalRevenue',
            'approvedCount',
            'pendingCount',
            'rejectedCount',
            'packageBreakdown',
            'packages',
            'availableYears',
            'selectedMonth',
            'selectedYear'
        ));
    }

    public function exportPdf(Request $request)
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

        return $pdf->stream($fileName);
    }
}
