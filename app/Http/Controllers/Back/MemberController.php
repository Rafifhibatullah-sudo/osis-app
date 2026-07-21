<?php

namespace App\Http\Controllers\Back;

use App\Http\Controllers\Controller;
use App\Models\OsisClass;
use App\Models\OsisDepartment;
use App\Models\OsisMember;
use Illuminate\Http\Request;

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
     * 
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        echo 'halaman show member id : ' . $id;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
