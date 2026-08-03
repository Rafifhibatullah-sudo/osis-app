<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sekbid {{ $sekbit['nama'] }} - OSIS Portal</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">

    <style>
        body { 
            font-family: 'Poppins', sans-serif; 
            background: #f8f9fa; 
            color: #2b2d42; 
            overflow-x: hidden;
        }

        /* HERO SECTION WITH GRADIENT & ANIMATION */
        .hero-sekbit {
            background: linear-gradient(135deg, #0a192f 0%, #172a45 100%);
            padding: 100px 0 70px; 
            color: white;
            border-radius: 0 0 50px 50px; 
            text-align: center; 
            position: relative;
            box-shadow: 0 10px 30px rgba(10, 25, 47, 0.3);
        }

        /* TOMBOL KEMBALI ANIMATIF */
        .back-btn {
            position: absolute; 
            top: 25px; 
            left: 25px; 
            color: white;
            text-decoration: none; 
            background: rgba(255, 255, 255, 0.12);
            padding: 10px 22px; 
            border-radius: 30px; 
            font-size: 0.9rem;
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .back-btn:hover { 
            background: #00d2ff; 
            color: #0a192f;
            transform: translateX(-5px) scale(1.05);
            box-shadow: 0 5px 15px rgba(0, 210, 255, 0.4);
        }

        /* PROFILE CARD WITH ELEGANT HOVER ANIMATION */
        .profile-card {
            background: white; 
            border-radius: 22px; 
            padding: 30px 20px;
            text-align: center; 
            border: 1px solid rgba(0,0,0,0.05);
            box-shadow: 0 10px 25px rgba(0,0,0,0.04); 
            height: 100%;
            transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);
            position: relative;
            overflow: hidden;
        }

        /* EFEK HOVER: TERANGKAP & GLOWING */
        .profile-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 20px 40px rgba(0, 210, 255, 0.15);
            border-color: #00d2ff;
        }

        /* AVATAR CIRCLE ANIMATION */
        .avatar-circle {
            width: 80px; 
            height: 80px; 
            background: rgba(0, 210, 255, 0.1);
            color: #0084ff; 
            border-radius: 50%; 
            display: flex;
            align-items: center; 
            justify-content: center; 
            margin: 0 auto 18px; 
            font-size: 2.2rem;
            transition: all 0.5s ease;
        }

        .profile-card:hover .avatar-circle {
            background: #00d2ff;
            color: #0a192f;
            transform: rotate(360deg) scale(1.1);
        }

        /* GARIS PEMBATAS DEKORATIF */
        .divider-line {
            width: 60px;
            height: 4px;
            background: linear-gradient(90deg, #00d2ff, #0077b6);
            border-radius: 2px;
            margin: 10px auto 0;
        }
    </style>
</head>
<body>

    <a href="{{ route('landing') }}" class="back-btn">
        <i class="fas fa-arrow-left me-2"></i> Kembali ke Beranda
    </a>

    <section class="hero-sekbit">
        <div class="container" data-aos="zoom-in" data-aos-duration="1000">
            <span class="badge bg-info text-dark px-3 py-2 rounded-pill fw-bold mb-3 shadow-sm">
                <i class="fas fa-sitemap me-1"></i> STRUKTUR KEPENGURUSAN
            </span>
            <h1 class="display-4 fw-bold text-white">Sekbid {{ $sekbit['nama'] }}</h1>
            <p class="text-white-50 lead mx-auto" style="max-width: 600px;">Daftar Pengurus Harian & Anggota Aktif Organisasi</p>
        </div>
    </section>

    <div class="container py-5">
        
        <div class="row g-4 justify-content-center mb-5">
            <div class="col-12 text-center mb-3" data-aos="fade-up">
                <h3 class="fw-bold mb-1">Pimpinan Sekbid</h3>
                <div class="divider-line"></div>
            </div>
            
            <div class="col-md-5 col-lg-4" data-aos="fade-up" data-aos-delay="200" data-aos-duration="800">
                <div class="profile-card">
                    <div class="avatar-circle"><i class="fas fa-user-tie"></i></div>
                    <h5 class="fw-bold mb-2">{{ $sekbit['ketua'] }}</h5>
                    <span class="badge bg-primary px-3 py-2 rounded-pill shadow-sm">Ketua Sekbid</span>
                </div>
            </div>

            <div class="col-md-5 col-lg-4" data-aos="fade-up" data-aos-delay="400" data-aos-duration="800">
                <div class="profile-card">
                    <div class="avatar-circle"><i class="fas fa-user-shield"></i></div>
                    <h5 class="fw-bold mb-2">{{ $sekbit['wakil'] }}</h5>
                    <span class="badge bg-info text-dark px-3 py-2 rounded-pill shadow-sm">Wakil Ketua Sekbid</span>
                </div>
            </div>
        </div>3

        <div class="row g-4">
            <div class="col-12 text-center mb-3" data-aos="fade-up">
                <h3 class="fw-bold mb-1">Anggota Sekbid</h3>
                <div class="divider-line"></div>
            </div>
            
            @foreach($sekbit['anggota'] as $index => $namaAnggota)
            <div class="col-md-4 col-lg-3" data-aos="fade-up" data-aos-delay="{{ 100 * ($index + 1) }}" data-aos-duration="700">
                <div class="profile-card">
                    <div class="avatar-circle" style="width: 65px; height: 65px; font-size: 1.5rem;">
                        <i class="fas fa-user"></i>
                    </div>
                    <h6 class="fw-bold mb-1">{{ $namaAnggota }}</h6>
                    <small class="text-muted">Anggota Aktif</small>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            once: true, // Animasi cuma jalan 1 kali saat di-scroll biar tidak mengganggu
            easing: 'ease-out-back'
        });
    </script>
</body>
</html>