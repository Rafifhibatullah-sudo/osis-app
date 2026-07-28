@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Create Event</div>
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

                    <form action="{{ route('event.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">Nama Event</label>
                            <input class="form-control" type="text" id="title" name="title" value="{{ old('title') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="selectdepartment" class="form-label">Select Department</label>
                            <select id="selectdepartment" name="osis_department_id" class="form-select" required>
                                <option value="" hidden>Select department</option>
                                @foreach ($departments as $department)
                                    <option value="{{ $department->id }}" {{ old('osis_department_id') == $department->id ? 'selected' : '' }}>
                                        {{ $department->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="form-group col-6">
                                <label for="event_date" class="form-label">Event Date</label>
                                <input class="form-control" type="date" id="event_date" name="event_date" value="{{ old('event_date') }}" required>
                            </div>

                            <div class="form-group col-6">
                                <label for="location" class="form-label">Location</label>
                                <input class="form-control" type="text" id="location" name="location" value="{{ old('location') }}" placeholder="Lokasi Event" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">Image Atau Poster event</label>
                            <input type="file" name="image" id="image" class="form-control form-control-sm" onchange="previewImage(this)">
                            
                            <img id="img-view" src="" width="120px" class="mt-2 img-thumbnail d-none">
                        </div>

                        <div class="mt-4 d-flex gap-2 justify-content-end">
                            <a href="{{ route('event.index') }}" class="btn btn-secondary">Cancel</a>
                            <button class="btn btn-primary" type="submit">Submit</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function previewImage(input) {
        const imgView = document.getElementById('img-view');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imgView.src = e.target.result;
                imgView.classList.remove('d-none');
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection