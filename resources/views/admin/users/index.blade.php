@extends('layouts.admin')

@section('title', 'Daftar Semua Pengguna - Admin Handal')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <header class="mb-8 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h1 class="text-3xl font-black text-slate-900 tracking-tight">Daftar Semua Pengguna</h1>
                <p class="text-slate-500 text-sm mt-1">Pantau seluruh akun Admin, Validator, dan Sekolah yang terdaftar di sistem.</p>
            </div>
            <form method="GET" action="{{ route('admin.users.index') }}" class="flex items-center gap-2">
                <input type="hidden" name="role" value="{{ $role }}">
                <div class="relative">
                    <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400"></i>
                    <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, email, NPSN..."
                        class="pl-10 pr-4 py-2.5 bg-white border border-slate-200 rounded-xl text-sm focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20 w-64">
                </div>
                <button type="submit" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-sm transition-colors">
                    Cari
                </button>
            </form>
        </header>

        {{-- FLASH NOTIFICATIONS --}}
        @if (session('success'))
            <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800 flex items-center gap-3 shadow-sm">
                <i class="bi bi-check-circle-fill text-lg text-emerald-600"></i>
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm font-semibold text-rose-800 flex items-center gap-3 shadow-sm">
                <i class="bi bi-exclamation-triangle-fill text-lg text-rose-600"></i>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        @if (session('reset_password_result'))
            @php $res = session('reset_password_result'); @endphp
            <div class="mb-6 rounded-2xl border border-blue-200 bg-gradient-to-br from-blue-50 via-white to-indigo-50 p-5 shadow-md">
                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div>
                        <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-black bg-blue-600 text-white uppercase tracking-wider mb-2">
                            <i class="bi bi-key-fill"></i> Password Baru Dibuat
                        </span>
                        <h3 class="text-base font-black text-slate-800">{{ $res['name'] }} <span class="text-xs font-semibold text-slate-500">({{ $res['email'] }})</span></h3>
                        <p class="text-xs text-slate-600 mt-1">Salin password sementara ini sekarang. Password tidak ditampilkan lagi setelah halaman dimuat ulang.</p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2">
                        <code id="generatedResetPassword" class="px-4 py-2 rounded-xl bg-slate-900 text-emerald-300 font-mono font-bold text-sm tracking-wider select-all">
                            {{ $res['password'] }}
                        </code>
                        <button type="button" onclick="copyResetPassword('{{ $res['password'] }}', this)"
                            class="px-3.5 py-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-sm transition-colors inline-flex items-center gap-1.5">
                            <i class="bi bi-clipboard"></i> Salin Password
                        </button>
                        @php
                            $waText = urlencode("Halo {$res['name']},\nBerikut kredensial login HANDAL Anda yang telah direset:\nEmail: {$res['email']}\nPassword Baru: {$res['password']}\nSilakan login di " . route('login'));
                        @endphp
                        <a href="https://wa.me/?text={{ $waText }}" target="_blank"
                            class="px-3.5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-sm transition-colors inline-flex items-center gap-1.5">
                            <i class="bi bi-whatsapp"></i> Kirim WA
                        </a>
                    </div>
                </div>
            </div>
        @endif

        {{-- FILTER ROLE --}}
        <div class="flex flex-wrap items-center gap-2 mb-6">
            @php
                $tabs = [
                    'all' => ['label' => 'Semua Pengguna', 'count' => $counts['all']],
                    'school' => ['label' => 'Sekolah', 'count' => $counts['school']],
                    'validator' => ['label' => 'Validator', 'count' => $counts['validator']],
                    'admin' => ['label' => 'Admin', 'count' => $counts['admin']],
                ];
            @endphp
            @foreach ($tabs as $key => $tab)
                <a href="{{ route('admin.users.index', ['role' => $key, 'search' => $search]) }}"
                    class="px-4 py-2 rounded-xl text-xs font-bold border transition-all inline-flex items-center gap-2
                    {{ $role === $key ? 'bg-blue-600 text-white border-blue-600 shadow-sm' : 'bg-white text-slate-600 border-slate-200 hover:bg-slate-50' }}">
                    <span>{{ $tab['label'] }}</span>
                    <span class="px-2 py-0.5 rounded-full text-[10px] {{ $role === $key ? 'bg-white/20 text-white' : 'bg-slate-100 text-slate-600' }}">
                        {{ $tab['count'] }}
                    </span>
                </a>
            @endforeach
        </div>

        {{-- TABEL PENGGUNA --}}
        <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left">
                    <thead class="bg-slate-50 border-b border-slate-200">
                        <tr>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Nama &amp; Email</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase text-center">Peran</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Sekolah / Instansi</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase text-center">Status</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase">Terdaftar</th>
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($users as $u)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-full flex items-center justify-center font-black text-xs flex-shrink-0
                                            {{ $u->role === 'admin' ? 'bg-amber-100 text-amber-700' : ($u->role === 'validator' ? 'bg-emerald-100 text-emerald-700' : 'bg-blue-100 text-blue-700') }}">
                                            {{ strtoupper(substr($u->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-800 text-sm">{{ $u->name }}</p>
                                            <p class="text-xs text-slate-500">{{ $u->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold uppercase tracking-wider
                                        {{ $u->role === 'admin' ? 'bg-amber-50 text-amber-700 border border-amber-200' : ($u->role === 'validator' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-blue-50 text-blue-700 border border-blue-200') }}">
                                        {{ $u->role }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    @if ($u->school)
                                        <p class="font-semibold text-slate-700 text-sm">{{ $u->school->name }}</p>
                                        <p class="text-xs text-slate-400 font-mono">{{ $u->school->jenjang }} &bull; NPSN: {{ $u->school->npsn }}</p>
                                    @else
                                        <span class="text-xs text-slate-400 italic">-</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    @if ($u->status === 'active')
                                        <span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">
                                            Aktif
                                        </span>
                                    @else
                                        <span class="px-2.5 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200 text-xs font-bold">
                                            {{ ucfirst($u->status ?? 'pending') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-xs text-slate-500 whitespace-nowrap">
                                    {{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="inline-grid grid-cols-2 gap-1.5 w-[212px]">
                                        @if ($u->school)
                                            <button type="button"
                                                onclick="openSchoolDetailModal({{ Js::from([
                                                    'name' => $u->school->name,
                                                    'npsn' => $u->school->npsn,
                                                    'jenjang' => $u->school->jenjang,
                                                    'address' => $u->school->address,
                                                    'respondents' => $u->school->student_respondents_count ?? 0,
                                                    'score' => number_format($u->school->current_score ?? 0, 1),
                                                    'email' => $u->email,
                                                ]) }})"
                                                title="Detail Sekolah"
                                                class="w-full px-2.5 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] border border-slate-200 transition-colors inline-flex items-center justify-center gap-1 whitespace-nowrap">
                                                <i class="bi bi-building"></i> Detail
                                            </button>
                                        @endif

                                        <form action="{{ route('admin.users.reset_password', $u->id) }}" method="POST" class="w-full"
                                            onsubmit="event.preventDefault(); handalConfirmForm(this, 'Buat password baru secara acak untuk {{ addslashes($u->name) }}? Password lama tidak akan berlaku lagi.', 'Reset Password Pengguna?', 'warning');">
                                            @csrf
                                            <button type="submit" title="Generate Password Baru"
                                                class="w-full px-2.5 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-[11px] border border-blue-200 transition-colors inline-flex items-center justify-center gap-1 whitespace-nowrap">
                                                <i class="bi bi-key-fill"></i> Reset PW
                                            </button>
                                        </form>

                                        @if ($u->id !== Auth::id())
                                            <form action="{{ route('admin.users.toggle_status', $u->id) }}" method="POST" class="w-full"
                                                onsubmit="event.preventDefault(); handalConfirmForm(this, '{{ $u->status === 'active' ? 'Nonaktifkan' : 'Aktifkan kembali' }} akun {{ addslashes($u->name) }}?', 'Ubah Status Akun?', '{{ $u->status === 'active' ? 'warning' : 'info' }}');">
                                                @csrf
                                                <button type="submit"
                                                    title="{{ $u->status === 'active' ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}"
                                                    class="w-full px-2.5 py-1.5 rounded-lg font-bold text-[11px] border transition-colors inline-flex items-center justify-center gap-1 whitespace-nowrap
                                                    {{ $u->status === 'active'
                                                        ? 'bg-amber-50 hover:bg-amber-100 text-amber-700 border-amber-200'
                                                        : 'bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border-emerald-200' }}">
                                                    <i class="bi {{ $u->status === 'active' ? 'bi-pause-circle' : 'bi-play-circle-fill' }}"></i>
                                                    {{ $u->status === 'active' ? 'Nonaktifkan' : 'Aktifkan' }}
                                                </button>
                                            </form>

                                            <form action="{{ route('admin.users.destroy', $u->id) }}" method="POST" class="w-full"
                                                onsubmit="event.preventDefault(); handalConfirmForm(this, 'Hapus permanen akun {{ addslashes($u->name) }} beserta seluruh data terkait? Tindakan ini tidak dapat dibatalkan.', 'Hapus Pengguna?', 'danger');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" title="Hapus Pengguna"
                                                    class="w-full px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-[11px] border border-rose-200 transition-colors inline-flex items-center justify-center gap-1 whitespace-nowrap">
                                                    <i class="bi bi-trash3-fill"></i> Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400 text-sm">
                                    Tidak ada data pengguna yang cocok.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>

    {{-- MODAL DETAIL SEKOLAH --}}
    <div id="schoolDetailModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-900/60 backdrop-blur-xs p-4">
        <div class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl border border-slate-200">
            <div class="flex items-start justify-between gap-3 pb-3 mb-4 border-b border-slate-100">
                <div>
                    <span class="text-[10px] font-extrabold uppercase tracking-widest text-blue-600">Profil Sekolah</span>
                    <h3 id="sdName" class="text-lg font-black text-slate-800 leading-snug">-</h3>
                </div>
                <button type="button" onclick="closeSchoolDetailModal()" class="text-slate-400 hover:text-slate-700 p-1">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
            <div class="space-y-3 text-sm">
                <div class="flex justify-between gap-4 py-1.5 border-b border-slate-100">
                    <span class="text-slate-500">NPSN</span>
                    <span id="sdNpsn" class="font-mono font-bold text-slate-800">-</span>
                </div>
                <div class="flex justify-between gap-4 py-1.5 border-b border-slate-100">
                    <span class="text-slate-500">Jenjang</span>
                    <span id="sdJenjang" class="font-bold text-slate-800">-</span>
                </div>
                <div class="flex justify-between gap-4 py-1.5 border-b border-slate-100">
                    <span class="text-slate-500">Email Akun</span>
                    <span id="sdEmail" class="font-medium text-slate-700">-</span>
                </div>
                <div class="flex justify-between gap-4 py-1.5 border-b border-slate-100">
                    <span class="text-slate-500">Responden Siswa</span>
                    <span id="sdRespondents" class="font-bold text-indigo-600">-</span>
                </div>
                <div class="flex justify-between gap-4 py-1.5 border-b border-slate-100">
                    <span class="text-slate-500">Skor Saat Ini</span>
                    <span id="sdScore" class="font-black text-emerald-600">-</span>
                </div>
                <div class="pt-1">
                    <span class="text-slate-500 block mb-1">Alamat</span>
                    <p id="sdAddress" class="text-xs text-slate-700 bg-slate-50 p-3 rounded-xl border border-slate-100">-</p>
                </div>
            </div>
            <div class="mt-5 flex justify-end">
                <button type="button" onclick="closeSchoolDetailModal()"
                    class="px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white text-xs font-bold transition-colors">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <script>
        function copyResetPassword(pw, btn) {
            navigator.clipboard.writeText(pw).then(() => {
                const orig = btn.innerHTML;
                btn.innerHTML = '<i class="bi bi-check2"></i> Tersalin';
                setTimeout(() => { btn.innerHTML = orig; }, 1800);
            });
        }

        function openSchoolDetailModal(data) {
            document.getElementById('sdName').innerText = data.name || '-';
            document.getElementById('sdNpsn').innerText = data.npsn || '-';
            document.getElementById('sdJenjang').innerText = data.jenjang || '-';
            document.getElementById('sdEmail').innerText = data.email || '-';
            document.getElementById('sdRespondents').innerText = (data.respondents ?? 0) + ' Siswa';
            document.getElementById('sdScore').innerText = data.score ?? '0.0';
            document.getElementById('sdAddress').innerText = data.address || '-';
            const modal = document.getElementById('schoolDetailModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeSchoolDetailModal() {
            const modal = document.getElementById('schoolDetailModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection
