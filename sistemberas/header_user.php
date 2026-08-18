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

    /* ====== NAVBAR USER PREMIUM (Biru) ====== */
    .navbar-user {
        background: linear-gradient(135deg, #0c3b6a 0%, #1565c0 30%, #1976d2 70%, #42a5f5 100%);
        padding: 0;
        border: none;
        box-shadow: 0 4px 20px rgba(0,0,0,0.15);
    }

    .navbar-user .container {
        padding-top: 0;
        padding-bottom: 0;
    }

    /* Brand Area */
    .navbar-user .navbar-brand {
        padding: 12px 0;
        transition: opacity 0.3s ease;
    }
    .navbar-user .navbar-brand:hover {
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

    /* Login Button */
    .btn-login-nav {
        background: #fff !important;
        color: #1565c0 !important;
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
        background: #42a5f5;
        border-radius: 50%;
        display: inline-block;
        animation: pulse-dot 2s ease-in-out infinite;
        margin-right: 4px;
    }
</style>

<nav class="navbar navbar-expand-lg navbar-dark navbar-user sticky-top">
    <div class="container">
        <a class="navbar-brand fw-bold text-white d-flex align-items-center" href="user.php?page=beranda">
            <img src="./logo.png" alt="Logo" class="brand-logo d-inline-block align-top me-3">
            <div class="d-flex flex-column lh-1">
                <span class="brand-sub">PORTAL PENGGUNA</span>
                <span class="brand-main">DINAS PANGAN KOTA TOMOHON</span>
            </div>
        </a>
        
        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarUserNav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarUserNav">
            <ul class="navbar-nav ms-auto nav-menu align-items-center">
                <!-- Beranda -->
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($page == 'beranda') ? 'active' : ''; ?>" href="user.php?page=beranda">
                        <i class="fas fa-home nav-icon"></i>
                        <span>Beranda</span>
                    </a>
                </li>
                <!-- Data Beras -->
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($page == 'data_beras') ? 'active' : ''; ?>" href="user.php?page=data_beras">
                        <i class="fas fa-clipboard-list nav-icon"></i>
                        <span>Data Beras</span>
                    </a>
                </li>
                <!-- Monitoring -->
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($page == 'monitoring') ? 'active' : ''; ?>" href="user.php?page=monitoring">
                        <i class="fas fa-chart-line nav-icon"></i>
                        <span>Monitoring</span>
                    </a>
                </li>
                <!-- Forecasting -->
                <li class="nav-item">
                    <a class="nav-link nav-link-custom <?= ($page == 'forecasting') ? 'active' : ''; ?>" href="user.php?page=forecasting">
                        <i class="fas fa-brain nav-icon"></i>
                        <span>Forecasting</span>
                    </a>
                </li>
                <!-- Separator -->
                <li class="nav-item d-none d-lg-flex"><div class="nav-separator"></div></li>

                <!-- Login Admin Button -->
                <li class="nav-item d-flex align-items-center ms-1">
                    <a href="login.php" class="nav-link btn-login-nav">
                        <i class="fas fa-user-shield"></i>
                        <span>Login Admin</span>
                    </a>
                </li>
            </ul>
        </div>
    </div>
</nav>

<script>
    /* --- JAVASCRIPT TRANSISI HALAMAN --- */
    document.querySelectorAll('.nav-link-custom, .navbar-brand').forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href && href !== '#') {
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
</script>
