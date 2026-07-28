@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header">Detail Member</div>
                <div class="card-body">
                    <table class="table table-striped table-bordered align-middle">
                        <tr>
                            <th width="30%">Name</th>
                            <td>{{ $member->name }}</td>
                        </tr>
                        <tr>
                            <th>Jabatan</th>
                            <td>{{ $member->position }}</td>
                        </tr>
                        <tr>
                            <th>Kelas</th>
                            <td>{{ $member->osisClass->name  }}</td>
                        </tr>
                        <tr>
                            <th>Departemen</th>
                            <td>{{ $member->osisDepartment->name  }}</td>
                        </tr>
                        <tr>
                            <th>Telepon</th>
                            <td>{{ $member->phone  }}</td>
                        </tr>
                        <tr>
                            <th>Photo</th>
                            <td>
                                @if ($member->image)
                                    <img src="{{ asset('storage/members/' . $member->image) }}" alt="Photo Member" width="150" class="img-thumbnail">
                                @else
                                    <span class="text-muted">Tidak ada foto</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <th>Email</th>
                            <td>{{ $member->email  }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $member->description  }}</td>
                        </tr>
                    </table>

                    <div class="mt-4 d-flex gap-2 justify-content-end">
                        <a href="{{ route('member.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection