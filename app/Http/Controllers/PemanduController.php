<?php

namespace App\Http\Controllers;

use App\Models\KategoriTur;
use App\Models\KotaDestinasi;
use App\Models\PaketTur;
use App\Models\PemanduLokal;
use App\Models\RuteItinerary;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PemanduController extends Controller
{
    public function createPaket()
    {
        $user = Auth::user();
        if ($user->role !== 'pemandu') {
            return redirect('/');
        }

        $pemandu = PemanduLokal::where('id_user', $user->id_user)->first();
        if (!$pemandu) {
            return redirect('/pemandu/dashboard')->with('error', 'Profil pemandu belum lengkap.');
        }

        $kategoriList = KategoriTur::all();
        $kotaList = KotaDestinasi::all();

        return view('pemandu.create-paket', compact('pemandu', 'kategoriList', 'kotaList'));
    }

    public function storePaket(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'pemandu') {
            return redirect('/');
        }

        $pemandu = PemanduLokal::where('id_user', $user->id_user)->firstOrFail();

        $request->validate([
            'judul_tur' => ['required', 'string', 'max:150'],
            'id_kategori' => ['required', 'exists:kategori_tur,id_kategori'],
            'id_kota' => ['required', 'exists:kota_destinasi,id_kota'],
            'harga_per_orang' => ['required', 'numeric', 'min:10000'],
            'durasi_jam' => ['required', 'integer', 'min:1', 'max:24'],
            'kuota_maksimal' => ['required', 'integer', 'min:1', 'max:20'],
            'titik_kumpul' => ['required', 'string', 'max:150'],
            'foto_sampul' => ['nullable', 'url'],
            'deskripsi_tur' => ['required', 'string'],
            // Validasi Itinerary Spots
            'spots' => ['nullable', 'array'],
            'spots.*.nama' => ['required', 'string', 'max:150'],
            'spots.*.aktivitas' => ['required', 'string'],
            'spots.*.estimasi' => ['required', 'integer', 'min:5'],
        ]);

        $paket = PaketTur::create([
            'id_pemandu' => $pemandu->id_pemandu,
            'id_kategori' => $request->id_kategori,
            'id_kota' => $request->id_kota,
            'judul_tur' => $request->judul_tur,
            'deskripsi_tur' => $request->deskripsi_tur,
            'durasi_jam' => $request->durasi_jam,
            'harga_per_orang' => $request->harga_per_orang,
            'kuota_maksimal' => $request->kuota_maksimal,
            'titik_kumpul' => $request->titik_kumpul,
            'bisa_kustom' => $request->boolean('bisa_kustom', true),
            'foto_sampul' => $request->foto_sampul ?? 'https://images.unsplash.com/photo-1507525428034-b723cf961d3e?auto=format&fit=crop&w=800&q=80',
        ]);

        // Simpan titik itinerary jika diisi
        if ($request->has('spots')) {
            $urutan = 1;
            foreach ($request->spots as $spot) {
                if (!empty($spot['nama'])) {
                    RuteItinerary::create([
                        'id_paket' => $paket->id_paket,
                        'urutan_ke' => $urutan++,
                        'nama_lokasi_spot' => $spot['nama'],
                        'aktivitas_cerita' => $spot['aktivitas'],
                        'estimasi_menit' => $spot['estimasi'] ?? 45,
                    ]);
                }
            }
        }

        return redirect('/pemandu/dashboard')->with('success', 'Paket tur privat baru berhasil diterbitkan!');
    }

    public function updateStatusReservasi(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->role !== 'pemandu') {
            return redirect('/');
        }

        $pemandu = PemanduLokal::where('id_user', $user->id_user)->firstOrFail();
        $reservasi = \App\Models\ReservasiTur::where('id_pemandu', $pemandu->id_pemandu)->findOrFail($id);

        $request->validate([
            'status' => ['required', 'in:Dikonfirmasi,Ditolak,Selesai'],
        ]);

        $reservasi->update([
            'status_reservasi' => $request->status,
        ]);

        return back()->with('success', "Status reservasi berhasil diubah menjadi {$request->status}!");
    }

    public function editProfil()
    {
        $user = Auth::user();
        if ($user->role !== 'pemandu') {
            return redirect('/');
        }

        $pemandu = PemanduLokal::where('id_user', $user->id_user)
            ->with('bahasa')
            ->firstOrFail();
        $kotaList = \App\Models\KotaDestinasi::all();
        $bahasaList = \App\Models\Bahasa::all();
        $selectedBahasa = $pemandu->bahasa->pluck('id_bahasa')->toArray();

        return view('pemandu.edit-profil', compact('pemandu', 'kotaList', 'bahasaList', 'selectedBahasa'));
    }

    public function updateProfil(Request $request)
    {
        $user = Auth::user();
        if ($user->role !== 'pemandu') {
            return redirect('/');
        }

        $pemandu = PemanduLokal::where('id_user', $user->id_user)->firstOrFail();

        $request->validate([
            'nama_pemandu' => ['required', 'string', 'max:100'],
            'id_kota' => ['required', 'exists:kota_destinasi,id_kota'],
            'no_hp' => ['nullable', 'string', 'max:15'],
            'tagline_pemandu' => ['nullable', 'string', 'max:150'],
            'tentang_saya' => ['nullable', 'string', 'max:2000'],
            'foto_profil' => ['nullable', 'url', 'max:255'],
            'video_perkenalan' => ['nullable', 'url', 'max:255'],
            'status_ketersediaan' => ['required', 'in:Tersedia,Tidak Tersedia'],
            'bahasa' => ['nullable', 'array'],
            'bahasa.*' => ['exists:bahasa,id_bahasa'],
        ]);

        $pemandu->update([
            'nama_pemandu' => $request->nama_pemandu,
            'id_kota' => $request->id_kota,
            'no_hp' => $request->no_hp,
            'tagline_pemandu' => $request->tagline_pemandu,
            'tentang_saya' => $request->tentang_saya,
            'foto_profil' => $request->foto_profil,
            'video_perkenalan' => $request->video_perkenalan,
            'status_ketersediaan' => $request->status_ketersediaan,
        ]);

        $user->update(['name' => $request->nama_pemandu]);
        $pemandu->bahasa()->sync($request->input('bahasa', []));

        return redirect('/pemandu/dashboard')->with('success', 'Profil pemandu, bahasa, dan ketersediaan berhasil diperbarui!');
    }

    public function toggleKetersediaan()
    {
        $user = Auth::user();
        if ($user->role !== 'pemandu') {
            return redirect('/');
        }

        $pemandu = PemanduLokal::where('id_user', $user->id_user)->firstOrFail();
        $statusBaru = $pemandu->status_ketersediaan === 'Tersedia' ? 'Tidak Tersedia' : 'Tersedia';
        $pemandu->update(['status_ketersediaan' => $statusBaru]);

        return back()->with('success', "Status ketersediaan diubah menjadi: {$statusBaru}");
    }

    public function editPaket($id)
    {
        $user = Auth::user();
        if ($user->role !== 'pemandu') {
            return redirect('/');
        }

        $pemandu = PemanduLokal::where('id_user', $user->id_user)->firstOrFail();
        $paket = PaketTur::where('id_pemandu', $pemandu->id_pemandu)
            ->with('itinerary')
            ->findOrFail($id);

        $kategoriList = KategoriTur::all();
        $kotaList = KotaDestinasi::all();

        return view('pemandu.edit-paket', compact('pemandu', 'paket', 'kategoriList', 'kotaList'));
    }

    public function updatePaket(Request $request, $id)
    {
        $user = Auth::user();
        if ($user->role !== 'pemandu') {
            return redirect('/');
        }

        $pemandu = PemanduLokal::where('id_user', $user->id_user)->firstOrFail();
        $paket = PaketTur::where('id_pemandu', $pemandu->id_pemandu)->findOrFail($id);

        $request->validate([
            'judul_tur' => ['required', 'string', 'max:150'],
            'id_kategori' => ['required', 'exists:kategori_tur,id_kategori'],
            'id_kota' => ['required', 'exists:kota_destinasi,id_kota'],
            'harga_per_orang' => ['required', 'numeric', 'min:10000'],
            'durasi_jam' => ['required', 'integer', 'min:1', 'max:24'],
            'kuota_maksimal' => ['required', 'integer', 'min:1', 'max:20'],
            'titik_kumpul' => ['required', 'string', 'max:150'],
            'foto_sampul' => ['nullable', 'url'],
            'deskripsi_tur' => ['required', 'string'],
            'spots' => ['nullable', 'array'],
            'spots.*.nama' => ['nullable', 'string', 'max:150'],
            'spots.*.aktivitas' => ['nullable', 'string'],
            'spots.*.estimasi' => ['nullable', 'integer', 'min:5'],
        ]);

        $paket->update([
            'id_kategori' => $request->id_kategori,
            'id_kota' => $request->id_kota,
            'judul_tur' => $request->judul_tur,
            'deskripsi_tur' => $request->deskripsi_tur,
            'durasi_jam' => $request->durasi_jam,
            'harga_per_orang' => $request->harga_per_orang,
            'kuota_maksimal' => $request->kuota_maksimal,
            'titik_kumpul' => $request->titik_kumpul,
            'bisa_kustom' => $request->boolean('bisa_kustom'),
            'foto_sampul' => $request->foto_sampul ?: $paket->foto_sampul,
        ]);

        $paket->itinerary()->delete();
        if ($request->has('spots')) {
            $urutan = 1;
            foreach ($request->spots as $spot) {
                if (!empty($spot['nama'])) {
                    RuteItinerary::create([
                        'id_paket' => $paket->id_paket,
                        'urutan_ke' => $urutan++,
                        'nama_lokasi_spot' => $spot['nama'],
                        'aktivitas_cerita' => $spot['aktivitas'] ?? '-',
                        'estimasi_menit' => $spot['estimasi'] ?? 45,
                    ]);
                }
            }
        }

        return redirect('/pemandu/dashboard')->with('success', 'Paket tur dan rute itinerary berhasil diperbarui!');
    }

    public function destroyPaket($id)
    {
        $user = Auth::user();
        if ($user->role !== 'pemandu') {
            return redirect('/');
        }

        $pemandu = PemanduLokal::where('id_user', $user->id_user)->firstOrFail();
        $paket = PaketTur::where('id_pemandu', $pemandu->id_pemandu)->findOrFail($id);
        $paket->delete();

        return redirect('/pemandu/dashboard')->with('success', 'Paket tur berhasil dihapus.');
    }
}
