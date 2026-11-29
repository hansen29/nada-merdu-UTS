@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-zinc-900">Ringkasan Studio</h1>
        <p class="text-sm text-zinc-500 mt-1">Pantau jadwal hari ini, kesiapan ruangan, dan performa studio.</p>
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

<div class="bg-white border border-zinc-200/90 rounded-xl mb-6 grid grid-cols-2 lg:grid-cols-4 divide-y lg:divide-y-0 lg:divide-x divide-zinc-200/80">
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Jadwal Hari Ini</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">{{ $stats['today_bookings'] }}</p>
    </div>
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Menunggu Konfirmasi</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">{{ $stats['pending_bookings'] }}</p>
    </div>
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Ruangan Tersedia</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">{{ $stats['available_rooms'] }} <span class="text-sm font-normal text-zinc-400">/ {{ $stats['total_rooms'] }}</span></p>
    </div>
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Pendapatan Bulan Ini</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">Rp {{ number_format($stats['monthly_revenue'], 0, ',', '.') }}</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white border border-zinc-200/90 rounded-xl overflow-hidden">
        <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
            <h2 class="text-sm font-semibold text-zinc-900">Jadwal Mendatang</h2>
            <a href="{{ route('bookings.index') }}" class="text-xs font-medium text-zinc-500 hover:text-zinc-900 transition">Lihat semua &rarr;</a>
        </div>
        <div class="divide-y divide-zinc-100">
            @php
                $dotStyles = [
                    'pending' => 'bg-amber-500',
                    'confirmed' => 'bg-sky-500',
                    'completed' => 'bg-emerald-500',
                    'cancelled' => 'bg-rose-500',
                ];
            @endphp
            @forelse ($upcomingBookings as $booking)
                <div class="px-5 py-3.5 flex flex-wrap items-center justify-between gap-3 hover:bg-zinc-50/70 transition-colors">
                    <div class="min-w-0">
                        <div class="flex items-center gap-2">
                            <a href="{{ route('bookings.show', $booking) }}" class="text-sm font-semibold text-zinc-900 hover:underline truncate">
                                {{ $booking->customer_name }}
                            </a>
                            <span class="font-mono text-xs text-zinc-400">{{ $booking->booking_code }}</span>
                        </div>
                        <p class="text-xs text-zinc-500 mt-0.5">
                            {{ $booking->room?->name ?? '-' }}
                            @if ($booking->instruments->isNotEmpty())
                                &middot; +{{ $booking->instruments->count() }} alat sewa
                            @endif
                        </p>
                    </div>
                    <div class="flex items-center gap-5 shrink-0">
                        <div class="text-right">
                            <div class="text-xs font-medium text-zinc-900">{{ $booking->booking_date->format('d M Y') }}</div>
                            <div class="text-xs font-mono text-zinc-500">{{ $booking->start_time }}–{{ $booking->end_time }}</div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-700 capitalize w-20 justify-end">
                            <span class="w-1.5 h-1.5 rounded-full {{ $dotStyles[$booking->status] ?? 'bg-zinc-400' }}"></span>
                            {{ $booking->status }}
                        </span>
                    </div>
                </div>
            @empty
                <div class="px-5 py-10 text-center">
                    <p class="text-sm font-medium text-zinc-700">Tidak ada jadwal mendatang</p>
                    <p class="text-xs text-zinc-400 mt-1">Semua slot ruangan saat ini kosong.</p>
                </div>
            @endforelse
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white border border-zinc-200/90 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-zinc-900">Status Ruangan</h2>
                <a href="{{ route('rooms.index') }}" class="text-xs font-medium text-zinc-500 hover:text-zinc-900 transition">Kelola &rarr;</a>
            </div>
            <div class="divide-y divide-zinc-100">
                @forelse ($rooms as $room)
                    <div class="px-5 py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-sm font-medium text-zinc-900 truncate">{{ $room->name }}</div>
                            <div class="text-xs text-zinc-500 tabular-nums">Rp {{ number_format($room->hourly_rate, 0, ',', '.') }}/jam &middot; {{ $room->capacity }} org</div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-700 shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full {{ $room->status === 'available' ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            {{ $room->status === 'available' ? 'Tersedia' : 'Perawatan' }}
                        </span>
                    </div>
                @empty
                    <p class="px-5 py-6 text-xs text-zinc-400 text-center">Belum ada ruangan.</p>
                @endforelse
            </div>
        </div>

        <div class="bg-white border border-zinc-200/90 rounded-xl overflow-hidden">
            <div class="px-5 py-4 border-b border-zinc-100 flex items-center justify-between">
                <h2 class="text-sm font-semibold text-zinc-900">Alat Perlu Pengecekan</h2>
                <a href="{{ route('instruments.index') }}" class="text-xs font-medium text-zinc-500 hover:text-zinc-900 transition">Inventaris &rarr;</a>
            </div>
            <div class="divide-y divide-zinc-100">
                @forelse ($maintenanceInstruments as $instrument)
                    <div class="px-5 py-3 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <div class="text-sm font-medium text-zinc-900 truncate">{{ $instrument->name }}</div>
                            <div class="text-xs text-zinc-500">{{ $instrument->room?->name ?? 'Inventaris Umum' }}</div>
                        </div>
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-700 shrink-0">
                            <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                            Perlu Cek
                        </span>
                    </div>
                @empty
                    <p class="px-5 py-6 text-xs text-zinc-500 text-center">Semua alat musik dalam kondisi baik.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
