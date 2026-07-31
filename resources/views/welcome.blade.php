<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OsisApp - Portal Resmi Organisasi Siswa Intra Sekolah</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary-blue: #0d6efd;
            --accent-yellow: #ffc107;
            --dark-navy: #0b132b;
        }

        body {
            font-family: 'Poppins', sans-serif;
            color: #2b2d42;
            overflow-x: hidden;
            background-color: #f8f9fa;
        }

        /* GLASSMORPHISM NAVBAR */
        .glass-nav {
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
        }

        /* HERO CAROUSEL */
        .hero-carousel-wrapper {
            margin-top: 70px;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.1);
        }

        .carousel-item {
            height: 550px;
            transition: transform 1s ease-in-out, opacity 1s ease-in-out !important;
        }

        .overlay-dark {
            background: linear-gradient(180deg, rgba(15, 23, 42, 0.4) 0%, rgba(11, 19, 43, 0.85) 100%);
            z-index: 1;
        }

        .text-shadow-premium {
            text-shadow: 0 4px 20px rgba(0, 0, 0, 0.6);
        }

        /* TOMBOL SLIDER MINIMALIS & KEREN */
        .custom-carousel-btn {
            width: 42px;
            height: 42px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            opacity: 0.8;
        }

        .carousel-control-prev:hover .custom-carousel-btn,
        .carousel-control-next:hover .custom-carousel-btn {
            background: var(--primary-blue);
            color: white;
            border-color: var(--primary-blue);
            transform: scale(1.1);
            opacity: 1;
        }

        .carousel-control-prev,
        .carousel-control-next {
            width: 5%;
            margin: 0 15px;
        }

        /* STRUKTUR INI SECTION */
        .leadership-card {
            border: none;
            border-radius: 24px;
            background: #ffffff;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
        }

        .leadership-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 20px 40px rgba(13, 110, 253, 0.12) !important;
        }

        .leadership-card .icon-box {
            width: 70px;
            height: 70px;
            background: rgba(13, 110, 253, 0.1);
            color: var(--primary-blue);
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            transition: all 0.3s ease;
        }

        .leadership-card:hover .icon-box {
            background: var(--primary-blue);
            color: white;
            transform: rotate(5deg) scale(1.05);
        }

        /* CARD EVENT & TABLE */
        .modern-card {
            border: none;
            border-radius: 20px;
            background: #ffffff;
            transition: all 0.35s ease;
        }

        .modern-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 35px rgba(0, 0, 0, 0.08) !important;
        }

        .table-modern {
            border-radius: 20px;
            overflow: hidden;
            border: none;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }

        /* FOOTER CREDITS */
        .footer-premium {
            background: var(--dark-navy);
            color: #8d99ae;
            padding: 45px 0 25px;
        }

        .dev-name {
            color: #00d2ff;
            text-decoration: none;
            font-weight: 700;
            letter-spacing: 0.5px;
            transition: color 0.3s ease;
        }

        .dev-name:hover {
            color: #ffffff;
            text-shadow: 0 0 10px rgba(0, 210, 255, 0.5);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-light glass-nav fixed-top shadow-sm">
        <div class="container">
            <a class="navbar-brand fw-bold fs-4 d-flex align-items-center text-primary" href="{{ url('/') }}">
                <div class="bg-primary text-white rounded-circle p-2 me-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="fas fa-graduation-cap fs-5"></i>
                </div>
                <span>Osis<span class="text-warning">App</span></span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center gap-lg-2 fw-medium">
                    <li class="nav-item"><a class="nav-link px-3" href="#structure">Struktur</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#events">Agenda Event</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#schedule">Jadwal Piket</a></li>
                    @if (Route::has('login'))
                        @auth
                            <li class="nav-item ms-lg-3">
                                <a href="{{ url('/home') }}" class="btn btn-primary rounded-pill px-4 shadow-sm fw-semibold">
                                    <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                                </a>
                            </li>
                        @else
                            <li class="nav-item ms-lg-3">
                                <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-pill px-4 fw-semibold">
                                    <i class="fas fa-sign-in-alt me-1"></i> Login Admin
                                </a>
                            </li>
                        @endauth
                    @endif
                </ul>
            </div>
        </div>
    </nav>

    <section class="hero-carousel-wrapper position-relative">
        <div id="heroEventCarousel" class="carousel slide carousel-fade" data-bs-ride="carousel" data-bs-pause="false" data-bs-interval="3500">
            
            <div class="carousel-indicators z-3 mb-4">
                @php $hasImageCount = 0; @endphp
                @foreach($latestEvents as $key => $event)
                    @if($event->image)
                        <button type="button" data-bs-target="#heroEventCarousel" data-bs-slide-to="{{ $hasImageCount }}" class="{{ $hasImageCount == 0 ? 'active' : '' }}" aria-current="{{ $hasImageCount == 0 ? 'true' : 'false' }}"></button>
                        @php $hasImageCount++; @endphp
                    @endif
                @endforeach
            </div>

            <div class="carousel-inner">
                @php $activeSet = false; @endphp
                @forelse($latestEvents as $event)
                    @if($event->image)
                        <div class="carousel-item {{ !$activeSet ? 'active' : '' }}">
                            <img src="{{ asset('storage/events/' . $event->image) }}" class="d-block w-100 h-100" style="object-fit: cover;" alt="{{ $event->title }}">
                            <div class="position-absolute top-0 start-0 w-100 h-100 overlay-dark"></div>

                            <div class="carousel-caption d-flex flex-column align-items-center justify-content-center h-100 my-0 py-0 z-2">
                                <div class="container text-center">
                                    <span class="badge bg-warning text-dark px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm">
                                        <i class="fas fa-sparkles me-1"></i> Featured Event OSIS
                                    </span>
                                    <h1 class="display-4 fw-bold text-white mb-3 text-shadow-premium">{{ $event->title }}</h1>
                                    <p class="lead text-light opacity-90 mb-4 max-w-2xl mx-auto text-shadow-premium">
                                        {{ Str::limit($event->description, 120, '...') }}
                                    </p>
                                    <div class="d-flex justify-content-center gap-3">
                                        <a href="#events" class="btn btn-warning text-dark fw-bold rounded-pill px-4 py-2 shadow">
                                            <i class="fas fa-calendar-alt me-2"></i>Lihat Event
                                        </a>
                                        <a href="#schedule" class="btn btn-outline-light fw-semibold rounded-pill px-4 py-2">
                                            <i class="fas fa-clock me-2"></i>Piket Hari Ini
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @php $activeSet = true; @endphp
                    @endif
                @empty
                @endforelse

                @if(!$activeSet)
                    <div class="carousel-item active" style="background: radial-gradient(circle at top right, #1e3c72 0%, #2a5298 50%, #0f2027 100%);">
                        <div class="carousel-caption d-flex flex-column align-items-center justify-content-center h-100 my-0 py-0 z-2">
                            <div class="container text-center">
                                <span class="badge bg-white bg-opacity-10 text-warning px-3 py-2 rounded-pill fw-medium mb-3">
                                    <i class="fas fa-sparkles me-1"></i> Official OSIS Web Portal
                                </span>
                                <h1 class="display-4 fw-bold text-white mb-3">Selamat Datang di Portal OSIS</h1>
                                <p class="lead text-light opacity-90 mb-4">Inovasi, Aksi & Kepemimpinan Siswa Intra Sekolah.</p>
                                <a href="#events" class="btn btn-warning text-dark fw-bold rounded-pill px-4 py-2 shadow">
                                    <i class="fas fa-calendar-alt me-2"></i>Lihat Event
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <button class="carousel-control-prev z-3" type="button" data-bs-target="#heroEventCarousel" data-bs-slide="prev">
                <div class="custom-carousel-btn">
                    <i class="fas fa-chevron-left"></i>
                </div>
            </button>
            <button class="carousel-control-next z-3" type="button" data-bs-target="#heroEventCarousel" data-bs-slide="next">
                <div class="custom-carousel-btn">
                    <i class="fas fa-chevron-right"></i>
                </div>
            </button>
        </div>
    </section>

    <section id="structure" class="py-5 mt-4">
        <div class="container text-center">
            <span class="text-primary fw-bold text-uppercase tracking-wider small" data-aos="fade-up">Kepengurusan Harian</span>
            <h2 class="fw-bold mb-5" data-aos="fade-up">Struktur Inti OSIS</h2>
            
            <div class="row g-4 justify-content-center">
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="leadership-card p-4 shadow-sm border text-center h-100">
                        <div class="icon-box"><i class="fas fa-user-tie fa-2x"></i></div>
                        <h4 class="fw-bold mb-1 text-dark">Ipan Muzaki</h4>
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2 rounded-pill mb-3">Ketua Osis</span>
                        <p class="text-muted small mb-0">Memimpin organisasi dan bertanggung jawab penuh atas seluruh program kerja OSIS.</p>
                    </div>
                </div>
            <div class="row g-4 justify-content-center">
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="100">
                    <div class="leadership-card p-4 shadow-sm border text-center h-100">
                        <div class="icon-box"><i class="fas fa-user-tie fa-2x"></i></div>
                        <h4 class="fw-bold mb-1 text-dark">Amel</h4>
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2 rounded-pill mb-3">Wakil Osis</span>
                        <p class="text-muted small mb-0">Memimpin organisasi dan bertanggung jawab penuh atas seluruh program kerja OSIS.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="200">
                    <div class="leadership-card p-4 shadow-sm border text-center h-100">
                        <div class="icon-box"><i class="fas fa-file-signature fa-2x"></i></div>
                        <h4 class="fw-bold mb-1 text-dark">Rafif Hibatullah</h4>
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2 rounded-pill mb-3">Sekretaris Osis</span>
                        <p class="text-muted small mb-0">Mengelola administrasi, surat-menyurat, serta pendataan arsip kegiatan.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="zoom-in" data-aos-delay="300">
                    <div class="leadership-card p-4 shadow-sm border text-center h-100">
                        <div class="icon-box"><i class="fas fa-wallet fa-2x"></i></div>
                        <h4 class="fw-bold mb-1 text-dark">Chelse novita sari</h4>
                        <span class="badge bg-primary bg-opacity-10 text-primary fw-bold px-3 py-2 rounded-pill mb-3">Bendahara Osis</span>
                        <p class="text-muted small mb-0">Bertanggung jawab atas pengelolaan keuangan, arus kas, dan transparansi anggaran.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="events" class="py-5 bg-light">
        <div class="container py-4">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-md-8 mx-auto">
                    <span class="text-primary fw-bold text-uppercase tracking-wider small">Agenda Terdekat</span>
                    <h2 class="fw-bold mt-1"><i class="fas fa-calendar-check text-primary me-2"></i>Event Mendatang</h2>
                </div>
            </div>

            <div class="row g-4">
                @forelse($latestEvents as $event)
                    <div class="col-md-4" data-aos="fade-up">
                        <div class="card modern-card h-100 shadow-sm overflow-hidden">
                            @if($event->image)
                                <img src="{{ asset('storage/events/' . $event->image) }}" class="card-img-top" alt="{{ $event->title }}" style="height: 220px; object-fit: cover;">
                            @else
                                <div class="bg-secondary text-white d-flex align-items-center justify-content-center" style="height: 220px;">
                                    <i class="fas fa-image fa-3x opacity-50"></i>
                                </div>
                            @endif
                            <div class="card-body p-4">
                                <span class="badge bg-primary bg-opacity-10 text-primary mb-2 px-3 py-2 rounded-pill fw-semibold">
                                    {{ $event->department->name ?? 'OSIS Umum' }}
                                </span>
                                <h5 class="card-title fw-bold text-dark mt-1">{{ $event->title }}</h5>
                                <p class="card-text text-muted small mb-3">
                                    <i class="fas fa-location-dot me-1 text-danger"></i> {{ $event->location }}
                                </p>
                                <p class="card-text text-secondary small">
                                    {{ Str::limit($event->description, 90, '...') }}
                                </p>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12" data-aos="fade-up">
                        <div class="card modern-card text-center py-5 shadow-sm">
                            <i class="fas fa-calendar-xmark fa-3x text-muted mb-3"></i>
                            <h5 class="fw-bold text-secondary">Belum Ada Event Dipublikasikan</h5>
                            <p class="text-muted small mb-0">Pantau terus halaman ini untuk mendapatkan info kegiatan terbaru!</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="schedule" class="py-5 bg-white">
        <div class="container py-4">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-md-8 mx-auto">
                    <span class="text-primary fw-bold text-uppercase tracking-wider small">Transparansi Tugas</span>
                    <h2 class="fw-bold mt-1"><i class="fas fa-clipboard-user text-primary me-2"></i>Jadwal Piket Hari Ini</h2>
                    <p class="text-muted">Petugas aktif untuk hari <span class="badge bg-primary px-3 py-2 fs-6 rounded-pill">{{ $todayName }}</span></p>
                </div>
            </div>

            <div class="row justify-content-center" data-aos="fade-up">
                <div class="col-lg-10">
                    <div class="card table-modern shadow-sm border-0">
                        <div class="card-body p-0">
                            @if($todaySchedules->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col" class="px-4 py-3"><i class="fas fa-user-check me-1 text-primary"></i> Petugas Piket</th>
                                                <th scope="col"><i class="fas fa-list-check me-1 text-primary"></i> Tugas / Piket</th>
                                                <th scope="col"><i class="fas fa-clock me-1 text-primary"></i> Jam Tugas</th>
                                                <th scope="col"><i class="fas fa-map-pin me-1 text-primary"></i> Lokasi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($todaySchedules as $schedule)
                                                <tr>
                                                    <td class="px-4 fw-bold text-dark">{{ $schedule->member_name }}</td>
                                                    <td>
                                                        <span class="badge bg-info bg-opacity-10 text-info fw-semibold px-3 py-2 rounded-pill">
                                                            {{ $schedule->task_name }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        <span class="fw-semibold text-secondary">
                                                            {{ date('H:i', strtotime($schedule->start_time)) }} - {{ date('H:i', strtotime($schedule->end_time)) }} WIB
                                                        </span>
                                                    </td>
                                                    <td><i class="fas fa-building text-muted me-1"></i>{{ $schedule->location }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-5">
                                    <i class="fas fa-mug-saucer fa-3x text-muted mb-3"></i>
                                    <h6 class="fw-bold text-dark">Tidak Ada Jadwal Piket</h6>
                                    <p class="text-muted small mb-0">Hari {{ $todayName }} tidak ada petugas piket yang dijadwalkan.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="footer-premium">
        <div class="container text-center">
            <h3 class="fw-bold text-white mb-2">OSIS<span class="text-primary">APP</span></h3>
            <p class="mb-3 text-white-50 small">Portal Manajemen & Informasi Organisasi Siswa Intra Sekolah</p>
            <hr class="border-secondary border-opacity-25 my-3">
            <p class="small mb-0 text-white-50">
                Designed & Developed with <i class="fas fa-heart text-danger mx-1"></i> by 
                <a href="#" class="dev-name">Rafif Hibatullah</a>
            </p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 800,
            once: true
        });
    </script>
</body>
</html>