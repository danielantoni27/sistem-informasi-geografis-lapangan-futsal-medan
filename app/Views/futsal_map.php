<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BetaFutsal</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        :root { 
            --navy: #0f172a; 
            --navy-accent: #1e293b; 
            --gold: #fff1b8; 
            --gold-hover: #fce38a;  
            --cream: #f8fafc;       
            --muted: #94a3b8;       
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--navy); color: var(--cream); overflow-x: hidden; }

        .leaflet-marker-icon, .leaflet-marker-shadow, .leaflet-image-layer, .leaflet-pane > svg path, .leaflet-tile-container { max-width: none !important; max-height: none !important; }

        .navbar { background: var(--navy); border-bottom: 1px solid rgba(255, 241, 184, 0.1); padding: 1.2rem 0; z-index: 1050; }
        .navbar-brand { font-weight: 800; color: var(--gold) !important; font-size: 1.5rem; letter-spacing: -1px; }
        .nav-link { font-weight: 600; color: var(--muted); font-size: 0.95rem; cursor: pointer; transition: 0.3s; text-transform: uppercase; }
        .nav-link:hover, .nav-link.active { color: #ffffff !important; }

        .page-section { display: none; min-height: calc(100vh - 82px); }
        .page-section.active { display: block; animation: fadeIn 0.5s ease-out; }
        @keyframes fadeIn { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }

        .hero-section { padding: 80px 0; display: flex; align-items: center; }
        .hero-badge { background: rgba(255, 241, 184, 0.1); color: var(--gold); padding: 8px 20px; border-radius: 50px; font-weight: 700; border: 1px solid var(--gold); margin-bottom: 2rem; display: inline-block; text-transform: uppercase; font-size: 0.8rem; letter-spacing: 0.5px; }
        .main-title { font-size: clamp(3rem, 7vw, 5.5rem); font-weight: 800; line-height: 1; margin-bottom: 1.5rem; text-transform: uppercase; }
        .main-title span { color: var(--gold); }
        .hero-desc { color: var(--muted); font-size: 1.1rem; line-height: 1.8; max-width: 550px; margin-bottom: 3rem; }
        
        .hero-img-frame { border-radius: 40px; overflow: hidden; border: 1px solid rgba(255, 241, 184, 0.3); box-shadow: 0 30px 60px -12px rgba(0,0,0,0.5); width: 100%; max-width: 420px; height: 420px; margin: 0 auto; }
        .hero-img-frame img { width: 100%; height: 100%; object-fit: cover; object-position: center; }

        .btn-gold { background: var(--gold); color: #0f172a; font-weight: 800; border-radius: 50px; padding: 16px 40px; border: none; transition: 0.3s; text-transform: uppercase; font-size: 0.95rem; }
        .btn-outline-gold { background: transparent; color: var(--gold); font-weight: 800; border-radius: 50px; padding: 16px 40px; border: 2px solid var(--gold); transition: 0.3s; text-transform: uppercase; font-size: 0.95rem; }
        .btn-gold:hover { background: var(--gold-hover); transform: translateY(-3px); }
        .btn-outline-gold:hover { background: var(--gold); color: #0f172a; transform: translateY(-3px); }

        .info-card-dashboard { background: var(--navy-accent); border: 1px solid rgba(255, 241, 184, 0.1); border-radius: 24px; padding: 2.5rem; height: 100%; transition: 0.3s; box-shadow: 0 10px 30px rgba(0,0,0,0.2); }
        .info-card-dashboard:hover { transform: translateY(-5px); border-color: var(--gold); }
        .info-icon-wrapper { color: var(--gold); font-size: 2.2rem; margin-bottom: 1.5rem; }

        .map-wrapper { display: flex; height: calc(100vh - 82px); width: 100%; }
        .sidebar { width: 400px; background: var(--navy-accent); border-right: 1px solid rgba(255, 241, 184, 0.1); padding: 2rem; overflow-y: auto; z-index: 1000; }
        #map { flex-grow: 1; z-index: 1; outline: none; }
        
        .info-label { font-size: 0.75rem; font-weight: 800; color: var(--gold); text-transform: uppercase; margin-bottom: 8px; display: block; letter-spacing: 0.5px; }
        
        .form-control, .form-select { background: var(--navy); border: 1px solid rgba(255, 241, 184, 0.2); color: var(--cream); border-radius: 10px; padding: 0.6rem 1rem; }
        .form-control:focus, .form-select:focus { background: var(--navy); border-color: var(--gold); color: var(--cream); box-shadow: 0 0 0 3px rgba(255, 241, 184, 0.1); }
        .form-control::placeholder { color: var(--muted); }
        .input-group-text { background: var(--navy); border: 1px solid rgba(255, 241, 184, 0.2); color: var(--gold); border-right: none; }
        .input-group .form-control { border-left: none; padding-left: 0; }

        .form-range { height: 6px; border-radius: 5px; background: rgba(255, 241, 184, 0.2); outline: none; padding: 0; }
        .form-range::-webkit-slider-thumb { background: var(--gold); width: 18px; height: 18px; border-radius: 50%; cursor: pointer; transition: 0.2s; }

        .star-rating { display: flex; flex-direction: row-reverse; justify-content: flex-end; gap: 8px; }
        .star-rating input { display: none; }
        .star-rating label { color: rgba(255, 241, 184, 0.2); font-size: 1.8rem; cursor: pointer; transition: 0.2s; }
        .star-rating input:checked ~ label, .star-rating label:hover, .star-rating label:hover ~ label { color: var(--gold); }

        .custom-checkbox { display: flex; align-items: center; gap: 12px; color: var(--muted); cursor: pointer; font-size: 0.95rem; font-weight: 600; margin-bottom: 10px; transition: 0.2s; }
        .custom-checkbox input { appearance: none; width: 20px; height: 20px; border: 2px solid rgba(255, 241, 184, 0.3); border-radius: 6px; background: var(--navy); cursor: pointer; position: relative; transition: 0.2s; }
        .custom-checkbox input:checked { background: var(--gold); border-color: var(--gold); }
        .custom-checkbox input:checked::after { content: '\f00c'; font-family: 'Font Awesome 6 Free'; font-weight: 900; color: #0f172a; font-size: 0.8rem; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); }

        .modal-content { background: var(--navy-accent); border: 1px solid rgba(255, 241, 184, 0.2); border-radius: 20px; overflow: hidden; color: var(--cream); position: relative; }
        .btn-close-modal { position: absolute; top: 15px; right: 15px; background: transparent; border: none; color: var(--muted); font-size: 1.5rem; transition: 0.2s; z-index: 10; }
        .detail-list-item { display: flex; align-items: flex-start; padding: 14px 0; border-bottom: 1px solid rgba(255, 241, 184, 0.1); }
        .detail-icon { width: 35px; color: var(--muted); font-size: 1.1rem; margin-top: 2px; }
        
        .leaflet-popup-content-wrapper { background: var(--navy-accent); color: var(--cream); border: 1px solid var(--gold); border-radius: 12px; }
        .leaflet-popup-tip { background: var(--gold); }
        .popup-name { font-weight: 800; font-size: 1rem; color: var(--gold); display: block; text-align: center; margin-bottom: 5px; }
        .btn-open-detail { background: var(--gold); color: #0f172a; border: none; width: 100%; padding: 8px; border-radius: 8px; font-weight: 700; font-size: 0.8rem; transition: 0.2s; }
        
        .profile-img-container { width: 140px; height: 140px; margin: -70px auto 20px; position: relative; z-index: 2; }
        .profile-img-container img { width: 100%; height: 100%; object-fit: cover; object-position: center top; border-radius: 50%; border: 5px solid var(--navy-accent); box-shadow: 0 15px 35px rgba(0,0,0,0.3); }

        .info.legend { background: white; padding: 12px 15px; border-radius: 12px; box-shadow: 0 4px 15px rgba(0,0,0,0.2); color: #333; font-family: 'Plus Jakarta Sans', sans-serif; border: 2px solid var(--navy-accent); z-index: 1000; }
        .info.legend h6 { font-weight: 800; margin-bottom: 12px; color: #000; text-transform: uppercase; font-size: 13px; letter-spacing: 0.5px; }
        .legend-item { display: flex; align-items: center; margin-bottom: 8px; font-size: 13px; font-weight: 600; }
        .legend-item img { width: 18px; height: 30px; margin-right: 12px; }

        .card-lapangan { background: var(--navy-accent); border: 1px solid rgba(255,241,184,0.2); color: var(--cream); border-radius: 16px; overflow: hidden; transition: 0.3s; }
        .card-lapangan:hover { transform: translateY(-5px); border-color: var(--gold); box-shadow: 0 10px 25px rgba(0,0,0,0.4); }
        .card-lapangan img { aspect-ratio: 16/9; width: 100%; height: auto; object-fit: cover; object-position: center; }
        .card-lapangan .card-body { padding: 1.5rem; }
        .card-lapangan h5 { color: var(--gold); font-weight: 800; font-size: 1.25rem; }
        .card-lapangan .text-icon { color: var(--muted); width: 20px; display: inline-block; text-align: center; margin-right: 8px; }

        .nav-tabs-custom { border-bottom: 1px solid rgba(255, 241, 184, 0.2); }
        .nav-tabs-custom .nav-link { color: var(--muted); border: none; font-weight: 700; padding: 10px 20px; margin-bottom: -1px; }
        .nav-tabs-custom .nav-link.active { color: var(--gold) !important; background: transparent; border-bottom: 2px solid var(--gold); }
        .review-box { background: rgba(0,0,0,0.2); border-radius: 10px; padding: 15px; margin-bottom: 10px; border: 1px solid rgba(255, 241, 184, 0.1); }

        .main-footer { background: var(--navy); border-top: 1px solid rgba(255, 241, 184, 0.1); padding: 60px 0 30px; }
        .footer-brand { font-size: 1.5rem; font-weight: 800; color: var(--gold); margin-bottom: 1rem; display: block; }
        .footer-text { color: var(--muted); font-size: 0.9rem; line-height: 1.6; }
        .footer-heading { color: var(--gold); font-weight: 700; text-transform: uppercase; font-size: 0.85rem; letter-spacing: 1px; margin-bottom: 1.5rem; }
        .footer-links { list-style: none; padding: 0; }
        .footer-links li { margin-bottom: 10px; }
        .footer-links a { color: var(--muted); text-decoration: none; font-size: 0.9rem; transition: 0.3s; cursor: pointer; }
        .footer-links a:hover { color: var(--gold); padding-left: 5px; }
        .social-circle { width: 40px; height: 40px; background: var(--navy-accent); border: 1px solid rgba(255, 241, 184, 0.1); border-radius: 50%; display: flex; align-items: center; justify-content: center; color: var(--gold); text-decoration: none; transition: 0.3s; }
        .social-circle:hover { background: var(--gold); color: var(--navy); transform: translateY(-5px); }
        .copyright-bar { border-top: 1px solid rgba(255, 241, 184, 0.05); margin-top: 50px; padding-top: 30px; text-align: center; color: var(--muted); font-size: 0.8rem; }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg sticky-top">
    <div class="container-fluid px-5">
        <a class="navbar-brand" href="#">BetaFutsal.</a>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto gap-4">
                <li class="nav-item"><a class="nav-link active" onclick="switchPage('beranda', this)">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" onclick="switchPage('maps', this)">Eksplorasi Peta</a></li>
                <li class="nav-item"><a class="nav-link" onclick="switchPage('daftar', this)">Daftar Lapangan</a></li>
                <li class="nav-item"><a class="nav-link" onclick="switchPage('tentang', this)">Profil</a></li>
            </ul>
        </div>
    </div>
</nav>

<div id="beranda" class="page-section active">
    <div class="container hero-section">
        <div class="row align-items-center">
            <div class="col-lg-7">
                <div class="hero-badge">Jelajah Lapangan Lebih Mudah</div>
                <h1 class="main-title">TAKLUKKAN<br><span>ARENAMU.</span></h1>
                <p class="hero-desc">Saatnya fokus ke permainan, bukan ribet cari lapangan. Jelajahi arena futsal terbaik, cek fasilitas, dan pilih lokasi yang paling cocok untuk pertandinganmu.</p>
                <div class="d-flex gap-3">
                    <button class="btn btn-gold" onclick="switchPage('maps', document.querySelectorAll('.nav-link')[1])">Mulai Cari Lapangan!</button>
                    <button class="btn btn-outline-gold" onclick="switchPage('tentang', document.querySelectorAll('.nav-link')[3])">Tentang Developer</button>
                </div>
            </div>
            <div class="col-lg-5 mt-5 mt-lg-0">
                <div class="hero-img-frame">
                    <img src="https://images.unsplash.com/photo-1574629810360-7efbbe195018?q=80&w=1000&auto=format&fit=crop" alt="Arena">
                </div>
            </div>
        </div>
    </div>

    <div class="py-5" style="background: var(--navy); border-top: 1px solid rgba(255, 241, 184, 0.05);">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="info-card-dashboard">
                        <div class="info-icon-wrapper"><i class="fas fa-lightbulb"></i></div>
                        <h4 class="fw-bold mb-3" style="color: var(--cream);">Solusi untuk Pecinta Futsal</h4>
                        <p style="color: var(--muted); font-size: 0.95rem; line-height: 1.7;">BetaFutsal dikembangkan untuk menyederhanakan proses pencarian lapangan futsal melalui sistem pencarian yang efisien, informatif, dan mudah digunakan.</p>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="info-card-dashboard">
                        <div class="info-icon-wrapper"><i class="fas fa-laptop-code"></i></div>
                        <h4 class="fw-bold mb-3" style="color: var(--cream);">Dibangun dengan Teknologi Terbaik</h4>
                        <p style="color: var(--muted); font-size: 0.95rem; line-height: 1.7;">Sistem kami dirancang untuk membantu pengguna menemukan lapangan futsal secara lebih cepat melalui integrasi teknologi pemetaan interaktif.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div id="maps" class="page-section">
    <div class="map-wrapper">
        <aside class="sidebar shadow-sm">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h4 class="fw-bold mb-0" style="color: var(--gold);">Master Filter</h4>
                <i class="fas fa-sliders-h" style="color: var(--muted);"></i>
            </div>
            
            <div class="mb-4">
                <label class="info-label">Cari Lapangan</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-search"></i></span>
                    <input type="text" class="form-control" id="f-search" placeholder="Ketik nama lokasi...">
                </div>
            </div>

            <hr style="border-color: rgba(255, 241, 184, 0.1); margin: 1.5rem 0;">

            <div class="mb-4">
                <div class="d-flex justify-content-between mb-2">
                    <label class="info-label mb-0">Tarif Maksimal</label>
                    <span class="fw-bold small" id="h-val" style="color: var(--cream);">Rp 300.000</span>
                </div>
                <input type="range" class="form-range" id="f-harga" min="50000" max="300000" step="10000" value="300000">
            </div>

            <div class="mb-4">
                <div class="d-flex justify-content-between mb-2">
                    <label class="info-label mb-0">Jarak Radius</label>
                    <span class="fw-bold small" id="j-val" style="color: var(--cream);">10000 m</span>
                </div>
                <input type="range" class="form-range" id="f-jarak" min="500" max="10000" step="500" value="10000">
            </div>

            <hr style="border-color: rgba(255, 241, 184, 0.1); margin: 1.5rem 0;">

            <div class="mb-4">
                <label class="info-label">Rating Minimal</label>
                <div class="star-rating">
                    <input type="radio" name="f-rating" id="star5" value="5"><label for="star5" class="fas fa-star"></label>
                    <input type="radio" name="f-rating" id="star4" value="4"><label for="star4" class="fas fa-star"></label>
                    <input type="radio" name="f-rating" id="star3" value="3"><label for="star3" class="fas fa-star"></label>
                    <input type="radio" name="f-rating" id="star2" value="2"><label for="star2" class="fas fa-star"></label>
                    <input type="radio" name="f-rating" id="star1" value="1"><label for="star1" class="fas fa-star"></label>
                </div>
            </div>

            <hr style="border-color: rgba(255, 241, 184, 0.1); margin: 1.5rem 0;">

            <div class="mb-4">
                <label class="info-label mb-3">Fasilitas Tersedia</label>
                <div class="d-flex flex-column">
                    <label class="custom-checkbox"><input type="checkbox" value="Parkir" class="f-fasilitas-check"> Area Parkir</label>
                    <label class="custom-checkbox"><input type="checkbox" value="Kantin" class="f-fasilitas-check"> Kantin / Cafe</label>
                    <label class="custom-checkbox"><input type="checkbox" value="Toilet" class="f-fasilitas-check"> Toilet / Kamar Mandi</label>
                    <label class="custom-checkbox"><input type="checkbox" value="Mushola" class="f-fasilitas-check"> Mushola</label>
                </div>
            </div>

            <div class="mt-4 pt-3" style="border-top: 1px solid rgba(255, 241, 184, 0.1);">
                <button class="btn btn-outline-gold w-100 py-2" onclick="resetFilters()">
                    <i class="fas fa-undo-alt me-2"></i>Reset Filter
                </button>
            </div>
        </aside>
        
        <div id="map"></div>
    </div>
</div>

<div id="daftar" class="page-section">
    <div class="container py-5">
        <div class="text-center mb-5">
            <h2 class="fw-bold text-uppercase" style="color: var(--gold);">Daftar Arena Futsal</h2>
            <p style="color: var(--muted);">Pilih dan temukan lapangan terbaik sesuai kebutuhan Anda.</p>
            
            <div class="row justify-content-center mt-4">
                <div class="col-md-8 col-lg-6">
                    <div class="input-group input-group-lg shadow-sm">
                        <span class="input-group-text" style="background: var(--navy-accent); border: 1px solid rgba(255, 241, 184, 0.2); color: var(--gold); border-right: none;">
                            <i class="fas fa-search"></i>
                        </span>
                        <input type="text" class="form-control" id="f-search-list" placeholder="Ketik nama lapangan futsal..." style="background: var(--navy-accent); border: 1px solid rgba(255, 241, 184, 0.2); color: var(--cream); border-left: none; box-shadow: none;">
                    </div>
                </div>
            </div>
            
        </div>
        
        <div id="daftar-container" class="row g-4"></div>
    </div>
</div>

<div id="tentang" class="page-section">
    <div class="d-flex align-items-center justify-content-center" style="min-height: calc(100vh - 82px); padding: 50px 20px;">
        <div class="col-md-8 col-lg-6 mx-auto rounded-4 position-relative" style="background: var(--navy-accent); border: 2px solid var(--gold); box-shadow: 0 25px 50px rgba(0,0,0,0.5); padding: 30px 40px 40px;">
            <div class="profile-img-container">
                <img src="/foto-daniel.jpg" alt="Daniel" onerror="this.src='https://ui-avatars.com/api/?name=Daniel+Antoni&background=fff1b8&color=0f172a'">
            </div>
            <div class="text-center">
                <h2 class="fw-bold mb-1" style="color: var(--gold); letter-spacing: -0.5px;">Daniel Antoni Tinambunan</h2>
                <div class="d-inline-flex align-items-center mt-2 px-3 py-1 rounded-pill" style="background: rgba(255, 241, 184, 0.1); border: 1px solid rgba(255, 241, 184, 0.3);">
                    <i class="fas fa-user-graduate me-2" style="color: var(--gold);"></i>
                    <span style="color: var(--cream); font-weight: 600; font-size: 0.9rem;">Mahasiswa Semester 6</span>
                </div>
                <hr style="border-color: rgba(255, 241, 184, 0.2); margin: 25px 0;">
                <div class="d-flex flex-column gap-3 text-start px-md-3">
                    <div class="d-flex align-items-center">
                        <div class="d-flex justify-content-center align-items-center rounded-circle" style="width: 45px; height: 45px; background: rgba(255, 241, 184, 0.1); color: var(--gold); font-size: 1.2rem; min-width: 45px;"><i class="fas fa-university"></i></div>
                        <div class="ms-3"><div style="font-size: 0.75rem; color: var(--muted); text-transform: uppercase; font-weight: 700;">Institusi Pendidikan</div><div style="color: var(--cream); font-weight: 600; font-size: 1.05rem;">Politeknik Negeri Medan</div></div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="d-flex justify-content-center align-items-center rounded-circle" style="width: 45px; height: 45px; background: rgba(255, 241, 184, 0.1); color: var(--gold); font-size: 1.2rem; min-width: 45px;"><i class="fas fa-microchip"></i></div>
                        <div class="ms-3"><div style="font-size: 0.75rem; color: var(--muted); text-transform: uppercase; font-weight: 700;">Jurusan</div><div style="color: var(--cream); font-weight: 600; font-size: 1.05rem;">Teknik Komputer dan Informatika</div></div>
                    </div>
                    <div class="d-flex align-items-center">
                        <div class="d-flex justify-content-center align-items-center rounded-circle" style="width: 45px; height: 45px; background: rgba(255, 241, 184, 0.1); color: var(--gold); font-size: 1.2rem; min-width: 45px;"><i class="fas fa-laptop-code"></i></div>
                        <div class="ms-3"><div style="font-size: 0.75rem; color: var(--muted); text-transform: uppercase; font-weight: 700;">Program Studi</div><div style="color: var(--cream); font-weight: 600; font-size: 1.05rem;">Teknologi Rekayasa Perangkat Lunak</div></div>
                    </div>
                </div>
                <div class="mt-4 pt-4 d-flex justify-content-center gap-3" style="border-top: 1px solid rgba(255, 241, 184, 0.1);">
                    <a class="social-circle"><i class="fab fa-github"></i></a>
                    <a class="social-circle"><i class="fab fa-linkedin-in"></i></a>
                    <a class="social-circle"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>

<footer class="main-footer">
    <div class="container">
        <div id="brand-footer-container" class="row g-4">
            <div class="col-lg-4">
                <span class="footer-brand">BetaFutsal</span>
                <p class="footer-text">Sistem informasi geografis tercanggih untuk pencarian arena futsal presisi di kawasan Medan.</p>
            </div>
            <div class="col-lg-2 col-md-4 ms-auto">
                <h5 class="footer-heading">Navigasi</h5>
                <ul class="footer-links">
                    <li><a onclick="switchPage('beranda', document.querySelectorAll('.nav-link')[0])">Beranda</a></li>
                    <li><a onclick="switchPage('maps', document.querySelectorAll('.nav-link')[1])">Eksplorasi Peta</a></li>
                    <li><a onclick="switchPage('tentang', document.querySelectorAll('.nav-link')[3])">Profil</a></li>
                </ul>
            </div>
            <div class="col-lg-2 col-md-4">
                <h5 class="footer-heading">Teknologi</h5>
                <ul class="footer-links">
                    <li><a>CodeIgniter 4</a></li>
                    <li><a>PostGIS</a></li>
                    <li><a>Leaflet.js</a></li>
                    <li><a>OSRM API</a></li>
                </ul>
            </div>
        </div>
        
        <div class="copyright-bar">
            &copy; 2026 Daniel Antoni Tinambunan. Dibuat untuk komunitas futsal Medan.
        </div>
    </div>
</footer>

<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" id="detailContentTarget"></div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    const polmedLat = 3.5629996833795974;
    const polmedLon = 98.65554965235378;
    const map = L.map('map', { zoomControl: false }).setView([polmedLat, polmedLon], 14);
    
    L.control.zoom({ position: 'bottomright' }).addTo(map);

    L.tileLayer('http://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3']
    }).addTo(map);

    const legend = L.control({position: 'bottomleft'});
    legend.onAdd = function (map) {
        const div = L.DomUtil.create('div', 'info legend');
        div.innerHTML = `
            <h6>Legend Map</h6>
            <div class="legend-item"><img src="https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-yellow.png"><span>Lapangan Futsal</span></div>`;
        return div;
    };
    legend.addTo(map);

    let layerGroup = L.layerGroup().addTo(map);

    function switchPage(id, element) {
        document.querySelectorAll('.page-section').forEach(p => p.classList.remove('active'));
        document.querySelectorAll('.nav-link').forEach(n => n.classList.remove('active'));
        document.getElementById(id).classList.add('active');
        if(element) element.classList.add('active');
        
        const footerContainer = document.getElementById('brand-footer-container');
        if (id === 'beranda') {
            footerContainer.style.display = 'flex';
        } else {
            footerContainer.style.display = 'none';
        }

        if(id === 'maps') setTimeout(() => map.invalidateSize(), 200);
        window.scrollTo({top: 0, behavior: 'smooth'});
    }

    document.getElementById('f-harga').addEventListener('input', function() { document.getElementById('h-val').innerText = 'Rp ' + parseInt(this.value).toLocaleString('id-ID'); });
    document.getElementById('f-jarak').addEventListener('input', function() { document.getElementById('j-val').innerText = this.value + ' m'; });
    document.getElementById('f-harga').addEventListener('change', loadMarkers);
    document.getElementById('f-jarak').addEventListener('change', loadMarkers);

    let searchTimeout;

    // EVENT PENCARIAN DARI SIDEBAR PETA (Sinkron ke Daftar Lapangan)
    document.getElementById('f-search').addEventListener('input', function() {
        document.getElementById('f-search-list').value = this.value; // Sync text
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => { loadMarkers(); }, 400); 
    });

    // EVENT PENCARIAN DARI HALAMAN DAFTAR LAPANGAN (Sinkron ke Peta)
    document.getElementById('f-search-list').addEventListener('input', function() {
        document.getElementById('f-search').value = this.value; // Sync text
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => { loadMarkers(); }, 400); 
    });

    document.querySelectorAll('input[name="f-rating"]').forEach(rb => { rb.addEventListener('change', loadMarkers); });
    document.querySelectorAll('.f-fasilitas-check').forEach(cb => { cb.addEventListener('change', loadMarkers); });

    function generateStars(rating) {
        let ratingValue = parseFloat(rating) || 0;
        let starsHtml = '';
        for (let i = 1; i <= 5; i++) {
            if (ratingValue >= i) {
                starsHtml += '<i class="fas fa-star"></i>';
            } else if (ratingValue >= i - 0.5) {
                starsHtml += '<i class="fas fa-star-half-alt"></i>';
            } else {
                starsHtml += '<i class="far fa-star"></i>';
            }
        }
        return starsHtml;
    }

    function openDetailModal(dataEncoded) {
        const item = JSON.parse(decodeURIComponent(dataEncoded));
        const namaFile = item.image_url ? item.image_url.trim() : '';
        const imgSrc = namaFile !== '' ? `<?= base_url() ?>/${namaFile}` : 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=800&q=80';

        const html = `
            <button class="btn-close-modal" data-bs-dismiss="modal"><i class="fas fa-times"></i></button>
            <div class="px-4 pt-4 pb-2">
                <h3 class="fw-bold mb-1" style="color:var(--gold)">${item.nama_lapangan}</h3>
                <div style="color: var(--muted); font-size: 0.9rem;">
                    <span class="text-warning" style="letter-spacing: 2px;">${generateStars(item.rating)}</span> 
                    <span class="ms-2 fw-bold text-white">${item.rating !== null ? item.rating : '0'}</span>
                </div>
            </div>
            
            <ul class="nav nav-tabs nav-tabs-custom px-4 mt-2" id="myTab" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="detail-tab" data-bs-toggle="tab" data-bs-target="#detail-pane" type="button" role="tab">Informasi</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="ulasan-tab" data-bs-toggle="tab" data-bs-target="#ulasan-pane" type="button" role="tab">Ulasan Pengguna</button>
                </li>
            </ul>

            <div class="tab-content" id="myTabContent">
                <div class="tab-pane fade show active" id="detail-pane" role="tabpanel">
                    <div style="padding:1rem 1.5rem 0; margin-bottom:1rem;">
                        <img src="${imgSrc}" style="width:100%; aspect-ratio:16/9; object-fit:cover; object-position:center; border-radius:10px; border: 1px solid rgba(255,241,184,0.2);">
                    </div>
                    <div class="px-4 pb-4">
                        <div class="detail-list-item">
                            <div class="detail-icon"><i class="fas fa-map-marker-alt"></i></div>
                            <div>${item.alamat || 'Alamat tidak tersedia'}</div>
                        </div>
                        <div class="detail-list-item">
                            <div class="detail-icon"><i class="fas fa-clock"></i></div>
                            <div>Waktu Operasi: <strong>${item.jam_buka || 'Tidak dinyatakan'}</strong></div>
                        </div>
                        <div class="detail-list-item">
                            <div class="detail-icon"><i class="fas fa-check-circle"></i></div>
                            <div>Fasilitas: <strong>${item.fasilitas || 'Tiada data'}</strong></div>
                        </div>
                        <div class="detail-list-item" style="border-bottom: none;">
                            <div class="detail-icon"><i class="fas fa-money-bill-wave"></i></div>
                            <div>Tarif: Rp ${parseInt(item.harga_per_jam).toLocaleString('id-ID')} / Jam</div>
                        </div>
                    </div>
                </div>

                <div class="tab-pane fade px-4 py-3" id="ulasan-pane" role="tabpanel">
                    <div id="review-list-container" style="max-height: 200px; overflow-y: auto; margin-bottom: 20px;">
                        <div class="text-center text-muted small py-3">Memuat ulasan...</div>
                    </div>
                    
                    <div style="border-top: 1px solid rgba(255,241,184,0.2); padding-top: 15px;">
                        <h6 style="color: var(--gold); margin-bottom: 15px;">Tambahkan Ulasan Anda</h6>
                        <input type="text" id="input-nama" class="form-control mb-3" placeholder="Nama Anda" style="background: rgba(0,0,0,0.2);">
                        
                        <div class="d-flex align-items-center gap-3 mb-3">
                            <span style="color: var(--muted); font-size: 0.95rem;">Rating:</span>
                            <div class="star-rating" style="width: max-content;">
                                <input type="radio" name="modal-rating" id="m-star5" value="5" checked><label for="m-star5" class="fas fa-star"></label>
                                <input type="radio" name="modal-rating" id="m-star4" value="4"><label for="m-star4" class="fas fa-star"></label>
                                <input type="radio" name="modal-rating" id="m-star3" value="3"><label for="m-star3" class="fas fa-star"></label>
                                <input type="radio" name="modal-rating" id="m-star2" value="2"><label for="m-star2" class="fas fa-star"></label>
                                <input type="radio" name="modal-rating" id="m-star1" value="1"><label for="m-star1" class="fas fa-star"></label>
                            </div>
                        </div>

                        <textarea id="input-komentar" class="form-control mb-3" placeholder="Tulis pengalaman bermain di sini..." rows="2" style="background: rgba(0,0,0,0.2);"></textarea>
                        
                        <button class="btn btn-gold w-100 py-2" onclick="submitReviewDb(${item.id})">Kirim Ulasan</button>
                    </div>
                </div>
            </div>`;
        
        document.getElementById('detailContentTarget').innerHTML = html;
        new bootstrap.Modal(document.getElementById('modalDetail')).show();

        loadUlasan(item.id);
    }

    function loadUlasan(id_lapangan) {
        fetch(`<?= base_url('api/list_ulasan') ?>/${id_lapangan}`)
        .then(res => res.json())
        .then(data => {
            const container = document.getElementById('review-list-container');
            if(data.length === 0) {
                container.innerHTML = '<p class="text-muted small text-center pt-3">Belum ada ulasan. Jadilah yang pertama!</p>';
                return;
            }
            let html = '';
            data.forEach(r => {
                let dateObj = new Date(r.tanggal_dibuat);
                let dateStr = dateObj.toLocaleDateString('id-ID', { year: 'numeric', month: 'short', day: 'numeric' });
                
                html += `
                <div class="review-box" style="animation: fadeIn 0.5s;">
                    <div class="d-flex justify-content-between">
                        <div>
                            <strong style="color: var(--gold);">${r.nama_pengguna}</strong>
                            <span class="text-muted small ms-2" style="font-size:0.7rem;">${dateStr}</span>
                        </div>
                        <span class="text-warning small" style="letter-spacing: 1px;">${generateStars(r.rating)}</span>
                    </div>
                    <p class="mb-0 small mt-1" style="color: var(--cream);">${r.komentar}</p>
                </div>`;
            });
            container.innerHTML = html;
        });
    }

    function submitReviewDb(id_lapangan) {
        const nama = document.getElementById('input-nama').value;
        const ratingElement = document.querySelector('input[name="modal-rating"]:checked');
        const rating = ratingElement ? ratingElement.value : '5'; 
        const komentar = document.getElementById('input-komentar').value;

        if(!nama || !komentar) { 
            alert("Nama dan Komentar wajib diisi!"); 
            return; 
        }

        let formData = new FormData();
        formData.append('id_lapangan', id_lapangan);
        formData.append('nama_pengguna', nama);
        formData.append('rating', rating);
        formData.append('komentar', komentar);

        fetch(`<?= base_url('api/tambah_ulasan') ?>`, {
            method: 'POST',
            body: formData
        })
        .then(res => res.json())
        .then(data => {
            if(data.status === 'success') {
                document.getElementById('input-nama').value = '';
                document.getElementById('input-komentar').value = '';
                document.getElementById('m-star5').checked = true;
                loadUlasan(id_lapangan); 
            } else {
                alert('Terjadi kesalahan saat menyimpan ulasan.');
            }
        })
        .catch(err => {
            console.error(err);
            alert('Gagal terhubung ke server database.');
        });
    }

    async function loadMarkers() {
        // Karena ada 2 input search yang disinkronkan, kita cukup ambil dari f-search
        const h = document.getElementById('f-harga').value;
        const j = document.getElementById('f-jarak').value;
        const s = document.getElementById('f-search').value;
        const r = document.querySelector('input[name="f-rating"]:checked')?.value || '0';
        const f = Array.from(document.querySelectorAll('.f-fasilitas-check:checked')).map(cb => cb.value).join(',');
        
        const urlAPI = `<?= base_url('api/futsal') ?>?harga=${h}&jarak=${j}&search=${encodeURIComponent(s)}&rating=${r}&fasilitas=${encodeURIComponent(f)}`;
        const resp = await fetch(urlAPI);
        const data = await resp.json();
        
        layerGroup.clearLayers();
        const futsalIcon = new L.Icon({
            iconUrl: 'https://raw.githubusercontent.com/pointhi/leaflet-color-markers/master/img/marker-icon-2x-yellow.png',
            shadowUrl: 'https://cdnjs.cloudflare.com/ajax/libs/leaflet/0.7.7/images/marker-shadow.png',
            iconSize: [25, 41], iconAnchor: [12, 41], popupAnchor: [1, -34], shadowSize: [41, 41]
        });

        let listHtml = '';

        data.forEach(item => {
            const lat = parseFloat(item.lat), lng = parseFloat(item.lng);
            const dataStr = encodeURIComponent(JSON.stringify(item));
            const imgSrc = item.image_url ? `<?= base_url() ?>/${item.image_url.trim()}` : 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?w=800&q=80';

            if(!isNaN(lat) && !isNaN(lng)) {
                L.marker([lat, lng], {icon: futsalIcon}).addTo(layerGroup).bindPopup(`<div class="p-1"><span class="popup-name">${item.nama_lapangan}</span><button class="btn-open-detail" onclick="openDetailModal('${dataStr}')">Detail</button></div>`);
            }

            listHtml += `
            <div class="col-md-6 col-lg-4">
                <div class="card-lapangan">
                    <img src="${imgSrc}" alt="${item.nama_lapangan}">
                    <div class="card-body">
                        <h5>${item.nama_lapangan}</h5>
                        <p class="small mb-2" style="color: var(--muted);"><span class="text-icon"><i class="fas fa-map-marker-alt"></i></span>${item.alamat}</p>
                        <p class="small mb-2" style="color: var(--muted);"><span class="text-icon"><i class="fas fa-clock"></i></span>${item.jam_buka}</p>
                        <p class="small mb-3" style="color: var(--muted);"><span class="text-icon"><i class="fas fa-money-bill-wave"></i></span>Rp ${parseInt(item.harga_per_jam).toLocaleString('id-ID')} / Jam</p>
                        
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-3" style="border-top: 1px solid rgba(255,241,184,0.1);">
                            <span class="text-warning fw-bold" style="letter-spacing: 1px;">
                                ${generateStars(item.rating)} <span class="ms-1" style="color: var(--cream);">${item.rating || '0'}</span>
                            </span>
                            <button class="btn btn-sm btn-outline-gold" onclick="openDetailModal('${dataStr}')">Lihat Detail</button>
                        </div>
                    </div>
                </div>
            </div>`;
        });

        const container = document.getElementById('daftar-container');
        if (data.length > 0) {
            container.innerHTML = listHtml;
        } else {
            container.innerHTML = `<div class="col-12 text-center py-5"><h5 style="color: var(--muted);">Data lapangan tidak ditemukan dengan filter yang dipilih.</h5></div>`;
        }
    }

    function resetFilters() {
        document.getElementById('f-search').value = '';
        document.getElementById('f-search-list').value = ''; // Mengosongkan Search Bar Baru
        document.getElementById('f-harga').value = '300000';
        document.getElementById('h-val').innerText = 'Rp 300.000';
        document.getElementById('f-jarak').value = '10000';
        document.getElementById('j-val').innerText = '10000 m';
        document.querySelectorAll('input[name="f-rating"]').forEach(rb => rb.checked = false);
        document.querySelectorAll('.f-fasilitas-check').forEach(cb => cb.checked = false);
        loadMarkers();
    }
    loadMarkers();
</script>
</body>
</html>