<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\OsisMember;
use App\Models\OsisEvent;
use App\Models\OsisSchedule;
use Carbon\Carbon;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // 1. Hitung Total Data Ringkas
        $totalMembers   = OsisMember::count();
        $totalEvents    = OsisEvent::count();
        $totalSchedules = OsisSchedule::count();

        // 2. Mapping Hari Bahasa Inggris ke Bahasa Indonesia
        $dayNames = [
            'Sunday'    => 'Minggu',
            'Monday'    => 'Senin',
            'Tuesday'   => 'Selasa',
            'Wednesday' => 'Rabu',
            'Thursday'  => 'Kamis',
            'Friday'    => 'Jumat',
            'Saturday'  => 'Sabtu',
        ];

        // Dapatkan nama hari ini dalam Bahasa Indonesia
        $todayEnglishName = Carbon::now()->format('l'); // Misal: Thursday
        $todayName = $dayNames[$todayEnglishName] ?? 'Senin';

        // 3. Ambil Data Piket Khusus Hari Ini
        $todaySchedules = OsisSchedule::where('day', $todayName)->get();

        return view('home', compact(
            'totalMembers',
            'totalEvents',
            'totalSchedules',
            'todayName',
            'todaySchedules'
        ));
    }
}