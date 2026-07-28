@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Event</div>
                <div class="card-body">
                    @if (session('status'))
                        <div class="alert alert-success" role="alert">
                            {{ session('status') }}
                        </div>
                    @endif

                    <a href="{{ route('event.create') }}" class="btn btn-success btn-sm mb-3">Add Event</a>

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
                                <th scope="col">Title</th>
                                <th scope="col">Department</th>
                                <th scope="col"  width="12%">Date</th>
                                <th scope="col">Location</th>
                                <th scope="col">Description</th>
                                <th scope="col" width="12%">Image</th>
                                <th scope="col" width="18%">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($events as $event)
                                <tr>
                                    <td class="text-center">{{ $loop->iteration }}</td>
                                    <td>{{ $event->title }}</td>
                                    <td>{{ $event->department->name  }}</td>
                                    <td class="text-center">{{ date('d-M-Y', strtotime($event->event_date)) }}</td>
                                    <td>{{ $event->location }}</td>
                                    <td>{{ Str::limit($event->description, 40, '...')  }}</td>
                                    <td class="text-center">
                                        @if ($event->image)
                                            <img src="{{ asset('storage/events/' . $event->image) }}" alt="Event Image" width="60" class="img-thumbnail">
                                        @else
                                            <span class="badge bg-secondary">No Image</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <a href="{{ route('event.show', $event->id) }}" class="btn btn-sm btn-secondary text-white">Detail</a>
                                        <a href="{{ route('event.edit', $event->id) }}" class="btn btn-sm btn-primary">Edit</a>

                                        <form action="{{ route('event.destroy', $event->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin ingin menghapus event ini?')">Delete</button>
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