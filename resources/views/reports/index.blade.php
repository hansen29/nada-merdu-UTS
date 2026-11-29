@extends('layouts.app')

@section('title', 'Laporan Pendapatan')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-zinc-900">Laporan Pendapatan</h1>
        <p class="text-sm text-zinc-500 mt-1">Rekap transaksi confirmed &amp; completed berdasarkan rentang tanggal dan ruangan.</p>
    </div>
    <button type="button" onclick="window.print()"
            class="no-print inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-zinc-300 bg-white hover:bg-zinc-50 text-zinc-800 font-medium text-sm transition shrink-0">
        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="6 9 6 2 18 2 18 9"/>
            <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
            <rect x="6" y="14" width="12" height="8"/>
        </svg>
        Cetak Laporan
    </button>
</div>

<form method="GET" action="{{ route('reports.index') }}" class="no-print bg-white border border-zinc-200/90 rounded-xl p-4 mb-6 grid grid-cols-1 sm:grid-cols-4 gap-3 items-end">
    <div>
        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Dari Tanggal</label>
        <input type="date" name="start_date" value="{{ $startDate }}"
               class="w-full rounded-lg bg-white border border-zinc-300 px-3 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900">
    </div>
    <div>
        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Sampai Tanggal</label>
        <input type="date" name="end_date" value="{{ $endDate }}"
               class="w-full rounded-lg bg-white border border-zinc-300 px-3 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900">
    </div>
    <div>
        <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Ruangan</label>
        <select name="room_id"
                class="w-full rounded-lg bg-white border border-zinc-300 px-3 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900">
            <option value="">Semua Ruangan</option>
            @foreach ($rooms as $room)
                <option value="{{ $room->id }}" @selected((string) $roomId === (string) $room->id)>{{ $room->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="flex items-center gap-2">
        <button type="submit" class="flex-1 px-4 py-2 rounded-lg bg-zinc-900 text-white text-sm font-medium hover:bg-zinc-800 transition">
            Terapkan
        </button>
        <a href="{{ route('reports.index') }}" class="px-3 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-600 text-sm font-medium transition">
            Reset
        </a>
    </div>
</form>

<div class="bg-white border border-zinc-200/90 rounded-xl mb-6 grid grid-cols-1 sm:grid-cols-3 divide-y sm:divide-y-0 sm:divide-x divide-zinc-200/80">
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Transaksi Valid</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">{{ $summary['total_transactions'] }}</p>
    </div>
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Total Jam Terpakai</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">{{ $summary['total_hours'] }} <span class="text-sm font-normal text-zinc-400">jam</span></p>
    </div>
    <div class="px-5 py-4">
        <p class="text-xs font-medium text-zinc-500">Total Pendapatan</p>
        <p class="text-2xl font-semibold tracking-tight text-zinc-900 tabular-nums mt-1.5">Rp {{ number_format($summary['total_revenue'], 0, ',', '.') }}</p>
    </div>
</div>

@if ($roomBreakdown->isNotEmpty())
    <div class="bg-white border border-zinc-200/90 rounded-xl overflow-hidden mb-6">
        <div class="px-5 py-3.5 border-b border-zinc-100">
            <h2 class="text-sm font-semibold text-zinc-900">Ringkasan per Ruangan</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-zinc-50/80 text-zinc-500 border-b border-zinc-100 text-[11px] font-semibold uppercase tracking-wider">
                    <tr>
                        <th class="px-5 py-3">Kode</th>
                        <th class="px-5 py-3">Ruangan</th>
                        <th class="px-5 py-3 text-right">Transaksi</th>
                        <th class="px-5 py-3 text-right">Total Jam</th>
                        <th class="px-5 py-3 text-right">Pendapatan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @foreach ($roomBreakdown as $item)
                        <tr>
                            <td class="px-5 py-3 font-mono text-xs text-zinc-600">{{ $item['room_code'] }}</td>
                            <td class="px-5 py-3 font-medium text-zinc-900">{{ $item['room_name'] }}</td>
                            <td class="px-5 py-3 text-right tabular-nums text-zinc-700">{{ $item['transactions'] }}</td>
                            <td class="px-5 py-3 text-right tabular-nums text-zinc-700">{{ $item['hours'] }} jam</td>
                            <td class="px-5 py-3 text-right font-semibold tabular-nums text-zinc-900">Rp {{ number_format($item['revenue'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endif

<div class="bg-white border border-zinc-200/90 rounded-xl overflow-hidden">
    <div class="px-5 py-3.5 border-b border-zinc-100 flex items-center justify-between">
        <h2 class="text-sm font-semibold text-zinc-900">Daftar Transaksi ({{ \Illuminate\Support\Carbon::parse($startDate)->format('d M Y') }} – {{ \Illuminate\Support\Carbon::parse($endDate)->format('d M Y') }})</h2>
        <span class="text-xs text-zinc-400 tabular-nums">{{ $bookings->count() }} transaksi</span>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-zinc-50/80 text-zinc-500 border-b border-zinc-100 text-[11px] font-semibold uppercase tracking-wider">
                <tr>
                    <th class="px-5 py-3">Kode</th>
                    <th class="px-5 py-3">Tanggal</th>
                    <th class="px-5 py-3">Penyewa / Band</th>
                    <th class="px-5 py-3">Ruangan</th>
                    <th class="px-5 py-3">Durasi</th>
                    <th class="px-5 py-3">Status</th>
                    <th class="px-5 py-3 text-right">Total</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-zinc-100">
                @forelse ($bookings as $booking)
                    <tr class="hover:bg-zinc-50/70">
                        <td class="px-5 py-3 font-mono text-xs text-zinc-600">
                            <a href="{{ route('bookings.show', $booking) }}" class="hover:underline">{{ $booking->booking_code }}</a>
                        </td>
                        <td class="px-5 py-3 whitespace-nowrap text-zinc-700">{{ $booking->booking_date->format('d M Y') }}</td>
                        <td class="px-5 py-3 font-medium text-zinc-900">{{ $booking->customer_name }}</td>
                        <td class="px-5 py-3 text-zinc-700">{{ $booking->room?->name ?? '-' }}</td>
                        <td class="px-5 py-3 tabular-nums text-zinc-600">{{ $booking->duration_hours }} jam</td>
                        <td class="px-5 py-3">
                            <span class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-700 capitalize">
                                <span class="w-1.5 h-1.5 rounded-full {{ $booking->status === 'completed' ? 'bg-emerald-500' : 'bg-sky-500' }}"></span>
                                {{ $booking->status }}
                            </span>
                        </td>
                        <td class="px-5 py-3 text-right font-semibold tabular-nums text-zinc-900">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-5 py-10 text-center text-sm text-zinc-500">Tidak ada transaksi valid pada periode ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
