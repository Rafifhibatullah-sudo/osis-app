@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Tambah Jadwal Piket OSIS</div>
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

                    <form action="{{ route('schedule.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="member_name" class="form-label">Nama Anggota atau Petugas Piket</label>
                            <input class="form-control" type="text" id="member_name" name="member_name" value="{{ old('member_name') }}" placeholder="Contoh: Budi, Ani, Siti" required>
                        </div>

                        <div class="mb-3">
                            <label for="task_name" class="form-label">Nama Tugas atau Judul Piket</label>
                            <input class="form-control" type="text" id="task_name" name="task_name" value="{{ old('task_name') }}" placeholder="Contoh: Piket Kebersihan OSIS" required>
                        </div>

                        <div class="mb-3">
                            <label for="day" class="form-label">Hari Piket</label>
                            <select id="day" name="day" class="form-select" required>
                                <option value="" hidden>-- Pilih Hari --</option>
                                <option value="Senin" {{ old('day') == 'Senin' ? 'selected' : '' }}>Senin</option>
                                <option value="Selasa" {{ old('day') == 'Selasa' ? 'selected' : '' }}>Selasa</option>
                                <option value="Rabu" {{ old('day') == 'Rabu' ? 'selected' : '' }}>Rabu</option>
                                <option value="Kamis" {{ old('day') == 'Kamis' ? 'selected' : '' }}>Kamis</option>
                                <option value="Jumat" {{ old('day') == 'Jumat' ? 'selected' : '' }}>Jumat</option>
                                <option value="Sabtu" {{ old('day') == 'Sabtu' ? 'selected' : '' }}>Sabtu</option>
                            </select>
                        </div>

                        <div class="row mb-3">
                            <div class="col-6">
                                <label for="start_time" class="form-label">Jam Mulai</label>
                                <input class="form-control" type="time" id="start_time" name="start_time" value="{{ old('start_time') }}" required>
                            </div>

                            <div class="col-6">
                                <label for="end_time" class="form-label">Jam Selesai</label>
                                <input class="form-control" type="time" id="end_time" name="end_time" value="{{ old('end_time') }}" required>
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">Lokasi Piket</label>
                            <input class="form-control" type="text" id="location" name="location" value="{{ old('location') }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="notes" class="form-label">Catatan atau Keterangan Tugas</label>
                            <textarea class="form-control" id="notes" name="notes" rows="3" placeholder="Contoh: Menyiapkan kelengkapan bendera dan kerapihan ruangan">{{ old('notes') }}</textarea>
                        </div>

                        <div class="mt-4 d-flex gap-2 justify-content-end">
                            <a href="{{ route('schedule.index') }}" class="btn btn-secondary">Cancel</a>
                            <button class="btn btn-primary" type="submit">Submit</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection