@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Event</div>
                <div class="card-body">

                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('event.update', $event->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label for="title" class="form-label">Nama Event</label>
                            <input class="form-control" type="text" id="title" name="title" value="{{ old('title', $event->title) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="selectdepartment" class="form-label">Select Department</label>
                            <select id="selectdepartment" name="osis_department_id" class="form-select" required>
                                <option value="" hidden>Select department</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}" {{ old('osis_department_id', $event->osis_department_id) == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="form-group col-6">
                                <label for="event_date" class="form-label">Event Date</label>
                                <input class="form-control" type="date" id="event_date" name="event_date" value="{{ old('event_date', $event->event_date) }}" required>
                            </div>

                            <div class="form-group col-6">
                                <label for="location" class="form-label">Location</label>
                                <input class="form-control" type="text" id="location" name="location" value="{{ old('location', $event->location) }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description', $event->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label"></label>
                            <input type="file" name="image" id="image" class="form-control form-control-sm">

                            @if ($event->image)
                                <div class="mt-2">
                                    <small class="text-muted d-block mb-1">Gambar saat ini:</small>
                                    <img src="{{ asset('storage/events/' . $event->image) }}" alt="Event Image" width="120" class="img-thumbnail">
                                </div>
                            @endif

                            <img id="img-view" src="" width="120px" class="mt-2 img-thumbnail d-none">
                        </div>

                        <div class="mt-4 gap-2 justify-content-end d-flex">
                            <a href="{{ route('event.index') }}" class="btn btn-secondary">Cancel</a>
                            <button class="btn btn-primary" type="submit">Update</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

@endsection