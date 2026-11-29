@extends('layouts.app')

@section('title', 'Alat Musik')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-zinc-900">Alat Musik & Inventaris</h1>
        <p class="text-sm text-zinc-500 mt-1">Kelola stok instrumen, penempatan ruangan, kondisi, dan tarif sewa tambahan.</p>
    </div>
    @if (auth()->user()?->isAdmin())
        <a href="{{ route('instruments.create') }}"
           class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-zinc-900 text-white font-medium text-sm hover:bg-zinc-800 shadow-sm transition shrink-0">
            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <line x1="12" y1="5" x2="12" y2="19"/>
                <line x1="5" y1="12" x2="19" y2="12"/>
            </svg>
            Tambah Alat Musik
        </a>
    @endif
</div>

<div class="bg-white border border-zinc-200/90 rounded-xl mb-6 grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-zinc-200/80">
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Jenis Alat Musik</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">{{ $instruments->count() }}</p>
    </div>
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Total Unit Stok</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">{{ $instruments->sum('stock') }}</p>
    </div>
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Perlu Pengecekan</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">{{ $instruments->where('condition', '!=', 'baik')->count() }}</p>
    </div>
</div>

<div class="bg-white border border-zinc-200/90 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50/80 text-zinc-500 border-b border-zinc-100 text-[11px] font-semibold uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3">Nama Alat</th>
                    <th class="px-5 py-3">Kategori</th>
                    <th class="px-5 py-3">Ruangan</th>
                    <th class="px-5 py-3">Stok</th>
                    <th class="px-5 py-3">Tarif Sewa / Jam</th>
                    <th class="px-5 py-3">Kondisi</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($instruments as $instrument)
                    <tr class="hover:bg-zinc-50/70 transition-colors">
                        <td class="px-5 py-3.5 font-semibold text-zinc-900 whitespace-nowrap">{{ $instrument->name }}</td>
                        <td class="px-5 py-3.5 text-zinc-600 whitespace-nowrap">{{ $instrument->category }}</td>
                        <td class="px-5 py-3.5 text-zinc-700 whitespace-nowrap">{{ $instrument->room?->name ?? 'Inventaris Umum' }}</td>
                        <td class="px-5 py-3.5 text-zinc-700 tabular-nums whitespace-nowrap">{{ $instrument->stock }} unit</td>
                        <td class="px-5 py-3.5 tabular-nums whitespace-nowrap">
                            @if ($instrument->rental_rate === 0)
                                <span class="text-zinc-500">Termasuk Paket</span>
                            @else
                                <span class="font-semibold text-zinc-900">Rp {{ number_format($instrument->rental_rate, 0, ',', '.') }}</span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            @if ($instrument->condition === 'baik')
                                <span class="inline-flex items-center gap-2 text-xs font-medium text-zinc-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Baik
                                </span>
                            @else
                                <span class="inline-flex items-center gap-2 text-xs font-medium text-zinc-700">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                    Perlu Cek
                                </span>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            @if (auth()->user()?->isAdmin())
                                <div class="inline-flex items-center gap-1.5">
                                    <a href="{{ route('instruments.edit', $instrument) }}"
                                       class="px-2.5 py-1.5 rounded-md border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 text-xs font-medium transition">
                                        Edit
                                    </a>
                                    <form action="{{ route('instruments.destroy', $instrument) }}" method="POST" class="inline" onsubmit="return confirm('Hapus alat musik ini?')">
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
                            <p class="text-sm font-medium text-zinc-700">Belum ada data alat musik</p>
                            <p class="text-xs text-zinc-400 mt-1">Tambahkan inventaris studio melalui tombol Tambah Alat Musik.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection