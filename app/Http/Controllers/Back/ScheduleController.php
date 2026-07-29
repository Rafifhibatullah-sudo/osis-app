<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\OsisSchedule;
use Illuminate\Http\Request;

class ScheduleController extends Controller
{
    /**
     * Menampilkan daftar jadwal piket
     */
    public function index()
    {
        $schedules = OsisSchedule::latest()->get();
        return view('back.schedule.index', compact('schedules'));
    }

    /**
     * Menampilkan form tambah jadwal piket
     */
    public function create()
    {
        return view('back.schedule.create');
    }

    /**
     * Menyimpan data jadwal piket baru ke database
     */
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'member_name' => 'required|string|max:255',
            'task_name'   => 'required|string|max:255',
            'day'         => 'required|string',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'location'    => 'required|string|max:255',
            'notes'       => 'nullable|string',
        ]);

        OsisSchedule::create($validatedData);

        return redirect()->route('schedule.index')->with('success', 'Jadwal piket berhasil ditambahkan!');
    }

    /**
     * Menampilkan detail jadwal piket
     */
    public function show(string $id)
    {
        $schedule = OsisSchedule::findOrFail($id);
        return view('back.schedule.show', compact('schedule'));
    }

    /**
     * Menampilkan form edit jadwal piket
     */
    public function edit(string $id)
    {
        $schedule = OsisSchedule::findOrFail($id);
        return view('back.schedule.edit', compact('schedule'));
    }

    /**
     * Mengupdate data jadwal piket di database
     */
    public function update(Request $request, string $id)
    {
        $schedule = OsisSchedule::findOrFail($id);

        $validatedData = $request->validate([
            'member_name' => 'required|string|max:255',
            'task_name'   => 'required|string|max:255',
            'day'         => 'required|string',
            'start_time'  => 'required',
            'end_time'    => 'required',
            'location'    => 'required|string|max:255',
            'notes'       => 'nullable|string',
        ]);

        $schedule->update($validatedData);

        return redirect()->route('schedule.index')->with('success', 'Jadwal piket berhasil diperbarui!');
    }

    /**
     * Menghapus jadwal piket
     */
    public function destroy(string $id)
    {
        $schedule = OsisSchedule::findOrFail($id);
        $schedule->delete();

        return redirect()->route('schedule.index')->with('success', 'Jadwal piket berhasil dihapus!');
    }
}