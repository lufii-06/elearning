<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizAttempt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminCertificateController extends Controller
{
    /**
     * Tampilkan daftar sertifikat (QuizAttempts yang passed = true).
     */
    public function index(Request $request): View
    {
        $search = $request->query('search');

        $query = QuizAttempt::with(['user', 'quiz.package'])
            ->where('passed', true)
            ->latest();

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($uq) use ($search) {
                    $uq->where('name', 'like', "%{$search}%")
                       ->orWhere('email', 'like', "%{$search}%");
                })->orWhereHas('quiz.package', function ($pq) use ($search) {
                    $pq->where('display_name', 'like', "%{$search}%")
                       ->orWhere('name', 'like', "%{$search}%");
                });
            });
        }

        $certificates = $query->paginate(15)->withQueryString();

        return view('admin.certificates.index', compact('certificates', 'search'));
    }

    /**
     * Hapus/Revoke sertifikat (QuizAttempt).
     */
    public function destroy(int $id): RedirectResponse
    {
        $attempt = QuizAttempt::findOrFail($id);
        $attempt->delete();

        return redirect()->route('admin.certificates.index')->with('success', 'Sertifikat berhasil dihapus/dicabut.');
    }
}
