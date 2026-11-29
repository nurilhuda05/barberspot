<?php

namespace App\Http\Controllers;

use App\Models\Barbershop;
use App\Models\BarbershopPhoto;
use App\Models\District;
use App\Models\Facility;
use App\Models\ManagerApplication;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Throwable;

class BarbershopOwnerController extends Controller
{
    /**
     * Tampilkan formulir penambahan tempat barbershop (Hanya untuk pengguna dengan role 'barbershop').
     */
    public function create(): View|RedirectResponse
    {
        $user = Auth::user();

        // Validasi: hanya pengguna yang sudah disetujui menjadi pengelola (role 'barbershop') yang dapat memposting barbershop
        if ($user->role !== 'barbershop' && $user->role !== 'admin') {
            $application = ManagerApplication::where('user_id', $user->id)->latest()->first();

            if ($application && $application->status === 'pending') {
                return redirect()->route('manager.status')->with('status', 'Pengajuan pengelola Anda sedang menunggu persetujuan Admin (Tahap 1). Anda baru dapat memposting tempat barbershop setelah akun disetujui.');
            }

            return redirect()->route('manager.apply')->with('status', 'Silakan ajukan diri menjadi pengelola barbershop terlebih dahulu (Tahap 1).');
        }

        $districts = District::orderBy('name')->get();
        $facilities = Facility::orderBy('name')->get();

        return view('barbershop.register', [
            'districts' => $districts,
            'facilities' => $facilities,
        ]);
    }

    /**
     * Simpan data tempat barbershop baru (Status verifikasi awal: pending).
     */
    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();

        // Pastikan role sudah 'barbershop' atau 'admin'
        if ($user->role !== 'barbershop' && $user->role !== 'admin') {
            return redirect()->route('manager.apply')->withErrors([
                'error' => 'Anda belum memiliki izin sebagai pengelola barbershop.',
            ]);
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'district_id' => ['required', 'integer', 'exists:districts,id'],
            'category' => ['required', 'string', 'in:man,women,man and women'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['integer', 'exists:facilities,id'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'services' => ['nullable', 'array'],
            'services.*.name' => ['nullable', 'string', 'max:255'],
            'services.*.price' => ['nullable', 'numeric', 'min:0'],
            'services.*.description' => ['nullable', 'string', 'max:500'],
            'operating_hours' => ['nullable', 'array'],
            'operating_hours.*.open_time' => ['nullable'],
            'operating_hours.*.close_time' => ['nullable'],
            'operating_hours.*.is_closed' => ['nullable'],
        ], [
            'name.required' => 'Nama barbershop wajib diisi.',
            'district_id.required' => 'Silakan pilih kecamatan.',
            'district_id.exists' => 'Kecamatan yang dipilih tidak valid.',
            'category.required' => 'Kategori barbershop wajib dipilih.',
            'category.in' => 'Kategori yang dipilih tidak valid.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'photos.*.image' => 'File foto harus berupa gambar.',
            'photos.*.mimes' => 'Format foto harus berupa jpeg, png, jpg, atau webp.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 2MB.',
        ]);

        try {
            DB::transaction(function () use ($validated, $request, $user) {
                // Simpan barbershop dengan verification_status = pending (Verifikasi Tahap 2)
                $barbershop = Barbershop::create([
                    'owner_id' => $user->id,
                    'district_id' => $validated['district_id'],
                    'name' => $validated['name'],
                    'description' => $validated['description'] ?? null,
                    'address' => $validated['address'],
                    'phone' => $validated['phone'] ?? null,
                    'category' => $validated['category'],
                    'latitude' => $validated['latitude'] ?? null,
                    'longitude' => $validated['longitude'] ?? null,
                    'verification_status' => 'pending',
                ]);

                // Simpan fasilitas
                if (! empty($validated['facilities'])) {
                    $barbershop->facilities()->sync($validated['facilities']);
                }

                // Simpan multi-foto
                if ($request->hasFile('photos')) {
                    foreach ($request->file('photos') as $photoFile) {
                        $path = $photoFile->store('barbershop-photos', 'public');
                        $barbershop->photos()->create([
                            'image_path' => $path,
                        ]);
                    }
                } elseif ($request->hasFile('photo')) {
                    $path = $request->file('photo')->store('barbershop-photos', 'public');
                    $barbershop->photos()->create([
                        'image_path' => $path,
                    ]);
                }

                // Simpan Layanan & Harga (Services)
                if (! empty($validated['services'])) {
                    foreach ($validated['services'] as $serviceData) {
                        if (! empty($serviceData['name']) && isset($serviceData['price']) && $serviceData['price'] !== '') {
                            $barbershop->services()->create([
                                'name' => trim($serviceData['name']),
                                'price' => (float) $serviceData['price'],
                                'description' => ! empty($serviceData['description']) ? trim($serviceData['description']) : null,
                            ]);
                        }
                    }
                }

                // Simpan Jam Operasional (Operating Hours)
                if (! empty($request->input('operating_hours'))) {
                    foreach ($request->input('operating_hours') as $dayKey => $hourData) {
                        $isClosed = ! empty($hourData['is_closed']);
                        $barbershop->operatingHours()->create([
                            'day' => (int) $dayKey,
                            'open_time' => $isClosed ? null : ($hourData['open_time'] ?? null),
                            'close_time' => $isClosed ? null : ($hourData['close_time'] ?? null),
                            'is_closed' => $isClosed,
                        ]);
                    }
                }
            });

            return redirect()->route('barbershop.dashboard')->with('status', 'Tempat barbershop berhasil diajukan! Data sedang menunggu verifikasi oleh Admin (Tahap 2) sebelum tayang di katalog publik.');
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

        // Jika user masih role 'user', arahkan ke status pengajuan pengelola
        if ($user->role !== 'barbershop' && $user->role !== 'admin') {
            $application = ManagerApplication::where('user_id', $user->id)->latest()->first();

            if ($application) {
                return redirect()->route('manager.status');
            }

            return redirect()->route('manager.apply')->with('status', 'Silakan ajukan diri menjadi pengelola terlebih dahulu sebelum mengakses dashboard.');
        }

        $barbershops = Barbershop::where('owner_id', $user->id)
            ->with(['district', 'facilities', 'photos', 'services', 'operatingHours'])
            ->latest()
            ->get();

        return view('barbershop.dashboard', [
            'barbershops' => $barbershops,
            'user' => $user,
        ]);
    }

    /**
     * Tampilkan formulir edit tempat barbershop milik pengguna.
     */
    public function edit(Barbershop $barbershop): View|RedirectResponse
    {
        $user = Auth::user();

        if ($barbershop->owner_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki hak akses untuk mengedit tempat barbershop ini.');
        }

        $barbershop->load(['district', 'facilities', 'photos', 'services', 'operatingHours']);
        $districts = District::orderBy('name')->get();
        $facilities = Facility::orderBy('name')->get();

        return view('barbershop.edit', [
            'barbershop' => $barbershop,
            'districts' => $districts,
            'facilities' => $facilities,
        ]);
    }

    /**
     * Perbarui data tempat barbershop (termasuk multi-foto, layanan, jam operasional).
     */
    public function update(Request $request, Barbershop $barbershop): RedirectResponse
    {
        $user = Auth::user();

        if ($barbershop->owner_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki hak akses untuk mengubah tempat barbershop ini.');
        }

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'district_id' => ['required', 'integer', 'exists:districts,id'],
            'category' => ['required', 'string', 'in:man,women,man and women'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['required', 'string'],
            'description' => ['nullable', 'string'],
            'latitude' => ['nullable', 'numeric', 'between:-90,90'],
            'longitude' => ['nullable', 'numeric', 'between:-180,180'],
            'facilities' => ['nullable', 'array'],
            'facilities.*' => ['integer', 'exists:facilities,id'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'services' => ['nullable', 'array'],
            'services.*.name' => ['nullable', 'string', 'max:255'],
            'services.*.price' => ['nullable', 'numeric', 'min:0'],
            'services.*.description' => ['nullable', 'string', 'max:500'],
            'operating_hours' => ['nullable', 'array'],
            'operating_hours.*.open_time' => ['nullable'],
            'operating_hours.*.close_time' => ['nullable'],
            'operating_hours.*.is_closed' => ['nullable'],
        ], [
            'name.required' => 'Nama barbershop wajib diisi.',
            'district_id.required' => 'Silakan pilih kecamatan.',
            'district_id.exists' => 'Kecamatan yang dipilih tidak valid.',
            'category.required' => 'Kategori barbershop wajib dipilih.',
            'category.in' => 'Kategori yang dipilih tidak valid.',
            'address.required' => 'Alamat lengkap wajib diisi.',
            'photos.*.image' => 'File foto harus berupa gambar.',
            'photos.*.mimes' => 'Format foto harus berupa jpeg, png, jpg, atau webp.',
            'photos.*.max' => 'Ukuran setiap foto maksimal 2MB.',
        ]);

        try {
            DB::transaction(function () use ($validated, $request, $barbershop) {
                // Perbarui data utama
                $barbershop->update([
                    'district_id' => $validated['district_id'],
                    'name' => $validated['name'],
                    'description' => $validated['description'] ?? null,
                    'address' => $validated['address'],
                    'phone' => $validated['phone'] ?? null,
                    'category' => $validated['category'],
                    'latitude' => $validated['latitude'] ?? null,
                    'longitude' => $validated['longitude'] ?? null,
                ]);

                // Sinkronkan fasilitas
                $barbershop->facilities()->sync($validated['facilities'] ?? []);

                // Tambahkan foto-foto baru jika diunggah
                if ($request->hasFile('photos')) {
                    foreach ($request->file('photos') as $photoFile) {
                        $path = $photoFile->store('barbershop-photos', 'public');
                        $barbershop->photos()->create([
                            'image_path' => $path,
                        ]);
                    }
                }

                // Perbarui layanan & harga
                $barbershop->services()->delete();
                if (! empty($validated['services'])) {
                    foreach ($validated['services'] as $serviceData) {
                        if (! empty($serviceData['name']) && isset($serviceData['price']) && $serviceData['price'] !== '') {
                            $barbershop->services()->create([
                                'name' => trim($serviceData['name']),
                                'price' => (float) $serviceData['price'],
                                'description' => ! empty($serviceData['description']) ? trim($serviceData['description']) : null,
                            ]);
                        }
                    }
                }

                // Perbarui jam operasional
                $barbershop->operatingHours()->delete();
                if (! empty($request->input('operating_hours'))) {
                    foreach ($request->input('operating_hours') as $dayKey => $hourData) {
                        $isClosed = ! empty($hourData['is_closed']);
                        $barbershop->operatingHours()->create([
                            'day' => (int) $dayKey,
                            'open_time' => $isClosed ? null : ($hourData['open_time'] ?? null),
                            'close_time' => $isClosed ? null : ($hourData['close_time'] ?? null),
                            'is_closed' => $isClosed,
                        ]);
                    }
                }
            });

            return redirect()->route('barbershop.dashboard')->with('status', 'Data barbershop berhasil diperbarui!');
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
    public function destroyPhoto(BarbershopPhoto $photo): RedirectResponse
    {
        $user = Auth::user();

        if ($photo->barbershop->owner_id !== $user->id && $user->role !== 'admin') {
            abort(403, 'Anda tidak memiliki hak akses untuk menghapus foto ini.');
        }

        if (Storage::disk('public')->exists($photo->image_path)) {
            Storage::disk('public')->delete($photo->image_path);
        }

        $photo->delete();

        return back()->with('status', 'Foto berhasil dihapus.');
    }
}
