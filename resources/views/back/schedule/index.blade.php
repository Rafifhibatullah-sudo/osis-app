@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Jadwal Piket OSIS</div>
                <div class="card-body">

                    <a href="{{ route('schedule.create') }}" class="btn btn-success btn-sm mb-3">Add Schedule</a>

                    @if (session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <strong>Berhasil!</strong> {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif

                  
                        <table class="table table-bordered align-middle" id="table">
                            <thead>
                                <tr class="text-center">
                                    <th scope="col" width="5%">No</th>
                                    <th scope="col">Nama Anggota</th>
                                    <th scope="col">Nama Tugas atau Piket</th>
                                    <th scope="col">Hari</th>
                                    <th scope="col">Waktu</th>
                                    <th scope="col">Lokasi</th>
                                    <th scope="col" width="18%">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($schedules as $schedule)
                                    <tr>
                                        <td class="text-center">{{ $loop->iteration }}</td>
                                        <td class="text-center">{{ $schedule->member_name }}</td>
                                        <td class="text-center">{{ $schedule->task_name }}</td>
                                        <td class="text-center">{{ $schedule->day }}</td>
                                        <td class="text-center">
                                            {{ date('H:i', strtotime($schedule->start_time)) }} - {{ date('H:i', strtotime($schedule->end_time)) }} WIB
                                        </td>
                                        <td class="text-center">{{ $schedule->location }}</td>
                                        <td class="text-center">
                                            <a href="{{ route('schedule.show', $schedule->id) }}" class="btn btn-sm btn-secondary text-white">Detail</a>
                                            <a href="{{ route('schedule.edit', $schedule->id) }}" class="btn btn-sm btn-primary">Edit</a>

                                            <form action="{{ route('schedule.destroy', $schedule->id) }}" method="POST" style="display: inline;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus jadwal piket ini?')">Delete</button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection