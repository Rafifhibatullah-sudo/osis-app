<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OsisEvent;
use App\Models\OsisSchedule;
use Carbon\Carbon;

class FrontendController extends Controller
{
    public function index()
    {
        // 1. Ambil 3 Event/Agenda Terbaru
        $latestEvents = OsisEvent::latest('event_date')->take(3)->get();

        // 2. Mapping Hari untuk Piket Hari Ini
        $dayNames = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];

        $todayEnglishName = Carbon::now()->format('l');
        $todayName = $dayNames[$todayEnglishName] ?? 'Senin';

        // Ambil data piket khusus hari ini
        $todaySchedules = OsisSchedule::where('day', $todayName)->get();

        return view('welcome', compact('latestEvents', 'todayName', 'todaySchedules'));
    }
}