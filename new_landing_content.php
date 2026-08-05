<!DOCTYPE html>
<html lang="ms">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MyLab - Sistem Tempahan Bilik</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');

    :root {
      --bg-main: #FAFBFF;
      --bg-card: #FFFFFF;
      --purple-primary: #7C3AED;
      --purple-hover: #6D28D9;
      --text-gray: #64748B;
      --text-dark: #0F172A;
      --border-color: rgba(0, 0, 0, 0.08);
      --shadow-sm: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
      --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.05), 0 4px 6px -2px rgba(0, 0, 0, 0.03);
      --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.05), 0 10px 10px -5px rgba(0, 0, 0, 0.02);
      --shadow-floating: 0 25px 50px -12px rgba(124, 58, 237, 0.25);
    }

    body {
      background-color: var(--bg-main);
      color: var(--text-dark);
      font-family: 'Inter', sans-serif;
      overflow-x: hidden;
    }

    /* Navbar */
    .landing-nav {
      padding: 1.5rem 0;
      transition: all 0.3s ease;
      background: transparent;
    }
    .landing-nav.scrolled {
      background: rgba(255, 255, 255, 0.95);
      backdrop-filter: blur(10px);
      padding: 1rem 0;
      border-bottom: 1px solid var(--border-color);
      box-shadow: var(--shadow-sm);
    }
    .nav-link {
      font-size: 0.95rem;
      font-weight: 500;
      color: var(--text-dark);
      transition: color 0.3s;
    }
    .nav-link:hover { color: var(--purple-primary); }
    
    .btn-purple {
      background-color: var(--purple-primary);
      color: #fff;
      border: none;
      transition: all 0.3s;
    }
    .btn-purple:hover {
      background-color: var(--purple-hover);
      color: #fff;
      transform: translateY(-2px);
      box-shadow: 0 8px 20px rgba(124, 58, 237, 0.3);
    }
    .btn-outline-dark {
      border: 1px solid var(--border-color);
      color: var(--text-dark);
    }
    .btn-outline-dark:hover {
      background-color: rgba(0,0,0,0.02);
      color: var(--purple-primary);
      border-color: var(--purple-primary);
    }

    /* Hero Section */
    .hero-section {
      padding-top: 150px;
      padding-bottom: 100px;
      position: relative;
    }
    .hero-section::before {
        content: '';
        position: absolute;
        top: -10%; right: -5%;
        width: 600px; height: 600px;
        background: radial-gradient(circle, rgba(124,58,237,0.1) 0%, transparent 70%);
        border-radius: 50%;
        z-index: -1;
    }

    .text-purple-gradient {
      background: linear-gradient(135deg, #7C3AED, #4F46E5);
      -webkit-background-clip: text;
      -webkit-text-fill-color: transparent;
    }
    .bg-purple-soft {
      background: rgba(124, 58, 237, 0.08);
    }
    .text-purple { color: var(--purple-primary) !important; }

    /* 3D Isometric Image & Floating Widgets */
    .hero-image-wrapper {
        position: relative;
        perspective: 1200px;
        max-width: 600px;
        margin: 0 auto;
    }
    .hero-img {
        width: 100%;
        object-fit: contain;
        transform: rotateY(-5deg) rotateX(2deg) scale(1.05);
        filter: drop-shadow(0 30px 40px rgba(0,0,0,0.1));
        animation: floatImg 8s ease-in-out infinite;
    }

    /* Glassmorphic Base */
    .glass-widget {
        position: absolute;
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(16px);
        -webkit-backdrop-filter: blur(16px);
        border: 1px solid rgba(255, 255, 255, 1);
        border-radius: 20px;
        box-shadow: var(--shadow-floating);
    }

    /* Widget: Calendar */
    .widget-cal {
        top: 25%; left: -10%;
        padding: 1.25rem;
        width: 180px;
        transform: translateZ(60px);
        animation: float 6s ease-in-out infinite;
    }
    .widget-cal-header { display:flex; justify-content:space-between; align-items:center; font-weight:700; font-size:0.8rem; margin-bottom:1rem; }
    .widget-cal-grid { display:grid; grid-template-columns: repeat(7, 1fr); gap:4px; text-align:center; font-size:0.6rem; color:var(--text-gray); }
    .widget-cal-grid .day { font-weight: 600; margin-bottom:4px; }
    .widget-cal-grid .date { padding: 4px 0; border-radius: 6px; }
    .widget-cal-grid .date.active { background: var(--purple-primary); color: white; box-shadow: 0 4px 10px rgba(124,58,237,0.4); }

    /* Widget: Booking Form */
    .widget-form {
        top: 15%; right: -5%;
        padding: 1.5rem;
        width: 280px;
        transform: translateZ(80px);
        animation: float 7s ease-in-out infinite 1s;
    }
    .widget-form-title { font-weight: 700; font-size: 1.1rem; margin-bottom: 1.25rem; }
    .widget-form-field { 
        display:flex; align-items:center; gap: 10px;
        background: #F8FAFC; padding: 10px 12px; border-radius: 10px; border: 1px solid var(--border-color); margin-bottom: 12px;
        font-size: 0.8rem; font-weight: 500; color: var(--text-dark);
    }
    .widget-form-field i { color: var(--purple-primary); font-size: 1rem; }

    /* Widget: Toast */
    .widget-toast {
        bottom: 10%; right: 15%;
        padding: 12px 20px;
        border-radius: 50px;
        display: flex; align-items: center; gap: 10px;
        background: rgba(255, 255, 255, 0.9);
        border: 1px solid rgba(16, 185, 129, 0.2);
        box-shadow: 0 15px 30px rgba(16, 185, 129, 0.15);
        transform: translateZ(100px);
        animation: float 5s ease-in-out infinite 2s;
    }
    .toast-icon { width: 28px; height: 28px; background: #10B981; color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 0.9rem;}

    @keyframes float {
        0%, 100% { transform: translateY(0) translateZ(60px); }
        50% { transform: translateY(-15px) translateZ(60px); }
    }
    @keyframes floatImg {
        0%, 100% { transform: rotateY(-5deg) rotateX(2deg) scale(1.05) translateY(0); }
        50% { transform: rotateY(-5deg) rotateX(2deg) scale(1.05) translateY(-10px); }
    }

    /* Section Global */
    .section-padding { padding: 80px 0; }
    .section-title { font-weight: 800; margin-bottom: 10px; font-size: 2rem; color: var(--text-dark); }
    .section-subtitle { color: var(--text-gray); font-size: 1rem; margin-bottom: 40px; }
    .view-all-link { color: var(--purple-primary); text-decoration: none; font-size: 0.95rem; font-weight: 600; }
    .view-all-link:hover { color: var(--purple-hover); text-decoration: underline; }

    /* Room Cards */
    .room-card {
      background: var(--bg-card);
      border: 1px solid var(--border-color);
      border-radius: 20px;
      overflow: hidden;
      transition: all 0.3s;
      height: 100%;
      box-shadow: var(--shadow-sm);
    }
    .room-card:hover {
      transform: translateY(-8px);
      border-color: rgba(124, 58, 237, 0.2);
      box-shadow: var(--shadow-lg);
    }
    .room-img { height: 200px; object-fit: cover; width: 100%; }
    .room-card-body { padding: 1.5rem; }
    .room-badge {
      background: white;
      width: 48px; height: 48px;
      border-radius: 14px; display: flex; align-items: center; justify-content: center;
      color: var(--purple-primary); margin-top: -40px; position: relative; z-index: 2;
      box-shadow: var(--shadow-md);
      font-size: 1.25rem;
    }
    .status-badge {
      padding: 0.35rem 0.85rem; border-radius: 50px; font-size: 0.75rem; font-weight: 600;
    }
    .status-tersedia { background: rgba(16, 185, 129, 0.1); color: #059669; }

    /* Calendar Section */
    .calendar-container {
      background: var(--bg-card);
      border: 1px solid var(--border-color);
      border-radius: 24px;
      padding: 2rem;
      box-shadow: var(--shadow-md);
    }
    .calendar-header {
      display: flex; justify-content: space-between; align-items: center;
      margin-bottom: 1.5rem;
    }
    .calendar-grid {
      display: grid; grid-template-columns: repeat(7, minmax(0, 1fr)); gap: 12px;
    }
    .cal-day-header { text-align: center; color: var(--text-gray); font-size: 0.85rem; font-weight: 600; padding-bottom: 15px; border-bottom: 1px solid var(--border-color); }
    .cal-cell {
      min-height: 110px;
      border: 1px solid rgba(0,0,0,0.04);
      border-radius: 12px;
      padding: 10px;
      position: relative;
      background: #FAFBFF;
      transition: all 0.2s;
    }
    .cal-cell:hover { background: white; border-color: rgba(124,58,237,0.3); box-shadow: var(--shadow-sm); }
    .cal-date { font-size: 0.9rem; font-weight:600; color: var(--text-dark); margin-bottom: 8px; }
    .cal-cell.active { border-color: var(--purple-primary); background: rgba(124,58,237,0.03); }
    .cal-cell.active .cal-date {
      background: var(--purple-primary); color: #fff; width: 28px; height: 28px; border-radius: 50%;
      display: flex; align-items: center; justify-content: center;
    }
    .cal-event {
      font-size: 0.75rem; padding: 5px 8px; border-radius: 6px; margin-bottom: 5px; font-weight: 500;
      white-space: nowrap; overflow: hidden; text-overflow: ellipsis;
    }
    .event-purple { background: rgba(124, 58, 237, 0.1); color: var(--purple-hover); border-left: 3px solid var(--purple-primary); }
    .event-green { background: rgba(16, 185, 129, 0.1); color: #059669; border-left: 3px solid #10B981; }
    .event-red { background: rgba(239, 68, 68, 0.1); color: #DC2626; border-left: 3px solid #EF4444; }

    .legend-dot { width: 12px; height: 12px; border-radius: 50%; display: inline-block; margin-right: 6px; vertical-align: middle;}

    /* Stats Footer */
    .stats-footer {
      background: white;
      border: 1px solid var(--border-color);
      padding: 3rem 0;
      margin-top: 60px;
      margin-bottom: 60px;
      border-radius: 30px;
      box-shadow: var(--shadow-sm);
    }
    .stat-box { display: flex; align-items: center; gap: 20px; }
    .stat-icon {
      width: 60px; height: 60px; border-radius: 16px; background: rgba(124, 58, 237, 0.1);
      color: var(--purple-primary); display: flex; align-items: center; justify-content: center; font-size: 1.8rem;
    }
    .stat-val { font-size: 2rem; font-weight: 800; margin-bottom: 0; line-height: 1; color: var(--text-dark); }
    .stat-label { font-size: 0.95rem; color: var(--text-gray); font-weight: 500; margin-top: 4px;}

    @media (max-width: 991px) {
        .widget-form { display: none; }
        .widget-cal { display: none; }
        .widget-toast { bottom: 0; right: 0; }
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg landing-nav fixed-top" id="mainNav">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="#">
        <div style="background:var(--purple-primary); width:36px; height:36px; border-radius:10px; display:flex; align-items:center; justify-content:center; box-shadow: 0 4px 10px rgba(124,58,237,0.3);">
            <i class="bi bi-building text-white fs-5"></i>
        </div>
        <span class="text-dark fw-bold fs-4 ms-1" style="letter-spacing: -0.5px;">MyLab</span>
      </a>
      <div class="d-none d-lg-flex gap-3 ms-auto">
        <a href="login.php" class="btn btn-outline-dark rounded-pill px-4 fw-semibold">Log Masuk</a>
        <a href="signup.php" class="btn btn-purple rounded-pill px-4 fw-semibold shadow-sm">Daftar Sekarang</a>
      </div>
    </div>
  </nav>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <div class="row align-items-center">
        <div class="col-lg-5 mb-5 mb-lg-0 z-1">
          <div class="badge bg-purple-soft text-purple mb-4 rounded-pill px-3 py-2 d-inline-flex align-items-center gap-2 border" style="border-color: rgba(124,58,237,0.2) !important;">
            <i class="bi bi-stars"></i> Inovasi Tempahan Bilik
          </div>
          <h1 class="display-4 fw-bolder mb-4 text-dark" style="line-height: 1.15; letter-spacing: -1px;">
            Book Your Room.<br>
            <span class="text-purple-gradient">Focus Better.</span>
          </h1>
          <p class="text-gray mb-5 fs-5" style="max-width: 450px; line-height: 1.6;">
            Tingkatkan produktiviti anda. Tempah makmal, bilik perbincangan, dan dewan kuliah dengan platform pintar yang pantas dan mudah.
          </p>
          <div class="d-flex flex-wrap gap-3">
            <a href="signup.php" class="btn btn-purple rounded-pill px-5 py-3 fw-bold d-inline-flex align-items-center gap-2 shadow" style="font-size: 1.1rem;">
              Tempah Sekarang <i class="bi bi-arrow-right"></i>
            </a>
          </div>
          
          <div class="d-flex align-items-center gap-4 mt-5 pt-3 border-top" style="border-color: rgba(0,0,0,0.05) !important;">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-shield-check text-purple fs-4"></i>
                <div class="fw-semibold text-dark fs-6">Sistem Selamat</div>
            </div>
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-lightning-charge text-purple fs-4"></i>
                <div class="fw-semibold text-dark fs-6">Pengesahan Segera</div>
            </div>
          </div>
        </div>
        
        <div class="col-lg-7 position-relative">
          <div class="hero-image-wrapper">
              <img src="assets/img/mylab_hero_3d.png" class="hero-img" alt="3D Computer Lab">
              
              <!-- Floating Calendar Widget -->
              <div class="glass-widget widget-cal">
                  <div class="widget-cal-header">
                      <i class="bi bi-chevron-left text-muted"></i>
                      <span>Mei 2025</span>
                      <i class="bi bi-chevron-right text-muted"></i>
                  </div>
                  <div class="widget-cal-grid">
                      <div class="day">S</div><div class="day">M</div><div class="day">T</div><div class="day">W</div><div class="day">T</div><div class="day">F</div><div class="day">S</div>
                      <div class="date"></div><div class="date"></div><div class="date"></div><div class="date"></div><div class="date">1</div><div class="date">2</div><div class="date">3</div>
                      <div class="date">4</div><div class="date">5</div><div class="date">6</div><div class="date">7</div><div class="date">8</div><div class="date">9</div><div class="date">10</div>
                      <div class="date">11</div><div class="date">12</div><div class="date">13</div><div class="date">14</div><div class="date">15</div><div class="date">16</div><div class="date">17</div>
                      <div class="date active">18</div><div class="date">19</div><div class="date">20</div><div class="date">21</div><div class="date">22</div><div class="date">23</div><div class="date">24</div>
                      <div class="date">25</div><div class="date">26</div><div class="date">27</div><div class="date">28</div><div class="date">29</div><div class="date">30</div><div class="date">31</div>
                  </div>
              </div>

              <!-- Floating Form Widget -->
              <div class="glass-widget widget-form">
                  <div class="widget-form-title text-dark">Tempahan Baru</div>
                  <div class="widget-form-field">
                      <i class="bi bi-pc-display"></i> Makmal Komputer A
                  </div>
                  <div class="widget-form-field">
                      <i class="bi bi-calendar3"></i> 18 Mei 2025
                  </div>
                  <div class="widget-form-field">
                      <i class="bi bi-clock"></i> 10:00 AM - 12:00 PM
                  </div>
                  <div class="widget-form-field mb-4">
                      <i class="bi bi-people"></i> 20 Pengguna
                  </div>
                  <button class="btn btn-purple w-100 rounded-3 py-2 fw-semibold shadow-sm">Sahkan Tempahan</button>
              </div>

              <!-- Floating Toast Widget -->
              <div class="glass-widget widget-toast">
                  <div class="toast-icon"><i class="bi bi-check-lg"></i></div>
                  <div class="fw-semibold text-dark" style="font-size: 0.85rem;">Tempahan Disahkan</div>
              </div>

          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- Rooms Section -->
  <section class="section-padding bg-white">
    <div class="container">
      <div class="d-flex justify-content-between align-items-end mb-5">
        <div>
          <h2 class="section-title">Ruang Untuk Setiap Keperluan</h2>
          <p class="section-subtitle mb-0">Pilih ruang yang sesuai dengan aktiviti anda.</p>
        </div>
        <a href="login.php" class="view-all-link">Lihat Semua Bilik <i class="bi bi-arrow-right"></i></a>
      </div>

      <div class="row g-4">
        <?php 
        $count = 0;
        foreach ($SENARAI_BILIK_FULL as $bilik): 
          if ($count >= 8) break;
          $count++;
          
          $ikon = 'bi-door-open';
          if (stripos($bilik['nama_bilik'], 'Mesyuarat') !== false) $ikon = 'bi-people-fill';
          elseif (stripos($bilik['nama_bilik'], 'Makmal') !== false || stripos($bilik['nama_bilik'], 'Komputer') !== false) $ikon = 'bi-pc-display';
          elseif (stripos($bilik['nama_bilik'], 'Diskusi') !== false || stripos($bilik['nama_bilik'], 'Perbincangan') !== false) $ikon = 'bi-person-video2';
          elseif (stripos($bilik['nama_bilik'], 'Latihan') !== false) $ikon = 'bi-easel';
        ?>
        <div class="col-md-6 col-lg-3">
          <div class="room-card h-100">
            <?php 
              $img_src = $bilik['gambar'];
              if (!filter_var($img_src, FILTER_VALIDATE_URL)) {
                  $img_src = "assets/img/rooms/" . htmlspecialchars($img_src);
              } else {
                  $img_src = htmlspecialchars($img_src);
              }
            ?>
            <img src="<?= $img_src ?>" class="room-img" alt="<?= htmlspecialchars($bilik['nama_bilik']) ?>">
            <div class="room-card-body d-flex flex-column">
              <div class="room-badge"><i class="bi <?= $ikon ?>"></i></div>
              <h5 class="fw-bold mt-3 mb-2 fs-5 text-dark"><?= htmlspecialchars($bilik['nama_bilik']) ?></h5>
              <div class="d-flex justify-content-between align-items-center mt-auto pt-3 border-top" style="border-color: rgba(0,0,0,0.05)!important;">
                <span class="text-gray fw-medium" style="font-size: 0.85rem;"><i class="bi bi-people me-1"></i> <?= (int)$bilik['kapasiti'] ?> Orang</span>
                <span class="status-badge status-tersedia">Tersedia</span>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Calendar Section -->
  <section class="section-padding">
    <div class="container">
      <div class="row align-items-center mb-5">
        <div class="col-lg-4 pe-lg-5">
          <div style="width: 56px; height: 56px; border-radius: 16px; background: rgba(124, 58, 237, 0.1); display:flex; align-items:center; justify-content:center; margin-bottom: 1.5rem;">
            <i class="bi bi-calendar-check text-purple fs-3"></i>
          </div>
          <h2 class="section-title">Semak Jadual Secara Langsung</h2>
          <p class="section-subtitle">Lihat ketersediaan bilik mengikut tarikh dan masa. Pilih slot yang sesuai dan buat tempahan anda dengan mudah.</p>
          
          <div class="d-flex gap-4 mb-5" style="font-size: 0.9rem; font-weight: 500; color: var(--text-dark);">
            <div><span class="legend-dot" style="background: #7C3AED;"></span> Menunggu</div>
            <div><span class="legend-dot" style="background: #10B981;"></span> Diluluskan</div>
            <div><span class="legend-dot" style="background: #EF4444;"></span> Ditolak</div>
          </div>

          <a href="login.php" class="btn btn-outline-dark rounded-pill px-4 py-2 fw-semibold">Buka Kalendar Penuh <i class="bi bi-arrow-right ms-2"></i></a>
        </div>
        
        <div class="col-lg-8 mt-5 mt-lg-0">
          <div class="calendar-container">
            <div class="calendar-header">
              <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-light border" id="landingBtnBulanLepas"><i class="bi bi-chevron-left text-dark"></i></button>
                <h5 class="mb-0 fw-bold text-dark fs-5" id="landingTajukBulan"></h5>
                <button class="btn btn-sm btn-light border" id="landingBtnBulanDepan"><i class="bi bi-chevron-right text-dark"></i></button>
                <button class="btn btn-sm bg-purple-soft text-purple fw-semibold px-3 py-2 ms-2 rounded-pill border-0" id="landingBtnHariIni"><i class="bi bi-calendar2-day me-1"></i> Hari Ini</button>
              </div>
              <select class="form-select form-select-sm bg-white text-dark border-secondary-subtle rounded-pill fw-medium" style="width: auto; box-shadow: var(--shadow-sm);" id="landingPenapisBilik">
                <option value="">Semua Bilik</option>
                <?php if (!empty($SENARAI_BILIK)) foreach ($SENARAI_BILIK as $bilik): ?>
                <option value="<?= htmlspecialchars($bilik) ?>"><?= htmlspecialchars($bilik) ?></option>
                <?php endforeach; ?>
              </select>
            </div>
            
            <div class="calendar-grid" id="landingGridKalendar">
              <!-- JS akan isi kalendar -->
            </div>
            
            <!-- Loading Indicator -->
            <div id="landingKalendarLoading" class="text-center py-5 d-none">
                <div class="spinner-border text-purple" role="status"></div>
                <div class="text-gray mt-2 fw-medium">Memuatkan Data...</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </section>


  <!-- Stats Footer -->
  <div class="container">
    <div class="stats-footer">
      <div class="row g-4 justify-content-center text-center text-md-start">
        <div class="col-6 col-md-3 d-flex justify-content-center">
          <div class="stat-box flex-column flex-md-row">
            <div class="stat-icon"><i class="bi bi-door-open-fill"></i></div>
            <div>
              <div class="stat-val"><?= count($SENARAI_BILIK_FULL) ?></div>
              <div class="stat-label">Ruang Bilik</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3 d-flex justify-content-center">
          <div class="stat-box flex-column flex-md-row">
            <div class="stat-icon"><i class="bi bi-people-fill"></i></div>
            <div>
              <div class="stat-val"><?= number_format($jumlah_pengguna) ?></div>
              <div class="stat-label">Ahli Aktif</div>
            </div>
          </div>
        </div>
        <div class="col-6 col-md-3 d-flex justify-content-center">
          <div class="stat-box flex-column flex-md-row">
            <div class="stat-icon"><i class="bi bi-calendar-check-fill"></i></div>
              <div class="stat-val"><?= number_format($jumlah_tempahan) ?></div>
              <div class="stat-label">Jumlah Tempahan</div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Butiran Kalendar -->
  <div class="modal fade" id="modalButiranKalendar" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content border-0 shadow-lg" style="border-radius: 20px; overflow: hidden;">
        <div class="modal-header bg-light border-0 px-4 py-3">
          <h5 class="modal-title text-dark fw-bold" id="tajukModalTarikh"></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body px-4 py-4" id="kandunganModalButiran">
          <!-- JS populated -->
        </div>
        <div class="modal-footer border-0 px-4 pb-4 pt-0">
          <a href="login.php" class="btn btn-purple rounded-pill w-100 py-2 fw-semibold shadow-sm">Log Masuk untuk Menempah</a>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    (function(){
      const NAMA_BULAN = ['', 'Januari', 'Februari', 'Mac', 'April', 'Mei', 'Jun', 'Julai', 'Ogos', 'September', 'Oktober', 'November', 'Disember'];
      const NAMA_HARI = ['Ahad', 'Isnin', 'Selasa', 'Rabu', 'Khamis', 'Jumaat', 'Sabtu'];
      
      let state = {
        bulan: new Date().getMonth() + 1,
        tahun: new Date().getFullYear(),
        tempahan: [],
        penapisBilik: ''
      };

      const el = {
        tajukBulan: document.getElementById('landingTajukBulan'),
        grid: document.getElementById('landingGridKalendar'),
        btnLepas: document.getElementById('landingBtnBulanLepas'),
        btnDepan: document.getElementById('landingBtnBulanDepan'),
        btnHariIni: document.getElementById('landingBtnHariIni'),
        penapis: document.getElementById('landingPenapisBilik'),
        loading: document.getElementById('landingKalendarLoading'),
        modalTajuk: document.getElementById('tajukModalTarikh'),
        modalKandungan: document.getElementById('kandunganModalButiran')
      };

      let modalInstance = null;

      async function muatTempahan() {
        el.grid.style.display = 'none';
        el.loading.classList.remove('d-none');
        try {
          const res = await fetch(`api/api_tempahan.php?bulan=${state.bulan}&tahun=${state.tahun}`);
          const data = await res.json();
          state.tempahan = data.tempahan || [];
        } catch(e) {
          console.error(e);
          state.tempahan = [];
        }
        el.loading.classList.add('d-none');
        el.grid.style.display = 'grid';
        renderKalendar();
      }

      function renderKalendar() {
        el.tajukBulan.textContent = NAMA_BULAN[state.bulan] + ' ' + state.tahun;
        
        const hariPertama = new Date(state.tahun, state.bulan - 1, 1).getDay();
        const jumlahHari  = new Date(state.tahun, state.bulan, 0).getDate();
        const hariIniStr  = new Date().toLocaleString("sv-SE", { timeZone: "Asia/Kuala_Lumpur" }).split(' ')[0];
        const hariSebelum = new Date(state.tahun, state.bulan - 1, 0).getDate();

        let tMap = {};
        state.tempahan.forEach(t => {
          if(state.penapisBilik && t.bilik !== state.penapisBilik) return;
          if(!tMap[t.tarikh]) tMap[t.tarikh] = [];
          tMap[t.tarikh].push(t);
        });

        let html = '';
        NAMA_HARI.forEach(h => html += `<div class="cal-day-header">${h.toUpperCase()}</div>`);

        for(let i = 0; i < hariPertama; i++) {
          html += `<div class="cal-cell" style="opacity:0.4; background:transparent; border-color:transparent;"><div class="cal-date text-muted">${hariSebelum - hariPertama + 1 + i}</div></div>`;
        }

        for(let d = 1; d <= jumlahHari; d++) {
          const tStr = `${state.tahun}-${String(state.bulan).padStart(2,'0')}-${String(d).padStart(2,'0')}`;
          const isHariIni = (tStr === hariIniStr);
          const ada = tMap[tStr] || [];
          
          let klas = 'cal-cell shadow-sm-hover';
          if(isHariIni) klas += ' active';

          let eventHtml = '';
          if(ada.length > 0) {
            const tunjuk = ada.slice(0, 2);
            tunjuk.forEach(t => {
              let eKlas = 'event-purple';
              if(t.status === 'diluluskan') eKlas = 'event-green';
              if(t.status === 'ditolak') eKlas = 'event-red';
              eventHtml += `<div class="cal-event ${eKlas}">${t.masa_mula} - ${t.masa_tamat}<br>${t.bilik}</div>`;
            });
            if(ada.length > 2) {
              eventHtml += `<div class="cal-event bg-light text-secondary border border-secondary-subtle fw-semibold">+${ada.length - 2} lagi</div>`;
            }
          }

          html += `<div class="${klas}" style="cursor:pointer;" onclick="bukaModalTarikh('${tStr}')">
            <div class="cal-date">${d}</div>
            ${eventHtml}
          </div>`;
        }

        const jumSel = hariPertama + jumlahHari;
        const selLebih = jumSel % 7 === 0 ? 0 : 7 - (jumSel % 7);
        for(let i=1; i<=selLebih; i++){
          html += `<div class="cal-cell" style="opacity:0.4; background:transparent; border-color:transparent;"><div class="cal-date text-muted">${i}</div></div>`;
        }

        el.grid.innerHTML = html;
      }

      window.bukaModalTarikh = function(tarikh) {
        if(!modalInstance) modalInstance = new bootstrap.Modal(document.getElementById('modalButiranKalendar'));
        
        const d = new Date(tarikh);
        el.modalTajuk.textContent = `${d.getDate()} ${NAMA_BULAN[d.getMonth()+1]} ${d.getFullYear()}`;
        
        let tHari = state.tempahan.filter(t => t.tarikh === tarikh);
        if(state.penapisBilik) tHari = tHari.filter(t => t.bilik === state.penapisBilik);

        let html = '';
        if(tHari.length === 0) {
          html = `<div class="text-center text-muted py-4"><i class="bi bi-calendar-x fs-1 text-secondary opacity-50"></i><p class="mt-3 fw-medium">Tiada tempahan pada tarikh ini.</p></div>`;
        } else {
          tHari.forEach(t => {
            let warna = '#7C3AED';
            let status = 'Menunggu';
            if(t.status === 'diluluskan') { warna = '#10B981'; status = 'Diluluskan'; }
            if(t.status === 'ditolak') { warna = '#EF4444'; status = 'Ditolak'; }
            
            html += `<div class="p-3 mb-3 rounded-4 border bg-white shadow-sm">
              <div class="d-flex justify-content-between align-items-center mb-2">
                <strong class="text-dark fs-6"><i class="bi bi-door-open me-2 text-purple"></i>${t.bilik}</strong>
                <span class="badge rounded-pill px-3 py-2" style="background-color:${warna}15; color:${warna}; border:1px solid ${warna}30;">${status}</span>
              </div>
              <div class="text-gray fw-medium" style="font-size: 0.85rem;"><i class="bi bi-clock me-2"></i> ${t.masa_mula} — ${t.masa_tamat}</div>
            </div>`;
          });
        }
        el.modalKandungan.innerHTML = html;
        modalInstance.show();
      };

      el.btnLepas.addEventListener('click', () => {
        state.bulan--;
        if(state.bulan < 1) { state.bulan = 12; state.tahun--; }
        muatTempahan();
      });

      el.btnDepan.addEventListener('click', () => {
        state.bulan++;
        if(state.bulan > 12) { state.bulan = 1; state.tahun++; }
        muatTempahan();
      });

      el.btnHariIni.addEventListener('click', () => {
        const now = new Date();
        state.bulan = now.getMonth() + 1;
        state.tahun = now.getFullYear();
        muatTempahan();
      });

      el.penapis.addEventListener('change', (e) => {
        state.penapisBilik = e.target.value;
        renderKalendar();
      });

      muatTempahan();
    })();

    window.addEventListener('scroll', () => {
      document.getElementById('mainNav').classList.toggle('scrolled', window.scrollY > 20);
    });
  </script>
</body>
</html>
