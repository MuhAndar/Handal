@extends('layouts.admin')

@section('title', 'Pengaturan Footer - Admin Handal')

@section('content')
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <header class="mb-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Pengaturan Footer Website</h1>
                <p class="text-slate-500 text-sm mt-1">Kelola logo, deskripsi, tautan Jelajahi, informasi Hubungi Kami, dan media sosial pada footer publik.</p>
            </div>
            <a href="{{ route('landing') }}" target="_blank"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold shadow-sm transition-colors self-start sm:self-auto">
                <i class="bi bi-box-arrow-up-right"></i> Pratinjau Beranda
            </a>
        </header>

        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800 flex items-center gap-3 shadow-sm">
                <i class="bi bi-check-circle-fill text-lg text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-800 shadow-sm">
                <p class="font-bold mb-1"><i class="bi bi-exclamation-triangle-fill mr-1"></i> Terdapat kesalahan input:</p>
                <ul class="list-disc list-inside text-xs space-y-0.5">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.footer.update') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- 1. LOGO & DESKRIPSI --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                    <span class="w-8 h-8 rounded-lg bg-blue-50 text-blue-600 flex items-center justify-center"><i class="bi bi-image-fill"></i></span>
                    <div>
                        <h2 class="text-base font-extrabold text-slate-800">Logo &amp; Deskripsi</h2>
                        <p class="text-xs text-slate-500">Ditampilkan pada kolom pertama footer.</p>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="hidden md:grid md:grid-cols-12 gap-6">
                        <div class="md:col-span-4">
                            <label class="block text-xs font-bold text-slate-600 uppercase tracking-wider">Logo Saat Ini</label>
                        </div>
                        <div class="md:col-span-8">
                            <label for="description" class="block text-xs font-bold text-slate-600 uppercase tracking-wider">Deskripsi Singkat</label>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-stretch">
                        <div class="md:col-span-4 flex flex-col gap-3">
                            <label class="md:hidden block text-xs font-bold text-slate-600 uppercase tracking-wider">Logo Saat Ini</label>
                            <div class="p-4 rounded-2xl bg-slate-900 border border-slate-800 flex items-center justify-center min-h-[110px]">
                                <img id="footerLogoPreview" src="{{ asset($footer['logo_path']) }}" alt="Footer Logo" class="h-16 w-auto object-contain">
                            </div>
                            <input type="file" id="logoFileInput" name="logo" accept=".png,.jpg,.jpeg,.webp,.svg"
                                onchange="previewUploadedLogo(this)"
                                class="w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                            <input type="hidden" id="selectedLogoPath" name="selected_logo_path" value="{{ $footer['logo_path'] }}">
                        </div>

                        <div class="md:col-span-8 flex flex-col">
                            <label for="description" class="md:hidden block text-xs font-bold text-slate-600 uppercase tracking-wider mb-2">Deskripsi Singkat</label>
                            <textarea id="description" name="description" required
                                class="w-full flex-1 min-h-[150px] rounded-xl border border-slate-200 px-4 py-3 text-sm text-slate-700 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 resize-none">{{ old('description', $footer['description']) }}</textarea>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-start pt-1">
                        <div class="md:col-span-4 relative" id="logoVersionDropdownWrapper">
                            <button type="button" onclick="toggleLogoVersionDropdown()"
                                class="inline-flex items-center gap-1.5 text-xs font-semibold text-blue-600 hover:text-blue-700 transition-colors cursor-pointer">
                                <i class="bi bi-clock-history"></i>
                                <span>Riwayat versi logo</span>
                                <i id="logoVersionChevron" class="bi bi-chevron-down text-[10px] transition-transform duration-150"></i>
                            </button>

                            <div id="logoVersionDropdown"
                                class="hidden absolute left-0 mt-2 w-60 rounded-xl bg-white border border-slate-200 shadow-lg py-1.5 z-30">
                                @foreach ($logoVersions as $ver)
                                    @php $isCurrent = ($footer['logo_path'] === $ver['path']); @endphp
                                    <button type="button"
                                        data-path="{{ $ver['path'] }}"
                                        data-url="{{ asset($ver['path']) }}"
                                        @if ($isCurrent) disabled @endif
                                        onclick="selectLogoVersion(this)"
                                        class="logo-version-btn w-full text-left px-3.5 py-2 text-xs font-medium flex items-center justify-between gap-2 transition-colors
                                        {{ $isCurrent
                                            ? 'text-slate-400 cursor-not-allowed bg-slate-50/50'
                                            : 'text-slate-700 hover:bg-blue-50 hover:text-blue-700 cursor-pointer' }}">
                                        <span>{{ $ver['label'] }}</span>
                                        @if ($isCurrent)
                                            <span class="text-[10px] font-semibold text-slate-400">(Digunakan)</span>
                                        @endif
                                    </button>
                                @endforeach
                            </div>
                        </div>
                        <div class="md:col-span-8">
                            <p class="text-[11px] text-slate-400">Maksimal 500 karakter.</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- 2. JELAJAHI --}}
            <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
                <div class="flex items-center justify-between gap-3 pb-3 border-b border-slate-100">
                    <div class="flex items-center gap-2.5">
                        <span class="w-8 h-8 rounded-lg bg-indigo-50 text-indigo-600 flex items-center justify-center"><i class="bi bi-compass-fill"></i></span>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-800">Menu Jelajahi</h2>
                            <p class="text-xs text-slate-500">Daftar tautan navigasi cepat pada kolom kedua footer.</p>
                        </div>
                    </div>
                    <button type="button" onclick="addExploreRow()"
                        class="px-3 py-1.5 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs border border-indigo-200 transition-colors inline-flex items-center gap-1">
                        <i class="bi bi-plus-lg"></i> Tambah Tautan
                    </button>
                </div>

                <div id="exploreLinksContainer" class="space-y-3">
                    @foreach ($footer['explore_links'] as $link)
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 items-center explore-link-row">
                            <div class="sm:col-span-5">
                                <input type="text" name="explore_labels[]" value="{{ $link['label'] ?? '' }}" placeholder="Label menu (mis. Beranda)"
                                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:outline-none focus:border-blue-500">
                            </div>
                            <div class="sm:col-span-6">
                                <input type="text" name="explore_urls[]" value="{{ $link['url'] ?? '#' }}" placeholder="URL (mis. /ranking-sekolah atau https://...)"
                                    class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-mono focus:outline-none focus:border-blue-500">
                            </div>
                            <div class="sm:col-span-1 text-right">
                                <button type="button" onclick="this.closest('.explore-link-row').remove()" title="Hapus baris"
                                    class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 transition-colors">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- 3. HUBUNGI KAMI & IKUTI KAMI (MEDSOS) --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center"><i class="bi bi-geo-alt-fill"></i></span>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-800">Hubungi Kami</h2>
                            <p class="text-xs text-slate-500">Alamat instansi &amp; email kontak resmi.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Nama Instansi</label>
                        <input type="text" name="contact_institution" value="{{ old('contact_institution', $footer['contact_institution']) }}" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Alamat</label>
                        <input type="text" name="contact_address" value="{{ old('contact_address', $footer['contact_address']) }}" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1">Email Resmi</label>
                        <input type="email" name="contact_email" value="{{ old('contact_email', $footer['contact_email']) }}" required
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:outline-none focus:border-blue-500">
                    </div>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-4">
                    <div class="flex items-center gap-2.5 pb-3 border-b border-slate-100">
                        <span class="w-8 h-8 rounded-lg bg-amber-50 text-amber-600 flex items-center justify-center"><i class="bi bi-share-fill"></i></span>
                        <div>
                            <h2 class="text-base font-extrabold text-slate-800">Ikuti Kami (Media Sosial)</h2>
                            <p class="text-xs text-slate-500">Isi tautan penuh (`https://...`) atau `#` jika belum aktif.</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1"><i class="bi bi-facebook text-blue-600 mr-1"></i> Facebook</label>
                        <input type="text" name="social_facebook" value="{{ old('social_facebook', $footer['social_facebook']) }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-mono focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1"><i class="bi bi-instagram text-pink-600 mr-1"></i> Instagram</label>
                        <input type="text" name="social_instagram" value="{{ old('social_instagram', $footer['social_instagram']) }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-mono focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1"><i class="bi bi-twitter-x text-slate-800 mr-1"></i> X (Twitter)</label>
                        <input type="text" name="social_twitter" value="{{ old('social_twitter', $footer['social_twitter']) }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-mono focus:outline-none focus:border-blue-500">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-600 mb-1"><i class="bi bi-youtube text-red-600 mr-1"></i> YouTube</label>
                        <input type="text" name="social_youtube" value="{{ old('social_youtube', $footer['social_youtube']) }}"
                            class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-mono focus:outline-none focus:border-blue-500">
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                    class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-md shadow-blue-500/20 transition-all inline-flex items-center gap-2">
                    <i class="bi bi-save2-fill"></i> Simpan Pengaturan Footer
                </button>
            </div>
        </form>
    </div>

    <script>
        function addExploreRow() {
            const container = document.getElementById('exploreLinksContainer');
            const row = document.createElement('div');
            row.className = 'grid grid-cols-1 sm:grid-cols-12 gap-3 items-center explore-link-row';
            row.innerHTML = `
                <div class="sm:col-span-5">
                    <input type="text" name="explore_labels[]" placeholder="Label menu (mis. Panduan)"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm focus:outline-none focus:border-blue-500">
                </div>
                <div class="sm:col-span-6">
                    <input type="text" name="explore_urls[]" value="#" placeholder="URL (mis. /ranking-sekolah atau https://...)"
                        class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm font-mono focus:outline-none focus:border-blue-500">
                </div>
                <div class="sm:col-span-1 text-right">
                    <button type="button" onclick="this.closest('.explore-link-row').remove()" title="Hapus baris"
                        class="p-2 rounded-lg text-rose-600 hover:bg-rose-50 transition-colors">
                        <i class="bi bi-trash3"></i>
                    </button>
                </div>
            `;
            container.appendChild(row);
        }

        function toggleLogoVersionDropdown() {
            const dropdown = document.getElementById('logoVersionDropdown');
            const chevron = document.getElementById('logoVersionChevron');
            dropdown.classList.toggle('hidden');
            chevron.classList.toggle('rotate-180');
        }

        function selectLogoVersion(btn) {
            if (btn.disabled) return;
            document.getElementById('selectedLogoPath').value = btn.dataset.path;
            document.getElementById('logoFileInput').value = '';
            document.getElementById('footerLogoPreview').src = btn.dataset.url;

            document.querySelectorAll('.logo-version-btn').forEach(el => {
                el.classList.remove('bg-blue-50', 'text-blue-700', 'font-bold');
            });
            btn.classList.add('bg-blue-50', 'text-blue-700', 'font-bold');
            document.getElementById('logoVersionDropdown').classList.add('hidden');
            document.getElementById('logoVersionChevron').classList.remove('rotate-180');
        }

        function previewUploadedLogo(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('footerLogoPreview').src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
                document.querySelectorAll('.logo-version-btn').forEach(el => {
                    el.classList.remove('bg-blue-50', 'text-blue-700', 'font-bold');
                });
            }
        }

        document.addEventListener('click', function(e) {
            const wrapper = document.getElementById('logoVersionDropdownWrapper');
            if (wrapper && !wrapper.contains(e.target)) {
                document.getElementById('logoVersionDropdown').classList.add('hidden');
                document.getElementById('logoVersionChevron').classList.remove('rotate-180');
            }
        });
    </script>
@endsection
