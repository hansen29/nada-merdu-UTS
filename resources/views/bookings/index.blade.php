@extends('layouts.app')

@section('title', 'Booking Studio')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-zinc-900">Booking Studio</h1>
        <p class="text-sm text-zinc-500 mt-1">Kelola jadwal sewa ruangan, durasi, status booking, dan estimasi pendapatan.</p>
    </div>
    <a href="{{ route('bookings.create') }}"
       class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-zinc-900 text-white font-medium text-sm hover:bg-zinc-800 shadow-sm transition shrink-0">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <line x1="12" y1="5" x2="12" y2="19"/>
            <line x1="5" y1="12" x2="19" y2="12"/>
        </svg>
        Buat Booking
    </a>
</div>

<div class="bg-white border border-zinc-200/90 rounded-xl mb-6 grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-zinc-200/80">
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Total Booking</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">{{ $summary['total_bookings'] }}</p>
    </div>
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Aktif / Selesai</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">{{ $summary['confirmed_count'] }}</p>
    </div>
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Pendapatan Tercatat</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</p>
    </div>
</div>

<div class="bg-white border border-zinc-200/90 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
    <div class="px-5 py-4 border-b border-zinc-100 space-y-3">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="inline-flex flex-wrap items-center gap-1 bg-zinc-100/90 p-1 rounded-lg text-xs">
                @php $queryBase = request()->only(['search', 'date']); @endphp
                <a href="{{ route('bookings.index', $queryBase) }}"
                   class="px-3 py-1.5 rounded-md font-medium transition {{ !request('status') ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900' }}">
                    Semua
                </a>
                <a href="{{ route('bookings.index', array_merge($queryBase, ['status' => 'pending'])) }}"
                   class="px-3 py-1.5 rounded-md font-medium transition {{ request('status') === 'pending' ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900' }}">
                    Pending
                </a>
                <a href="{{ route('bookings.index', array_merge($queryBase, ['status' => 'confirmed'])) }}"
                   class="px-3 py-1.5 rounded-md font-medium transition {{ request('status') === 'confirmed' ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900' }}">
                    Confirmed
                </a>
                <a href="{{ route('bookings.index', array_merge($queryBase, ['status' => 'completed'])) }}"
                   class="px-3 py-1.5 rounded-md font-medium transition {{ request('status') === 'completed' ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900' }}">
                    Completed
                </a>
                <a href="{{ route('bookings.index', array_merge($queryBase, ['status' => 'cancelled'])) }}"
                   class="px-3 py-1.5 rounded-md font-medium transition {{ request('status') === 'cancelled' ? 'bg-white text-zinc-900 shadow-sm' : 'text-zinc-600 hover:text-zinc-900' }}">
                    Cancelled
                </a>
            </div>
            <span class="text-xs text-zinc-400 font-medium tabular-nums">{{ $bookings->count() }} data ditampilkan</span>
        </div>

        <form method="GET" action="{{ route('bookings.index') }}" class="flex flex-wrap items-center gap-2">
            @if (request('status'))
                <input type="hidden" name="status" value="{{ request('status') }}">
            @endif
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari kode, nama band, atau telepon..."
                   class="flex-1 min-w-[200px] rounded-lg bg-white border border-zinc-200 px-3 py-1.5 text-xs text-zinc-900 placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900">
            <input type="date" name="date" value="{{ request('date') }}"
                   class="rounded-lg bg-white border border-zinc-200 px-3 py-1.5 text-xs text-zinc-700 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900">
            <button type="submit" class="px-3 py-1.5 rounded-lg bg-zinc-900 text-white text-xs font-medium hover:bg-zinc-800 transition">
                Cari
            </button>
            @if (request()->anyFilled(['search', 'date', 'status']))
                <a href="{{ route('bookings.index') }}" class="px-2.5 py-1.5 rounded-lg border border-zinc-200 text-xs text-zinc-600 hover:bg-zinc-50 transition">
                    Reset
                </a>
            @endif
        </form>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50/80 text-zinc-500 border-b border-zinc-100 text-[11px] font-semibold uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Penyewa / Band</th>
                    <th class="px-5 py-3">Ruangan</th>
                    <th class="px-5 py-3">Jadwal</th>
                    <th class="px-5 py-3">Total</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($bookings as $booking)
                    @php
                        $dotStyles = [
                            'pending' => 'bg-amber-500',
                            'confirmed' => 'bg-sky-500',
                            'completed' => 'bg-emerald-500',
                            'cancelled' => 'bg-rose-500',
                        ];
                    @endphp
                    <tr class="hover:bg-zinc-50/70 transition-colors">
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <a href="{{ route('bookings.show', $booking) }}" class="font-mono text-xs text-zinc-700 hover:text-zinc-900 hover:underline">
                                {{ $booking->booking_code }}
                            </a>
                        </td>
                        <td class="px-5 py-3.5">
                            <a href="{{ route('bookings.show', $booking) }}" class="font-semibold text-zinc-900 hover:underline">{{ $booking->customer_name }}</a>
                            <div class="text-xs text-zinc-500 mt-0.5">{{ $booking->phone }}</div>
                            @if ($booking->notes)
                                <div class="text-xs text-zinc-400 mt-1 max-w-xs truncate" title="{{ $booking->notes }}">{{ $booking->notes }}</div>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 text-zinc-700 whitespace-nowrap">
                            <div>{{ $booking->room?->name ?? '-' }}</div>
                            @if ($booking->instruments->isNotEmpty())
                                <div class="text-xs text-zinc-400 mt-0.5">+ {{ $booking->instruments->count() }} alat sewa</div>
                            @endif
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <div class="text-zinc-900 font-medium">{{ $booking->booking_date->format('d M Y') }}</div>
                            <div class="text-xs text-zinc-500 font-mono mt-0.5">{{ $booking->start_time }}–{{ $booking->end_time }} &middot; {{ $booking->duration_hours }} jam</div>
                        </td>
                        <td class="px-5 py-3.5 font-semibold text-zinc-900 tabular-nums whitespace-nowrap">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>
                        <td class="px-5 py-3.5 whitespace-nowrap">
                            <span class="inline-flex items-center gap-2 text-xs font-medium text-zinc-700 capitalize">
                                <span class="w-1.5 h-1.5 rounded-full {{ $dotStyles[$booking->status] ?? 'bg-zinc-400' }}"></span>
                                {{ $booking->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3.5 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                @if ($booking->status === 'pending')
                                    <form action="{{ route('bookings.status', $booking) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="confirmed">
                                        <button type="submit" class="px-2.5 py-1.5 rounded-md bg-zinc-900 hover:bg-zinc-800 text-white text-xs font-medium transition">
                                            Konfirmasi
                                        </button>
                                    </form>
                                @elseif ($booking->status === 'confirmed')
                                    <form action="{{ route('bookings.status', $booking) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="completed">
                                        <button type="submit" class="px-2.5 py-1.5 rounded-md border border-zinc-300 bg-white hover:bg-zinc-50 text-zinc-800 text-xs font-medium transition">
                                            Selesai
                                        </button>
                                    </form>
                                @endif
                                <a href="{{ route('bookings.show', $booking) }}"
                                   class="px-2.5 py-1.5 rounded-md border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 text-xs font-medium transition">
                                    Detail
                                </a>
                                <a href="{{ route('bookings.edit', $booking) }}"
                                   class="px-2.5 py-1.5 rounded-md border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 text-xs font-medium transition">
                                    Edit
                                </a>
                                <form action="{{ route('bookings.destroy', $booking) }}" method="POST" class="inline" onsubmit="return confirm('Hapus data booking ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="px-2.5 py-1.5 rounded-md border border-transparent hover:border-rose-200 hover:bg-rose-50 text-rose-600 text-xs font-medium transition">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-12 text-center">
                            <p class="text-sm font-medium text-zinc-700">Belum ada data booking studio</p>
                            <p class="text-xs text-zinc-400 mt-1">Klik tombol Buat Booking untuk menambahkan jadwal baru.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection