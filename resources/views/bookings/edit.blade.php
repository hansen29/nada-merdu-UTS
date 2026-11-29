@extends('layouts.app')

@section('title', 'Edit Booking Studio')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('bookings.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-500 hover:text-zinc-900 transition mb-4">
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Kembali ke Booking Studio
    </a>

    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-zinc-900">Edit Booking Studio</h1>
        <p class="text-sm text-zinc-500 mt-1">Perbarui detail booking <span class="font-mono text-zinc-700">{{ $booking->booking_code }}</span>.</p>
    </div>

    <form action="{{ route('bookings.update', $booking) }}" method="POST" class="bg-white border border-zinc-200/90 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
        @csrf
        @method('PUT')

        @php
            $attachedQuantities = $booking->instruments->pluck('pivot.quantity', 'id')->toArray();
        @endphp

        <div class="p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Kode Booking</label>
                    <input type="text" name="booking_code" value="{{ old('booking_code', $booking->booking_code) }}" required
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 font-mono focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Ruangan Studio</label>
                    <select name="room_id" id="room_id" required
                            class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" data-rate="{{ $room->hourly_rate }}" @selected(old('room_id', $booking->room_id) == $room->id)>
                                {{ $room->name }} (Rp {{ number_format($room->hourly_rate, 0, ',', '.') }}/jam)
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Nama Penyewa / Band</label>
                    <input type="text" name="customer_name" value="{{ old('customer_name', $booking->customer_name) }}" required
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">No. Telepon / WA</label>
                    <input type="text" name="phone" value="{{ old('phone', $booking->phone) }}" required
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Tanggal</label>
                    <input type="date" name="booking_date" value="{{ old('booking_date', $booking->booking_date->format('Y-m-d')) }}" required
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Jam Mulai</label>
                    <input type="time" name="start_time" value="{{ old('start_time', substr($booking->start_time, 0, 5)) }}" required
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 font-mono focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Durasi (Jam)</label>
                    <input type="number" name="duration_hours" id="duration_hours" value="{{ old('duration_hours', $booking->duration_hours) }}" min="1" max="24" required
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 tabular-nums focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>
            </div>

            @if ($instruments->isNotEmpty())
                <div class="pt-1">
                    <label class="block text-xs font-semibold text-zinc-700 mb-1">Sewa Alat Musik Tambahan (Opsional)</label>
                    <p class="text-xs text-zinc-400 mb-2.5">Sesuaikan jumlah unit alat tambahan yang disewa.</p>
                    <div class="border border-zinc-200 rounded-lg divide-y divide-zinc-100">
                        @foreach ($instruments as $instrument)
                            <div class="px-3.5 py-2.5 flex items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-sm font-medium text-zinc-900 truncate">{{ $instrument->name }}</div>
                                    <div class="text-xs text-zinc-500">
                                        {{ $instrument->category }} &middot; Stok {{ $instrument->stock }} &middot;
                                        @if ($instrument->rental_rate === 0)
                                            Termasuk paket
                                        @else
                                            Rp {{ number_format($instrument->rental_rate, 0, ',', '.') }}/jam
                                        @endif
                                    </div>
                                </div>
                                <input type="number"
                                       name="instruments[{{ $instrument->id }}]"
                                       value="{{ old('instruments.'.$instrument->id, $attachedQuantities[$instrument->id] ?? 0) }}"
                                       min="0"
                                       max="{{ $instrument->stock }}"
                                       data-instrument-rate="{{ $instrument->rental_rate }}"
                                       class="instrument-qty w-20 rounded-md bg-white border border-zinc-300 px-2.5 py-1.5 text-sm text-right tabular-nums text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900">
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Status Booking</label>
                <select name="status"
                        class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                    <option value="pending" @selected(old('status', $booking->status) === 'pending')>Pending</option>
                    <option value="confirmed" @selected(old('status', $booking->status) === 'confirmed')>Confirmed</option>
                    <option value="completed" @selected(old('status', $booking->status) === 'completed')>Completed</option>
                    <option value="cancelled" @selected(old('status', $booking->status) === 'cancelled')>Cancelled</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Catatan</label>
                <textarea name="notes" rows="3"
                          class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">{{ old('notes', $booking->notes) }}</textarea>
            </div>

            <div class="rounded-lg bg-zinc-50 border border-zinc-200/80 px-4 py-3 flex items-center justify-between">
                <span class="text-xs font-medium text-zinc-500">Estimasi Total Biaya</span>
                <span id="estimated-total" class="text-base font-bold text-zinc-900 tabular-nums">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</span>
            </div>
        </div>

        <div class="px-6 py-4 bg-zinc-50/80 border-t border-zinc-100 flex items-center justify-end gap-2.5">
            <a href="{{ route('bookings.index') }}"
               class="px-4 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 text-sm font-medium transition">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-zinc-900 text-white font-medium text-sm hover:bg-zinc-800 shadow-sm transition">
                Update Booking
            </button>
        </div>
    </form>
</div>

<script>
    (function () {
        const roomSelect = document.getElementById('room_id');
        const durationInput = document.getElementById('duration_hours');
        const qtyInputs = document.querySelectorAll('.instrument-qty');
        const output = document.getElementById('estimated-total');

        function recalculate() {
            const selectedOption = roomSelect.options[roomSelect.selectedIndex];
            const roomRate = parseInt(selectedOption?.dataset.rate || '0', 10);
            const duration = Math.max(1, parseInt(durationInput.value || '1', 10));
            let total = roomRate * duration;

            qtyInputs.forEach((input) => {
                const qty = Math.max(0, parseInt(input.value || '0', 10));
                const rate = parseInt(input.dataset.instrumentRate || '0', 10);
                total += qty * rate * duration;
            });

            output.textContent = 'Rp ' + total.toLocaleString('id-ID');
        }

        roomSelect.addEventListener('change', recalculate);
        durationInput.addEventListener('input', recalculate);
        qtyInputs.forEach((input) => input.addEventListener('input', recalculate));
        recalculate();
    })();
</script>
@endsection