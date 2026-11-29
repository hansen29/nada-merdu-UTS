<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Instrument;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request): View
    {
        $query = Booking::with(['room', 'instruments'])->latest('booking_date')->latest('id');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status'));
        }

        if ($request->filled('search')) {
            $keyword = $request->string('search')->trim()->toString();
            $query->where(function ($sub) use ($keyword) {
                $sub->where('booking_code', 'like', "%{$keyword}%")
                    ->orWhere('customer_name', 'like', "%{$keyword}%")
                    ->orWhere('phone', 'like', "%{$keyword}%");
            });
        }

        if ($request->filled('date')) {
            $query->whereDate('booking_date', $request->string('date'));
        }

        $bookings = $query->get();

        $summary = [
            'total_bookings' => Booking::count(),
            'confirmed_count' => Booking::whereIn('status', ['confirmed', 'completed'])->count(),
            'total_revenue' => Booking::whereIn('status', ['confirmed', 'completed'])->sum('total_price'),
        ];

        return view('bookings.index', compact('bookings', 'summary'));
    }

    public function show(Booking $booking): View
    {
        $booking->load(['room', 'instruments']);

        return view('bookings.show', compact('booking'));
    }

    public function create(): View
    {
        $rooms = Room::where('status', 'available')->orderBy('name')->get();
        $instruments = Instrument::where('condition', 'baik')
            ->where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        $nextNumber = (Booking::max('id') ?? 0) + 1;
        $suggestedCode = 'BK-'.str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

        return view('bookings.create', compact('rooms', 'instruments', 'suggestedCode'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBooking($request);

        $this->ensureNoScheduleConflict(
            roomId: (int) $validated['room_id'],
            bookingDate: $validated['booking_date'],
            startTime: $validated['start_time'],
            durationHours: (int) $validated['duration_hours'],
            status: $validated['status']
        );

        [$pivotData, $instrumentsTotal] = $this->prepareInstrumentRentals(
            $request->input('instruments', []),
            (int) $validated['duration_hours']
        );

        $room = Room::findOrFail($validated['room_id']);
        $validated['total_price'] = ($room->hourly_rate * (int) $validated['duration_hours']) + $instrumentsTotal;

        $booking = Booking::create($validated);
        $booking->instruments()->sync($pivotData);

        return redirect()->route('bookings.index')->with('success', 'Data booking studio berhasil ditambahkan.');
    }

    public function edit(Booking $booking): View
    {
        $booking->load('instruments');
        $rooms = Room::orderBy('name')->get();
        $instruments = Instrument::where('stock', '>', 0)
            ->orderBy('name')
            ->get();

        return view('bookings.edit', compact('booking', 'rooms', 'instruments'));
    }

    public function update(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $this->validateBooking($request, $booking->id);

        $this->ensureNoScheduleConflict(
            roomId: (int) $validated['room_id'],
            bookingDate: $validated['booking_date'],
            startTime: $validated['start_time'],
            durationHours: (int) $validated['duration_hours'],
            status: $validated['status'],
            ignoreBookingId: $booking->id
        );

        [$pivotData, $instrumentsTotal] = $this->prepareInstrumentRentals(
            $request->input('instruments', []),
            (int) $validated['duration_hours']
        );

        $room = Room::findOrFail($validated['room_id']);
        $validated['total_price'] = ($room->hourly_rate * (int) $validated['duration_hours']) + $instrumentsTotal;

        $booking->update($validated);
        $booking->instruments()->sync($pivotData);

        return redirect()->route('bookings.index')->with('success', 'Data booking studio berhasil diperbarui.');
    }

    public function updateStatus(Request $request, Booking $booking): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
        ]);

        if ($validated['status'] !== 'cancelled') {
            $this->ensureNoScheduleConflict(
                roomId: (int) $booking->room_id,
                bookingDate: $booking->booking_date->format('Y-m-d'),
                startTime: $booking->start_time,
                durationHours: (int) $booking->duration_hours,
                status: $validated['status'],
                ignoreBookingId: $booking->id
            );
        }

        $booking->update(['status' => $validated['status']]);

        return back()->with('success', "Status booking {$booking->booking_code} diperbarui menjadi {$validated['status']}.");
    }

    public function destroy(Booking $booking): RedirectResponse
    {
        $booking->delete();

        return redirect()->route('bookings.index')->with('success', 'Data booking studio berhasil dihapus.');
    }

    private function validateBooking(Request $request, ?int $ignoreId = null): array
    {
        $uniqueRule = 'unique:bookings,booking_code'.($ignoreId ? ','.$ignoreId : '');

        return $request->validate([
            'booking_code' => ['required', 'string', 'max:30', $uniqueRule],
            'room_id' => ['required', 'exists:rooms,id'],
            'customer_name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'max:30'],
            'booking_date' => ['required', 'date'],
            'start_time' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:24'],
            'status' => ['required', 'in:pending,confirmed,completed,cancelled'],
            'notes' => ['nullable', 'string', 'max:1000'],
            'instruments' => ['nullable', 'array'],
            'instruments.*' => ['nullable', 'integer', 'min:0'],
        ], [
            'start_time.regex' => 'Format jam mulai harus HH:MM (contoh: 16:00).',
        ]);
    }

    private function ensureNoScheduleConflict(
        int $roomId,
        string $bookingDate,
        string $startTime,
        int $durationHours,
        string $status,
        ?int $ignoreBookingId = null
    ): void {
        if ($status === 'cancelled') {
            return;
        }

        $newStart = Carbon::createFromFormat('Y-m-d H:i', "{$bookingDate} {$startTime}");
        $newEnd = $newStart->copy()->addHours($durationHours);

        $existingBookings = Booking::where('room_id', $roomId)
            ->whereDate('booking_date', $bookingDate)
            ->where('status', '!=', 'cancelled')
            ->when($ignoreBookingId, fn ($q) => $q->where('id', '!=', $ignoreBookingId))
            ->get();

        foreach ($existingBookings as $existing) {
            $existingStartTime = substr($existing->start_time, 0, 5);
            try {
                $existingStart = Carbon::createFromFormat('Y-m-d H:i', "{$bookingDate} {$existingStartTime}");
            } catch (\Throwable) {
                continue;
            }
            $existingEnd = $existingStart->copy()->addHours((int) $existing->duration_hours);

            if ($newStart->lt($existingEnd) && $newEnd->gt($existingStart)) {
                throw ValidationException::withMessages([
                    'start_time' => "Jadwal bentrok dengan booking {$existing->booking_code} ({$existingStart->format('H:i')}–{$existingEnd->format('H:i')}) di ruangan yang sama.",
                ]);
            }
        }
    }

    /**
     * @param  array<int|string, mixed>  $selectedInstruments
     * @return array{0: array<int, array{quantity: int, rate_per_hour: int}>, 1: int}
     */
    private function prepareInstrumentRentals(array $selectedInstruments, int $durationHours): array
    {
        $quantities = collect($selectedInstruments)
            ->map(fn ($qty) => (int) $qty)
            ->filter(fn ($qty) => $qty > 0);

        if ($quantities->isEmpty()) {
            return [[], 0];
        }

        $instruments = Instrument::whereIn('id', $quantities->keys())->get()->keyBy('id');
        $pivotData = [];
        $total = 0;

        foreach ($quantities as $instrumentId => $qty) {
            $instrument = $instruments->get((int) $instrumentId);
            if (! $instrument) {
                continue;
            }

            if ($qty > $instrument->stock) {
                throw ValidationException::withMessages([
                    'instruments' => "Jumlah sewa {$instrument->name} melebihi stok tersedia ({$instrument->stock} unit).",
                ]);
            }

            $pivotData[$instrument->id] = [
                'quantity' => $qty,
                'rate_per_hour' => (int) $instrument->rental_rate,
            ];
            $total += (int) $instrument->rental_rate * $qty * $durationHours;
        }

        return [$pivotData, $total];
    }
}