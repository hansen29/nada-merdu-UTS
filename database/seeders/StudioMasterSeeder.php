<?php

namespace Database\Seeders;

use App\Models\Instrument;
use App\Models\Room;
use Illuminate\Database\Seeder;

class StudioMasterSeeder extends Seeder
{
    public function run(): void
    {
        $studioA = Room::updateOrCreate(
            ['code' => 'RM-01'],
            [
                'name' => 'Studio A - Live Band',
                'capacity' => 8,
                'hourly_rate' => 85000,
                'status' => 'available',
                'description' => 'Ruang latihan utama full set drum, 2 amp gitar, 1 amp bass, dan mixer.',
            ]
        );

        $studioB = Room::updateOrCreate(
            ['code' => 'RM-02'],
            [
                'name' => 'Studio B - Acoustic & Vocal',
                'capacity' => 5,
                'hourly_rate' => 60000,
                'status' => 'available',
                'description' => 'Cocok untuk latihan akustik, vokal, dan pre-production.',
            ]
        );

        $studioC = Room::updateOrCreate(
            ['code' => 'RM-03'],
            [
                'name' => 'Studio C - Recording & Mixing',
                'capacity' => 4,
                'hourly_rate' => 120000,
                'status' => 'maintenance',
                'description' => 'Ruang rekaman kedap suara dengan audio interface 16-channel dan monitor studio.',
            ]
        );

        Instrument::updateOrCreate(
            ['name' => 'Drum Set Tama Imperialstar'],
            [
                'room_id' => $studioA->id,
                'category' => 'Drum',
                'stock' => 1,
                'rental_rate' => 0,
                'condition' => 'baik',
            ]
        );

        Instrument::updateOrCreate(
            ['name' => 'Fender Player Stratocaster'],
            [
                'room_id' => $studioB->id,
                'category' => 'Gitar',
                'stock' => 2,
                'rental_rate' => 20000,
                'condition' => 'baik',
            ]
        );

        Instrument::updateOrCreate(
            ['name' => 'Yamaha TRBX304 Bass'],
            [
                'room_id' => $studioA->id,
                'category' => 'Bass',
                'stock' => 2,
                'rental_rate' => 15000,
                'condition' => 'baik',
            ]
        );

        Instrument::updateOrCreate(
            ['name' => 'Roland XPS-10 Synthesizer'],
            [
                'room_id' => null,
                'category' => 'Keyboard',
                'stock' => 1,
                'rental_rate' => 25000,
                'condition' => 'baik',
            ]
        );

        Instrument::updateOrCreate(
            ['name' => 'Audio-Technica AT2020 Condenser'],
            [
                'room_id' => $studioC->id,
                'category' => 'Mikrofon',
                'stock' => 3,
                'rental_rate' => 10000,
                'condition' => 'perlu_cek',
            ]
        );
    }
}