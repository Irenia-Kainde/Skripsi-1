<div class="container mt-5">
    <div class="row">
        <div class="col-md-12">
            <div class="jumbotron jumbotron-fluid bg-success text-white rounded-4 shadow-sm p-5 mb-4 position-relative overflow-hidden">
                <div style="position: absolute; top: -20px; right: -20px; font-size: 150px; opacity: 0.1; color: white;">
                    <i class="fas fa-seedling"></i>
                </div>

                <div class="container position-relative">
                    <h1 class="display-4 fw-bold mb-2">
                        <i class="fas fa-hand-sparkles me-2" style="color: #ffca2c; transform: rotate(-10deg);"></i> 
                        Selamat Datang, <?= isset($_SESSION['username']) ? ucfirst($_SESSION['username']) : 'Pengguna'; ?>!
                    </h1>
            
                    <p class="lead opacity-90 fw-light">
                        Sistem Monitoring & Forecasting Pasokan Beras Kota Tomohon
                    </p>
            
                    <hr class="my-4" style="border-top: 1px solid rgba(255,255,255,0.2); width: 100px;">
            
                    <div class="d-flex align-items-center">
                        <span class="badge bg-white text-success px-3 py-2 rounded-pill fw-bold">
                            <i class="fas fa-user-check me-1"></i> 
                            Mode <?= isset($_SESSION['role']) ? ucfirst($_SESSION['role']) : 'User'; ?> Aktif
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body p-4 text-center">
                <h5 class="mb-4">Menu Cepat Sistem Informasi</h5>
                <div class="d-flex justify-content-center gap-3">
                    <a href="index.php?page=monitoring" class="btn btn-success px-4 py-2 rounded-pill">Lihat Monitoring</a>
                    <a href="index.php?page=forecasting" class="btn btn-outline-success px-4 py-2 rounded-pill">Analisis Forecasting</a>
                </div>
            </div>
        </div>
    </div>
</div>