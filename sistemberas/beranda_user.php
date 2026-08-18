<?php
global $conn;

// Ambil statistik ringkasan
$q_pasokan = mysqli_query($conn, "SELECT COUNT(*) as total, COALESCE(SUM(jumlah),0) as jumlah FROM pasokan WHERE flag_active = 1");
$stat_pasokan = mysqli_fetch_assoc($q_pasokan);

$q_permintaan = mysqli_query($conn, "SELECT COUNT(*) as total, COALESCE(SUM(jumlah),0) as jumlah FROM permintaan WHERE flag_active = 1");
$stat_permintaan = mysqli_fetch_assoc($q_permintaan);

$saldo = $stat_pasokan['jumlah'] - $stat_permintaan['jumlah'];
$status_text = $saldo >= 0 ? 'Surplus' : 'Defisit';
?>

<style>
    .hero-user {
        background: linear-gradient(135deg, #0c3b6a 0%, #1565c0 50%, #42a5f5 100%);
        border-radius: 20px;
        padding: 48px 40px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 32px;
    }
    .hero-user .hero-pattern {
        position: absolute;
        top: -40px;
        right: -30px;
        font-size: 200px;
        opacity: 0.06;
    }
    .hero-user h1 {
        font-weight: 800;
        font-size: 2rem;
        margin-bottom: 8px;
    }
    .hero-user .lead {
        opacity: 0.9;
        font-weight: 300;
        font-size: 1.05rem;
    }
    .hero-user .hero-badge {
        background: rgba(255,255,255,0.15);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255,255,255,0.2);
        padding: 8px 20px;
        border-radius: 50px;
        font-size: 0.82rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 8px;
    }
    .hero-user .hero-badge .pulse {
        width: 8px;
        height: 8px;
        background: #4caf50;
        border-radius: 50%;
        animation: pulse-hero 2s ease-in-out infinite;
    }
    @keyframes pulse-hero {
        0%, 100% { transform: scale(1); box-shadow: 0 0 0 0 rgba(76,175,80,0.4); }
        50% { transform: scale(1.2); box-shadow: 0 0 0 8px rgba(76,175,80,0); }
    }

    .quick-card {
        border: none;
        border-radius: 16px;
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        overflow: hidden;
        cursor: pointer;
        text-decoration: none !important;
    }
    .quick-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 16px 40px rgba(0,0,0,0.12) !important;
    }
    .quick-card .card-body {
        padding: 28px 24px;
    }
    .quick-card .card-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        margin-bottom: 16px;
    }
    .quick-card .card-title {
        font-weight: 700;
        font-size: 1rem;
        color: #2c3e50;
        margin-bottom: 6px;
    }
    .quick-card .card-desc {
        font-size: 0.82rem;
        color: #6c757d;
        margin-bottom: 16px;
        line-height: 1.5;
    }
    .quick-card .card-arrow {
        font-size: 0.85rem;
        font-weight: 600;
        display: flex;
        align-items: center;
        gap: 6px;
        transition: gap 0.3s ease;
    }
    .quick-card:hover .card-arrow {
        gap: 10px;
    }

    .info-strip {
        background: linear-gradient(135deg, #f8f9fa, #e9ecef);
        border-radius: 14px;
        padding: 20px 28px;
        display: flex;
        align-items: center;
        gap: 20px;
        margin-top: 32px;
    }
    .info-strip .info-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        background: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
        box-shadow: 0 2px 8px rgba(0,0,0,0.06);
    }
    .info-strip .info-text h6 {
        font-weight: 700;
        font-size: 0.9rem;
        margin-bottom: 2px;
        color: #2c3e50;
    }
    .info-strip .info-text p {
        font-size: 0.82rem;
        color: #6c757d;
        margin: 0;
    }
</style>

<!-- Hero Section -->
<div class="hero-user shadow">
    <div class="hero-pattern"><i class="fas fa-wheat-awn"></i></div>
    <div class="position-relative">
        <h1><i class="fas fa-hand-sparkles me-2" style="color: #ffca2c;"></i> Selamat Datang, Pengguna!</h1>
        <p class="lead mb-4">
            Portal Informasi Pasokan & Kebutuhan Beras — Dinas Pangan Kota Tomohon
        </p>
        <div class="hero-badge">
            <div class="pulse"></div>
            Sistem Aktif &nbsp;•&nbsp; 
            <i class="fas fa-truck-ramp-box"></i> <?= number_format($stat_pasokan['jumlah'], 0) ?> Ton Pasokan &nbsp;•&nbsp; 
            <i class="fas fa-scale-balanced"></i> <?= number_format(abs($saldo), 0) ?> Ton <?= $status_text ?>
        </div>
    </div>
</div>

<!-- Quick Menu Cards -->
<div class="row g-4">
    <!-- Data Beras -->
    <div class="col-md-4">
        <a href="user.php?page=data_beras" class="card quick-card shadow-sm d-block">
            <div class="card-body">
                <div class="card-icon" style="background: #e3f2fd; color: #1565c0;">
                    <i class="fas fa-clipboard-list"></i>
                </div>
                <div class="card-title">Data Beras</div>
                <div class="card-desc">Lihat ringkasan data pasokan, kebutuhan, dan saldo beras Kota Tomohon secara real-time.</div>
                <div class="card-arrow" style="color: #1565c0;">
                    Lihat Data <i class="fas fa-arrow-right"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Monitoring -->
    <div class="col-md-4">
        <a href="user.php?page=monitoring" class="card quick-card shadow-sm d-block">
            <div class="card-body">
                <div class="card-icon" style="background: #e8f5e9; color: #2e7d32;">
                    <i class="fas fa-chart-line"></i>
                </div>
                <div class="card-title">Monitoring</div>
                <div class="card-desc">Pantau tren pasokan dan permintaan beras melalui grafik monitoring bulanan.</div>
                <div class="card-arrow" style="color: #2e7d32;">
                    Lihat Grafik <i class="fas fa-arrow-right"></i>
                </div>
            </div>
        </a>
    </div>

    <!-- Forecasting -->
    <div class="col-md-4">
        <a href="user.php?page=forecasting" class="card quick-card shadow-sm d-block">
            <div class="card-body">
                <div class="card-icon" style="background: #fff3e0; color: #e65100;">
                    <i class="fas fa-brain"></i>
                </div>
                <div class="card-title">Forecasting</div>
                <div class="card-desc">Lihat prediksi kebutuhan beras bulan depan menggunakan metode analisis ARIMA.</div>
                <div class="card-arrow" style="color: #e65100;">
                    Lihat Prediksi <i class="fas fa-arrow-right"></i>
                </div>
            </div>
        </a>
    </div>
</div>

<!-- Info Strip -->
<div class="info-strip shadow-sm">
    <div class="info-icon" style="color: #1565c0;">
        <i class="fas fa-circle-info"></i>
    </div>
    <div class="info-text">
        <h6>Portal Informasi Publik</h6>
        <p>Halaman ini menyediakan data pasokan dan kebutuhan beras Kota Tomohon secara read-only. Untuk mengelola data, silakan login sebagai <a href="login.php" class="fw-bold text-decoration-none">Administrator</a>.</p>
    </div>
</div>
