<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VerifikasiPetaniController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->string('status')->toString();

        $query = User::query()
            ->where('role', 'petani')
            ->latest();

        if ($status !== '') {
            $query->where('status', $status);
        }

        $petaniList = $query->paginate(15)->withQueryString();

        $counts = [
            'menunggu' => User::where('role', 'petani')->where('status', 'menunggu_verifikasi_operator')->count(),
            'aktif' => User::where('role', 'petani')->where('status', 'aktif')->count(),
            'ditolak' => User::where('role', 'petani')->where('status', 'ditolak')->count(),
        ];

        return view('admin.verifikasi-petani.index', compact('petaniList', 'counts', 'status'));
    }

    public function approve(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'petani', 404);

        $data = $request->validate([
            'verification_note' => ['nullable', 'string', 'max:255'],
        ]);

        $user->update([
            'status' => 'aktif',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'verification_note' => $data['verification_note'] ?? 'Disetujui admin',
        ]);

        return back()->with('success', "Akun petani {$user->name} telah diverifikasi dan aktif.");
    }

    public function reject(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->role === 'petani', 404);

        $data = $request->validate([
            'verification_note' => ['required', 'string', 'max:255'],
        ]);

        $user->update([
            'status' => 'ditolak',
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'verification_note' => $data['verification_note'],
        ]);

        return back()->with('success', "Pengajuan petani {$user->name} ditolak.");
    }
}