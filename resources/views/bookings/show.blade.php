@extends('layouts.app')

@section('title', 'Detail Booking '.$booking->booking_code)

@section('content')
<div class="max-w-3xl">
    <div class="no-print flex flex-wrap items-center justify-between gap-3 mb-5">
        <a href="{{ route('bookings.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-500 hover:text-zinc-900 transition">
            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                <polyline points="15 18 9 12 15 6"/>
            </svg>
            Kembali ke Booking Studio
        </a>
        <div class="flex items-center gap-2">
            <a href="{{ route('bookings.edit', $booking) }}"
               class="px-3.5 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 text-xs font-medium transition">
                Edit Booking
            </a>
            <button type="button" onclick="window.print()"
                    class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-lg bg-zinc-900 text-white hover:bg-zinc-800 text-xs font-medium transition">
                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="6 9 6 2 18 2 18 9"/>
                    <path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/>
                    <rect x="6" y="14" width="12" height="8"/>
                </svg>
                Cetak Struk
            </button>
        </div>
    </div>

    <div class="bg-white border border-zinc-200/90 rounded-xl overflow-hidden">
        @php
            $dotStyles = [
                'pending' => 'bg-amber-500',
                'confirmed' => 'bg-sky-500',
                'completed' => 'bg-emerald-500',
                'cancelled' => 'bg-rose-500',
            ];
        @endphp

        <div class="px-6 py-5 border-b border-zinc-100 flex flex-wrap items-start justify-between gap-4">
            <div>
                <p class="text-xs font-medium text-zinc-400 uppercase tracking-wider">Struk Booking Studio</p>
                <h1 class="text-xl font-bold tracking-tight text-zinc-900 mt-1">Nada Merdu Studio</h1>
                <p class="text-xs font-mono text-zinc-500 mt-0.5">{{ $booking->booking_code }}</p>
            </div>
            <span class="inline-flex items-center gap-2 text-xs font-medium text-zinc-700 capitalize">
                <span class="w-2 h-2 rounded-full {{ $dotStyles[$booking->status] ?? 'bg-zinc-400' }}"></span>
                {{ $booking->status }}
            </span>
        </div>

        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6 border-b border-zinc-100 text-sm">
            <div class="space-y-2.5">
                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Informasi Penyewa</p>
                <div>
                    <p class="text-xs text-zinc-500">Nama Penyewa / Band</p>
                    <p class="font-semibold text-zinc-900">{{ $booking->customer_name }}</p>
                </div>
                <div>
                    <p class="text-xs text-zinc-500">No. Telepon / WA</p>
                    <p class="font-mono text-xs text-zinc-700">{{ $booking->phone }}</p>
                </div>
            </div>
            <div class="space-y-2.5">
                <p class="text-xs font-semibold uppercase tracking-wider text-zinc-400">Jadwal Sesi</p>
                <div>
                    <p class="text-xs text-zinc-500">Ruangan</p>
                    <p class="font-semibold text-zinc-900">{{ $booking->room?->name ?? '-' }}</p>
                </div>
                <div>
                    <p class="text-xs text-zinc-500">Tanggal &amp; Jam</p>
                    <p class="text-zinc-900">{{ $booking->booking_date->format('d M Y') }} &middot; <span class="font-mono text-xs">{{ $booking->start_time }}–{{ $booking->end_time }} ({{ $booking->duration_hours }} jam)</span></p>
                </div>
            </div>
        </div>

        <div class="p-6">
            <p class="text-xs font-semibold uppercase tracking-wider text-zinc-400 mb-3">Rincian Biaya</p>
            <table class="w-full text-sm">
                <tbody class="divide-y divide-zinc-100">
                    <tr>
                        <td class="py-2.5 text-zinc-900">
                            Sewa {{ $booking->room?->name ?? 'Ruangan' }}
                            <span class="text-xs text-zinc-500 block">Rp {{ number_format($booking->room?->hourly_rate ?? 0, 0, ',', '.') }}/jam &times; {{ $booking->duration_hours }} jam</span>
                        </td>
                        <td class="py-2.5 text-right font-medium text-zinc-900 tabular-nums">
                            Rp {{ number_format($booking->room_subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                    @foreach ($booking->instruments as $instrument)
                        <tr>
                            <td class="py-2.5 text-zinc-900">
                                {{ $instrument->name }} <span class="text-xs text-zinc-500">({{ $instrument->pivot->quantity }} unit)</span>
                                <span class="text-xs text-zinc-500 block">
                                    @if ((int) $instrument->pivot->rate_per_hour === 0)
                                        Termasuk paket
                                    @else
                                        Rp {{ number_format($instrument->pivot->rate_per_hour, 0, ',', '.') }}/jam &times; {{ $instrument->pivot->quantity }} unit &times; {{ $booking->duration_hours }} jam
                                    @endif
                                </span>
                            </td>
                            <td class="py-2.5 text-right font-medium text-zinc-900 tabular-nums">
                                Rp {{ number_format((int) $instrument->pivot->rate_per_hour * (int) $instrument->pivot->quantity * (int) $booking->duration_hours, 0, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr class="border-t border-zinc-200">
                        <td class="pt-4 font-semibold text-zinc-900">Total Pembayaran</td>
                        <td class="pt-4 text-right text-lg font-bold text-zinc-900 tabular-nums">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>
                    </tr>
                </tfoot>
            </table>

            @if ($booking->notes)
                <div class="mt-5 pt-4 border-t border-zinc-100">
                    <p class="text-xs font-semibold text-zinc-500">Catatan</p>
                    <p class="text-sm text-zinc-700 mt-1">{{ $booking->notes }}</p>
                </div>
            @endif
        </div>

        <div class="no-print px-6 py-4 bg-zinc-50/80 border-t border-zinc-100 flex flex-wrap items-center justify-between gap-3">
            <span class="text-xs text-zinc-500">Ubah status cepat:</span>
            <div class="flex flex-wrap items-center gap-2">
                @if ($booking->status === 'pending')
                    <form action="{{ route('bookings.status', $booking) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="confirmed">
                        <button type="submit" class="px-3 py-1.5 rounded-md bg-zinc-900 text-white hover:bg-zinc-800 text-xs font-medium transition">
                            Konfirmasi Booking
                        </button>
                    </form>
                @endif
                @if (in_array($booking->status, ['pending', 'confirmed']))
                    <form action="{{ route('bookings.status', $booking) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="px-3 py-1.5 rounded-md border border-zinc-300 bg-white hover:bg-zinc-50 text-zinc-800 text-xs font-medium transition">
                            Tandai Selesai
                        </button>
                    </form>
                    <form action="{{ route('bookings.status', $booking) }}" method="POST" onsubmit="return confirm('Batalkan booking ini?')">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="cancelled">
                        <button type="submit" class="px-3 py-1.5 rounded-md border border-transparent hover:border-rose-200 hover:bg-rose-50 text-rose-600 text-xs font-medium transition">
                            Batalkan
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
