<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Room;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $startDate = $request->input('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->input('end_date', now()->endOfMonth()->toDateString());
        $roomId = $request->input('room_id');

        $query = Booking::with(['room', 'instruments'])
            ->whereIn('status', ['confirmed', 'completed'])
            ->whereDate('booking_date', '>=', $startDate)
            ->whereDate('booking_date', '<=', $endDate)
            ->orderBy('booking_date')
            ->orderBy('start_time');

        if ($roomId) {
            $query->where('room_id', $roomId);
        }

        $bookings = $query->get();

        $summary = [
            'total_transactions' => $bookings->count(),
            'total_hours' => $bookings->sum('duration_hours'),
            'total_revenue' => $bookings->sum('total_price'),
        ];

        $roomBreakdown = $bookings
            ->groupBy('room_id')
            ->map(function ($group) {
                $room = $group->first()->room;

                return [
                    'room_name' => $room?->name ?? 'Ruangan Dihapus',
                    'room_code' => $room?->code ?? '-',
                    'transactions' => $group->count(),
                    'hours' => $group->sum('duration_hours'),
                    'revenue' => $group->sum('total_price'),
                ];
            })
            ->sortByDesc('revenue')
            ->values();

        $rooms = Room::orderBy('name')->get();

        return view('reports.index', compact(
            'bookings',
            'summary',
            'roomBreakdown',
            'rooms',
            'startDate',
            'endDate',
            'roomId'
        ));
    }
}
