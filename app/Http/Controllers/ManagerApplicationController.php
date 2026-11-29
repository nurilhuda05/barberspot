<?php

namespace App\Http\Controllers;

use App\Models\ManagerApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ManagerApplicationController extends Controller
{
    /**
     * Tampilkan formulir pengajuan diri menjadi pengelola barbershop.
     */
    public function create(): View|RedirectResponse
    {
        $user = Auth::user();

        // Jika user sudah memiliki role pengelola / admin, arahkan ke dashboard
        if ($user->role === 'barbershop') {
            return redirect()->route('barbershop.dashboard')->with('status', 'Akun Anda sudah berstatus sebagai Pengelola Barbershop.');
        }

        // Cek apakah user sudah memiliki pengajuan yang aktif
        $latestApplication = ManagerApplication::where('user_id', $user->id)->latest()->first();

        if ($latestApplication) {
            if ($latestApplication->status === 'pending') {
                return redirect()->route('manager.status')->with('status', 'Pengajuan Anda sebelumnya sedang dalam proses peninjauan oleh Admin.');
            }

            if ($latestApplication->status === 'approved') {
                return redirect()->route('barbershop.dashboard');
            }
        }

        return view('manager.apply', [
            'user' => $user,
            'previousApplication' => $latestApplication,
        ]);
    }

    /**
     * Simpan formulir pengajuan diri menjadi pengelola.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Cegah spam jika ada pengajuan pending
        $hasPending = ManagerApplication::where('user_id', $user->id)
            ->where('status', 'pending')
            ->exists();

        if ($hasPending) {
            return redirect()->route('manager.status')->withErrors([
                'error' => 'Anda masih memiliki pengajuan yang sedang menunggu verifikasi oleh Admin.',
            ]);
        }

        $validated = $request->validate([
            'phone' => ['required', 'string', 'max:20'],
            'reason' => ['required', 'string', 'min:5'],
        ], [
            'phone.required' => 'Nomor telepon / WhatsApp wajib diisi.',
            'reason.required' => 'Alasan mendaftar menjadi pengelola wajib diisi.',
            'reason.min' => 'Alasan mendaftar minimal 5 karakter.',
        ]);

        // Simpan pengajuan dengan status 'pending', nama otomatis sesuai akun user
        ManagerApplication::create([
            'user_id' => $user->id,
            'name' => $user->name,
            'phone' => $validated['phone'],
            'reason' => $validated['reason'],
            'status' => 'pending',
        ]);

        return redirect()->route('manager.status')->with('status', 'Pengajuan Anda berhasil dikirim! Silakan tunggu proses peninjauan dan persetujuan dari Admin.');
    }

    /**
     * Tampilkan halaman status pengajuan pengelola.
     */
    public function status(): View|RedirectResponse
    {
        $user = Auth::user();

        $application = ManagerApplication::where('user_id', $user->id)->latest()->first();

        // Jika belum pernah mengajukan sama sekali, arahkan ke form pengajuan
        if (! $application) {
            return redirect()->route('manager.apply')->with('status', 'Anda belum mengajukan diri sebagai pengelola. Silakan isi formulir di bawah ini.');
        }

        return view('manager.status', [
            'user' => $user,
            'application' => $application,
        ]);
    }
}
