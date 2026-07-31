@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Banner / Ucapan Selamat Datang --}}
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-secondary text-white shadow-sm border-0">
                <div class="card-body p-4">
                    <h3 class="fw-bold mb-1">
                        <i class="fas fa-hand-wave me-2"></i>Selamat Datang, {{ Auth::user()->name }}!
                    </h3>
                    <p class="mb-0">Ringkasan Sistem Informasi & Manajemen OSIS hari ini.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- 1. Quick Stats Cards (Kartu Statistik Ringkas) --}}
    <div class="row mb-4">
        {{-- Total Member --}}
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-primary bg-opacity-10 p-3 rounded-3 text-primary me-3">
                        <i class="fas fa-users fa-2x"></i>
                    </div>
                    <div>
                        <a href="{{ route('member.index') }}"><h6 class="text-muted mb-1 text-uppercase fw-semibold" style="font-size: 0.8rem;">Total Members</h6></a>
                        <h3 class="fw-bold mb-0">{{ $totalMembers }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Events --}}
        <div class="col-md-4 mb-3 mb-md-0">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-warning bg-opacity-10 p-3 rounded-3 text-warning me-3">
                        <i class="fas fa-calendar-alt fa-2x"></i>
                    </div>
                    <div>
                        <a href="{{ route('event.index') }}"><h6 class="text-muted mb-1 text-uppercase fw-semibold" style="font-size: 0.8rem;">Total Event</h6></a>
                        <h3 class="fw-bold mb-0">{{ $totalEvents }}</h3>
                    </div>
                </div>
            </div>
        </div>

        {{-- Total Schedules --}}
        <div class="col-md-4">
            <div class="card border-0 shadow-sm rounded-3">
                <div class="card-body d-flex align-items-center">
                    <div class="flex-shrink-0 bg-success bg-opacity-10 p-3 rounded-3 text-success me-3">
                        <i class="fas fa-clipboard-list fa-2x"></i>
                    </div>
                    <div>
                        <h6 class="text-muted mb-1 text-uppercase fw-semibold" style="font-size: 0.8rem;">Total Schedules</h6>
                        <h3 class="fw-bold mb-0">{{ $totalSchedules }}</h3>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. Jadwal Piket Hari Ini (Today's Duty Schedule) --}}
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white py-3 d-flex align-items-center justify-content-between">
                    <h5 class="mb-0 fw-bold text-dark">
                        <i class="fas fa-calendar-check text-primary me-2"></i>Jadwal Piket Hari Ini (<span class="text-primary">{{ $todayName }}</span>)
                    </h5>
                    <a href="{{ route('schedule.index') }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-list me-1"></i> Lihat Semua Piket
                    </a>
                </div>
                <div class="card-body p-0">
                    @if($todaySchedules->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th scope="col" class="px-4"><i class="fas fa-user me-1"></i> Petugas / Anggota</th>
                                        <th scope="col"><i class="fas fa-tasks me-1"></i> Tugas Piket</th>
                                        <th scope="col"><i class="fas fa-clock me-1"></i> Waktu</th>
                                        <th scope="col"><i class="fas fa-map-marker-alt me-1"></i> Lokasi</th>
                                        <th scope="col"><i class="fas fa-sticky-note me-1"></i> Catatan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($todaySchedules as $schedule)
                                        <tr>
                                            <td class="px-4 fw-bold text-dark">{{ $schedule->member_name }}</td>
                                            <td>{{ $schedule->task_name }}</td>
                                            <td>
                                                <span class="badge bg-light text-dark border">
                                                    {{ date('H:i', strtotime($schedule->start_time)) }} - {{ date('H:i', strtotime($schedule->end_time)) }} WIB
                                                </span>
                                            </td>
                                            <td>{{ $schedule->location }}</td>
                                            <td class="text-muted small">{{ $schedule->notes  }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-muted mb-0">
                                <i class="fas fa-info-circle me-1"></i> Tidak ada jadwal piket yang bertugas untuk hari <strong>{{ $todayName }}</strong>.
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection