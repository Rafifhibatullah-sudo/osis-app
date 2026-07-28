<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\OsisClass;
use App\Models\OsisDepartment;
use App\Models\OsisMember;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MemberController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $members = OsisMember::with('osisClass:id,name', 'osisDepartment:id,name')->get([
            'id',
            'uuid',
            'osis_class_id',
            'osis_department_id',
            'name',
            'position',
            'image', 
        ]);

        return view('back.member.index', compact('members'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $classes = OsisClass::get(['id', 'name']);
        $department = OsisDepartment::get(['id', 'name']);

        return view('back.member.create', compact('classes', 'department'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $validatedData = $request->validate([
            'osis_class_id'      => 'required|exists:osis_classes,id',
            'osis_department_id' => 'required|exists:osis_departments,id',
            'name'               => 'required|string|max:255',
            'position'           => 'required|string|max:255',
            'description'        => 'nullable|string',
            'phone'              => 'nullable|string|max:20',
            'email'              => 'nullable|email|max:255',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $validatedData['uuid'] = (string) Str::uuid();

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('members', $fileName, 'public');

            $validatedData['image'] = $fileName;
        }

        OsisMember::create($validatedData);

        return redirect()->route('member.index')->with('success', 'Data Member berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $member = OsisMember::with(['osisClass', 'osisDepartment'])->findOrFail($id);

        return view('back.member.show', compact('member'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $member = OsisMember::findOrFail($id);
        $classes = OsisClass::get(['id', 'name']);
        $department = OsisDepartment::get(['id', 'name']);

        return view('back.member.edit', compact('member', 'classes', 'department'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $member = OsisMember::findOrFail($id);

        $validatedData = $request->validate([
            'osis_class_id'      => 'required|exists:osis_classes,id',
            'osis_department_id' => 'required|exists:osis_departments,id',
            'name'               => 'required|string|max:255',
            'position'           => 'required|string|max:255',
            'description'        => 'nullable|string',
            'phone'              => 'nullable|string|max:20',
            'email'              => 'nullable|email|max:255',
            'image'              => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            // Hapus gambar lama dari storage jika ada
            if ($member->image && Storage::disk('public')->exists('members/' . $member->image)) {
                Storage::disk('public')->delete('members/' . $member->image);
            }

            $file = $request->file('image');
            $fileName = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
            $file->storeAs('members', $fileName, 'public');

            $validatedData['image'] = $fileName;
        }

        $member->update($validatedData);

        return redirect()->route('member.index')->with('success', 'Wah, data anggota berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $member = OsisMember::findOrFail($id);

        // Hapus file gambar dari storage jika ada
        if ($member->image && Storage::disk('public')->exists('members/' . $member->image)) {
            Storage::disk('public')->delete('members/' . $member->image);
        }

        $member->delete();

        return redirect()->route('member.index')->with('success', 'Member data deleted successfully!');
    }
}