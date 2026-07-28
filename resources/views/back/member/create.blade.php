@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Create Member</div>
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

                    <form action="{{ route('member.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input class="form-control" type="text" id="name" name="name" value="{{ old('name') }}" required>
                        </div>

                        <div class="row mb-3">
                            <div class="form-group col-6">
                                <label for="selectdepartment" class="form-label">Select Department</label>
                                <select id="selectdepartment" name="osis_department_id" class="form-select" required>
                                    <option value="" hidden>Select department</option>
                                    @foreach ($department as $departement)
                                        <option value="{{ $departement->id }}" {{ old('osis_department_id') == $departement->id ? 'selected' : '' }}>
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
                                        <option value="{{ $class->id }}" {{ old('osis_class_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="position" class="form-label">Position / Jabatan</label>
                            <input class="form-control" type="text" id="position" name="position" value="{{ old('position') }}" placeholder="Contoh: Ketua, Anggota, Seksi..." required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="photo" class="form-label">Photo</label>
                            <input type="file" name="image" id="photo" class="form-control form-control-sm" onchange="previewImage(this)">
                            
                            <img src="" id="img-view" width="100px" class="mt-2 img-thumbnail">
                        </div>

                        <div class="row mb-3">
                            <div class="form-group col-6">
                                <label for="phone" class="form-label">Phone</label>
                                <input class="form-control form-control-sm" id="phone" name="phone" type="text" value="{{ old('phone') }}">
                            </div>

                            <div class="form-group col-6">
                                <label for="email" class="form-label">Email</label>
                                <input class="form-control form-control-sm" id="email" name="email" type="email" value="{{ old('email') }}">
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-2 justify-content-end">
                            <a href="{{ route('member.index') }}" class="btn btn-secondary">Cancel</a>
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
                imgView.classList.remove('d-none'); // Tampilkan gambar setelah terload
            }

            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endsection


