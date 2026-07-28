@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">Detail Event</div>
                <div class="card-body">

                    <table class="table table-striped table-bordered align-middle">
                        <tr>
                            <th width="30%">Title</th>
                            <td>{{ $event->title }}</td>
                        </tr>
                        <tr>
                            <th>Department</th>
                            <td>{{ $event->department->name }}</td>
                        </tr>
                        <tr>
                            <th>Date</th>
                            <td>{{ date('d F Y', strtotime($event->event_date)) }}</td>
                        </tr>
                        <tr>
                            <th>Location</th>
                            <td>{{ $event->location }}</td>
                        </tr>
                        <tr>
                            <th>Description</th>
                            <td>{{ $event->description  }}</td>
                        </tr>
                        <tr>
                            <th>Image</th>
                            <td>
                                @if ($event->image)
                                    <img src="{{ asset('storage/events/' . $event->image) }}" alt="Event Image" width="250" class="img-thumbnail">
                                @else
                                    <span class="text-muted">Tidak ada gambar</span>
                                @endif
                            </td>
                        </tr>
                    </table>

                    <div class="mt-4 d-flex gap-2 justify-content-end">
                        <a href="{{ route('event.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection