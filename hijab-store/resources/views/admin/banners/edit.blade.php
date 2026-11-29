@extends('layouts.admin')

@section('title', 'Ubah Hero Banner')

@section('content')
<div class="py-8 px-4 sm:px-8 max-w-5xl mx-auto space-y-6">

    <!-- Header & Tombol Kembali -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <a href="{{ route('admin.banners.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-gray-500 hover:text-[#3A4A3B] transition mb-2">
                <span>←</span>
                <span>Kembali ke Daftar Banner</span>
            </a>
            <h1 class="font-serif text-3xl text-[#24201D] font-bold tracking-tight">Ubah Hero Banner</h1>
            <p class="text-xs text-gray-500 mt-1">Perbarui gambar promosi, headline, tautan tombol, urutan tampil, atau status aktif banner.</p>
        </div>
    </div>

    <!-- Error Validation Alert -->
    @if ($errors->any())
        <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-xs space-y-1">
            <p class="font-bold">Terjadi kesalahan pada pengisian formulir:</p>
            <ul class="list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Ubah Banner -->
    <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

            <!-- Kolom Kiri (2/3): Konten Teks & Tautan -->
            <div class="lg:col-span-2 bg-white p-6 rounded-2xl border border-[#D6C7B2]/50 shadow-[0_2px_12px_-3px_rgba(36,32,29,0.03)] space-y-5">
                <h2 class="font-serif text-lg font-bold text-[#24201D] border-b border-[#F3EFE6] pb-3">
                    Informasi Konten Banner
                </h2>

                <!-- Badge / Label Kecil -->
                <div>
                    <label for="badge" class="block text-xs font-semibold text-[#24201D] mb-1.5">
                        Label / Badge Atas <span class="text-gray-400 font-normal">(Opsional)</span>
                    </label>
                    <input type="text" name="badge" id="badge"
                           value="{{ old('badge', $banner->badge) }}"
                           placeholder="Contoh: • Serene Modesty Collection 2026"
                           class="w-full text-xs border border-[#D6C7B2] rounded-xl px-4 py-2.5 bg-[#FAF7F2]/40 focus:bg-white focus:outline-none focus:border-[#3A4A3B] transition">
                    @error('badge')
                        <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Headline / Judul Utama -->
                <div>
                    <label for="title" class="block text-xs font-semibold text-[#24201D] mb-1.5">
                        Judul Utama (Headline) <span class="text-red-500">*</span>
                    </label>
                    <input type="text" name="title" id="title" required
                           value="{{ old('title', $banner->title) }}"
                           placeholder="Contoh: Koleksi Esensial Harian yang Menenangkan"
                           class="w-full text-xs border border-[#D6C7B2] rounded-xl px-4 py-2.5 bg-[#FAF7F2]/40 focus:bg-white focus:outline-none focus:border-[#3A4A3B] transition">
                    @error('title')
                        <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Subjudul / Deskripsi Singkat -->
                <div>
                    <label for="subtitle" class="block text-xs font-semibold text-[#24201D] mb-1.5">
                        Subjudul / Deskripsi Singkat <span class="text-gray-400 font-normal">(Opsional)</span>
                    </label>
                    <textarea name="subtitle" id="subtitle" rows="3"
                              placeholder="Tuliskan keterangan singkat koleksi atau promo yang sedang berlangsung..."
                              class="w-full text-xs border border-[#D6C7B2] rounded-xl px-4 py-2.5 bg-[#FAF7F2]/40 focus:bg-white focus:outline-none focus:border-[#3A4A3B] transition">{{ old('subtitle', $banner->subtitle) }}</textarea>
                    @error('subtitle')
                        <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Teks Tombol & Tautan Tujuan -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                    <div>
                        <label for="button_text" class="block text-xs font-semibold text-[#24201D] mb-1.5">
                            Teks Tombol CTA
                        </label>
                        <input type="text" name="button_text" id="button_text"
                               value="{{ old('button_text', $banner->button_text ?? 'Jelajahi Koleksi') }}"
                               placeholder="Contoh: JELAJAHI KOLEKSI"
                               class="w-full text-xs border border-[#D6C7B2] rounded-xl px-4 py-2.5 bg-[#FAF7F2]/40 focus:bg-white focus:outline-none focus:border-[#3A4A3B] transition">
                        @error('button_text')
                            <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="button_link" class="block text-xs font-semibold text-[#24201D] mb-1.5">
                            Tautan Tujuan (URL / Path)
                        </label>
                        <input type="text" name="button_link" id="button_link"
                               value="{{ old('button_link', $banner->button_link ?? '/katalog') }}"
                               placeholder="Contoh: /katalog atau /katalog?category=pashmina"
                               class="w-full font-mono text-xs border border-[#D6C7B2] rounded-xl px-4 py-2.5 bg-[#FAF7F2]/40 focus:bg-white focus:outline-none focus:border-[#3A4A3B] transition">
                        @error('button_link')
                            <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan (1/3): Gambar Banner, Urutan & Status -->
            <div class="space-y-6">

                <!-- Kartu Gambar Banner -->
                <div class="bg-white p-6 rounded-2xl border border-[#D6C7B2]/50 shadow-[0_2px_12px_-3px_rgba(36,32,29,0.03)] space-y-4">
                    <h2 class="font-serif text-lg font-bold text-[#24201D] border-b border-[#F3EFE6] pb-3">
                        Gambar Banner
                    </h2>

                    <!-- Preview Gambar Saat Ini / Baru -->
                    <div class="relative aspect-[16/9] w-full rounded-xl overflow-hidden bg-[#F3EFE6] border border-[#D6C7B2]/60">
                        @if($banner->image)
                            <img id="banner-preview"
                                 src="{{ asset('storage/' . $banner->image) }}"
                                 alt="{{ $banner->title }}"
                                 class="w-full h-full object-cover">
                        @else
                            <img id="banner-preview"
                                 src=""
                                 alt="Preview Banner"
                                 class="hidden w-full h-full object-cover">
                            <div id="banner-placeholder" class="w-full h-full flex flex-col items-center justify-center text-gray-400 text-xs">
                                <span>Belum ada gambar</span>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label for="image" class="block text-xs font-semibold text-[#24201D] mb-1.5">
                            Ganti Gambar <span class="text-gray-400 font-normal">(Opsional)</span>
                        </label>
                        <input type="file" name="image" id="image" accept="image/jpeg,image/png,image/webp"
                               onchange="previewBannerImage(event)"
                               class="block w-full text-xs text-gray-500 file:mr-3 file:py-2 file:px-3.5 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-[#F3EFE6] file:text-[#24201D] hover:file:bg-[#D6C7B2]/50 transition cursor-pointer">
                        <p class="text-[10px] text-gray-400 mt-1.5 leading-relaxed">
                            Biarkan kosong jika tidak ingin mengganti gambar saat ini. Format JPG, PNG, atau WEBP (maks. 2 MB, rasio ideal 16:9 / 1400×520 px).
                        </p>
                        @error('image')
                            <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Kartu Pengaturan Tampil -->
                <div class="bg-white p-6 rounded-2xl border border-[#D6C7B2]/50 shadow-[0_2px_12px_-3px_rgba(36,32,29,0.03)] space-y-4">
                    <h2 class="font-serif text-lg font-bold text-[#24201D] border-b border-[#F3EFE6] pb-3">
                        Pengaturan Tampil
                    </h2>

                    <!-- Urutan Tampil -->
                    <div>
                        <label for="sort_order" class="block text-xs font-semibold text-[#24201D] mb-1.5">
                            Urutan Slide <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="sort_order" id="sort_order" min="1" required
                               value="{{ old('sort_order', $banner->sort_order) }}"
                               class="w-full font-mono text-xs border border-[#D6C7B2] rounded-xl px-4 py-2.5 bg-[#FAF7F2]/40 focus:bg-white focus:outline-none focus:border-[#3A4A3B] transition">
                        <p class="text-[10px] text-gray-400 mt-1">Angka lebih kecil tampil lebih awal pada carousel beranda.</p>
                        @error('sort_order')
                            <p class="text-[11px] text-red-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Status Aktif -->
                    <div class="pt-1">
                        <label class="inline-flex items-center gap-2.5 cursor-pointer select-none">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1"
                                   {{ old('is_active', $banner->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 rounded border-[#D6C7B2] text-[#3A4A3B] focus:ring-[#3A4A3B]">
                            <span class="text-xs font-semibold text-[#24201D]">Tampilkan Banner di Beranda</span>
                        </label>
                        <p class="text-[10px] text-gray-400 mt-1 pl-6">Jika tidak dicentang, banner disimpan sebagai draft (nonaktif).</p>
                    </div>
                </div>

            </div>
        </div>

        <!-- Tombol Simpan / Batal -->
        <div class="bg-white px-6 py-4 rounded-2xl border border-[#D6C7B2]/50 shadow-[0_2px_12px_-3px_rgba(36,32,29,0.03)] flex items-center justify-end gap-3">
            <a href="{{ route('admin.banners.index') }}"
               class="px-5 py-2.5 rounded-xl border border-[#D6C7B2] text-xs font-semibold text-[#24201D] hover:bg-[#FAF7F2] transition">
                Batal
            </a>
            <button type="submit"
                    class="bg-[#3A4A3B] hover:bg-[#2C392D] text-white text-xs font-semibold px-6 py-2.5 rounded-xl transition shadow-2xs">
                Simpan Perubahan
            </button>
        </div>
    </form>

</div>

<script>
function previewBannerImage(event) {
    const file = event.target.files[0];
    if (!file) return;

    const preview = document.getElementById('banner-preview');
    const placeholder = document.getElementById('banner-placeholder');

    const reader = new FileReader();
    reader.onload = function(e) {
        preview.src = e.target.result;
        preview.classList.remove('hidden');
        if (placeholder) {
            placeholder.classList.add('hidden');
        }
    };
    reader.readAsDataURL(file);
}
</script>
@endsection