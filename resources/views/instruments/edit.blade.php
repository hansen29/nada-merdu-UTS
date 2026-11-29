@extends('layouts.app')

@section('title', 'Edit Alat Musik')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('instruments.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-500 hover:text-zinc-900 transition mb-4">
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Kembali ke Alat Musik
    </a>

    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-zinc-900">Edit Alat Musik</h1>
        <p class="text-sm text-zinc-500 mt-1">Perbarui data instrumen <span class="font-medium text-zinc-700">{{ $instrument->name }}</span>.</p>
    </div>

    <form action="{{ route('instruments.update', $instrument) }}" method="POST" class="bg-white border border-zinc-200/90 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
        @csrf
        @method('PUT')

        <div class="p-6 space-y-5">
            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Nama Alat Musik</label>
                <input type="text" name="name" value="{{ old('name', $instrument->name) }}" required
                       class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Kategori</label>
                    <input type="text" name="category" value="{{ old('category', $instrument->category) }}" required
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Penempatan Ruangan (Opsional)</label>
                    <select name="room_id"
                            class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                        <option value="">-- Inventaris Umum --</option>
                        @foreach ($rooms as $room)
                            <option value="{{ $room->id }}" @selected(old('room_id', $instrument->room_id) == $room->id)>{{ $room->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Stok (Unit)</label>
                    <input type="number" name="stock" value="{{ old('stock', $instrument->stock) }}" min="0" required
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 tabular-nums focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Tarif Sewa / Jam (Rp)</label>
                    <input type="number" name="rental_rate" value="{{ old('rental_rate', $instrument->rental_rate) }}" min="0" required
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 tabular-nums focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Kondisi</label>
                    <select name="condition"
                            class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                        <option value="baik" @selected(old('condition', $instrument->condition) === 'baik')>Baik</option>
                        <option value="perlu_cek" @selected(old('condition', $instrument->condition) === 'perlu_cek')>Perlu Cek</option>
                    </select>
                </div>
            </div>
        </div>

        <div class="px-6 py-4 bg-zinc-50/80 border-t border-zinc-100 flex items-center justify-end gap-2.5">
            <a href="{{ route('instruments.index') }}"
               class="px-4 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 text-sm font-medium transition">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-zinc-900 text-white font-medium text-sm hover:bg-zinc-800 shadow-sm transition">
                Update Alat Musik
            </button>
        </div>
    </form>
</div>
@endsection