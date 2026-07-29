@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Detail Jadwal Piket OSIS</div>
                <div class="card-body">

                    <table class="table table-striped table-bordered align-middle">
                        <tr>
                            <th width="35%">Nama Anggota</th>
                            <td>{{ $schedule->member_name }}</td>
                        </tr>
                        <tr>
                            <th>Tugas / Judul Piket</th>
                            <td>{{ $schedule->task_name }}</td>
                        </tr>
                        <tr>
                            <th>Hari Piket</th>
                            <td>{{ $schedule->day }}</td>
                        </tr>
                        <tr>
                            <th>Waktu Piket</th>
                            <td>{{ date('H:i', strtotime($schedule->start_time)) }} - {{ date('H:i', strtotime($schedule->end_time)) }} WIB</td>
                        </tr>
                        <tr>
                            <th>Lokasi</th>
                            <td>{{ $schedule->location }}</td>
                        </tr>
                        <tr>
                            <th>Catatan / Keterangan</th>
                            <td>{{ $schedule->notes  }}</td>
                        </tr>
                    </table>

                    <div class="mt-4 d-flex gap-2 justify-content-end">
                        <a href="{{ route('schedule.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection