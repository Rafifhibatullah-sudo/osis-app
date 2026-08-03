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

    public function showSekbitManual($slug)
    {
        // Mengubah input slug menjadi huruf kecil semua dan tanpa spasi
        $slugClean = strtolower(str_replace(' ', '-', $slug));

        // Data Anggota Ketik Manual Sesuai Sekbid
        $dataSekbit = [
            'keagamaan' => [
                'nama' => 'Keagamaan',
                'ketua' => 'Riska Amelia',
                'wakil' => 'Zildah Novita',
                'anggota' => ['Siffa Dinarta Chairunisa', 'Kamelia Jelita', 'Tanzilal', 'Radivan Fadhil Al Fakhir', 'Riska Mareta', 'Moza Aulia', 'Azzahra','Devi Shinta Rochmansyah Putri', 'Arni Permata Sari','Khoirun Ni’mah','Oktariana']
            ],
            'bela-negara' => [
                'nama' => 'Bela Negara',
                'ketua' => 'Gayung',
                'wakil' => 'Rafky Pratama',
                'anggota' => ['Zaidina Azzahra', 'Errita Okta Riyanti ', 'Charles', 'Niko Pratama','Nur Huda Ibrahim','Lira Sagita','Cindy Oktaria']
            ],
            'bahasa-asing' => [
                'nama' => 'Bahasa Asing',
                'ketua' => 'Yasmin',
                'wakil' => 'Suci Ramadhan Rahim',
                'anggota' => ['Talitha Sari', 'Nasyifatun Nisa','Suci Ayu Andira','Aurelia Dwi Zafira']
            ],
            'umum' => [
                'nama' => 'Umum',
                'ketua' => 'Bagus Satria',
                'wakil' => 'Egius Dewangga',
                'anggota' => ['Rifky Risullah', 'Haibi','David Kurniawan','Ferdi','Bento Saputra']
            ],
            'tik' => [
                'nama' => 'T.I.K',
                'ketua' => 'Dimar Nicholas saputra',
                'anggota' => ['Ilham Ramadhan']
            ],
            'kesenian' => [
            'nama' => 'Kesenian',
            'ketua' => 'Alif Juney Marfins',
            'wakil' => 'Almira Hoirun Nisa Aris',
            'anggota' => ['Aldy Alpansyah', 'M. Farrel Ghanivy','Rangga Gunawan','Dirli Pratama','Saaril','Salsabila Maharani','Michel Saffea Arina']
        ],
        ];

        if (!array_key_exists($slugClean, $dataSekbit)) {
            abort(404);
        }

        $sekbit = $dataSekbit[$slugClean];

        return view('sekbit_detail', compact('sekbit'));
    }
}
