<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OSIS App - Portal Resmi Organisasi Siswa Intra Sekolah</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        :root {
            --primary-navy: #0a192f;
            --electric-blue: #00d2ff;
            --gold-accent: #ffc107;
            --bg-light: #f8f9fa;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #ffffff;
            color: #2b2d42;
            overflow-x: hidden;
        }

        /* NAVBAR GLASSMORPHISM */
        .navbar-premium {
            background: rgba(10, 25, 47, 0.9);
            backdrop-filter: blur(15px);
            -webkit-backdrop-filter: blur(15px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            padding: 15px 0;
            transition: all 0.4s ease;
        }

        /* HERO SLIDER AUTO WITH GRADIENT OVERLAY */
        .hero-slider {
            margin-top: 75px;
            height: 80vh;
            border-bottom-left-radius: 50px;
            border-bottom-right-radius: 50px;
            overflow: hidden;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }

        .carousel-item {
            height: 80vh;
            position: relative;
        }

        .carousel-item img {
            object-fit: cover;
            width: 100%;
            height: 100%;
            filter: brightness(0.45) contrast(1.05);
        }

        .hero-overlay-content {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            z-index: 5;
            text-align: center;
            width: 85%;
        }

        .text-gradient {
            background: linear-gradient(135deg, #ffffff 0%, var(--electric-blue) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        /* TOMBOL SLIDER ELEGAN */
        .custom-carousel-btn {
            width: 45px;
            height: 45px;
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            transition: all 0.3s ease;
        }

        .carousel-control-prev:hover .custom-carousel-btn,
        .carousel-control-next:hover .custom-carousel-btn {
            background: var(--electric-blue);
            color: #000;
            transform: scale(1.1);
        }

        /* CARD STRUKTUR INTI OSIS */
        .leader-card {
            background: #ffffff;
            border-radius: 25px;
            padding: 35px 20px;
            border: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: all 0.4s ease;
            text-align: center;
            height: 100%;
        }

        .leader-card:hover {
            transform: translateY(-12px);
            background: linear-gradient(135deg, var(--primary-navy) 0%, #172a45 100%);
            color: white !important;
            box-shadow: 0 20px 40px rgba(10, 25, 47, 0.2);
        }

        .leader-card:hover h4, 
        .leader-card:hover p,
        .leader-card:hover .text-muted {
            color: white !important;
        }

        .leader-avatar-circle {
            width: 80px;
            height: 80px;
            background: rgba(0, 210, 255, 0.1);
            color: #0084ff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            font-size: 2rem;
            transition: all 0.3s ease;
        }

        .leader-card:hover .leader-avatar-circle {
            background: var(--electric-blue);
            color: var(--primary-navy);
            transform: rotate(10deg);
        }

        /* SEKBID BOX (CLICKABLE / PINDAH HALAMAN) */
        .sekbit-link {
            text-decoration: none;
            color: inherit;
            display: block;
            height: 100%;
        }

        .sekbit-box {
            background: #f8f9fa;
            border: 1px solid rgba(0,0,0,0.05);
            border-radius: 20px;
            padding: 30px 20px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            height: 100%;
        }

        .sekbit-box:hover {
            background: white;
            box-shadow: 0 15px 35px rgba(0,0,0,0.08);
            border-color: var(--electric-blue);
            transform: translateY(-8px);
        }

        .sekbit-icon {
            font-size: 2.2rem;
            color: var(--primary-navy);
            margin-bottom: 15px;
        }

        .badge-click {
            font-size: 0.75rem;
            background: rgba(0, 210, 255, 0.15);
            color: #0077b6;
            padding: 5px 12px;
            border-radius: 12px;
            margin-top: 10px;
            display: inline-block;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .sekbit-box:hover .badge-click {
            background: var(--electric-blue);
            color: #0a192f;
        }

        /* GALERI DOKUMENTASI */
        .doc-item {
            position: relative;
            border-radius: 20px;
            overflow: hidden;
            height: 240px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.06);
        }

        .doc-item img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transition: transform 0.5s ease;
        }

        .doc-item:hover img {
            transform: scale(1.1);
        }

        /* FLOATING SOCIAL MEDIA */
        .social-float {
            position: fixed;
            right: 20px;
            top: 50%;
            transform: translateY(-50%);
            display: flex;
            flex-direction: column;
            gap: 12px;
            z-index: 100;
        }

        .social-icon-circle {
            width: 45px;
            height: 45px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 15px rgba(0,0,0,0.1);
            color: var(--primary-navy);
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .social-icon-circle:hover {
            background: var(--electric-blue);
            color: white;
            transform: scale(1.15);
        }

        /* FOOTER & SECRET ACCESS */
        footer {
            background: var(--primary-navy);
            color: #a8b2d1;
            padding: 60px 0 30px;
        }

        .secret-portal {
            opacity: 0.15;
            transition: all 0.3s ease;
            color: #ffffff;
        }

        .secret-portal:hover {
            opacity: 1;
            color: var(--electric-blue);
        }
    </style>
</head>
<body>

    <div class="social-float d-none d-md-flex">
        <a href="https://www.instagram.com/osis.smknegeri3sekayu?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" class="social-icon-circle" title="Instagram OSIS"><i class="fab fa-instagram"></i></a>
        <a href="https://www.tiktok.com/@osis.smektris?is_from_webapp=1&sender_device=pc" target="_blank" class="social-icon-circle" title="TikTok OSIS"><i class="fab fa-tiktok"></i></a>
        <a href="https://www.youtube.com/@smektrisofficial703" target="_blank" class="social-icon-circle" title="YouTube OSIS"><i class="fab fa-youtube"></i></a>
    </div>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-premium fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold d-flex align-items-center" href="#">
                <div class="bg-info text-dark rounded-circle p-2 me-2 d-flex align-items-center justify-content-center" style="width: 38px; height: 38px;">
                    <i class="fas fa-shield-halved fs-5"></i>
                </div>
                <span class="fs-4">OSIS<span class="text-info">PORTAL</span></span>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto fw-medium gap-lg-2">
                    <li class="nav-item"><a class="nav-link px-3" href="#home">Home</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#visimisi">Visi Misi</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#struktur">Pimpinan</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#sekbit">Sekbid</a></li>
                    <li class="nav-item"><a class="nav-link px-3" href="#gallery">Dokumentasi</a></li>
                    <li class="nav-item ms-lg-3"><a class="btn btn-outline-info rounded-pill px-4" href="#piket">Jadwal Piket</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <section id="home" class="hero-slider">
        <div id="heroCarousel" class="carousel slide carousel-fade h-100" data-bs-ride="carousel" data-bs-pause="false" data-bs-interval="3500">
            
            <div class="carousel-indicators z-3 mb-4">
                @php $hasImageCount = 0; @endphp
                @foreach($latestEvents as $key => $event)
                    @if($event->image)
                        <button type="button" data-bs-target="#heroCarousel" data-bs-slide-to="{{ $hasImageCount }}" class="{{ $hasImageCount == 0 ? 'active' : '' }}"></button>
                        @php $hasImageCount++; @endphp
                    @endif
                @endforeach
            </div>

            <div class="carousel-inner h-100">
                @php $activeSet = false; @endphp
                @forelse($latestEvents as $event)
                    @if($event->image)
                        <div class="carousel-item {{ !$activeSet ? 'active' : '' }} h-100">
                            <img src="{{ asset('storage/events/' . $event->image) }}" alt="{{ $event->title }}">
                            <div class="hero-overlay-content">
                                <span class="badge bg-info text-dark px-3 py-2 rounded-pill fw-bold mb-3 shadow">
                                    <i class="fas fa-star me-1"></i> Featured Event OSIS
                                </span>
                                <h1 class="display-3 fw-bold text-white mb-3 text-gradient">{{ $event->title }}</h1>
                                <p class="lead text-white-50 mb-4 mx-auto" style="max-width: 750px;">
                                    {{ Str::limit($event->description, 130, '...') }}
                                </p>
                                <a href="#piket" class="btn btn-info text-dark btn-lg rounded-pill px-5 fw-bold shadow">Lihat Aktivitas Hari Ini</a>
                            </div>
                        </div>
                        @php $activeSet = true; @endphp
                    @endif
                @empty
                @endforelse

                @if(!$activeSet)
                    <div class="carousel-item active h-100" style="background: radial-gradient(circle at top right, #1e3c72 0%, #0a192f 100%);">
                        <div class="hero-overlay-content">
                            <h1 class="display-3 fw-bold text-white mb-3 text-gradient">Selamat Datang di Portal OSIS</h1>
                            <p class="lead text-white-50 mb-4">Inovasi, Aksi & Kepemimpinan Siswa Intra Sekolah.</p>
                            <a href="#struktur" class="btn btn-info text-dark btn-lg rounded-pill px-5 fw-bold shadow">Kenali Pengurus</a>
                        </div>
                    </div>
                @endif
            </div>

            <button class="carousel-control-prev z-3" type="button" data-bs-target="#heroCarousel" data-bs-slide="prev">
                <div class="custom-carousel-btn"><i class="fas fa-chevron-left"></i></div>
            </button>
            <button class="carousel-control-next z-3" type="button" data-bs-target="#heroCarousel" data-bs-slide="next">
                <div class="custom-carousel-btn"><i class="fas fa-chevron-right"></i></div>
            </button>
        </div>
    </section>

    <section id="visimisi" class="py-5 my-4">
        <div class="container py-4">
            <div class="row align-items-center g-5">
                <div class="col-lg-6" data-aos="fade-right">
                    <span class="text-info fw-bold text-uppercase small">Arah & Tujuan</span>
                    <h2 class="display-6 fw-bold mb-3 mt-1">Visi Utama OSIS</h2>
                    <p class="text-muted lead mb-4">Mewujudkan OSIS sebagai wadah pengembangan potensi siswa yang berkarakter, inovatif, bertakwa, dan unggul dalam teknologi.</p>
                    <div class="d-flex align-items-center gap-3">
                        <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-circle fs-4"><i class="fas fa-bullseye"></i></div>
                        <div>
                            <h6 class="fw-bold mb-0">Berintegritas Tinggi</h6>
                            <small class="text-muted">Menjadi teladan baik di dalam maupun di luar lingkungan sekolah.</small>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="card border-0 bg-primary text-white p-4 p-md-5 rounded-4 shadow-lg" style="background: linear-gradient(135deg, #0a192f 0%, #172a45 100%);">
                        <h4 class="fw-bold mb-4 text-info"><i class="fas fa-rocket me-2"></i>Misi Strategis</h4>
                        <ul class="list-unstyled d-flex flex-column gap-3 mb-0">
                            <li class="d-flex gap-3"><i class="fas fa-check-circle text-info mt-1"></i><span>Menumbuhkan keimanan dan ketaqwaan kepada Tuhan YME.</span></li>
                            <li class="d-flex gap-3"><i class="fas fa-check-circle text-info mt-1"></i><span>Meningkatkan disiplin, jiwa patriotisme (Bela Negara), serta kebudayaan.</span></li>
                            <li class="d-flex gap-3"><i class="fas fa-check-circle text-info mt-1"></i><span>Mengembangkan potensi kecakapan bahasa asing dan penguasaan TIK.</span></li>
                            <li class="d-flex gap-3"><i class="fas fa-check-circle text-info mt-1"></i><span>Membangun komunikasi inklusif serta transparansi kegiatan sekolah.</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="struktur" class="py-5 bg-light rounded-5 mx-2 mx-md-4 shadow-sm">
        <div class="container py-4 text-center">
            <span class="text-info fw-bold text-uppercase small" data-aos="fade-up">Kepengurusan Harian</span>
            <h2 class="fw-bold mb-5 mt-1" data-aos="fade-up">Struktur Pimpinan OSIS</h2>

            <div class="row g-4 justify-content-center">
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="100">
                    <div class="leader-card">
                        <div class="leader-avatar-circle"><i class="fas fa-user-tie"></i></div>
                        <h4 class="fw-bold mb-1">Ipan Muzaki</h4>
                        <span class="badge bg-info bg-opacity-10 text-info fw-bold px-3 py-2 rounded-pill mb-3">Ketua OSIS</span>
                        <p class="text-muted small mb-0">Penanggung jawab utama & pengambil keputusan tertinggi organisasi.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="200">
                    <div class="leader-card">
                        <div class="leader-avatar-circle"><i class="fas fa-user-shield"></i></div>
                        <h4 class="fw-bold mb-1">Amelia</h4>
                        <span class="badge bg-info bg-opacity-10 text-info fw-bold px-3 py-2 rounded-pill mb-3">Wakil Ketua</span>
                        <p class="text-muted small mb-0">Mendampingi Ketua & mengoordinasikan internal kepengurusan.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="300">
                    <div class="leader-card">
                        <div class="leader-avatar-circle"><i class="fas fa-file-signature"></i></div>
                        <h4 class="fw-bold mb-1">Rafif Hibatullah</h4>
                        <span class="badge bg-info bg-opacity-10 text-info fw-bold px-3 py-2 rounded-pill mb-3">Sekretaris</span>
                        <p class="text-muted small mb-0">Mengelola sistem administrasi, kearsipan & persuratan.</p>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3" data-aos="zoom-in" data-aos-delay="400">
                    <div class="leader-card">
                        <div class="leader-avatar-circle"><i class="fas fa-wallet"></i></div>
                        <h4 class="fw-bold mb-1">Chelse Novita Sari</h4>
                        <span class="badge bg-info bg-opacity-10 text-info fw-bold px-3 py-2 rounded-pill mb-3">Bendahara</span>
                        <p class="text-muted small mb-0">Bertanggung jawab atas tata kelola keuangan & transparansi kas.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="sekbit" class="py-5 my-4">
        <div class="container py-4">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-info fw-bold text-uppercase small">Bidang Keahlian</span>
                <h2 class="fw-bold mt-1">Sekbid OSIS</h2>
                <p class="text-muted small">Klik pada bidang untuk melihat daftar pengurus & anggota</p>
            </div>

            <div class="row g-4 justify-content-center">
                <div class="col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="100">
                    <a href="{{ route('sekbit.show', 'keagamaan') }}" class="sekbit-link">
                        <div class="sekbit-box">
                            <div class="sekbit-icon"><i class="fas fa-mosque"></i></div>
                            <h5 class="fw-bold mb-1 text-dark">Keagamaan</h5>
                            <p class="text-muted small mb-2">Iman & takwa.</p>
                            <span class="badge-click"><i class="fas fa-arrow-right me-1"></i> Lihat</span>
                        </div>
                    </a>
                </div>

                <div class="col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="200">
                    <a href="{{ route('sekbit.show', 'bela-negara') }}" class="sekbit-link">
                        <div class="sekbit-box">
                            <div class="sekbit-icon"><i class="fas fa-flag"></i></div>
                            <h5 class="fw-bold mb-1 text-dark">Bela Negara</h5>
                            <p class="text-muted small mb-2">Patriotisme.</p>
                            <span class="badge-click"><i class="fas fa-arrow-right me-1"></i> Lihat</span>
                        </div>
                    </a>
                </div>

                <div class="col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="300">
                    <a href="{{ route('sekbit.show', 'bahasa-asing') }}" class="sekbit-link">
                        <div class="sekbit-box">
                            <div class="sekbit-icon"><i class="fas fa-language"></i></div>
                            <h5 class="fw-bold mb-1 text-dark">Bahasa Asing</h5>
                            <p class="text-muted small mb-2">Bahasa global.</p>
                            <span class="badge-click"><i class="fas fa-arrow-right me-1"></i> Lihat</span>
                        </div>
                    </a>
                </div>

                <div class="col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="400">
                    <a href="{{ route('sekbit.show', 'umum') }}" class="sekbit-link">
                        <div class="sekbit-box">
                            <div class="sekbit-icon"><i class="fas fa-users"></i></div>
                            <h5 class="fw-bold mb-1 text-dark">Umum</h5>
                            <p class="text-muted small mb-2">Humas & sosial.</p>
                            <span class="badge-click"><i class="fas fa-arrow-right me-1"></i> Lihat</span>
                        </div>
                    </a>
                </div>

                <div class="col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="500">
                    <a href="{{ route('sekbit.show', 'tik') }}" class="sekbit-link">
                        <div class="sekbit-box">
                            <div class="sekbit-icon"><i class="fas fa-laptop-code"></i></div>
                            <h5 class="fw-bold mb-1 text-dark">T.I.K</h5>
                            <p class="text-muted small mb-2">Digitalisasi.</p>
                            <span class="badge-click"><i class="fas fa-arrow-right me-1"></i> Lihat</span>
                        </div>
                    </a>
                </div>

                <div class="col-md-4 col-lg-2" data-aos="fade-up" data-aos-delay="600">
                    <a href="{{ route('sekbit.show', 'kesenian') }}" class="sekbit-link">
                        <div class="sekbit-box">
                            <div class="sekbit-icon"><i class="fas fa-palette"></i></div>
                            <h5 class="fw-bold mb-1 text-dark">Kesenian</h5>
                            <p class="text-muted small mb-2">Seni & budaya.</p>
                            <span class="badge-click"><i class="fas fa-arrow-right me-1"></i> Lihat</span>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>

    <section id="gallery" class="py-5 bg-dark text-white rounded-5 mx-2 mx-md-4 shadow-lg">
        <div class="container py-4">
            <div class="text-center mb-5" data-aos="fade-up">
                <span class="text-info fw-bold text-uppercase small">Momen Kegiatan</span>
                <h2 class="fw-bold text-white mt-1">Dokumentasi Event</h2>
            </div>

            <div class="row g-3">
                @forelse($latestEvents as $event)
                    @if($event->image)
                        <div class="col-md-4" data-aos="fade-up">
                            <div class="doc-item">
                                <img src="{{ asset('storage/events/' . $event->image) }}" alt="{{ $event->title }}">
                            </div>
                        </div>
                    @endif
                @empty
                    <div class="col-12 text-center text-muted py-4">Belum ada foto dokumentasi event.</div>
                @endforelse
            </div>
        </div>
    </section>

    <section id="piket" class="py-5 my-4">
        <div class="container py-4">
            <div class="row text-center mb-5" data-aos="fade-up">
                <div class="col-md-8 mx-auto">
                    <span class="text-info fw-bold text-uppercase small">Transparansi Tugas</span>
                    <h2 class="fw-bold mt-1">Jadwal Piket Hari Ini</h2>
                    <p class="text-muted">Petugas aktif untuk hari <span class="badge bg-info text-dark px-3 py-2 rounded-pill fw-bold">{{ $todayName }}</span></p>
                </div>
            </div>

            <div class="row justify-content-center" data-aos="fade-up">
                <div class="col-lg-10">
                    <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
                        <div class="card-body p-0">
                            @if($todaySchedules->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th scope="col" class="px-4 py-3">Petugas Piket</th>
                                                <th scope="col">Tugas</th>
                                                <th scope="col">Waktu Tugas</th>
                                                <th scope="col">Lokasi</th>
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
                                    <i class="fas fa-coffee fa-3x text-muted mb-3"></i>
                                    <h6 class="fw-bold text-dark">Tidak Ada Jadwal Piket</h6>
                                    <p class="text-muted small mb-0">Tidak ada petugas yang dijadwalkan untuk hari {{ $todayName }}.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <div class="container text-center">
            <h3 class="fw-bold text-white mb-2">OSIS<span class="text-info">PORTAL</span></h3>
            <p class="text-white-50 small mb-4">Portal Informasi Terpadu & Transparansi Organisasi Siswa Intra Sekolah</p>

            <div class="d-flex justify-content-center gap-3 mb-4 d-md-none">
                <a href="https://www.instagram.com/osis.smknegeri3sekayu?utm_source=ig_web_button_share_sheet&igsh=ZDNlZDc0MzIxNw==" target="_blank" class="social-icon-circle"><i class="fab fa-instagram"></i></a>
                <a href="https://www.tiktok.com/@osis.smektris?is_from_webapp=1&sender_device=pc" target="_blank" class="social-icon-circle"><i class="fab fa-tiktok"></i></a>
                <a href="https://www.youtube.com/@smektrisofficial703" target="_blank" class="social-icon-circle"><i class="fab fa-youtube"></i></a>
            </div>

            <hr class="border-secondary opacity-25 my-4">

            <div class="d-flex flex-column flex-md-row justify-content-between align-items-center">
                <p class="small mb-0 text-white-50">&copy; {{ date('Y') }} OsisApp. All Rights Reserved.</p>
                
                <div class="d-flex align-items-center gap-2 mt-2 mt-md-0">
                    <p class="small mb-0 text-white-50">Designed & Developed by</p>
                    <span class="text-info fw-bold">RAFIF HIBATULLAH</span>
                    <a href="{{ url('/home') }}" class="secret-portal ms-2" title="Dashboard Access">
                        <i class="fas fa-key small"></i>
                    </a>
                </div>
            </div>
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