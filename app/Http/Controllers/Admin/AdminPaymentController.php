<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class AdminPaymentController extends Controller
{
    /**
     * Daftar semua pembayaran dengan filter status.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');

        $query = Payment::with(['user', 'package'])->latest();

        if ($status !== 'all') {
            $query->where('status', $status);
        }

        $payments = $query->paginate(15)->withQueryString();

        $counts = [
            'all'      => Payment::count(),
            'pending'  => Payment::where('status', 'pending')->count(),
            'approved' => Payment::where('status', 'approved')->count(),
            'rejected' => Payment::where('status', 'rejected')->count(),
        ];

        return view('admin.payments.index', compact('payments', 'status', 'counts'));
    }

    /**
     * Detail satu pembayaran.
     */
    public function show(int $id): View
    {
        $payment = Payment::with(['user', 'package'])->findOrFail($id);
        return view('admin.payments.show', compact('payment'));
    }

    /**
     * Setujui pembayaran.
     */
    public function approve(int $id): RedirectResponse
    {
        $payment = Payment::findOrFail($id);

        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $payment->update([
            'status'      => 'approved',
            'approved_at' => now(),
            'reject_reason' => null,
        ]);

        return back()->with('success', 'Pembayaran berhasil disetujui.');
    }

    /**
     * Tolak pembayaran dengan alasan.
     */
    public function reject(Request $request, int $id): RedirectResponse
    {
        $request->validate([
            'reject_reason' => 'required|string|max:1000',
        ]);

        $payment = Payment::findOrFail($id);

        if ($payment->status !== 'pending') {
            return back()->with('error', 'Pembayaran ini sudah diproses sebelumnya.');
        }

        $payment->update([
            'status'        => 'rejected',
            'reject_reason' => $request->reject_reason,
            'approved_at'   => null,
        ]);

        return back()->with('success', 'Pembayaran berhasil ditolak.');
    }
}
