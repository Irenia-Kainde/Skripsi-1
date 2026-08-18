<?php
global $conn;

// Ambil statistik data aktif
$q_pasokan = mysqli_query($conn, "SELECT COUNT(*) as total, COALESCE(SUM(jumlah),0) as jumlah FROM pasokan WHERE flag_active = 1");
$stat_pasokan = mysqli_fetch_assoc($q_pasokan);

$q_permintaan = mysqli_query($conn, "SELECT COUNT(*) as total, COALESCE(SUM(jumlah),0) as jumlah FROM permintaan WHERE flag_active = 1");
$stat_permintaan = mysqli_fetch_assoc($q_permintaan);

$saldo = $stat_pasokan['jumlah'] - $stat_permintaan['jumlah'];
$status_saldo = $saldo >= 0 ? 'Surplus' : 'Defisit';
$saldo_color = $saldo >= 0 ? '#198754' : '#dc3545';
$saldo_icon = $saldo >= 0 ? 'fa-arrow-trend-up' : 'fa-arrow-trend-down';
$saldo_bg = $saldo >= 0 ? 'linear-gradient(135deg, #198754, #20c997)' : 'linear-gradient(135deg, #dc3545, #e74c3c)';

// Ambil data tabel
$data_pasokan = mysqli_query($conn, "SELECT * FROM pasokan WHERE flag_active = 1 ORDER BY id DESC LIMIT 10");
$data_permintaan = mysqli_query($conn, "SELECT * FROM permintaan WHERE flag_active = 1 ORDER BY id DESC LIMIT 10");
?>

<style>
    .stat-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
        transition: all 0.4s cubic-bezier(0.25, 0.46, 0.45, 0.94);
        position: relative;
    }
    .stat-card:hover {
        transform: translateY(-6px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.15) !important;
    }
    .stat-card .card-body {
        padding: 28px 24px;
        position: relative;
        z-index: 1;
    }
    .stat-card .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }
    .stat-card .stat-value {
        font-size: 1.8rem;
        font-weight: 800;
        line-height: 1.1;
        letter-spacing: -0.5px;
    }
    .stat-card .stat-label {
        font-size: 0.78rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        opacity: 0.85;
    }
    .stat-card .stat-sub {
        font-size: 0.82rem;
        opacity: 0.7;
        margin-top: 4px;
    }
    .stat-card .bg-pattern {
        position: absolute;
        top: -30px;
        right: -30px;
        font-size: 120px;
        opacity: 0.07;
        z-index: 0;
    }

    .section-title {
        font-weight: 700;
        font-size: 1.1rem;
        color: #2c3e50;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .section-title .title-icon {
        width: 36px;
        height: 36px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.9rem;
    }

    .data-table {
        border-radius: 12px;
        overflow: hidden;
        border: 1px solid #e9ecef;
    }
    .data-table .table {
        margin-bottom: 0;
    }
    .data-table .table thead th {
        background: #f8f9fa;
        border-bottom: 2px solid #e9ecef;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.8px;
        color: #6c757d;
        padding: 14px 16px;
    }
    .data-table .table tbody td {
        padding: 12px 16px;
        font-size: 0.88rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f3f5;
    }
    .data-table .table tbody tr:last-child td {
        border-bottom: none;
    }
    .data-table .table tbody tr:hover {
        background: #f8fffe;
    }

    .page-header-user {
        background: linear-gradient(135deg, #1a6b3c 0%, #27ae60 50%, #2ecc71 100%);
        border-radius: 16px;
        padding: 30px 32px;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 28px;
    }
    .page-header-user .header-pattern {
        position: absolute;
        top: -40px;
        right: -20px;
        font-size: 180px;
        opacity: 0.08;
    }
    .page-header-user h3 {
        font-weight: 800;
        font-size: 1.5rem;
        margin-bottom: 4px;
    }
    .page-header-user p {
        opacity: 0.85;
        font-size: 0.9rem;
        margin-bottom: 0;
    }

    .empty-state {
        text-align: center;
        padding: 40px 20px;
        color: #adb5bd;
    }
    .empty-state i {
        font-size: 2.5rem;
        margin-bottom: 12px;
        display: block;
    }
</style>

<!-- Page Header -->
<div class="page-header-user shadow-sm">
    <div class="header-pattern"><i class="fas fa-wheat-awn"></i></div>
    <div class="position-relative">
        <h3><i class="fas fa-chart-pie me-2"></i>Ringkasan Data Beras</h3>
        <p>Data pasokan dan kebutuhan beras Kota Tomohon — mode tampilan untuk pengguna</p>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-4 mb-4">
    <!-- Pasokan -->
    <div class="col-md-4">
        <div class="card stat-card shadow-sm" style="background: linear-gradient(135deg, #e8f5e9, #c8e6c9);">
            <div class="bg-pattern"><i class="fas fa-truck-ramp-box"></i></div>
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon" style="background: rgba(25,135,84,0.15); color: #198754;">
                        <i class="fas fa-truck-ramp-box"></i>
                    </div>
                    <span class="badge rounded-pill" style="background: rgba(25,135,84,0.15); color: #198754; font-size: 0.72rem;">
                        <?= $stat_pasokan['total'] ?> Data
                    </span>
                </div>
                <div class="stat-label text-success mb-1">Total Pasokan</div>
                <div class="stat-value" style="color: #146c43;"><?= number_format($stat_pasokan['jumlah'], 2) ?></div>
                <div class="stat-sub text-success">Ton beras tersedia</div>
            </div>
        </div>
    </div>

    <!-- Kebutuhan -->
    <div class="col-md-4">
        <div class="card stat-card shadow-sm" style="background: linear-gradient(135deg, #e3f2fd, #bbdefb);">
            <div class="bg-pattern"><i class="fas fa-boxes-stacked"></i></div>
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon" style="background: rgba(21,101,192,0.15); color: #1565c0;">
                        <i class="fas fa-boxes-stacked"></i>
                    </div>
                    <span class="badge rounded-pill" style="background: rgba(21,101,192,0.15); color: #1565c0; font-size: 0.72rem;">
                        <?= $stat_permintaan['total'] ?> Data
                    </span>
                </div>
                <div class="stat-label" style="color: #1565c0;">Total Kebutuhan</div>
                <div class="stat-value" style="color: #0d47a1;"><?= number_format($stat_permintaan['jumlah'], 2) ?></div>
                <div class="stat-sub" style="color: #1565c0;">Ton beras dibutuhkan</div>
            </div>
        </div>
    </div>

    <!-- Saldo -->
    <div class="col-md-4">
        <div class="card stat-card shadow-sm text-white" style="background: <?= $saldo_bg ?>;">
            <div class="bg-pattern"><i class="fas fa-scale-balanced"></i></div>
            <div class="card-body">
                <div class="d-flex align-items-start justify-content-between mb-3">
                    <div class="stat-icon" style="background: rgba(255,255,255,0.2); color: #fff;">
                        <i class="fas <?= $saldo_icon ?>"></i>
                    </div>
                    <span class="badge rounded-pill" style="background: rgba(255,255,255,0.2); color: #fff; font-size: 0.72rem;">
                        <?= $status_saldo ?>
                    </span>
                </div>
                <div class="stat-label text-white">Saldo Beras</div>
                <div class="stat-value"><?= number_format(abs($saldo), 2) ?></div>
                <div class="stat-sub">Ton <?= $saldo >= 0 ? 'surplus' : 'defisit' ?></div>
            </div>
        </div>
    </div>
</div>

<!-- Data Tables -->
<div class="row g-4">
    <!-- Tabel Pasokan -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 px-4 border-0">
                <div class="section-title">
                    <div class="title-icon" style="background: #e8f5e9; color: #2e7d32;">
                        <i class="fas fa-truck-ramp-box"></i>
                    </div>
                    Data Pasokan Terbaru
                </div>
            </div>
            <div class="card-body p-0">
                <div class="data-table">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Nama Kios</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($data_pasokan) > 0):
                                    while($row = mysqli_fetch_assoc($data_pasokan)):
                                ?>
                                <tr>
                                    <td class="text-muted"><?= $no++; ?></td>
                                    <td>
                                        <small class="text-muted">
                                            <i class="far fa-calendar-alt me-1"></i><?= date('d/m/Y', strtotime($row['tgl_input'])); ?>
                                        </small>
                                    </td>
                                    <td class="fw-semibold"><?= htmlspecialchars($row['nama_kios']); ?></td>
                                    <td><span class="badge bg-info bg-opacity-10 text-info"><?= $row['harian_mingguan']; ?></span></td>
                                    <td class="fw-bold text-success"><?= number_format($row['jumlah'], 2); ?> T</td>
                                </tr>
                                <?php
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="fas fa-inbox"></i>
                                            <div>Belum ada data pasokan</div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Kebutuhan -->
    <div class="col-lg-6">
        <div class="card border-0 shadow-sm rounded-4">
            <div class="card-header bg-white py-3 px-4 border-0">
                <div class="section-title">
                    <div class="title-icon" style="background: #e3f2fd; color: #1565c0;">
                        <i class="fas fa-boxes-stacked"></i>
                    </div>
                    Data Kebutuhan Terbaru
                </div>
            </div>
            <div class="card-body p-0">
                <div class="data-table">
                    <div class="table-responsive">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Tanggal</th>
                                    <th>Wilayah</th>
                                    <th>Kategori</th>
                                    <th>Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                $no = 1;
                                if (mysqli_num_rows($data_permintaan) > 0):
                                    while($row = mysqli_fetch_assoc($data_permintaan)):
                                ?>
                                <tr>
                                    <td class="text-muted"><?= $no++; ?></td>
                                    <td>
                                        <small class="text-muted">
                                            <i class="far fa-calendar-alt me-1"></i><?= date('d/m/Y', strtotime($row['tgl_input'])); ?>
                                        </small>
                                    </td>
                                    <td class="fw-semibold"><?= htmlspecialchars($row['nama_kios']); ?></td>
                                    <td><span class="badge bg-primary bg-opacity-10 text-primary"><?= $row['harian_mingguan']; ?></span></td>
                                    <td class="fw-bold" style="color: #1565c0;"><?= number_format($row['jumlah'], 2); ?> T</td>
                                </tr>
                                <?php
                                    endwhile;
                                else:
                                ?>
                                <tr>
                                    <td colspan="5">
                                        <div class="empty-state">
                                            <i class="fas fa-inbox"></i>
                                            <div>Belum ada data kebutuhan</div>
                                        </div>
                                    </td>
                                </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
