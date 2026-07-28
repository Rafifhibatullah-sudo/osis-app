@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Member</div>
                <div class="card-body">

                    @if ($errors->any())
                        <div style="color: red; background-color: #f8d7da; padding: 10px; margin-bottom: 15px; border-radius: 4px;">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('member.update', $member->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $member->name) }}" required>
                        </div>

                        <div class="row mb-3">
                            <div class="form-group col-6">
                                <label for="selectdepartment" class="form-label">Select Department</label>
                                <select id="selectdepartment" name="osis_department_id" class="form-select" required>
                                    <option value="" hidden>Select department</option>
                                    @foreach ($department as $departement)
                                        <option value="{{ $departement->id }}" {{ old('osis_department_id', $member->osis_department_id) == $departement->id ? 'selected' : '' }}>
                                            {{ $departement->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group col-6">
                                <label for="class" class="form-label">Select Class</label>
                                <select id="class" name="osis_class_id" class="form-select" required>
                                    <option value="" hidden>Select class</option>
                                    @foreach ($classes as $class)
                                        <option value="{{ $class->id }}" {{ old('osis_class_id', $member->osis_class_id) == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="position" class="form-label">Position / Jabatan</label>
                            <input class="form-control" type="text" id="position" name="position" value="{{ old('position', $member->position) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $member->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Photo</label>
                            <input type="file" name="image" id="image" class="form-control form-control-sm">

                            @if ($member->image)
                                <div class="mt-2">
                                    <small class="text-muted d-block mb-1">Foto saat ini:</small>
                                    <img src="{{ asset('storage/members/' . $member->image) }}" alt="Foto Member" width="100" class="img-thumbnail">
                                </div>
                            @endif
                        </div>

                        <div class="row mb-3">
                            <div class="form-group col-6">
                                <label for="phone" class="form-label">Phone</label>
                                <input class="form-control form-control-sm" id="phone" name="phone" type="text" value="{{ old('phone', $member->phone) }}">
                            </div>

                            <div class="form-group col-6">
                                <label for="email" class="form-label">Email</label>
                                <input class="form-control form-control-sm" id="email" name="email" type="email" value="{{ old('email', $member->email) }}">
                            </div>
                        </div>

                        <div class="mt-4 gap-2 justify-content-end d-flex">
                            <a href="{{ route('member.index') }}" class="btn btn-secondary">Cancel</a>
                            <button class="btn btn-primary" type="submit">Update</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection