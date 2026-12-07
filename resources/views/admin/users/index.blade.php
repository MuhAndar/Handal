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
                            <th class="px-6 py-4 text-xs font-bold text-slate-500 uppercase text-right">Terdaftar</th>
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
                                <td class="px-6 py-4 text-right text-xs text-slate-500">
                                    {{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-slate-400 text-sm">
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
@endsection
