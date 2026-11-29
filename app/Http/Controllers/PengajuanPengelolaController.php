<?php

namespace App\Http\Controllers;

use App\Models\PengajuanPengelola;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PengajuanPengelolaController extends Controller
{
    /**
     * Tampilkan formulir pengajuan diri menjadi pengelola barbershop.
     */
    public function create(): View|RedirectResponse
    {
        $user = Auth::user();

        // Jika user sudah memiliki role pengelola / admin, arahkan ke dashboard
        if ($user->role === 'barbershop') {
            return redirect()->route('pengelola.dashboard')->with('status', 'Akun Anda sudah berstatus sebagai Pengelola Barbershop.');
        }

        // Cek apakah user sudah memiliki pengajuan yang aktif
        $pengajuanTerakhir = PengajuanPengelola::where('user_id', $user->id)->latest()->first();

        if ($pengajuanTerakhir) {
            if ($pengajuanTerakhir->status === 'menunggu') {
                return redirect()->route('pengajuan.status')->with('status', 'Pengajuan Anda sebelumnya sedang dalam proses peninjauan oleh Admin.');
            }

            if ($pengajuanTerakhir->status === 'disetujui') {
                return redirect()->route('pengelola.dashboard');
            }
        }

        return view('pengajuan.formulir', [
            'user' => $user,
            'pengajuanSebelumnya' => $pengajuanTerakhir,
        ]);
    }

    /**
     * Simpan formulir pengajuan diri menjadi pengelola.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Cegah spam jika ada pengajuan yang masih menunggu
        $adaMenunggu = PengajuanPengelola::where('user_id', $user->id)
            ->where('status', 'menunggu')
            ->exists();

        if ($adaMenunggu) {
            return redirect()->route('pengajuan.status')->withErrors([
                'error' => 'Anda masih memiliki pengajuan yang sedang menunggu verifikasi oleh Admin.',
            ]);
        }

        $validated = $request->validate([
            'telepon' => ['required', 'string', 'max:20'],
            'alasan' => ['required', 'string', 'min:5'],
        ], [
            'telepon.required' => 'Nomor telepon / WhatsApp wajib diisi.',
            'alasan.required' => 'Alasan mendaftar menjadi pengelola wajib diisi.',
            'alasan.min' => 'Alasan mendaftar minimal 5 karakter.',
        ]);

        // Simpan pengajuan dengan status 'menunggu', nama otomatis sesuai akun user
        PengajuanPengelola::create([
            'user_id' => $user->id,
            'nama' => $user->name,
            'telepon' => $validated['telepon'],
            'alasan' => $validated['alasan'],
            'status' => 'menunggu',
        ]);

        return redirect()->route('pengajuan.status')->with('status', 'Pengajuan Anda berhasil dikirim! Silakan tunggu proses peninjauan dan persetujuan dari Admin.');
    }

    /**
     * Tampilkan halaman status pengajuan pengelola.
     */
    public function status(): View|RedirectResponse
    {
        $user = Auth::user();

        $pengajuan = PengajuanPengelola::where('user_id', $user->id)->latest()->first();

        // Jika belum pernah mengajukan sama sekali, arahkan ke formulir pengajuan
        if (! $pengajuan) {
            return redirect()->route('pengajuan.formulir')->with('status', 'Anda belum mengajukan diri sebagai pengelola. Silakan isi formulir di bawah ini.');
        }

        return view('pengajuan.status', [
            'user' => $user,
            'pengajuan' => $pengajuan,
        ]);
    }
}
