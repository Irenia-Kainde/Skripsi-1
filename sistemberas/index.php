<?php
ob_start();
session_start();
include 'config.php';

// Handle logout
if (isset($_GET['logout']) && $_GET['logout'] == 'true') {
    session_unset();
    session_destroy();
    header("Location: login.php");
    exit;
}

// WAJIB LOGIN ADMIN untuk akses halaman ini
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit;
}

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

$page = isset($_GET['page']) ? $_GET['page'] : 'dashboard';

// Muat Header Admin
include 'header.php'; 
?>

<div class="container mt-4 mb-5">
    <div class="page-transition">
        <?php
        $allowed_pages = ['dashboard', 'monitoring', 'forecasting', 'pasokan', 'permintaan', 'edit_pasokan', 'edit_permintaan', 'manajemen_user', 'dashboard_user'];

        if (in_array($page, $allowed_pages)) {
            
            // DAFTAR HALAMAN KHUSUS ADMIN
            $admin_only = ['pasokan', 'permintaan', 'edit_pasokan', 'edit_permintaan', 'manajemen_user'];
            
            if (in_array($page, $admin_only)) {
                // CEK: Apakah dia sudah login DAN apakah dia admin?
                if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
                    echo "<div class='alert alert-danger text-center shadow-sm'>
                            <h4>Akses Terbatas!</h4>
                            <p>Anda harus login sebagai <strong>Admin</strong> untuk mengelola data.</p>
                            <a href='login.php' class='btn btn-danger btn-sm'>Klik di sini untuk Login Admin</a>
                          </div>";
                    // Tampilkan dashboard saja karena dia bukan admin
                    include 'dashboard.php';
                } else {
                    // Jika lolos verifikasi admin
                    include $page . '.php';
                }
            } else {
                // Halaman Umum (dashboard, monitoring, forecasting, dashboard_user)
                include $page . '.php'; 
            }

        } else {
            include 'dashboard.php';
        }
        ?>
    </div> 
</div>

<?php include 'footer.php'; ?>

<?php ob_end_flush(); ?>
</body>
</html>