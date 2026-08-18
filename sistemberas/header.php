<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>
    * { font-family: 'Inter', sans-serif; }

    /* --- CSS ANIMASI TRANSISI HALAMAN --- */
    @keyframes fadeInUp {
        from { opacity: 0; transform: translateY(20px); }
        to { opacity: 1; transform: translateY(0); }
    }

    .page-transition {
        animation: fadeInUp 0.5s ease-out forwards;
    }

    /* ====== NAVBAR PREMIUM ====== */
    .navbar-premium {
        background: linear-gradient(135deg, #1a6b3c 0%, #1e8449 30%, #27ae60 70%, #2ecc71 100%);
        padding: 0;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    .navbar-premium .container {
        padding-top: 0;
        padding-bottom: 0;
    }

    /* Brand Area */
    .navbar-premium .navbar-brand {
        padding: 12px 0;
        transition: opacity 0.3s ease;
    }
    .navbar-premium .navbar-brand:hover {
        opacity: 0.9;
    }
    .brand-logo {
        width: 42px;
        height: 42px;
        border-radius: 10px;
        border: 2px solid rgba(255,255,255,0.3);
        padding: 2px;
        background: rgba(255,255,255,0.1);
    }
    .brand-sub {
        font-size: 0.65rem;
        font-weight: 500;
        opacity: 0.85;
        letter-spacing: 2px;
        text-transform: uppercase;
    }
    .brand-main {
        font-size: 1rem;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    /* Nav Links */
    .nav-menu .nav-item {
        position: relative;
    }

    .nav-menu .nav-link-custom {
        color: rgba(255,255,255,0.85) !important;
        font-weight: 500;
        font-size: 0.85rem;
        padding: 20px 16px !important;
        transition: all 0.3s ease;
        position: relative;
        display: flex;
        align-items: center;
        gap: 7px;
        border-bottom: 3px solid transparent;
        letter-spacing: 0.3px;
    }

    .nav-menu .nav-link-custom:hover {
        color: #fff !important;
        background: rgba(255,255,255,0.1);
        border-bottom-color: rgba(255,202,44,0.5);
    }

    .nav-menu .nav-link-custom.active {
        color: #fff !important;
        background: rgba(255,255,255,0.12);
        border-bottom-color: #ffca2c;
        font-weight: 700;
    }

    .nav-menu .nav-link-custom .nav-icon {
        font-size: 1rem;
        width: 20px;
        text-align: center;
    }

    /* Dropdown Styling */
    .nav-menu .dropdown-toggle::after {
        margin-left: 6px;
        vertical-align: middle;
    }

    .dropdown-menu-premium {
        border: none;
        border-radius: 12px;
        box-shadow: 0 10px 40px rgba(0,0,0,0.18);
        padding: 8px;
        margin-top: 0 !important;
        overflow: hidden;
        min-width: 220px;
    }

    .dropdown-menu-premium .dropdown-item {
        padding: 10px 16px;
        border-radius: 8px;
        font-size: 0.85rem;
        font-weight: 500;
        color: #333;
        display: flex;
        align-items: center;
        gap: 10px;
        transition: all 0.2s ease;
    }

    .dropdown-menu-premium .dropdown-item:hover {
        background: linear-gradient(135deg, #e8f5e9, #c8e6c9);
        color: #1a6b3c;
        transform: translateX(4px);
    }

    .dropdown-menu-premium .dropdown-item .dropdown-icon {
        width: 32px;
        height: 32px;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 0.85rem;
        flex-shrink: 0;
    }

    .dropdown-menu-premium .dropdown-divider {
        margin: 4px 8px;
        border-color: #e9ecef;
    }

    /* Input Data Button */
    .btn-input-data {
        background: linear-gradient(135deg, #f39c12 0%, #e67e22 100%) !important;
        color: #fff !important;
        font-weight: 600 !important;
        font-size: 0.85rem;
        padding: 8px 18px !important;
        border-radius: 50px !important;
        border: 2px solid rgba(255,255,255,0.3) !important;
        box-shadow: 0 2px 10px rgba(243,156,18,0.3);
        transition: all 0.3s ease !important;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .btn-input-data:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(243,156,18,0.5) !important;
        background: linear-gradient(135deg, #e67e22 0%, #d35400 100%) !important;
    }

    /* Users Button */
    .btn-users-nav {
        color: rgba(255,255,255,0.85) !important;
        font-weight: 500;
        font-size: 0.85rem;
        padding: 20px 16px !important;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        gap: 7px;
        border-bottom: 3px solid transparent;
    }
    .btn-users-nav:hover {
        color: #fff !important;
        background: rgba(255,255,255,0.1);
        border-bottom-color: rgba(255,202,44,0.5);
    }
    .btn-users-nav.active {
        color: #fff !important;
        background: rgba(255,255,255,0.12);
        border-bottom-color: #ffca2c;
        font-weight: 700;
    }

    /* Logout Button */
    .btn-logout-nav {
        background: rgba(220,53,69,0.9) !important;
        color: #fff !important;
        font-weight: 600 !important;
        font-size: 0.8rem;
        padding: 8px 20px !important;
        border-radius: 50px !important;
        border: none !important;
        transition: all 0.3s ease !important;
        display: flex;
        align-items: center;
        gap: 6px;
        box-shadow: 0 2px 10px rgba(220,53,69,0.25);
    }
    .btn-logout-nav:hover {
        background: #c0392b !important;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(220,53,69,0.4) !important;
    }

    /* Login Button */
    .btn-login-nav {
        background: #fff !important;
        color: #1a6b3c !important;
        font-weight: 700 !important;
        font-size: 0.85rem;
        padding: 8px 22px !important;
        border-radius: 50px !important;
        border: none !important;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: all 0.3s ease !important;
        display: flex;
        align-items: center;
        gap: 6px;
    }
    .btn-login-nav:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(0,0,0,0.15) !important;
    }

    /* Separator */
    .nav-separator {
        width: 1px;
        height: 24px;
        background: rgba(255,255,255,0.2);
        margin: 0 4px;
        align-self: center;
    }

    /* Badge Pulse */
    @keyframes pulse-dot {
        0%, 100% { transform: scale(1); opacity: 1; }
        50% { transform: scale(1.4); opacity: 0.7; }
    }
    .status-dot {
        width: 8px;
        height: 8px;
        background: #2ecc71;
        border-radius: 50%;
        display: inline-block;
        animation: pulse-dot 2s ease-in-out infinite;
        margin-right: 4px;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-premium sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-white d-flex align-items-center" href="index.php?page=dashboard">
            <img src="./logo.png" alt="Logo" class="brand-logo d-inline-block align-top me-3">
            <div class="d-flex flex-column lh-1">
                <span class="brand-sub">ADMIN PANEL</span>
                <span class="brand-main">DINAS PANGAN KOTA TOMOHON</span>
            </div>
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto nav-menu align-items-center">
                <!-- Beranda -->
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($page == 'dashboard') ? 'active' : ''; ?>" href="index.php?page=dashboard">
                        <i class="fas fa-home nav-icon"></i>
                        <span>Beranda</span>
                    </a>
                </li>
                <!-- Monitoring -->
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($page == 'monitoring') ? 'active' : ''; ?>" href="index.php?page=monitoring">
                        <i class="fas fa-chart-line nav-icon"></i>
                        <span>Monitoring</span>
                    </a>
                </li>
                <!-- Forecasting -->
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($page == 'forecasting') ? 'active' : ''; ?>" href="index.php?page=forecasting">
                        <i class="fas fa-brain nav-icon"></i>
                        <span>Forecasting</span>
                    </a>
                </li>

                <!-- Separator -->
                <li class="nav-item d-none d-lg-flex"><div class="nav-separator"></div></li>

                <!-- Input Data Dropdown -->
                <li class="nav-item dropdown d-flex align-items-center mx-1">
                    <a class="nav-link btn-input-data dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        <i class="fas fa-pen-to-square"></i>
                        <span>Input Data</span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end dropdown-menu-premium mt-2">
                        <li>
                            <a class="dropdown-item" href="index.php?page=pasokan">
                                <div class="dropdown-icon" style="background: #e8f5e9; color: #2e7d32;">
                                    <i class="fas fa-truck-ramp-box"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">Data Pasokan</div>
                                    <small class="text-muted" style="font-size:0.72rem;">Kelola pasokan beras</small>
                                </div>
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item" href="index.php?page=permintaan">
                                <div class="dropdown-icon" style="background: #e3f2fd; color: #1565c0;">
                                    <i class="fas fa-boxes-stacked"></i>
                                </div>
                                <div>
                                    <div class="fw-bold">Data Kebutuhan</div>
                                    <small class="text-muted" style="font-size:0.72rem;">Kelola kebutuhan wilayah</small>
                                </div>
                            </a>
                        </li>
                    </ul>
                </li>

                <!-- Users -->
                <li class="nav-item">
                    <a class="nav-link btn-users-nav <?= ($page == 'manajemen_user') ? 'active' : ''; ?>" href="index.php?page=manajemen_user">
                        <i class="fas fa-users-gear nav-icon"></i>
                        <span>Users</span>
                    </a>
                </li>

                <!-- Separator -->
                <li class="nav-item d-none d-lg-flex"><div class="nav-separator"></div></li>

                <!-- Logout -->
                <li class="nav-item d-flex align-items-center ms-1">
                    <a href="#" id="btn-logout" class="nav-link btn-logout-nav">
                        <i class="fas fa-right-from-bracket"></i>
                        <span>Keluar</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
    /* --- JAVASCRIPT TRANSISI HALAMAN --- */
    document.querySelectorAll('.nav-link-custom, .dropdown-item, .navbar-brand, .btn-users-nav').forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            // Pastikan bukan tombol logout atau dropdown
            if (href && href !== '#' && !this.id.includes('btn-logout') && !this.classList.contains('dropdown-toggle')) {
                e.preventDefault();
                const container = document.querySelector('.page-transition');
                if (container) {
                    container.style.opacity = '0';
                    container.style.transition = 'opacity 0.4s ease';
                }
                setTimeout(() => { window.location.href = href; }, 400);
            }
        });
    });

    /* --- LOGIC LOGOUT DENGAN SWEETALERT2 --- */
    const logoutBtn = document.getElementById('btn-logout');
    if (logoutBtn) {
        logoutBtn.addEventListener('click', function(e) {
            e.preventDefault(); 
            Swal.fire({
                title: 'Konfirmasi Keluar',
                html: '<p style="color:#666;">Apakah Anda yakin ingin mengakhiri sesi?</p>',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: '<i class="fas fa-right-from-bracket me-1"></i> Ya, Keluar!',
                cancelButtonText: 'Batal',
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    // Redirect ke index dengan parameter logout
                    window.location.replace("index.php?logout=true");
                }
            });
        });
    }
</script>