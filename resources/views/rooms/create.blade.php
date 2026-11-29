@extends('layouts.app')

@section('title', 'Tambah Ruangan Studio')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('rooms.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-zinc-500 hover:text-zinc-900 transition mb-4">
        <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Kembali ke Ruangan Studio
    </a>

    <div class="mb-6">
        <h1 class="text-xl sm:text-2xl font-bold tracking-tight text-zinc-900">Tambah Ruangan Studio</h1>
        <p class="text-sm text-zinc-500 mt-1">Isi detail ruangan baru untuk Studio Musik Nada Merdu.</p>
    </div>

    <form action="{{ route('rooms.store') }}" method="POST" class="bg-white border border-zinc-200/90 rounded-xl shadow-[0_1px_2px_rgba(0,0,0,0.03)] overflow-hidden">
        @csrf

        <div class="p-6 space-y-5">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Kode Ruangan</label>
                    <input type="text" name="code" value="{{ old('code') }}" placeholder="RM-04" required
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 font-mono placeholder:font-sans placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Status</label>
                    <select name="status"
                            class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                        <option value="available" @selected(old('status', 'available') === 'available')>Tersedia</option>
                        <option value="maintenance" @selected(old('status') === 'maintenance')>Perawatan</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Nama Ruangan</label>
                <input type="text" name="name" value="{{ old('name') }}" placeholder="Studio D - Podcast & Vocal" required
                       class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Kapasitas (Orang)</label>
                    <input type="number" name="capacity" value="{{ old('capacity', 6) }}" min="1" required
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 tabular-nums focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Tarif per Jam (Rp)</label>
                    <input type="number" name="hourly_rate" value="{{ old('hourly_rate', 75000) }}" min="0" required
                           class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 tabular-nums focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold text-zinc-700 mb-1.5">Deskripsi / Fasilitas</label>
                <textarea name="description" rows="3" placeholder="Contoh: Drum kit, mixer digital, mic kondensor"
                          class="w-full rounded-lg bg-white border border-zinc-300 px-3.5 py-2 text-sm text-zinc-900 placeholder:text-zinc-400 focus:outline-none focus:ring-2 focus:ring-zinc-900/10 focus:border-zinc-900 transition">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="px-6 py-4 bg-zinc-50/80 border-t border-zinc-100 flex items-center justify-end gap-2.5">
            <a href="{{ route('rooms.index') }}"
               class="px-4 py-2 rounded-lg border border-zinc-200 bg-white hover:bg-zinc-50 text-zinc-700 text-sm font-medium transition">
                Batal
            </a>
            <button type="submit"
                    class="px-4 py-2 rounded-lg bg-zinc-900 text-white font-medium text-sm hover:bg-zinc-800 shadow-sm transition">
                Simpan Ruangan
            </button>
        </div>
    </form>
</div>
@endsection