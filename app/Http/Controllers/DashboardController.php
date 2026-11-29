<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Instrument;
use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->toDateString();

        $stats = [
            'today_bookings' => Booking::whereDate('booking_date', $today)
                ->where('status', '!=', 'cancelled')
                ->count(),
            'pending_bookings' => Booking::where('status', 'pending')->count(),
            'available_rooms' => Room::where('status', 'available')->count(),
            'total_rooms' => Room::count(),
            'monthly_revenue' => Booking::whereIn('status', ['confirmed', 'completed'])
                ->whereMonth('booking_date', now()->month)
                ->whereYear('booking_date', now()->year)
                ->sum('total_price'),
        ];

        $upcomingBookings = Booking::with(['room', 'instruments'])
            ->whereDate('booking_date', '>=', $today)
            ->where('status', '!=', 'cancelled')
            ->orderBy('booking_date')
            ->orderBy('start_time')
            ->limit(6)
            ->get();

        $rooms = Room::withCount('instruments')
            ->orderBy('code')
            ->get();

        $maintenanceInstruments = Instrument::with('room')
            ->where('condition', '!=', 'baik')
            ->orderBy('name')
            ->get();

        return view('dashboard', compact('stats', 'upcomingBookings', 'rooms', 'maintenanceInstruments'));
    }
}
