@extends('layouts.app')

@section('content')
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10" x-data="{ showPreviousAnswers: false, showRevisionModal: false }">

        {{-- FLASH MESSAGES --}}
        @if (session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-start gap-3">
                <i class="bi bi-check-circle-fill text-emerald-600 text-lg mt-0.5"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('warning'))
            <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-sm font-semibold flex items-start gap-3">
                <i class="bi bi-exclamation-triangle-fill text-amber-600 text-lg mt-0.5"></i>
                <span>{{ session('warning') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold flex items-start gap-3">
                <i class="bi bi-x-circle-fill text-rose-600 text-lg mt-0.5"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 1. HEADER --}}
        <div class="text-center mb-12 relative">
            
            <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-32 h-32 bg-yellow-300/40 blur-3xl rounded-full -z-10"></div>

            <div class="group relative inline-flex items-center justify-center w-28 h-28 bg-gradient-to-b from-white to-yellow-50 rounded-full mb-6 shadow-[0_15px_40px_-10px_rgba(250,204,21,0.5)] border-4 border-white ring-1 ring-yellow-200 transform transition-all duration-500 hover:scale-110 hover:-translate-y-2 overflow-hidden">
                <div class="absolute top-0 -left-[100%] w-full h-full bg-gradient-to-r from-transparent via-white/80 to-transparent skew-x-[25deg] transition-all duration-1000 group-hover:left-[200%] z-20"></div>
                <i class="bi bi-trophy-fill text-6xl text-transparent bg-clip-text bg-gradient-to-br from-yellow-300 via-yellow-400 to-yellow-500 drop-shadow-sm filter z-10 relative"></i>
                <div class="absolute top-6 right-7 text-yellow-400 animate-pulse z-10">
                    <i class="bi bi-star-fill text-[8px]"></i>
                </div>
            </div>

            <h1 class="text-4xl font-black text-slate-800 tracking-tight mb-2">Skor Periode {{ $survey->year ?? date('Y') }}</h1>

            <p class="text-slate-500 font-medium text-lg">
                Periode Evaluasi Tahun
                <span
                    class="inline-block font-bold text-yellow-700 bg-yellow-50 px-3 py-0.5 rounded-lg border border-yellow-200 shadow-sm ml-1">
                    {{ $survey->year ?? date('Y') }}
                </span>
            </p>
        </div>

        {{-- LOGIKA WARNA & ANIMASI TIER (MENGIKUTI REFERENSI YANG BENAR) --}}
        @php
            $rankLabel = strtolower($survey->rank_label ?? '');
            $score = (float) ($survey->total_score ?? 0);
            $status = strtolower($survey->status ?? 'draft');
            
            // Verifikasi status: verified atau approved
            $isVerified = in_array($status, ['verified', 'approved']);

            // Elemen Animasi Shine (Kilatan Cahaya) - Dipakai berulang
            $shineEffect = '<div class="absolute top-0 -left-[100%] w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent skew-x-[25deg] transition-all duration-1000 group-hover/card:left-[200%] z-0"></div>';

            // Default Style (Draft/Submitted/Fallback)
            $theme = [
                'card_bg'      => 'from-emerald-600 to-teal-700',
                'text_main'    => 'text-white',
                'text_sub'     => 'text-emerald-100',
                'icon_bg'      => 'bg-emerald-800/30',
                'border'       => 'border-emerald-500/30',
                'anim_class'   => '',
                'decor_element'=> ''
            ];

            // Terapkan warna jika sudah verified/approved
            if ($isVerified) {
                // 1. DIAMOND (Sekolah Unggul) -> UNGU + SHINE + STARS
                if (str_contains($rankLabel, 'unggul') || str_contains($rankLabel, 'diamond')) {
                    $theme = [
                        'card_bg'      => 'from-indigo-600 via-purple-600 to-fuchsia-700',
                        'text_main'    => 'text-white',
                        'text_sub'     => 'text-indigo-100',
                        'icon_bg'      => 'bg-indigo-900/30',
                        'border'       => 'border-indigo-400/50',
                        'anim_class'   => 'hover:shadow-[0_20px_50px_-12px_rgba(168,85,247,0.6)] hover:border-fuchsia-300/60',
                        'decor_element'=> $shineEffect . '<div class="absolute top-2 right-4 text-white/70 animate-[ping_2s_infinite] z-0"><i class="bi bi-star-fill text-[8px]"></i></div>'
                    ];
                } 
                // 2. PLATINUM (Sekolah Maju) -> CYAN + SHINE
                elseif (str_contains($rankLabel, 'maju') || str_contains($rankLabel, 'platinum')) {
                    $theme = [
                        'card_bg'      => 'from-slate-500 via-cyan-600 to-blue-700',
                        'text_main'    => 'text-white',
                        'text_sub'     => 'text-cyan-100',
                        'icon_bg'      => 'bg-cyan-800/30',
                        'border'       => 'border-cyan-400/50',
                        'anim_class'   => 'hover:shadow-[0_20px_50px_-12px_rgba(34,211,238,0.6)] hover:border-cyan-200/60',
                        'decor_element'=> $shineEffect
                    ];
                } 
                // 3. GOLD (Sekolah Berkembang) -> EMAS + SHINE
                elseif (str_contains($rankLabel, 'berkembang') || str_contains($rankLabel, 'gold')) {
                    $theme = [
                        'card_bg'      => 'from-yellow-600 via-amber-500 to-orange-600',
                        'text_main'    => 'text-white',
                        'text_sub'     => 'text-yellow-100',
                        'icon_bg'      => 'bg-yellow-900/30',
                        'border'       => 'border-yellow-400/50',
                        'anim_class'   => 'hover:shadow-[0_20px_50px_-12px_rgba(245,158,11,0.6)] hover:border-yellow-200/60',
                        'decor_element'=> $shineEffect
                    ];
                } 
                // 4. SILVER (Sekolah Pemula) -> PERAK + SHINE
                elseif (str_contains($rankLabel, 'pemula') || str_contains($rankLabel, 'silver')) {
                    $theme = [
                        'card_bg'      => 'from-gray-500 via-slate-500 to-zinc-600',
                        'text_main'    => 'text-white',
                        'text_sub'     => 'text-gray-200',
                        'icon_bg'      => 'bg-gray-800/30',
                        'border'       => 'border-gray-400/50',
                        'anim_class'   => 'hover:shadow-[0_20px_50px_-12px_rgba(209,213,219,0.5)] hover:border-white/40',
                        'decor_element'=> $shineEffect
                    ];
                }
                // 5. BINAAN / GAGAL -> COKLAT PERUNGGU / GELAP
                elseif (str_contains($rankLabel, 'gagal') || str_contains($rankLabel, 'binaan')) {
                    $theme = [
                        'card_bg'      => 'from-amber-950 via-stone-900 to-slate-900',
                        'text_main'    => 'text-amber-100',
                        'text_sub'     => 'text-amber-300/80',
                        'icon_bg'      => 'bg-amber-900/50',
                        'border'       => 'border-amber-700/60',
                        'anim_class'   => '',
                        'decor_element'=> ''
                    ];
                }
            }
        @endphp

        {{-- 2. SCORE & TIER CARD --}}
        <div class="bg-gradient-to-br {{ $theme['card_bg'] }} rounded-3xl p-8 md:p-10 shadow-2xl relative overflow-hidden group transition-all duration-500">
            
            <div class="absolute top-0 right-0 -mt-16 -mr-16 w-80 h-80 bg-white opacity-10 rounded-full blur-3xl group-hover:scale-110 transition-transform duration-1000"></div>
            
            <div class="relative z-10 flex flex-col md:flex-row items-center justify-between gap-8 text-center md:text-left">
                
                {{-- Bagian Kiri: Skor --}}
                <div>
                    <h2 class="{{ $theme['text_sub'] }} text-xs font-bold uppercase tracking-widest mb-1">Skor Penilaian Mandiri</h2>

                    <div class="flex items-baseline justify-center md:justify-start {{ $theme['text_main'] }}">
                        <span class="text-7xl font-black tracking-tighter drop-shadow-md">
                            {{ number_format($score, 1) }}
                        </span>
                        <span class="text-2xl font-bold opacity-70 ml-2">/100</span>
                    </div>

                    <div class="mt-4 flex flex-wrap items-center justify-center md:justify-start gap-2">
                        <div class="inline-flex items-center gap-2 bg-black/20 backdrop-blur-md px-4 py-1.5 rounded-full border border-white/10">
                            <span class="w-2.5 h-2.5 rounded-full {{ $isVerified ? 'bg-green-400 shadow-[0_0_10px_#4ade80]' : 'bg-slate-400' }}"></span>
                            <span class="text-xs font-bold uppercase tracking-wide text-white">
                                {{ $survey->status ?? 'Draft' }}
                            </span>
                        </div>
                        @if ($isVerified && $survey->effective_expires_at)
                            <div class="inline-flex items-center gap-1.5 bg-black/20 backdrop-blur-md px-3.5 py-1.5 rounded-full border border-white/10 text-xs font-semibold text-white/90">
                                <i class="bi bi-calendar-check"></i>
                                <span>Berlaku 2 Tahun s.d. {{ $survey->effective_expires_at->format('d M Y') }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Bagian Kanan: Tampilan Tier --}}
                @if ($isVerified)
                    <div class="flex flex-col items-center md:items-end">
                        <p class="{{ $theme['text_sub'] }} text-[10px] font-bold uppercase tracking-widest mb-4 opacity-90">
                            Predikat Pencapaian
                        </p>
                        
                        <div class="group/card relative flex items-center gap-5 bg-white/10 backdrop-blur-md px-8 py-5 rounded-2xl border {{ $theme['border'] }} shadow-lg min-w-[280px] cursor-default transition-all duration-500 ease-out hover:-translate-y-2 hover:scale-[1.03] {{ $theme['anim_class'] }} overflow-hidden">
                            
                            {{-- Inject Elemen Animasi dari Logika PHP --}}
                            {!! $theme['decor_element'] !!}

                            <div class="w-16 h-16 rounded-xl {{ $theme['icon_bg'] }} flex items-center justify-center border border-white/20 shadow-inner group-hover/card:rotate-[10deg] transition-transform duration-500 relative z-10">
                                @if(str_contains($rankLabel, 'gagal') || str_contains($rankLabel, 'binaan'))
                                    <i class="bi bi-shield-exclamation text-4xl {{ $theme['text_main'] }} drop-shadow-md"></i>
                                @else
                                    <i class="bi {{ $survey->rank_icon ?? 'bi-shield-check' }} text-4xl {{ $theme['text_main'] }} drop-shadow-md"></i>
                                @endif
                            </div>

                            <div class="text-left relative z-10">
                                <h3
                                    class="text-4xl font-black uppercase tracking-tight {{ $theme['text_main'] }} drop-shadow-sm leading-none group-hover/card:scale-105 transition-transform duration-300 origin-left">
                                    {{ $survey->rank_label ?? 'N/A' }}
                                </h3>
                                <div
                                    class="h-1 w-10 bg-white/40 rounded-full mt-2 group-hover/card:w-20 transition-all duration-500">
                                </div>
                                <p
                                    class="{{ $theme['text_main'] }} text-[10px] font-bold mt-1.5 uppercase tracking-wider opacity-90">
                                    Level Keamanan
                                </p>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="opacity-80 p-6 border border-white/10 rounded-2xl bg-white/5 backdrop-blur-sm">
                        <i class="bi bi-lock-fill text-3xl text-white/50 mb-2 block text-center md:text-left"></i>
                        <span class="text-xs font-bold uppercase tracking-widest text-white/70">Predikat Terkunci (Menunggu Verifikasi)</span>
                    </div>
                @endif

            </div>
        </div>

        {{-- 3. PANEL AKSI: LIHAT JAWABAN SEBELUMNYA & AJUKAN REVISI --}}
        <div class="bg-white rounded-3xl shadow-sm border border-slate-200 p-6 mt-8 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-wrap items-center gap-3">
                <button type="button" @click="showPreviousAnswers = !showPreviousAnswers"
                    class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-sm transition-all shadow-sm
                    bg-blue-600 hover:bg-blue-700 text-white">
                    <i class="bi" :class="showPreviousAnswers ? 'bi-eye-slash-fill' : 'bi-eye-fill'"></i>
                    <span x-text="showPreviousAnswers ? 'Sembunyikan Jawaban Sebelumnya' : 'Lihat Jawaban Sebelumnya (Mode Baca)'"></span>
                </button>

                @if (in_array($status, ['submitted', 'verified', 'approved']))
                    @if ($survey->has_digital_badge)
                        <a href="{{ route('school.survey.badge', $survey->id) }}"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-sm bg-emerald-600 hover:bg-emerald-700 text-white shadow-sm transition-all">
                            <i class="bi bi-award-fill"></i> Unduh Lencana Resmi
                        </a>
                    @endif
                    @if (($survey->revision_status ?? 'none') === 'pending')
                        <span class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-amber-50 border border-amber-200 text-amber-800 text-xs font-bold">
                            <i class="bi bi-hourglass-split animate-spin"></i>
                            Permintaan Revisi Menunggu Persetujuan Validator
                        </span>
                    @else
                        <button type="button" @click="showRevisionModal = true"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-bold text-sm bg-amber-50 hover:bg-amber-100 text-amber-800 border border-amber-200 transition-all">
                            <i class="bi bi-pencil-square"></i> Ajukan Revisi
                        </button>
                    @endif
                @endif
            </div>

            <a href="{{ route('school.dashboard') }}"
                class="text-sm font-bold text-slate-500 hover:text-blue-600 transition-colors flex items-center gap-1">
                <i class="bi bi-arrow-left"></i> Kembali ke Dashboard
            </a>
        </div>

        @if (($survey->revision_status ?? 'none') === 'pending')
            <div class="mt-4 p-4 rounded-2xl bg-amber-50/80 border border-amber-200 text-amber-900 text-xs flex items-start gap-3">
                <i class="bi bi-info-circle-fill text-amber-600 text-base mt-0.5 flex-shrink-0"></i>
                <div>
                    <p class="font-bold">Permohonan Revisi Sedang Ditinjau Tim Validator</p>
                    <p class="mt-0.5 text-amber-800">Alasan: "{{ $survey->revision_reason }}"</p>
                    <p class="mt-1 text-amber-700">Proses pengajuan revisi ini memerlukan waktu dan akan divalidasi oleh tim validator sebelum formulir dibuka kembali.</p>
                </div>
            </div>
        @elseif (($survey->revision_status ?? 'none') === 'rejected')
            <div class="mt-4 p-4 rounded-2xl bg-rose-50/80 border border-rose-200 text-rose-900 text-xs flex items-start gap-3">
                <i class="bi bi-x-circle-fill text-rose-600 text-base mt-0.5 flex-shrink-0"></i>
                <div>
                    <p class="font-bold">Permohonan Revisi Sebelumnya Ditolak oleh Validator</p>
                    <p class="mt-0.5 text-rose-800">Anda dapat mengajukan ulang permohonan revisi dengan alasan yang lebih jelas jika diperlukan.</p>
                </div>
            </div>
        @endif

        {{-- 4. DETAIL JAWABAN (MODE BACA / VIEW MODE) --}}
        <div x-show="showPreviousAnswers" x-transition
            class="bg-white rounded-3xl shadow-sm border border-slate-200 overflow-hidden mt-6">
            <div class="px-8 py-6 border-b border-slate-100 flex flex-col sm:flex-row justify-between items-center gap-4 bg-slate-50/50">
                <h3 class="font-bold text-slate-800 flex items-center gap-2">
                    <i class="bi bi-list-check text-blue-600 text-lg"></i> Rincian Jawaban Sebelumnya
                    <span class="px-2.5 py-0.5 rounded-full bg-slate-200/70 text-slate-600 text-[11px] font-bold uppercase tracking-wider">Mode Baca</span>
                </h3>
                <span class="text-xs font-semibold text-slate-500">Total: {{ $survey->answers->count() }} Jawaban</span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($survey->answers as $answer)
                    <div class="p-8 hover:bg-slate-50/50 transition-colors">
                        <div class="flex gap-4 mb-4">
                            <span
                                class="flex-shrink-0 w-8 h-8 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center font-bold text-xs">
                                {{ $loop->iteration }}
                            </span>
                            <div>
                                @if ($answer->question && $answer->question->category)
                                    <span class="inline-block text-[10px] font-bold uppercase tracking-wider text-indigo-600 bg-indigo-50 px-2 py-0.5 rounded mb-1">
                                        {{ $answer->question->category->name }}
                                    </span>
                                @endif
                                <p class="font-bold text-slate-800 text-base leading-relaxed">
                                    {{ $answer->question->question_text ?? 'Pertanyaan tidak ditemukan' }}
                                </p>
                            </div>
                        </div>
                        <div class="ml-12">
                            @php
                                $selectedOption = $answer->question?->options
                                    ->where('id', $answer->answer_value)
                                    ->first();
                            @endphp
                            <div class="flex flex-col sm:flex-row sm:items-center gap-3">
                                <div
                                    class="inline-flex items-center gap-3 px-4 py-3 bg-blue-50/50 rounded-xl border border-blue-100 text-blue-800 w-full sm:w-auto">
                                    <div
                                        class="w-5 h-5 rounded-full bg-blue-500 flex items-center justify-center flex-shrink-0">
                                        <i class="bi bi-check text-white text-sm"></i>
                                    </div>
                                    <span class="font-bold text-sm">
                                        {{ $selectedOption ? $selectedOption->option_text . ' (' . $selectedOption->score_value . ' Poin)' : 'Jawaban tidak ditemukan' }}
                                    </span>
                                </div>
                                @if ($answer->validator_note)
                                    <div
                                        class="flex items-start gap-2 text-orange-600 bg-orange-50 px-4 py-2.5 rounded-xl border border-orange-100 text-xs font-medium max-w-md">
                                        <i class="bi bi-exclamation-circle-fill mt-0.5"></i>
                                        <span>
                                            <strong class="block mb-0.5 uppercase tracking-wide text-[10px]">Catatan
                                                Validator:</strong>
                                            {{ $answer->validator_note }}
                                        </span>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="py-20 text-center">
                        <p class="text-slate-400">Belum ada rincian jawaban.</p>
                    </div>
                @endforelse
            </div>
        </div>

        {{-- MODAL PERMOHONAN REVISI --}}
        @if (in_array($status, ['submitted', 'verified', 'approved']) && ($survey->revision_status ?? 'none') !== 'pending')
            <div x-show="showRevisionModal" x-transition.opacity
                class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4"
                style="display: none;">
                <div @click.away="showRevisionModal = false"
                    class="bg-white rounded-3xl max-w-lg w-full p-6 sm:p-8 shadow-2xl border border-slate-100 space-y-5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3">
                            <div class="w-11 h-11 rounded-2xl bg-amber-100 text-amber-700 flex items-center justify-center text-xl flex-shrink-0">
                                <i class="bi bi-pencil-square"></i>
                            </div>
                            <div>
                                <h3 class="text-lg font-black text-slate-800">Ajukan Permohonan Revisi</h3>
                                <p class="text-xs text-slate-500">Periode Evaluasi Tahun {{ $survey->year ?? date('Y') }}</p>
                            </div>
                        </div>
                        <button type="button" @click="showRevisionModal = false"
                            class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center">
                            <i class="bi bi-x-lg text-xs"></i>
                        </button>
                    </div>

                    <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs leading-relaxed flex items-start gap-2.5">
                        <i class="bi bi-clock-history text-amber-600 text-base mt-0.5 flex-shrink-0"></i>
                        <div>
                            <strong class="block mb-0.5">Informasi Penting:</strong>
                            Proses permohonan revisi ini <strong>memerlukan waktu dan akan divalidasi terlebih dahulu oleh tim validator</strong>. Jika disetujui, Anda dapat mengubah dan mengumpulkan ulang jawaban asesmen Anda.
                        </div>
                    </div>

                    <form action="{{ route('school.survey.request_revision', $survey->id) }}" method="POST" class="space-y-4">
                        @csrf
                        <div>
                            <label class="block text-xs font-bold uppercase tracking-wider text-slate-600 mb-2">
                                Alasan Pengajuan Revisi <span class="text-rose-500">*</span>
                            </label>
                            <textarea name="revision_reason" rows="4" required
                                placeholder="Jelaskan bagian atau indikator mana yang perlu direvisi dan alasannya..."
                                class="w-full px-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl text-sm focus:bg-white focus:border-amber-500 focus:ring-2 focus:ring-amber-500/20 outline-none"></textarea>
                        </div>

                        <div class="flex items-center justify-end gap-2 pt-2">
                            <button type="button" @click="showRevisionModal = false"
                                class="px-5 py-2.5 rounded-xl text-slate-600 hover:bg-slate-100 font-bold text-xs border border-slate-200 transition-colors">
                                Batal
                            </button>
                            <button type="submit"
                                class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-slate-950 font-bold text-xs shadow-md shadow-amber-500/20 transition-all inline-flex items-center gap-1.5">
                                <i class="bi bi-send-fill"></i> Kirim Permohonan Revisi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        @endif

    </div>
@endsection
