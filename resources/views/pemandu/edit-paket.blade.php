<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Paket Tur - Wisatara Host</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen py-10 px-4 sm:px-6 lg:px-8">

    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center space-x-3">
                <a href="/pemandu/dashboard" class="w-10 h-10 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:text-slate-900 shadow-sm transition">
                    &larr;
                </a>
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900">Edit Paket Tur Privat</h1>
                    <p class="text-xs text-slate-500">Perbarui rincian paket tur, tarif, dan urutan titik singgah (itinerary).</p>
                </div>
            </div>
            <a href="/pemandu/dashboard" class="text-xs font-bold text-slate-500 hover:text-slate-800">Batal</a>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/pemandu/paket/{{ $paket->id_paket }}" method="POST" class="space-y-8">
            @csrf
            @method('PUT')

            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-5">
                <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3">1. Informasi Utama Paket Tur</h2>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Judul Pengalaman (Experience)</label>
                    <input type="text" name="judul_tur" value="{{ old('judul_tur', $paket->judul_tur) }}" required
                           class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-500 text-sm outline-none transition">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Kategori Pengalaman</label>
                        <select name="id_kategori" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm outline-none">
                            @foreach($kategoriList as $kat)
                                <option value="{{ $kat->id_kategori }}" {{ old('id_kategori', $paket->id_kategori) == $kat->id_kategori ? 'selected' : '' }}>
                                    {{ $kat->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Kota Lokasi Tur</label>
                        <select name="id_kota" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm outline-none">
                            @foreach($kotaList as $kota)
                                <option value="{{ $kota->id_kota }}" {{ old('id_kota', $paket->id_kota) == $kota->id_kota ? 'selected' : '' }}>
                                    {{ $kota->nama_kota }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Tarif per Orang (Rp)</label>
                        <input type="number" name="harga_per_orang" value="{{ old('harga_per_orang', (int) $paket->harga_per_orang) }}" required min="10000" step="5000"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-500 text-sm outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Durasi Tur (Jam)</label>
                        <input type="number" name="durasi_jam" value="{{ old('durasi_jam', $paket->durasi_jam) }}" required min="1" max="24"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-500 text-sm outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Maksimal Peserta</label>
                        <input type="number" name="kuota_maksimal" value="{{ old('kuota_maksimal', $paket->kuota_maksimal) }}" required min="1" max="20"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-500 text-sm outline-none transition">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Titik Lokasi Bertemu (Meeting Point)</label>
                        <input type="text" name="titik_kumpul" value="{{ old('titik_kumpul', $paket->titik_kumpul) }}" required
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-500 text-sm outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">URL Foto Sampul (Gambar)</label>
                        <input type="url" name="foto_sampul" value="{{ old('foto_sampul', $paket->foto_sampul) }}"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-500 text-sm outline-none transition">
                    </div>
                </div>

                <div>
                    <label class="inline-flex items-center space-x-2 cursor-pointer text-xs font-bold text-slate-700">
                        <input type="checkbox" name="bisa_kustom" value="1" {{ old('bisa_kustom', $paket->bisa_kustom) ? 'checked' : '' }} class="rounded text-emerald-600 focus:ring-emerald-500">
                        <span>Izinkan wisatawan mengajukan kustomisasi rute (100% Personalized)</span>
                    </label>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Deskripsi Lengkap Tur</label>
                    <textarea name="deskripsi_tur" rows="4" required
                              class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-500 text-sm outline-none transition">{{ old('deskripsi_tur', $paket->deskripsi_tur) }}</textarea>
                </div>
            </div>

            <!-- Section 2: Rute Perhentian (Itinerary Spots) -->
            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">2. Rute Perhentian & Aktivitas (Itinerary)</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Ubah, tambah, atau hapus urutan spot kunjungan.</p>
                    </div>
                    <button type="button" onclick="tambahSpot()" class="px-3.5 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 font-bold text-xs rounded-xl border border-emerald-200 transition">
                        + Tambah Spot
                    </button>
                </div>

                <div id="spots-container" class="space-y-4">
                    @php
                        $spots = old('spots', $paket->itinerary->map(fn($item) => [
                            'nama' => $item->nama_lokasi_spot,
                            'estimasi' => $item->estimasi_menit,
                            'aktivitas' => $item->aktivitas_cerita,
                        ])->toArray());
                        if (empty($spots)) {
                            $spots = [['nama' => '', 'estimasi' => 45, 'aktivitas' => '']];
                        }
                    @endphp

                    @foreach($spots as $index => $spot)
                        <div class="spot-item p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="inline-block px-2.5 py-0.5 bg-emerald-100 text-emerald-800 text-xs font-bold rounded-md">Spot {{ $index + 1 }}</span>
                                <button type="button" onclick="this.closest('.spot-item').remove()" class="text-xs font-bold text-rose-500 hover:text-rose-700">Hapus Spot</button>
                            </div>
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                                <div class="sm:col-span-2">
                                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Nama Lokasi / Spot</label>
                                    <input type="text" name="spots[{{ $index }}][nama]" value="{{ $spot['nama'] ?? '' }}" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-slate-200">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Estimasi Waktu (Menit)</label>
                                    <input type="number" name="spots[{{ $index }}][estimasi]" value="{{ $spot['estimasi'] ?? 45 }}" min="5" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-slate-200">
                                </div>
                            </div>
                            <div>
                                <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Aktivitas & Cerita</label>
                                <input type="text" name="spots[{{ $index }}][aktivitas]" value="{{ $spot['aktivitas'] ?? '' }}" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-slate-200">
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end space-x-4">
                <a href="/pemandu/dashboard" class="px-6 py-3 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-8 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm transition shadow-lg shadow-emerald-600/20">
                    Simpan Perubahan Paket Tur
                </button>
            </div>
        </form>
    </div>

    <script>
        let spotIndex = {{ count($spots) }};
        function tambahSpot() {
            const container = document.getElementById('spots-container');
            const html = `
                <div class="spot-item p-4 rounded-2xl bg-slate-50 border border-slate-200 space-y-3">
                    <div class="flex items-center justify-between">
                        <span class="inline-block px-2.5 py-0.5 bg-emerald-100 text-emerald-800 text-xs font-bold rounded-md">Spot Baru</span>
                        <button type="button" onclick="this.closest('.spot-item').remove()" class="text-xs font-bold text-rose-500 hover:text-rose-700">Hapus Spot</button>
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                        <div class="sm:col-span-2">
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Nama Lokasi / Spot</label>
                            <input type="text" name="spots[${spotIndex}][nama]" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-slate-200">
                        </div>
                        <div>
                            <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Estimasi Waktu (Menit)</label>
                            <input type="number" name="spots[${spotIndex}][estimasi]" value="45" min="5" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-slate-200">
                        </div>
                    </div>
                    <div>
                        <label class="block text-[11px] font-bold text-slate-600 uppercase mb-1">Aktivitas & Cerita</label>
                        <input type="text" name="spots[${spotIndex}][aktivitas]" class="w-full px-3 py-2 text-xs rounded-lg bg-white border border-slate-200">
                    </div>
                </div>
            `;
            container.insertAdjacentHTML('beforeend', html);
            spotIndex++;
        }
    </script>
</body>
</html>
