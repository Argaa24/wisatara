<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Profil & Bahasa - Wisatara Host</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-800 antialiased min-h-screen py-10 px-4 sm:px-6 lg:px-8">

    <div class="max-w-3xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div class="flex items-center space-x-3">
                <a href="/pemandu/dashboard" class="w-10 h-10 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-slate-600 hover:text-slate-900 shadow-sm transition">
                    &larr;
                </a>
                <div>
                    <h1 class="text-2xl font-extrabold text-slate-900">Kelola Profil & Bahasa Pemandu</h1>
                    <p class="text-xs text-slate-500">Perbarui personal branding, video perkenalan, bahasa yang dikuasai, dan status ketersediaan Anda.</p>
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

        <form action="/pemandu/profil" method="POST" class="space-y-6">
            @csrf

            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-5">
                <h2 class="text-lg font-bold text-slate-900 border-b border-slate-100 pb-3">Identitas & Personal Branding</h2>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Nama Lengkap Pemandu</label>
                        <input type="text" name="nama_pemandu" value="{{ old('nama_pemandu', $pemandu->nama_pemandu) }}" required
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-500 text-sm outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Kota Domisili</label>
                        <select name="id_kota" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm outline-none">
                            @foreach($kotaList as $kota)
                                <option value="{{ $kota->id_kota }}" {{ old('id_kota', $pemandu->id_kota) == $kota->id_kota ? 'selected' : '' }}>
                                    {{ $kota->nama_kota }} ({{ $kota->provinsi }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">No. WhatsApp / HP</label>
                        <input type="text" name="no_hp" value="{{ old('no_hp', $pemandu->no_hp) }}"
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-500 text-sm outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Status Ketersediaan</label>
                        <select name="status_ketersediaan" required class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 text-sm outline-none">
                            <option value="Tersedia" {{ old('status_ketersediaan', $pemandu->status_ketersediaan) == 'Tersedia' ? 'selected' : '' }}>Tersedia (Menerima Pesanan)</option>
                            <option value="Tidak Tersedia" {{ old('status_ketersediaan', $pemandu->status_ketersediaan) == 'Tidak Tersedia' ? 'selected' : '' }}>Tidak Tersedia (Sedang Libur / Penuh)</option>
                        </select>
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Tagline Personal</label>
                    <input type="text" name="tagline_pemandu" value="{{ old('tagline_pemandu', $pemandu->tagline_pemandu) }}"
                           placeholder="Contoh: The Yogyakarta Historian & Culinary Storyteller"
                           class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-500 text-sm outline-none transition">
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">Tentang Saya (Bio)</label>
                    <textarea name="tentang_saya" rows="4"
                              placeholder="Ceritakan keahlian, pengalaman memandu, dan keunikan tur Anda..."
                              class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-500 text-sm outline-none transition">{{ old('tentang_saya', $pemandu->tentang_saya) }}</textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">URL Foto Profil</label>
                        <input type="url" name="foto_profil" value="{{ old('foto_profil', $pemandu->foto_profil) }}"
                               placeholder="https://..."
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-500 text-sm outline-none transition">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider mb-1.5">URL Video Perkenalan</label>
                        <input type="url" name="video_perkenalan" value="{{ old('video_perkenalan', $pemandu->video_perkenalan) }}"
                               placeholder="https://www.youtube.com/watch?v=..."
                               class="w-full px-4 py-3 rounded-xl bg-slate-50 border border-slate-200 focus:bg-white focus:border-emerald-500 text-sm outline-none transition">
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-3xl p-6 sm:p-8 border border-slate-200 shadow-sm space-y-4">
                <div>
                    <h2 class="text-lg font-bold text-slate-900">Bahasa yang Dikuasai</h2>
                    <p class="text-xs text-slate-500">Pilih bahasa yang Anda kuasai agar wisatawan mudah menemukan Anda di filter pencarian.</p>
                </div>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                    @foreach($bahasaList as $bahasa)
                        <label class="flex items-center space-x-2.5 p-3 rounded-2xl border border-slate-200 cursor-pointer hover:border-emerald-500 has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50/50 transition">
                            <input type="checkbox" name="bahasa[]" value="{{ $bahasa->id_bahasa }}"
                                   {{ in_array($bahasa->id_bahasa, old('bahasa', $selectedBahasa)) ? 'checked' : '' }}
                                   class="rounded text-emerald-600 focus:ring-emerald-500">
                            <span class="text-xs font-bold text-slate-700">{{ $bahasa->nama_bahasa }}</span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="flex items-center justify-end space-x-3">
                <a href="/pemandu/dashboard" class="px-6 py-3 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:bg-slate-100 transition">
                    Batal
                </a>
                <button type="submit" class="px-8 py-3.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-sm transition shadow-lg shadow-emerald-600/20">
                    Simpan Perubahan Profil
                </button>
            </div>
        </form>
    </div>

</body>
</html>
