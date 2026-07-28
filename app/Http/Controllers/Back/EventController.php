<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\OsisDepartment;
use App\Models\OsisEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EventController extends Controller
{
    public function index()
    {
        $events = OsisEvent::with('department')->latest()->get();
        return view('back.event.index', compact('events'));
    }

    public function create()
    {
        $departments = OsisDepartment::all();
        return view('back.event.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'title'              => 'required|string|max:255',
            'osis_department_id' => 'required|exists:osis_departments,id',
            'event_date'         => 'required|date',
            'location'           => 'required|string|max:255',
            'description'        => 'nullable|string',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $validatedData['uuid'] = (string) Str::uuid();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('events', $fileName, 'public');
            $validatedData['image'] = $fileName;
        }

        OsisEvent::create($validatedData);

        return redirect()->route('event.index')->with('success', 'Event berhasil ditambahkan!');
    }

    public function show(string $id)
    {
        $event = OsisEvent::with('department')->findOrFail($id);
        return view('back.event.show', compact('event'));
    }

    public function edit(string $id)
    {
        $event = OsisEvent::findOrFail($id);
        $departments = OsisDepartment::all();
        return view('back.event.edit', compact('event', 'departments'));
    }

    public function update(Request $request, string $id)
    {
        $event = OsisEvent::findOrFail($id);

        $validatedData = $request->validate([
            'title'              => 'required|string|max:255',
            'osis_department_id' => 'required|exists:osis_departments,id',
            'event_date'         => 'required|date',
            'location'           => 'required|string|max:255',
            'description'        => 'nullable|string',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($event->image && Storage::disk('public')->exists('events/' . $event->image)) {
                Storage::disk('public')->delete('events/' . $event->image);
            }

            $file = $request->file('image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('events', $fileName, 'public');
            $validatedData['image'] = $fileName;
        }

        $event->update($validatedData);

        return redirect()->route('event.index')->with('success', 'Event berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $event = OsisEvent::findOrFail($id);

        if ($event->image && Storage::disk('public')->exists('events/' . $event->image)) {
            Storage::disk('public')->delete('events/' . $event->image);
        }

        $event->delete();

        return redirect()->route('event.index')->with('success', 'Event berhasil dihapus!');
    }
}