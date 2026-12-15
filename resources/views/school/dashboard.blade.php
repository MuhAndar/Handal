@extends('layouts.app')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- HEADER --}}
        <div class="mb-8 flex items-center gap-4">
            @if(!empty($school->photo))
                <img src="{{ $school->photo_url }}" alt="{{ $school->name }}"
                     class="w-14 h-14 rounded-2xl object-cover border-2 border-slate-200 shadow-sm bg-white flex-shrink-0">
            @endif
            <div>
                <h1 class="text-3xl font-black text-slate-800 tracking-tight">Halo, {{ Auth::user()->name }}</h1>
                <p class="text-slate-500 font-medium">Selamat datang di panel evaluasi sekolah aman digital.</p>
            </div>
        </div>

        {{-- LOGIKA TEMA & TIMELINE --}}
        @php
            $rankLabel = strtolower($currentSurvey->rank_label ?? '');
            $status = $surveyStatus ?? 'draft';
            $isVerified = in_array($status, ['verified', 'approved']);
            $isSubmitted = ($status === 'submitted');
            $isRejected = ($status === 'rejected');
            $isSurveyFulfilled = ($school->student_respondents_count >= 10);

            // Step states: 'completed' | 'active' | 'revision' | 'pending'
            $step1State = ($isSubmitted || $isVerified) ? 'completed' : ($isRejected ? 'revision' : 'active');
            $step2State = $isVerified ? 'completed' : ($isSubmitted ? 'active' : ($isRejected ? 'revision' : 'pending'));
            $step3State = $isSurveyFulfilled ? 'completed' : ($isVerified ? 'active' : 'pending');
            $step4State = ($isVerified && $isSurveyFulfilled) ? 'completed' : 'pending';

            $timelineSteps = [
                [
                    'num' => 1,
                    'title' => 'Asesmen Mandiri (70%)',
                    'desc' => $step1State === 'completed'
                        ? 'Asesmen telah dikirim ke validator.'
                        : ($isRejected ? 'Perlu perbaikan sesuai catatan validator.' : 'Lengkapi & kirim instrumen sekolah.'),
                    'state' => $step1State,
                    'href' => in_array($step1State, ['active', 'revision']) ? route('school.survey.start') : null,
                    'cta' => $isRejected ? 'Perbaiki Sekarang' : ($status === 'draft' ? 'Lanjutkan Pengisian' : 'Mulai Pengisian'),
                ],
                [
                    'num' => 2,
                    'title' => 'Verifikasi Validator',
                    'desc' => $step2State === 'completed'
                        ? 'Asesmen mandiri telah disahkan.'
                        : ($step2State === 'active' ? 'Sedang ditinjau oleh tim validator.' : ($step2State === 'revision' ? 'Menunggu perbaikan dari sekolah.' : 'Menunggu asesmen dikirim.')),
                    'state' => $step2State,
                    'href' => null,
                    'cta' => null,
                ],
                [
                    'num' => 3,
                    'title' => 'Survei Siswa (30%)',
                    'desc' => $step3State === 'completed'
                        ? "Kuorum terpenuhi ({$school->student_respondents_count} responden)."
                        : "Responden saat ini: {$school->student_respondents_count}/10 siswa.",
                    'state' => $step3State,
                    'href' => '#student-survey-section',
                    'cta' => null,
                ],
                [
                    'num' => 4,
                    'title' => 'Indeks HANDAL Resmi',
                    'desc' => $step4State === 'completed'
                        ? 'Skor komposit & peringkat resmi terbit.'
                        : 'Terbit setelah Asesmen & Survei Siswa selesai.',
                    'state' => $step4State,
                    'href' => ($step4State === 'completed' && $currentSurvey) ? route('school.survey.result', $currentSurvey->id) : null,
                    'cta' => ($step4State === 'completed' && $currentSurvey) ? 'Lihat Rincian' : null,
                ],
            ];
            $completedStepsCount = collect($timelineSteps)->where('state', 'completed')->count();

            $shineEffect =
                '<div class="absolute top-0 -left-[100%] w-full h-full bg-gradient-to-r from-transparent via-white/20 to-transparent skew-x-[25deg] transition-all duration-1000 group-hover/shine:left-[200%]"></div>';

            $theme = [
                'bg_gradient' => 'from-blue-600 to-indigo-700',
                'card_border' => 'border-white/10',
                'text_accent' => 'text-blue-100',
                'icon_bg' => 'bg-blue-800/30',
                'anim_class' => '',
                'decor_element' => '',
            ];

            if ($isVerified) {
                if (str_contains($rankLabel, 'unggul') || str_contains($rankLabel, 'diamond')) {
                    $theme = [
                        'bg_gradient' => 'from-indigo-600 via-purple-600 to-fuchsia-700',
                        'card_border' => 'border-indigo-400/50',
                        'text_accent' => 'text-indigo-100',
                        'icon_bg' => 'bg-indigo-900/30',
                        'anim_class' =>
                            'hover:shadow-[0_10px_40px_rgba(168,85,247,0.6)] relative overflow-hidden group/shine hover:-translate-y-1 transition-all duration-500',
                        'decor_element' =>
                            $shineEffect .
                            '<div class="absolute top-2 right-4 text-white/70 animate-[ping_2s_infinite]"><i class="bi bi-star-fill text-[8px]"></i></div>',
                    ];
                } elseif (str_contains($rankLabel, 'maju') || str_contains($rankLabel, 'platinum')) {
                    $theme = [
                        'bg_gradient' => 'from-slate-500 via-cyan-600 to-blue-700',
                        'card_border' => 'border-cyan-400/50',
                        'text_accent' => 'text-cyan-100',
                        'icon_bg' => 'bg-cyan-800/30',
                        'anim_class' =>
                            'hover:shadow-[0_10px_40px_rgba(34,211,238,0.6)] relative overflow-hidden group/shine hover:-translate-y-1 transition-all duration-500',
                        'decor_element' => $shineEffect,
                    ];
                } elseif (str_contains($rankLabel, 'berkembang') || str_contains($rankLabel, 'gold')) {
                    $theme = [
                        'bg_gradient' => 'from-yellow-600 via-amber-500 to-orange-600',
                        'card_border' => 'border-yellow-400/50',
                        'text_accent' => 'text-yellow-100',
                        'icon_bg' => 'bg-yellow-900/30',
                        'anim_class' =>
                            'hover:shadow-[0_10px_40px_rgba(245,158,11,0.6)] relative overflow-hidden group/shine hover:-translate-y-1 transition-all duration-500',
                        'decor_element' => $shineEffect,
                    ];
                } elseif (str_contains($rankLabel, 'pemula') || str_contains($rankLabel, 'silver')) {
                    $theme = [
                        'bg_gradient' => 'from-gray-500 via-slate-500 to-zinc-600',
                        'card_border' => 'border-gray-400/50',
                        'text_accent' => 'text-gray-200',
                        'icon_bg' => 'bg-gray-800/30',
                        'anim_class' =>
                            'hover:shadow-[0_10px_40px_rgba(226,232,240,0.5)] relative overflow-hidden group/shine hover:-translate-y-1 transition-all duration-500',
                        'decor_element' => $shineEffect,
                    ];
                } elseif (str_contains($rankLabel, 'gagal') || str_contains($rankLabel, 'binaan')) {
                    $theme = [
                        'bg_gradient' => 'from-amber-900 via-stone-900 to-slate-900',
                        'card_border' => 'border-amber-700/60',
                        'text_accent' => 'text-amber-200',
                        'icon_bg' => 'bg-amber-950/60',
                        'anim_class' => '',
                        'decor_element' => '',
                    ];
                } else {
                    $theme = [
                        'bg_gradient' => 'from-emerald-600 to-teal-700',
                        'card_border' => 'border-emerald-500/30',
                        'text_accent' => 'text-emerald-100',
                        'icon_bg' => 'bg-emerald-800/30',
                        'anim_class' => '',
                        'decor_element' => '',
                    ];
                }
            }
        @endphp

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

            {{-- KOLOM KIRI: TIMELINE ALUR EVALUASI SEKOLAH --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-24">
                <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6">
                    <div class="flex items-center justify-between gap-2 pb-4 mb-5 border-b border-slate-100">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-widest text-blue-600 block">Alur Evaluasi</span>
                            <h2 class="text-base font-black text-slate-800">Tahapan Sekolah</h2>
                        </div>
                        <span class="px-2.5 py-1 rounded-full text-xs font-extrabold bg-slate-100 text-slate-700 border border-slate-200">
                            {{ $completedStepsCount }}/4 Selesai
                        </span>
                    </div>

                    <div class="relative space-y-4">
                        @foreach ($timelineSteps as $idx => $step)
                            @php
                                $st = $step['state'];
                                $isLast = $idx === count($timelineSteps) - 1;
                            @endphp
                            <div class="relative flex gap-3.5 {{ $st === 'pending' ? 'opacity-55' : '' }}">
                                {{-- Garis penghubung vertikal --}}
                                @if (!$isLast)
                                    <div class="absolute left-[15px] top-9 bottom-[-16px] w-0.5
                                        {{ $st === 'completed' ? 'bg-slate-700' : ($st === 'active' ? 'bg-blue-300' : 'bg-slate-200') }}">
                                    </div>
                                @endif

                                {{-- Node lingkaran step --}}
                                <div class="relative z-10 flex-shrink-0 mt-0.5">
                                    @if ($st === 'completed')
                                        <div class="w-8 h-8 rounded-full bg-slate-800 text-emerald-400 flex items-center justify-center shadow-sm border border-slate-700">
                                            <i class="bi bi-check-lg text-base font-bold"></i>
                                        </div>
                                    @elseif ($st === 'active')
                                        <span class="absolute inset-0 rounded-full bg-blue-500 animate-ping opacity-40"></span>
                                        <div class="relative w-8 h-8 rounded-full bg-blue-600 text-white flex items-center justify-center font-black text-xs shadow-md ring-4 ring-blue-500/20">
                                            {{ $step['num'] }}
                                        </div>
                                    @elseif ($st === 'revision')
                                        <span class="absolute inset-0 rounded-full bg-amber-400 animate-ping opacity-45"></span>
                                        <div class="relative w-8 h-8 rounded-full bg-amber-500 text-slate-900 flex items-center justify-center font-black text-xs shadow-md ring-4 ring-amber-400/25">
                                            <i class="bi bi-exclamation-lg"></i>
                                        </div>
                                    @else
                                        <div class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 border border-slate-200 flex items-center justify-center font-bold text-xs">
                                            {{ $step['num'] }}
                                        </div>
                                    @endif
                                </div>

                                {{-- Konten step --}}
                                <div class="flex-1 rounded-2xl p-3.5 border transition-all
                                    {{ $st === 'completed'
                                        ? 'bg-slate-100/90 border-slate-300/80'
                                        : ($st === 'active'
                                            ? 'bg-blue-50/80 border-blue-300 shadow-sm'
                                            : ($st === 'revision'
                                                ? 'bg-amber-50/90 border-amber-300 shadow-sm'
                                                : 'bg-slate-50/60 border-slate-200/70')) }}">
                                    <div class="flex items-center justify-between gap-2 mb-1">
                                        <h3 class="text-sm font-extrabold {{ $st === 'pending' ? 'text-slate-400' : ($st === 'active' ? 'text-blue-900' : ($st === 'revision' ? 'text-amber-900' : 'text-slate-800')) }}">
                                            {{ $step['title'] }}
                                        </h3>
                                        @if ($st === 'completed')
                                            <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-slate-800 text-emerald-300 flex-shrink-0">
                                                Selesai
                                            </span>
                                        @elseif ($st === 'active')
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-blue-600 text-white flex-shrink-0">
                                                <span class="w-1.5 h-1.5 rounded-full bg-white animate-pulse"></span> Aktif
                                            </span>
                                        @elseif ($st === 'revision')
                                            <span class="inline-flex items-center gap-1 text-[10px] font-bold px-2 py-0.5 rounded-full bg-amber-500 text-slate-950 flex-shrink-0">
                                                Revisi
                                            </span>
                                        @endif
                                    </div>
                                    <p class="text-xs leading-relaxed {{ $st === 'pending' ? 'text-slate-400' : 'text-slate-600' }}">
                                        {{ $step['desc'] }}
                                    </p>
                                    @if ($step['href'] && $step['cta'])
                                        <a href="{{ $step['href'] }}"
                                            class="mt-2.5 inline-flex items-center gap-1.5 text-xs font-bold px-3 py-1.5 rounded-xl transition-colors
                                            {{ $st === 'revision'
                                                ? 'bg-amber-500 hover:bg-amber-400 text-slate-950'
                                                : ($st === 'completed'
                                                    ? 'bg-slate-800 hover:bg-slate-900 text-white'
                                                    : 'bg-blue-600 hover:bg-blue-700 text-white') }}">
                                            <span>{{ $step['cta'] }}</span>
                                            <i class="bi bi-arrow-right"></i>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </aside>

            {{-- KOLOM KANAN: KONTEN UTAMA DASHBOARD --}}
            <div class="lg:col-span-8 min-w-0">

        {{-- BANNER STATUS --}}
        <div
            class="bg-gradient-to-r {{ $theme['bg_gradient'] }} rounded-3xl p-8 md:p-12 text-white shadow-xl mb-10 relative overflow-hidden group transition-all duration-500">
            <div
                class="absolute top-0 right-0 -mt-10 -mr-10 w-64 h-64 bg-white opacity-10 rounded-full group-hover:scale-110 transition-transform duration-700 ease-out">
            </div>
            <div class="absolute bottom-0 left-0 -mb-10 -ml-10 w-40 h-40 bg-white opacity-10 rounded-full"></div>

            <div class="relative z-10 text-center">
                @if ($isVerified)
                    <h2 class="text-3xl font-extrabold mb-3">Hasil Asesmen</h2>
                    <p class="{{ $theme['text_accent'] }} text-lg mb-6 max-w-2xl mx-auto">
                        Selamat! Berikut adalah predikat sekolah aman digital Anda berdasarkan verifikasi validator.
                    </p>

                    <div class="mb-6 flex justify-center">
                        <div
                            class="inline-flex flex-col items-center justify-center p-6 bg-white/10 backdrop-blur-md rounded-3xl border {{ $theme['card_border'] }} shadow-lg text-white relative min-w-[300px] cursor-default {{ $theme['anim_class'] }}">
                            {!! $theme['decor_element'] !!}

                            <div
                                class="absolute top-0 right-0 bg-white/20 text-white text-[10px] font-bold px-3 py-1 rounded-bl-xl shadow-sm uppercase tracking-wider backdrop-blur-sm z-10">
                                <i class="bi bi-patch-check-fill mr-1"></i> Verified
                            </div>

                            <div
                                class="w-20 h-20 flex items-center justify-center rounded-full mb-3 {{ $theme['icon_bg'] }} border border-white/20 shadow-inner z-10 relative">
                                @if (str_contains($rankLabel, 'gagal') || str_contains($rankLabel, 'binaan'))
                                    <i class="bi bi-shield-exclamation text-4xl text-amber-300"></i>
                                @else
                                    <i
                                        class="bi {{ $currentSurvey->rank_icon ?? 'bi-shield' }} text-4xl drop-shadow-md"></i>
                                @endif
                            </div>

                            <h3 class="text-3xl font-black mb-1 uppercase tracking-tight drop-shadow-md z-10 relative">
                                {{ $currentSurvey->rank_label ?? '-' }}</h3>

                            <p class="text-white/80 text-xs font-bold uppercase tracking-widest mb-3 z-10 relative">Skor
                                Akhir</p>
                            <span
                                class="text-5xl font-black text-white drop-shadow-lg z-10 relative">{{ number_format($currentSurvey->total_score, 1) }}</span>

                            @if ($currentSurvey->effective_expires_at)
                                <div class="mt-3 px-3 py-1 rounded-full bg-black/25 border border-white/15 text-[11px] font-semibold text-white/90 z-10 relative">
                                    <i class="bi bi-calendar-check mr-1"></i>
                                    Masa Berlaku 2 Tahun: s.d. {{ $currentSurvey->effective_expires_at->format('d M Y') }}
                                    @if ($currentSurvey->is_expired)
                                        <span class="ml-1 text-rose-300 font-bold">(Kedaluwarsa)</span>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-6 w-full z-10 relative space-y-2">
                                <a href="{{ route('school.survey.result', $currentSurvey->id) }}"
                                    class="block w-full py-2.5 rounded-xl bg-white text-slate-800 font-bold text-sm hover:bg-slate-100 transition-colors shadow-sm">
                                    Lihat Rincian
                                </a>
                                @if ($currentSurvey->has_digital_badge)
                                    <a href="{{ route('school.survey.badge', $currentSurvey->id) }}"
                                        class="block w-full py-2 rounded-xl bg-white/15 hover:bg-white/25 text-white border border-white/25 font-bold text-xs transition-colors">
                                        <i class="bi bi-award-fill mr-1"></i> Unduh Lencana Resmi (.SVG)
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @elseif ($surveyStatus === 'submitted')
                    <div class="flex flex-col items-center py-4">
                        <div
                            class="w-20 h-20 bg-white/20 rounded-full flex items-center justify-center mb-6 backdrop-blur-sm shadow-sm">
                            <i class="bi bi-hourglass-split text-4xl text-white"></i>
                        </div>
                        <h2 class="text-3xl md:text-4xl font-extrabold mb-3">Menunggu Verifikasi</h2>
                        <p class="text-blue-100 text-lg mb-8 max-w-xl mx-auto leading-relaxed">
                            Asesmen Anda sedang ditinjau oleh tim validator. Skor resmi dan sertifikat akan diterbitkan setelah proses verifikasi selesai.
                        </p>
                        <div
                            class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-6 py-3 rounded-2xl text-sm font-medium shadow-sm cursor-default">
                            <span>Status:</span>
                            <span class="font-bold text-yellow-300 tracking-wide">Dalam Antrean Validator</span>
                        </div>
                    </div>
                @elseif($surveyStatus === 'rejected')
                    <div class="flex flex-col items-center py-4">
                        <div
                            class="w-20 h-20 bg-amber-500/25 border-2 border-amber-300/40 rounded-full flex items-center justify-center mb-5 backdrop-blur-md shadow-lg shadow-amber-900/20 animate-pulse">
                            <i class="bi bi-exclamation-triangle-fill text-4xl text-amber-300"></i>
                        </div>
                        <div class="inline-flex items-center gap-2 bg-amber-400/20 text-amber-200 border border-amber-300/30 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider mb-3">
                            <i class="bi bi-arrow-counterclockwise"></i> Perlu Revisi / Perbaikan
                        </div>
                        <h2 class="text-3xl md:text-4xl font-black mb-3 text-white">Asesmen Memerlukan Revisi</h2>
                        <p class="text-blue-100 text-base md:text-lg mb-8 max-w-xl mx-auto leading-relaxed">
                            Tim validator telah meninjau isian asesmen mandiri sekolah Anda dan memberikan catatan koreksi. Silakan periksa dan perbaiki jawaban pada indikator yang ditandai.
                        </p>
                        <a href="{{ route('school.survey.start') }}"
                            class="inline-flex items-center bg-amber-400 hover:bg-amber-300 text-slate-900 px-8 py-3.5 rounded-full font-black text-base shadow-xl shadow-amber-500/25 hover:-translate-y-1 transition-all">
                            <i class="bi bi-pencil-square mr-2 text-lg"></i> Perbaiki Asesmen Sekarang
                        </a>
                    </div>
                @elseif($surveyStatus === 'draft')
                    <h2 class="text-3xl font-extrabold mb-4">Lanjutkan Asesmen?</h2>
                    <p class="text-blue-100 text-lg mb-8 max-w-xl mx-auto">
                        Anda memiliki pengisian yang belum selesai. Segera lengkapi data untuk mengetahui status keamanan
                        sekolah.
                    </p>
                    <a href="{{ route('school.survey.start') }}"
                        class="inline-flex items-center bg-yellow-400 text-yellow-900 hover:bg-yellow-300 px-8 py-3.5 rounded-full font-bold text-lg shadow-lg hover:-translate-y-1 transition-all">
                        <i class="bi bi-play-circle-fill mr-2"></i> Lanjutkan Pengisian
                    </a>
                @else
                    <h2 class="text-3xl font-extrabold mb-4">Siap Mengukur Keamanan?</h2>
                    <p class="text-blue-100 text-lg mb-8 max-w-xl mx-auto">
                        Isi instrumen survei terbaru untuk mengetahui indeks keamanan sekolah Anda dan dapatkan rekomendasi
                        perbaikan.
                    </p>
                    <a href="{{ route('school.survey.start') }}"
                        class="inline-flex items-center bg-white text-blue-700 hover:bg-blue-50 px-8 py-3.5 rounded-full font-bold text-lg shadow-lg hover:-translate-y-1 transition-all">
                        <i class="bi bi-rocket-takeoff-fill mr-3"></i> Mulai Survei Baru
                    </a>
                @endif

            </div>
        </div>

        @if (!$isVerified && !empty($activeBadgeSurvey))
            <div class="mb-8 p-5 rounded-3xl bg-gradient-to-r from-emerald-50 to-teal-50 border border-emerald-200/90 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-emerald-600 text-white flex items-center justify-center text-2xl flex-shrink-0 shadow-sm">
                        <i class="bi bi-award-fill"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-emerald-950">
                            Predikat Aktif: {{ $activeBadgeSurvey->rank_label }} (Periode {{ $activeBadgeSurvey->year }})
                        </h4>
                        <p class="text-xs text-emerald-900/90 mt-1">
                            Lencana resmi Sekolah Aman Digital Anda berlaku 2 tahun hingga <strong>{{ $activeBadgeSurvey->effective_expires_at?->format('d M Y') }}</strong>. Anda tetap dapat mengajukan asesmen ulang tahun ini di atas.
                        </p>
                    </div>
                </div>
                <a href="{{ route('school.survey.badge', $activeBadgeSurvey->id) }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm flex-shrink-0 transition-colors">
                    <i class="bi bi-download"></i> Unduh Lencana Resmi
                </a>
            </div>
        @endif

        @if ($surveyStatus === 'verified' && $school->student_respondents_count < 10)
            <div class="mb-8 p-5 rounded-3xl bg-gradient-to-r from-amber-50 to-orange-50 border border-amber-200/90 shadow-sm flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div class="flex items-start gap-4">
                    <div class="w-12 h-12 rounded-2xl bg-amber-500 text-white flex items-center justify-center text-2xl flex-shrink-0 shadow-sm shadow-amber-500/20">
                        <i class="bi bi-info-circle-fill"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-amber-950 flex items-center gap-2">
                            Asesmen Mandiri Terverifikasi (Skor: {{ number_format($school->self_assessment_score, 1) }}) — Menunggu Kuorum Survei Siswa
                        </h4>
                        <p class="text-xs text-amber-900/90 mt-1 leading-relaxed">
                            Nilai Asesmen Mandiri sekolah Anda (bobot 70%) telah disahkan oleh tim validator. Sesuai metodologi evaluasi HANDAL, <strong>Skor Komposit Akhir dan Peringkat Publik resmi baru akan diterbitkan setelah survei siswa mencapai minimal 10 responden</strong> (Saat ini: <strong>{{ $school->student_respondents_count }}/10 Responden</strong>). Tautan &amp; QR Code survei siswa dikelola dan dibagikan oleh tim validator.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        {{-- KARTU RINGKASAN SURVEI SISWA (BOBOT 30% - DIKELOLA VALIDATOR) --}}
        <div id="student-survey-section" class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-8 mb-10 overflow-hidden scroll-mt-24">
            
            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-6 pb-6 border-b border-slate-100">
                <div class="flex items-start gap-4">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-2xl flex-shrink-0 shadow-inner">
                        <i class="bi bi-people-fill"></i>
                    </div>
                    <div>
                        <div class="flex items-center gap-2 mb-1 flex-wrap">
                            <span class="px-3 py-0.5 rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold uppercase tracking-wider">
                                Instrumen Survei Siswa (30%)
                            </span>
                            @if (!$isVerified)
                                <span class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-xs font-semibold">
                                    <i class="bi bi-lock-fill mr-1"></i> Terkunci (Menunggu Verifikasi Asesmen)
                                </span>
                            @elseif ($school->is_student_survey_open)
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold flex items-center gap-1">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Dibuka
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full bg-slate-100 text-slate-600 border border-slate-200 text-xs font-semibold">
                                    <i class="bi bi-lock-fill mr-1"></i> Ditutup
                                </span>
                            @endif
                        </div>
                        <h3 class="text-xl font-bold text-slate-800">Status &amp; Rekapitulasi Survei Siswa</h3>
                        <p class="text-slate-500 text-sm mt-0.5">
                            Tautan kuesioner dan QR Code survei siswa diterbitkan serta dikelola oleh Tim Validator.
                        </p>
                    </div>
                </div>
            </div>

            {{-- STATISTIK PARTISIPASI SISWA --}}
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 py-6 border-b border-slate-100">
                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-wider block mb-1">Partisipasi Siswa</span>
                    <span class="text-2xl font-black text-slate-800">{{ $school->student_respondents_count }}</span>
                    <span class="text-xs text-slate-500 block mt-0.5">Minimal 10 Siswa</span>
                </div>

                <div class="p-4 rounded-2xl bg-indigo-50/50 border border-indigo-100">
                    <span class="text-xs font-bold text-indigo-400 uppercase tracking-wider block mb-1">Skor Survei Siswa (30%)</span>
                    <span class="text-2xl font-black text-indigo-600">{{ number_format($school->student_survey_score, 1) }}</span>
                    <span class="text-xs text-indigo-500 block mt-0.5">Skala 0 - 100</span>
                </div>

                <div class="p-4 rounded-2xl bg-blue-50/50 border border-blue-100">
                    <span class="text-xs font-bold text-blue-400 uppercase tracking-wider block mb-1">Asesmen Mandiri (70%)</span>
                    @if ($surveyStatus === 'verified')
                        <span class="text-2xl font-black text-blue-600">{{ number_format($school->self_assessment_score, 1) }}</span>
                        <span class="text-xs text-blue-600 font-bold block mt-0.5"><i class="bi bi-check-circle-fill"></i> Terverifikasi Validator</span>
                    @elseif ($surveyStatus === 'submitted')
                        <span class="text-lg font-black text-amber-600">Menunggu</span>
                        <span class="text-xs text-amber-600 block mt-0.5">Verifikasi Validator</span>
                    @elseif ($surveyStatus === 'rejected')
                        <span class="text-lg font-black text-rose-600">Perlu Revisi</span>
                        <span class="text-xs text-rose-500 block mt-0.5">Lihat Catatan Validator</span>
                    @else
                        <span class="text-2xl font-black text-slate-400">-</span>
                        <span class="text-xs text-slate-400 block mt-0.5">Bobot 70%</span>
                    @endif
                </div>

                <div class="p-4 rounded-2xl bg-emerald-50/50 border border-emerald-100">
                    <span class="text-xs font-bold text-emerald-500 uppercase tracking-wider block mb-1">Skor Komposit Akhir</span>
                    @php
                        $isAssessmentVerified = ($surveyStatus === 'verified');
                        $isSurveyFulfilled = ($school->student_respondents_count >= 10);
                    @endphp

                    @if ($isAssessmentVerified && $isSurveyFulfilled)
                        <span class="text-2xl font-black text-emerald-700">{{ number_format($school->current_score, 1) }}</span>
                        <span class="text-xs text-emerald-600 font-bold block mt-0.5"><i class="bi bi-shield-check"></i> Indeks HANDAL Resmi</span>
                    @elseif ($isAssessmentVerified && !$isSurveyFulfilled)
                        <span class="text-lg font-black text-amber-600">Menunggu</span>
                        <span class="text-xs text-amber-600 block mt-0.5">Menunggu Hasil Survei Siswa</span>
                    @elseif (!$isAssessmentVerified && $isSurveyFulfilled)
                        <span class="text-lg font-black text-amber-600">Menunggu</span>
                        <span class="text-xs text-amber-600 block mt-0.5">Menunggu Hasil Asesmen Mandiri</span>
                    @else
                        <span class="text-2xl font-black text-slate-400">-</span>
                        <span class="text-xs text-slate-400 block mt-0.5">Menunggu Asesmen & Survei</span>
                    @endif
                </div>
            </div>

        </div>

        {{-- TABEL RIWAYAT EVALUASI --}}
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">

            <div
                class="px-8 py-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold text-slate-800 flex items-center gap-2">
                        <i class="bi bi-clock-history text-blue-600"></i> Riwayat Evaluasi
                    </h3>
                    <p class="text-slate-500 text-sm mt-1">Rekam jejak asesmen sekolah aman digital.</p>
                </div>
                <div class="bg-slate-50 px-4 py-2 rounded-xl text-xs font-bold text-slate-500 border border-slate-200">
                    Total: <span class="text-slate-800">{{ $historySurveys->count() }}</span> Data
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-50/80 border-b border-slate-200 text-xs font-bold text-slate-500 uppercase tracking-wider">
                            <th class="px-8 py-5">Periode & ID</th>
                            <th class="px-6 py-5 text-center">Skor Akhir</th>
                            <th class="px-6 py-5 text-center">Predikat</th>
                            <th class="px-6 py-5 text-center">Status</th>
                            <th class="px-8 py-5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($historySurveys as $history)
                            <tr class="group hover:bg-slate-50/60 transition-colors duration-200">
                                <td class="px-8 py-5 align-middle">
                                    <div class="flex items-center gap-4">
                                        <div
                                            class="w-12 h-12 rounded-xl bg-white border border-slate-200 text-slate-700 flex flex-col items-center justify-center shadow-sm group-hover:border-blue-200 group-hover:text-blue-600 transition-colors">
                                            <span
                                                class="text-[10px] font-bold uppercase tracking-wide text-slate-400">THN</span>
                                            <span class="font-black text-sm">{{ $history->year }}</span>
                                        </div>
                                        <div>
                                            <p
                                                class="font-bold text-slate-800 text-sm group-hover:text-blue-600 transition-colors">
                                                Evaluasi Tahunan</p>
                                            <div class="flex items-center gap-2 mt-0.5">
                                                <span
                                                    class="text-[11px] font-mono text-slate-400 bg-slate-100 px-1.5 rounded border border-slate-200">#{{ $history->id }}</span>
                                                <span
                                                    class="text-[11px] text-slate-400">{{ $history->created_at->format('d M Y') }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-5 align-middle text-center">
                                    @if (in_array($history->status, ['verified', 'approved']))
                                        <div class="inline-flex flex-col items-center">
                                            <span
                                                class="text-xl font-black text-slate-800 tracking-tight">{{ number_format($history->total_score, 1) }}</span>
                                            <span class="text-[10px] font-bold text-slate-400 uppercase">Poin</span>
                                        </div>
                                    @else
                                        <span class="text-slate-300 font-bold text-xl select-none">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 align-middle text-center">
                                    @if (in_array($history->status, ['verified', 'approved']))
                                        <span
                                            class="inline-flex items-center px-3 py-1.5 rounded-lg text-[11px] font-bold border shadow-sm {{ $history->rank_color ?? 'bg-slate-100 text-slate-600 border-slate-200' }}">
                                            @if ($history->rank_icon)
                                                <i class="bi {{ $history->rank_icon }} mr-1.5"></i>
                                            @endif
                                            {{ $history->rank_label ?? 'N/A' }}
                                        </span>
                                    @else
                                        <span class="text-slate-400 text-xs italic">Menunggu hasil</span>
                                    @endif
                                </td>
                                <td class="px-6 py-5 align-middle text-center">
                                    @php
                                        $statusConfig = [
                                            'draft' => [
                                                'bg' => 'bg-slate-100',
                                                'text' => 'text-slate-600',
                                                'border' => 'border-slate-200',
                                                'icon' => 'bi-pencil',
                                                'label' => 'Draft',
                                            ],
                                            'submitted' => [
                                                'bg' => 'bg-blue-50',
                                                'text' => 'text-blue-600',
                                                'border' => 'border-blue-200',
                                                'icon' => 'bi-send-fill',
                                                'label' => 'Diajukan',
                                            ],
                                            'verified' => [
                                                'bg' => 'bg-emerald-50',
                                                'text' => 'text-emerald-600',
                                                'border' => 'border-emerald-200',
                                                'icon' => 'bi-patch-check-fill',
                                                'label' => 'Terverifikasi',
                                            ],
                                            'approved' => [
                                                'bg' => 'bg-emerald-50',
                                                'text' => 'text-emerald-600',
                                                'border' => 'border-emerald-200',
                                                'icon' => 'bi-check-circle-fill',
                                                'label' => 'Selesai',
                                            ],
                                            'rejected' => [
                                                'bg' => 'bg-red-50',
                                                'text' => 'text-red-600',
                                                'border' => 'border-red-200',
                                                'icon' => 'bi-x-circle-fill',
                                                'label' => 'Ditolak',
                                            ],
                                        ];
                                        $config = $statusConfig[$history->status] ?? [
                                            'bg' => 'bg-gray-50',
                                            'text' => 'text-gray-500',
                                            'border' => 'border-gray-200',
                                            'icon' => 'bi-question-circle',
                                            'label' => ucfirst($history->status),
                                        ];
                                    @endphp
                                    <div
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-[11px] font-bold border {{ $config['bg'] }} {{ $config['text'] }} {{ $config['border'] }}">
                                        <i class="bi {{ $config['icon'] }}"></i> {{ $config['label'] }}
                                    </div>
                                </td>
                                <td class="px-8 py-5 align-middle text-right">
                                    @if (in_array($history->status, ['submitted', 'verified', 'approved']))
                                        <a href="{{ route('school.survey.result', $history->id) }}"
                                            class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-slate-50 border border-slate-200 text-slate-500 text-xs font-bold hover:text-blue-600 hover:border-blue-200 hover:bg-blue-50 transition-all shadow-sm group-hover:shadow-md gap-2">
                                            <i class="bi bi-eye-fill"></i> Detail
                                        </a>
                                    @elseif($history->status == 'draft' && $history->year == date('Y'))
                                        <a href="{{ route('school.survey.start') }}"
                                            class="inline-flex items-center justify-center px-4 py-2 rounded-xl bg-amber-400 text-amber-900 text-xs font-bold hover:bg-amber-300 hover:shadow-md transition-all shadow-sm gap-2">
                                            <i class="bi bi-play-fill text-sm"></i> Lanjutkan
                                        </a>
                                    @else
                                        <span class="text-slate-300 text-xl select-none">•</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <div
                                            class="w-16 h-16 bg-slate-50 rounded-full flex items-center justify-center mb-4 border border-slate-100">
                                            <i class="bi bi-clipboard-x text-3xl text-slate-300"></i>
                                        </div>
                                        <h3 class="text-slate-900 font-bold text-sm">Belum ada riwayat</h3>
                                        <p class="text-slate-500 text-xs mt-1">Sekolah ini belum pernah melakukan evaluasi
                                            keamanan.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($historySurveys->count() > 0)
                <div
                    class="bg-slate-50/50 px-8 py-4 border-t border-slate-200 flex items-center justify-center md:justify-end">
                    <p class="text-[10px] text-slate-400 font-bold uppercase tracking-widest">
                        Handal School Assessment System
                    </p>
                </div>
            @endif
        </div>

            </div>
        </div>

    </div>
@endsection
