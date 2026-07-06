<?php

namespace App\Http\Controllers;

use App\Models\Package;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PaymentController extends Controller
{
    /**
     * Buat pembayaran baru (upload bukti transfer).
     * POST /api/payments
     */
    public function store(Request $request): JsonResponse
    {
        $request->validate([
            'user_id'    => 'required|exists:users,id',
            'package_id' => 'required|exists:packages,id',
            'method'     => 'required|in:bank_transfer,qris,cash',
            'proof'      => 'required|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $package = Package::findOrFail($request->package_id);

        // Simpan bukti transfer
        $proofPath = $request->file('proof')->store('payment_proofs', 'public');

        $payment = Payment::create([
            'user_id'    => $request->user_id,
            'package_id' => $request->package_id,
            'menu_name'  => $package->display_name,
            'amount'     => $package->price,
            'method'     => $request->method,
            'proof'      => $proofPath,
            'status'     => 'pending',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Pembayaran berhasil dikirim, menunggu persetujuan admin.',
            'data'    => $payment->load('package'),
        ], 201);
    }

    /**
     * Riwayat pembayaran user tertentu.
     * GET /api/payments?user_id={id}
     */
    public function index(Request $request): JsonResponse
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $payments = Payment::with('package')
            ->where('user_id', $request->user_id)
            ->latest()
            ->get();

        return response()->json([
            'success' => true,
            'data'    => $payments,
        ]);
    }

    /**
     * Detail satu pembayaran.
     * GET /api/payments/{id}
     */
    public function show(int $id): JsonResponse
    {
        $payment = Payment::with(['user', 'package'])->find($id);

        if (!$payment) {
            return response()->json(['success' => false, 'message' => 'Pembayaran tidak ditemukan.'], 404);
        }

        return response()->json(['success' => true, 'data' => $payment]);
    }

    /**
     * Cek apakah user sudah memiliki akses ke paket tertentu.
     * GET /api/access-check?user_id={id}&package_id={id}
     */
    public function checkAccess(Request $request): JsonResponse
    {
        $request->validate([
            'user_id'    => 'required|exists:users,id',
            'package_id' => 'required|exists:packages,id',
        ]);

        $package = Package::findOrFail($request->package_id);

        // Gratis → langsung granted
        if ($package->is_free) {
            return response()->json([
                'access'  => 'granted',
                'message' => 'Paket ini gratis.',
            ]);
        }

        // Cek apakah sudah approved
        $approved = Payment::where('user_id', $request->user_id)
            ->where('package_id', $request->package_id)
            ->where('status', 'approved')
            ->exists();

        if ($approved) {
            return response()->json([
                'access'  => 'granted',
                'message' => 'Akses diberikan.',
            ]);
        }

        // Cek apakah ada payment pending
        $pending = Payment::where('user_id', $request->user_id)
            ->where('package_id', $request->package_id)
            ->where('status', 'pending')
            ->exists();

        if ($pending) {
            return response()->json([
                'access'  => 'payment_pending',
                'message' => 'Pembayaran sedang diverifikasi.',
            ]);
        }

        return response()->json([
            'access'  => 'payment_required',
            'message' => 'Silakan lakukan pembayaran untuk mengakses paket ini.',
        ]);
    }
}
