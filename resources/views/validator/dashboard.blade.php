@extends('layouts.admin')

@section('content')
    <div class="max-w-6xl mx-auto">
        @if (session('success'))
            <div class="mb-6 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-semibold flex items-center gap-3">
                <i class="bi bi-check-circle-fill text-emerald-600 text-lg"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif
        @if (session('warning'))
            <div class="mb-6 p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-800 text-sm font-semibold flex items-center gap-3">
                <i class="bi bi-exclamation-triangle-fill text-amber-600 text-lg"></i>
                <span>{{ session('warning') }}</span>
            </div>
        @endif
        @if (session('error'))
            <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-semibold flex items-center gap-3">
                <i class="bi bi-x-circle-fill text-rose-600 text-lg"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <header class="mb-8">
            <h2 class="text-3xl font-extrabold text-slate-900">Pendaftaran Pending</h2>
            <p class="text-slate-500">Berikut adalah daftar sekolah yang menunggu verifikasi akun.</p>
        </header>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-slate-50 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Nama Sekolah</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Jenjang</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">NPSN</th>
                        <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase text-center">Tgl Daftar</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($registrations as $reg)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-semibold text-slate-800">{{ $reg->school_name }}</td>
                            <td class="px-6 py-4 text-slate-600"><span
                                    class="px-2 py-1 bg-slate-100 rounded text-xs">{{ $reg->jenjang }}</span></td>
                            <td class="px-6 py-4 font-mono text-slate-500">{{ $reg->npsn }}</td>
                            <td class="px-6 py-4 text-center text-slate-500 text-sm">{{ $reg->created_at->format('d M Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('validator.show', $reg->id) }}"
                                    class="text-blue-600 hover:text-blue-800 font-bold text-sm">Detail <i
                                        class="bi bi-arrow-right"></i></a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-12 mb-8">
            <h2 class="text-3xl font-extrabold text-slate-900">Verifikasi Asesmen Sekolah</h2>
            <p class="text-slate-500">Daftar sekolah yang telah menyelesaikan pengisian indikator.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <table class="w-full text-left">
                <thead class="bg-blue-50 border-b border-blue-100">
                    <tr>
                        <th class="px-6 py-4 font-bold text-blue-800">Nama Sekolah</th>
                        <th class="px-6 py-4 font-bold text-blue-800">Skor Mandiri</th>
                        <th class="px-6 py-4 font-bold text-blue-800">Tanggal Submit</th>
                        <th class="px-6 py-4"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @foreach ($submittedSurveys as $survey)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4 font-semibold text-slate-800">
                                {{ $survey->school->name }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-xs font-bold">
                                    {{ $survey->total_score }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-slate-500">{{ $survey->updated_at->format('d M Y') }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('validator.survey.verify', $survey->id) }}"
                                    class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg font-bold text-sm shadow-sm transition-all">
                                    <i class="bi bi-pencil-square mr-2"></i> Verifikasi
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- PERMOHONAN REVISI DARI SEKOLAH --}}
        <div class="mt-12 mb-6">
            <h2 class="text-3xl font-extrabold text-slate-900">Permohonan Revisi Asesmen</h2>
            <p class="text-slate-500">Daftar permintaan revisi jawaban yang diajukan oleh sekolah untuk ditinjau validator.</p>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-12">
            <table class="w-full text-left">
                <thead class="bg-amber-50 border-b border-amber-100">
                    <tr>
                        <th class="px-6 py-4 font-bold text-amber-900 text-xs uppercase">Sekolah</th>
                        <th class="px-6 py-4 font-bold text-amber-900 text-xs uppercase">Alasan Revisi</th>
                        <th class="px-6 py-4 font-bold text-amber-900 text-xs uppercase text-center">Tanggal Ajuan</th>
                        <th class="px-6 py-4 font-bold text-amber-900 text-xs uppercase text-right">Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($revisionRequests ?? [] as $rev)
                        <tr class="hover:bg-slate-50 transition-colors">
                            <td class="px-6 py-4">
                                <p class="font-bold text-slate-800 text-sm">{{ $rev->school->name }}</p>
                                <p class="text-xs text-slate-500">Tahun {{ $rev->year }}</p>
                            </td>
                            <td class="px-6 py-4 text-sm text-slate-700 max-w-md">
                                {{ $rev->revision_reason }}
                            </td>
                            <td class="px-6 py-4 text-center text-xs text-slate-500">
                                {{ $rev->revision_requested_at ? $rev->revision_requested_at->format('d M Y H:i') : '-' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <form action="{{ route('validator.survey.revision.approve', $rev->id) }}" method="POST" class="inline"
                                        onsubmit="event.preventDefault(); handalConfirmForm(this, 'Setujui permohonan revisi dari {{ addslashes($rev->school->name) }}? Status asesmen akan dibuka kembali agar sekolah dapat memperbaiki jawabannya.', 'Setujui Revisi?', 'info');">
                                        @csrf
                                        <button type="submit"
                                            class="px-3.5 py-2 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-xs transition-colors inline-flex items-center gap-1">
                                            <i class="bi bi-check-lg"></i> Terima
                                        </button>
                                    </form>
                                    <form action="{{ route('validator.survey.revision.reject', $rev->id) }}" method="POST" class="inline"
                                        onsubmit="event.preventDefault(); handalConfirmForm(this, 'Tolak permohonan revisi dari {{ addslashes($rev->school->name) }}?', 'Tolak Revisi?', 'danger');">
                                        @csrf
                                        <button type="submit"
                                            class="px-3.5 py-2 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 font-bold text-xs transition-colors inline-flex items-center gap-1">
                                            <i class="bi bi-x-lg"></i> Tolak
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-10 text-center text-slate-400 text-sm">
                                Tidak ada permohonan revisi yang menunggu persetujuan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- KELOLA GENERATOR SURVEI SISWA SEKOLAH (BOBOT 30%) --}}
        <div class="mt-12 mb-6 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
            <div>
                <h2 class="text-3xl font-extrabold text-slate-900">Generator Survei Siswa Sekolah</h2>
                <p class="text-slate-500">Kelola tautan kuesioner, QR Code, dan status akses survei siswa (bobot 30%) untuk setiap sekolah aktif.</p>
            </div>
            <div class="relative w-full sm:w-72">
                <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                <input type="text" id="validatorSchoolSearch" onkeyup="filterValidatorSchools()"
                    placeholder="Cari nama sekolah atau NPSN..."
                    class="w-full pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
            </div>
        </div>

        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden mb-12">
            <div class="overflow-x-auto">
                <table class="w-full text-left" id="validatorSchoolsTable">
                    <thead class="bg-indigo-50/70 border-b border-indigo-100">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-indigo-900 uppercase">Sekolah</th>
                            <th class="px-6 py-4 text-xs font-bold text-indigo-900 uppercase text-center">Responden</th>
                            <th class="px-6 py-4 text-xs font-bold text-indigo-900 uppercase text-center">Status Survei</th>
                            <th class="px-6 py-4 text-xs font-bold text-indigo-900 uppercase">Tautan &amp; Aksi Kuesioner</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($schools ?? [] as $school)
                            @php
                                $isVerifiedAssessment = (bool) ($school->has_verified_assessment ?? false);
                                $isSurveyActuallyOpen = $isVerifiedAssessment && $school->is_student_survey_open;
                                $surveyUrl = ($isVerifiedAssessment && $school->survey_code) ? route('student.survey.show', $school->survey_code) : null;
                            @endphp
                            <tr class="hover:bg-slate-50 transition-colors validator-school-row"
                                data-search="{{ strtolower($school->name . ' ' . $school->npsn) }}">
                                <td class="px-6 py-4 align-top">
                                    <p class="font-bold text-slate-800 text-sm">{{ $school->name }}</p>
                                    <p class="text-xs text-slate-500 font-mono">{{ $school->jenjang }} &bull; NPSN: {{ $school->npsn }}</p>
                                </td>
                                <td class="px-6 py-4 text-center align-top">
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold {{ $school->student_respondents_count >= 10 ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $school->student_respondents_count }} Siswa
                                    </span>
                                    <span class="block text-[11px] text-slate-400 mt-0.5">Skor: {{ number_format($school->student_survey_score, 1) }}</span>
                                </td>
                                <td class="px-6 py-4 text-center align-top">
                                    @if (!$isVerifiedAssessment)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold"
                                            title="Asesmen mandiri harus diverifikasi terlebih dahulu">
                                            <i class="bi bi-lock-fill"></i> Terkunci
                                        </span>
                                    @elseif ($isSurveyActuallyOpen)
                                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span> Dibuka
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200 text-xs font-bold">
                                            <i class="bi bi-lock-fill"></i> Ditutup
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 align-top min-w-[320px]">
                                    @if (!$isVerifiedAssessment)
                                        <div class="rounded-xl bg-slate-50 border border-slate-200/80 px-3.5 py-2.5 text-xs text-slate-500 flex items-center gap-2">
                                            <i class="bi bi-info-circle text-amber-500 flex-shrink-0"></i>
                                            <span>Menunggu Asesmen Mandiri sekolah selesai &amp; diverifikasi validator.</span>
                                        </div>
                                    @else
                                        <div class="space-y-2.5">
                                            @if ($surveyUrl)
                                                <div class="flex items-center gap-1.5">
                                                    <input type="text" readonly value="{{ $surveyUrl }}"
                                                        class="w-full px-2.5 py-1.5 bg-slate-50 border border-slate-200 rounded-lg text-xs font-mono text-slate-600">
                                                    <button type="button"
                                                        onclick="copyValidatorSurveyLink('{{ $surveyUrl }}', this)"
                                                        title="Salin Tautan"
                                                        class="px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-indigo-700 font-bold text-xs border border-indigo-200 flex-shrink-0 transition-colors inline-flex items-center gap-1">
                                                        <i class="bi bi-clipboard"></i> Salin
                                                    </button>
                                                </div>
                                            @else
                                                <span class="text-xs text-slate-400 italic block">Belum ada kode survei</span>
                                            @endif

                                            <div class="flex items-center gap-2 flex-wrap">
                                                <form action="{{ route('validator.student.survey.toggle', $school->id) }}" method="POST" class="inline">
                                                    @csrf
                                                    <button type="submit"
                                                        class="px-3 py-1.5 rounded-lg font-bold text-xs transition-all inline-flex items-center gap-1
                                                        {{ $isSurveyActuallyOpen
                                                            ? 'bg-amber-50 text-amber-700 border border-amber-200 hover:bg-amber-100'
                                                            : 'bg-emerald-600 text-white hover:bg-emerald-700' }}">
                                                        <i class="bi {{ $isSurveyActuallyOpen ? 'bi-pause-circle' : 'bi-play-circle-fill' }}"></i>
                                                        {{ $isSurveyActuallyOpen ? 'Tutup Survei' : 'Buka Survei' }}
                                                    </button>
                                                </form>

                                                <form action="{{ route('validator.student.survey.regenerate', $school->id) }}" method="POST" class="inline"
                                                    onsubmit="event.preventDefault(); handalConfirmForm(this, 'Tautan lama dan QR Code sebelumnya tidak akan berlaku lagi. Terbitkan tautan baru untuk {{ addslashes($school->name) }}?', 'Terbitkan Tautan Baru?', 'warning');">
                                                    @csrf
                                                    <button type="submit"
                                                        title="Generate Ulang Tautan Survei"
                                                        class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs border border-slate-200 transition-colors inline-flex items-center gap-1">
                                                        <i class="bi bi-arrow-repeat"></i> Generate Ulang
                                                    </button>
                                                </form>

                                                @if ($surveyUrl)
                                                    <button type="button"
                                                        onclick="openValidatorQrModal('{{ addslashes($school->name) }}', '{{ $school->npsn }}', '{{ $surveyUrl }}')"
                                                        class="px-3 py-1.5 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-xs transition-colors inline-flex items-center gap-1">
                                                        <i class="bi bi-qr-code"></i> QR Code
                                                    </button>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-slate-400 text-sm">
                                    Belum ada sekolah aktif yang terdaftar.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- MODAL QR CODE VALIDATOR --}}
    <div id="validatorQrModal" class="hidden fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-sm flex items-center justify-center p-4">
        <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 text-center space-y-4">
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <div class="text-left">
                    <h3 id="qrModalSchoolName" class="font-extrabold text-slate-800 text-base">QR Code Survei</h3>
                    <p class="text-xs text-slate-500">Survei Partisipasi Siswa (Bobot 30%)</p>
                </div>
                <button type="button" onclick="closeValidatorQrModal()" class="w-8 h-8 rounded-full bg-slate-100 hover:bg-slate-200 text-slate-500 flex items-center justify-center">
                    <i class="bi bi-x-lg text-sm"></i>
                </button>
            </div>

            <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 inline-block">
                <img id="qrModalImg" src="" alt="QR Code Survei Siswa" class="w-48 h-48 object-contain mx-auto bg-white p-2 rounded-xl border border-slate-200">
            </div>

            <p id="qrModalUrl" class="text-xs font-mono text-slate-600 bg-slate-50 px-3 py-2 rounded-xl border border-slate-200 break-all"></p>

            <div class="flex items-center justify-center gap-2 pt-1">
                <button type="button" id="qrModalDownloadBtn"
                    class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs flex items-center gap-1.5 shadow-sm">
                    <i class="bi bi-download"></i> Unduh PNG
                </button>
                <button type="button" id="qrModalPrintBtn"
                    class="px-4 py-2 rounded-xl bg-white hover:bg-slate-100 text-slate-700 font-bold text-xs border border-slate-200 flex items-center gap-1.5">
                    <i class="bi bi-printer"></i> Cetak
                </button>
            </div>
        </div>
    </div>

    <script>
        function filterValidatorSchools() {
            const q = (document.getElementById('validatorSchoolSearch').value || '').toLowerCase().trim();
            document.querySelectorAll('.validator-school-row').forEach(row => {
                const text = row.getAttribute('data-search') || '';
                row.style.display = text.includes(q) ? '' : 'none';
            });
        }

        function copyValidatorSurveyLink(url, btn) {
            navigator.clipboard.writeText(url).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2 text-emerald-600"></i>';
                setTimeout(() => btn.innerHTML = orig, 2000);
            });
        }

        function openValidatorQrModal(schoolName, npsn, surveyUrl) {
            const modal = document.getElementById('validatorQrModal');
            const qrApi = 'https://api.qrserver.com/v1/create-qr-code/?size=400x400&data=' + encodeURIComponent(surveyUrl);
            const qrApiHiRes = 'https://api.qrserver.com/v1/create-qr-code/?size=800x800&data=' + encodeURIComponent(surveyUrl);

            document.getElementById('qrModalSchoolName').innerText = schoolName;
            document.getElementById('qrModalImg').src = qrApi;
            document.getElementById('qrModalUrl').innerText = surveyUrl;

            document.getElementById('qrModalDownloadBtn').onclick = () => downloadQrCode(qrApiHiRes, 'qrcode-survei-' + (npsn || 'sekolah') + '.png');
            document.getElementById('qrModalPrintBtn').onclick = () => printQrCode(qrApiHiRes, schoolName, surveyUrl);

            modal.classList.remove('hidden');
        }

        function closeValidatorQrModal() {
            document.getElementById('validatorQrModal').classList.add('hidden');
        }

        function downloadQrCode(url, filename) {
            fetch(url)
                .then(res => res.blob())
                .then(blob => {
                    const blobUrl = window.URL.createObjectURL(blob);
                    const a = document.createElement('a');
                    a.style.display = 'none';
                    a.href = blobUrl;
                    a.download = filename;
                    document.body.appendChild(a);
                    a.click();
                    window.URL.revokeObjectURL(blobUrl);
                    document.body.removeChild(a);
                })
                .catch(() => window.open(url, '_blank'));
        }

        function printQrCode(qrUrl, schoolName, surveyUrl) {
            const printWindow = window.open('', '', 'width=700,height=800');
            printWindow.document.write(`
                <html>
                    <head>
                        <title>Cetak QR Code Survei - ${schoolName}</title>
                        <style>
                            body { font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; text-align: center; padding: 40px; color: #1e293b; background: #fff; }
                            .card { border: 2px solid #e2e8f0; border-radius: 24px; padding: 36px; max-width: 460px; margin: 0 auto; box-shadow: 0 4px 20px rgba(0,0,0,0.06); }
                            h2 { margin: 0 0 6px 0; color: #1e3a8a; font-size: 22px; font-weight: 800; }
                            .badge { display: inline-block; background: #eff6ff; color: #2563eb; padding: 5px 14px; border-radius: 999px; font-size: 11px; font-weight: 800; letter-spacing: 0.5px; margin-bottom: 18px; border: 1px solid #bfdbfe; }
                            img { width: 250px; height: 250px; margin: 15px auto; display: block; }
                            .instruction { font-size: 13px; color: #475569; margin-top: 18px; line-height: 1.6; font-weight: 500; }
                            .url { font-family: monospace; font-size: 12px; background: #f8fafc; padding: 10px 14px; border-radius: 10px; border: 1px solid #e2e8f0; margin-top: 15px; word-break: break-all; color: #334155; font-weight: 600; }
                        </style>
                    </head>
                    <body>
                        <div class="card">
                            <div class="badge">PLATFORM HANDAL BBLSDM KOMDIGI</div>
                            <h2>${schoolName}</h2>
                            <p style="font-size: 13px; color: #64748b; margin: 0 0 10px 0;">Kuesioner Partisipasi Siswa</p>
                            <img src="${qrUrl}" alt="QR Code Survei Siswa" />
                            <p class="instruction">Buka kamera smartphone Anda dan pindai (scan) QR Code di atas untuk mengisi survei kesiapan &amp; sekolah aman digital.</p>
                            <div class="url">${surveyUrl}</div>
                        </div>
                        <script>
                            window.onload = function() {
                                window.print();
                                setTimeout(() => window.close(), 500);
                            };
                        <\/script>
                    </body>
                </html>
            `);
            printWindow.document.close();
        }
    </script>
@endsection