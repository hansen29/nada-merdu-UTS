<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Instrument;
use App\Models\Room;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    public function run(): void
    {
        $roomA = Room::where('code', 'RM-01')->first();
        $roomB = Room::where('code', 'RM-02')->first();
        $guitar = Instrument::where('name', 'Fender Player Stratocaster')->first();
        $keyboard = Instrument::where('name', 'Roland XPS-10 Synthesizer')->first();

        if ($roomA) {
            $booking1 = Booking::updateOrCreate(
                ['booking_code' => 'BK-001'],
                [
                    'room_id' => $roomA->id,
                    'customer_name' => 'Senja Indie Band',
                    'phone' => '081234567890',
                    'booking_date' => now()->toDateString(),
                    'start_time' => '15:00',
                    'duration_hours' => 2,
                    'total_price' => $roomA->hourly_rate * 2 + ($keyboard ? $keyboard->rental_rate * 2 : 0),
                    'status' => 'confirmed',
                    'notes' => 'Latihan materi EP baru.',
                ]
            );

            if ($keyboard) {
                $booking1->instruments()->sync([
                    $keyboard->id => [
                        'quantity' => 1,
                        'rate_per_hour' => $keyboard->rental_rate,
                    ],
                ]);
            }

            Booking::updateOrCreate(
                ['booking_code' => 'BK-003'],
                [
                    'room_id' => $roomA->id,
                    'customer_name' => 'Nada Nusantara Quartet',
                    'phone' => '081344556677',
                    'booking_date' => now()->subDays(2)->toDateString(),
                    'start_time' => '13:00',
                    'duration_hours' => 3,
                    'total_price' => $roomA->hourly_rate * 3,
                    'status' => 'completed',
                    'notes' => 'Latihan persiapan pentas kampus.',
                ]
            );
        }

        if ($roomB) {
            $booking2 = Booking::updateOrCreate(
                ['booking_code' => 'BK-002'],
                [
                    'room_id' => $roomB->id,
                    'customer_name' => 'Raka Acoustic Duo',
                    'phone' => '085678901234',
                    'booking_date' => now()->addDay()->toDateString(),
                    'start_time' => '19:00',
                    'duration_hours' => 3,
                    'total_price' => $roomB->hourly_rate * 3 + ($guitar ? $guitar->rental_rate * 3 : 0),
                    'status' => 'pending',
                    'notes' => 'Butuh 2 mic vokal tambahan.',
                ]
            );

            if ($guitar) {
                $booking2->instruments()->sync([
                    $guitar->id => [
                        'quantity' => 1,
                        'rate_per_hour' => $guitar->rental_rate,
                    ],
                ]);
            }
        }
    }
}