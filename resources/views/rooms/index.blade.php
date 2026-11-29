@extends('layouts.app')

@section('title', 'Ruangan Studio')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-zinc-900">Ruangan Studio</h1>
        <p class="text-sm text-zinc-500 mt-1">Kelola daftar ruangan latihan/recording, kapasitas, dan tarif per jam.</p>
    </div>
    @if (auth()->user()?->isAdmin())
        <a href="{{ route('rooms.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-zinc-900 text-white font-medium text-sm hover:bg-zinc-800 shadow-sm transition shrink-0">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Ruangan
        </a>
    @endif
</div>

<div class="bg-white border border-zinc-200/90 rounded-xl mb-6 grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-zinc-200/80">
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Total Ruangan</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">{{ $rooms->count() }}</p>
    </div>
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Siap Digunakan</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">{{ $rooms->where('status', 'available')->count() }}</p>
    </div>
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Dalam Perawatan</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">{{ $rooms->where('status', '!=', 'available')->count() }}</p>
    </div>
</div>

<div class="bg-white border border-zinc-200/90 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50/80 text-zinc-500 border-b border-zinc-100 text-[11px] font-semibold uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Nama Ruangan</th>
                    <th class="px-5 py-3">Kapasitas</th>
                    <th class="px-5 py-3">Tarif / Jam</th>
                    <th class="px-5 py-3">Alat Terpasang</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($rooms as $room)
                    <tr class="hover:bg-zinc-50/70 transition-colors">
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="font-mono text-xs text-zinc-600">{{ $room->code }}</span>
                        </td>
                        <td class="px-5 py-3.5">
                            <div class="font-semibold text-zinc-900">{{ $room->name }}</div>
                            @if ($room->description)
                                <div class="text-xs text-zinc-500 mt-0.5 max-w-md truncate" title="{{ $room->description }}">{{ $room->description }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-zinc-700 tabular-nums whitespace-nowrap">{{ $room->capacity }} orang</td>
                        <td class="px-5 py-3.5 font-semibold text-zinc-900 tabular-nums whitespace-nowrap">Rp {{ number_format($room->hourly_rate, 0, ',', '.') }}</td>
                        <td class="px-5 py-3.5 text-zinc-600 tabular-nums whitespace-nowrap">{{ $room->instruments_count }} jenis</td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @if ($room->status === 'available')
                                <span class="inline-flex items-center gap-2 text-xs font-medium text-zinc-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Tersedia
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 text-xs font-medium text-zinc-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Perawatan
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            @if (auth()->user()?->isAdmin())
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('rooms.edit', $room) }}"
                                       class="px-2.5 py-1.5 rounded-md border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 text-xs font-medium transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('rooms.destroy', $room) }}" method="POST" class="inline" onsubmit="return confirm('Hapus ruangan ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="px-2.5 py-1.5 rounded-md border border-transparent hover:border-rose-200 hover:bg-rose-50 text-rose-600 text-xs font-medium transition">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            @else
                                <span class="text-xs text-zinc-400">Hanya Admin</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center">
                            <p class="text-sm font-medium text-zinc-700">Belum ada data ruangan studio</p>
                            <p class="text-xs text-zinc-400 mt-1">Tambahkan ruangan pertama Anda melalui tombol Tambah Ruangan.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection