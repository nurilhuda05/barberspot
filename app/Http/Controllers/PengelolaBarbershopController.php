<?php

namespace App\Http\Controllers;

use App\Models\Barbershop;
use App\Models\Fasilitas;
use App\Models\FotoBarbershop;
use App\Models\Kecamatan;
use App\Models\PengajuanPengelola;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class PengelolaBarbershopController extends Controller
{
    /**
     * Tampilkan formulir pendaftaran tempat barbershop baru.
     */
    public function create(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user->role !== 'barbershop' && $user->role !== 'admin') {
            $pengajuan = PengajuanPengelola::where('user_id', $user->id)->latest()->first();

            if ($pengajuan && $pengajuan->status === 'menunggu') {
                return redirect()->route('pengajuan.status')->with('status', 'Pengajuan pengelola Anda sedang menunggu persetujuan Admin (Tahap 1). Anda baru dapat memposting tempat barbershop setelah akun disetujui.');
            }

            return redirect()->route('pengajuan.formulir')->with('status', 'Silakan ajukan diri menjadi pengelola barbershop terlebih dahulu (Tahap 1).');
        }

        $daftarKecamatan = Kecamatan::orderBy('nama')->get();
        $daftarFasilitas = Fasilitas::orderBy('nama')->get();

        return view('pengelola.daftar', [
            'daftarKecamatan' => $daftarKecamatan,
            'daftarFasilitas' => $daftarFasilitas,
        ]);
    }

    /**
     * Simpan data tempat barbershop baru.
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        if ($user->role !== 'barbershop' && $user->role !== 'admin') {
            return redirect()->route('pengajuan.formulir')->withErrors([
                'error' => 'Anda belum memiliki izin sebagai pengelola barbershop.',
            ]);
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kecamatan_id' => ['required', 'integer', 'exists:kecamatan,id'],
            'kategori' => ['required', 'string', 'in:pria,wanita,pria_dan_wanita'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['integer', 'exists:fasilitas,id'],
            'foto' => ['nullable', 'array'],
            'foto.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'layanan' => ['nullable', 'array'],
            'jam_operasional' => ['nullable', 'array'],
        ], [
            'nama.required' => 'Nama barbershop wajib diisi.',
            'kecamatan_id.required' => 'Kecamatan wajib dipilih.',
            'kategori.required' => 'Kategori barbershop wajib dipilih.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($user, $validated, $request) {
                $barbershop = Barbershop::create([
                    'pengelola_id' => $user->id,
                    'kecamatan_id' => $validated['kecamatan_id'],
                    'nama' => $validated['nama'],
                    'deskripsi' => $validated['deskripsi'] ?? null,
                    'alamat' => $validated['alamat'],
                    'telepon' => $validated['telepon'] ?? null,
                    'kategori' => $validated['kategori'],
                    'latitude' => $validated['latitude'] ?? null,
                    'longitude' => $validated['longitude'] ?? null,
                    'status_verifikasi' => 'menunggu',
                ]);

                if (! empty($validated['fasilitas'])) {
                    $barbershop->fasilitas()->sync($validated['fasilitas']);
                }

                if ($request->hasFile('foto')) {
                    $files = is_array($request->file('foto')) ? $request->file('foto') : [$request->file('foto')];
                    foreach ($files as $file) {
                        $path = $file->store('barbershop-photos', 'public');
                        $barbershop->foto()->create(['path_foto' => $path]);
                    }
                }

                $inputLayanan = $request->input('layanan', []);
                if (! empty($inputLayanan)) {
                    foreach ($inputLayanan as $row) {
                        $namaLayanan = $row['nama'] ?? null;
                        $harga = $row['harga'] ?? null;
                        $ket = $row['deskripsi'] ?? null;
                        if (! empty($namaLayanan) && $harga !== null && $harga !== '') {
                            $barbershop->layanan()->create([
                                'nama' => trim($namaLayanan),
                                'harga' => (float) $harga,
                                'deskripsi' => ! empty($ket) ? trim($ket) : null,
                            ]);
                        }
                    }
                }

                $inputJam = $request->input('jam_operasional', []);
                if (! empty($inputJam)) {
                    foreach ($inputJam as $hariKey => $jam) {
                        $libur = ! empty($jam['libur']);
                        $barbershop->jamOperasional()->create([
                            'hari' => (int) $hariKey,
                            'jam_buka' => $libur ? null : ($jam['jam_buka'] ?? null),
                            'jam_tutup' => $libur ? null : ($jam['jam_tutup'] ?? null),
                            'libur' => $libur,
                        ]);
                    }
                }
            });

            return redirect()->route('pengelola.dashboard')->with('status', 'Tempat barbershop berhasil diajukan! Data sedang menunggu verifikasi oleh Admin (Tahap 2) sebelum tayang di katalog publik.');
        } catch (Throwable $e) {
            Log::error('Gagal menyimpan pendaftaran barbershop: '.$e->getMessage());

            return back()->withInput()->withErrors([
                'error' => 'Terjadi kesalahan saat memproses pendaftaran. Silakan coba kembali.',
            ]);
        }
    }

    /**
     * Tampilkan halaman kelola/dashboard barbershop milik pengguna.
     */
    public function dashboard(): View|RedirectResponse
    {
        $user = Auth::user();

        if ($user->role !== 'barbershop' && $user->role !== 'admin') {
            $pengajuan = PengajuanPengelola::where('user_id', $user->id)->latest()->first();

            if ($pengajuan) {
                return redirect()->route('pengajuan.status');
            }

            return redirect()->route('pengajuan.formulir')->with('status', 'Silakan ajukan diri menjadi pengelola terlebih dahulu sebelum mengakses dashboard.');
        }

        $daftarBarbershop = Barbershop::where('pengelola_id', $user->id)
            ->with(['kecamatan', 'fasilitas', 'foto', 'layanan', 'jamOperasional'])
            ->latest()
            ->get();

        return view('pengelola.dashboard', [
            'daftarBarbershop' => $daftarBarbershop,
            'user' => $user,
        ]);
    }

    /**
     * Tampilkan formulir edit tempat barbershop milik pengguna.
     */
    public function edit(Barbershop $barbershop): View|RedirectResponse
    {
        $user = Auth::user();

        if ($barbershop->pengelola_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki hak akses untuk mengedit tempat barbershop ini.');
        }

        $barbershop->load(['kecamatan', 'fasilitas', 'foto', 'layanan', 'jamOperasional']);
        $daftarKecamatan = Kecamatan::orderBy('nama')->get();
        $daftarFasilitas = Fasilitas::orderBy('nama')->get();

        return view('pengelola.edit', [
            'barbershop' => $barbershop,
            'daftarKecamatan' => $daftarKecamatan,
            'daftarFasilitas' => $daftarFasilitas,
        ]);
    }

    /**
     * Perbarui data tempat barbershop.
     */
    public function update(Request $request, Barbershop $barbershop): RedirectResponse
    {
        $user = Auth::user();

        if ($barbershop->pengelola_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah tempat barbershop ini.');
        }

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'kecamatan_id' => ['required', 'integer', 'exists:kecamatan,id'],
            'kategori' => ['required', 'string', 'in:pria,wanita,pria_dan_wanita'],
            'telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['required', 'string'],
            'deskripsi' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'fasilitas' => ['nullable', 'array'],
            'fasilitas.*' => ['integer', 'exists:fasilitas,id'],
            'foto' => ['nullable', 'array'],
            'foto.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'layanan' => ['nullable', 'array'],
            'jam_operasional' => ['nullable', 'array'],
        ], [
            'nama.required' => 'Nama barbershop wajib diisi.',
            'kecamatan_id.required' => 'Kecamatan wajib dipilih.',
            'kategori.required' => 'Kategori barbershop wajib dipilih.',
            'alamat.required' => 'Alamat lengkap wajib diisi.',
        ]);

        try {
            DB::transaction(function () use ($barbershop, $validated, $request) {
                $barbershop->update([
                    'kecamatan_id' => $validated['kecamatan_id'],
                    'nama' => $validated['nama'],
                    'deskripsi' => $validated['deskripsi'] ?? null,
                    'alamat' => $validated['alamat'],
                    'telepon' => $validated['telepon'] ?? null,
                    'kategori' => $validated['kategori'],
                    'latitude' => $validated['latitude'] ?? null,
                    'longitude' => $validated['longitude'] ?? null,
                ]);

                $barbershop->fasilitas()->sync($validated['fasilitas'] ?? []);

                if ($request->hasFile('foto')) {
                    $files = is_array($request->file('foto')) ? $request->file('foto') : [$request->file('foto')];
                    foreach ($files as $file) {
                        $path = $file->store('barbershop-photos', 'public');
                        $barbershop->foto()->create(['path_foto' => $path]);
                    }
                }

                $barbershop->layanan()->delete();
                $inputLayanan = $request->input('layanan', []);
                if (! empty($inputLayanan)) {
                    foreach ($inputLayanan as $row) {
                        $namaLayanan = $row['nama'] ?? null;
                        $harga = $row['harga'] ?? null;
                        $ket = $row['deskripsi'] ?? null;
                        if (! empty($namaLayanan) && $harga !== null && $harga !== '') {
                            $barbershop->layanan()->create([
                                'nama' => trim($namaLayanan),
                                'harga' => (float) $harga,
                                'deskripsi' => ! empty($ket) ? trim($ket) : null,
                            ]);
                        }
                    }
                }

                $barbershop->jamOperasional()->delete();
                $inputJam = $request->input('jam_operasional', []);
                if (! empty($inputJam)) {
                    foreach ($inputJam as $hariKey => $jam) {
                        $libur = ! empty($jam['libur']);
                        $barbershop->jamOperasional()->create([
                            'hari' => (int) $hariKey,
                            'jam_buka' => $libur ? null : ($jam['jam_buka'] ?? null),
                            'jam_tutup' => $libur ? null : ($jam['jam_tutup'] ?? null),
                            'libur' => $libur,
                        ]);
                    }
                }
            });

            return redirect()->route('pengelola.dashboard')->with('status', 'Data barbershop berhasil diperbarui!');
        } catch (Throwable $e) {
            Log::error('Gagal memperbarui barbershop: '.$e->getMessage());

            return back()->withInput()->withErrors([
                'error' => 'Terjadi kesalahan saat memperbarui data barbershop.',
            ]);
        }
    }

    /**
     * Hapus satu foto barbershop.
     */
    public function destroyPhoto(FotoBarbershop $foto): RedirectResponse
    {
        $user = Auth::user();

        if ($foto->barbershop->pengelola_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus foto ini.');
        }

        if (Storage::disk('public')->exists($foto->path_foto)) {
            Storage::disk('public')->delete($foto->path_foto);
        }

        $foto->delete();

        return back()->with('status', 'Foto berhasil dihapus.');
    }
}
