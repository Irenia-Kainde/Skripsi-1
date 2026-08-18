<?php
ob_start();
session_start();
include 'config.php';

if (!$conn) {
    die("Koneksi Database Gagal: " . mysqli_connect_error());
}

$page = isset($_GET['page']) ? $_GET['page'] : 'beranda';

// Muat Header User (Tampilan biru khusus pengguna)
include 'header_user.php'; 
?>

<div class="container mt-4 mb-5">
    <div class="page-transition">
        <?php
        $allowed_pages = ['beranda', 'data_beras', 'monitoring', 'forecasting'];

        if (in_array($page, $allowed_pages)) {
            switch ($page) {
                case 'beranda':
                    include 'beranda_user.php';
                    break;
                case 'data_beras':
                    include 'dashboard_user.php';
                    break;
                case 'monitoring':
                    include 'monitoring.php';
                    break;
                case 'forecasting':
                    include 'forecasting.php';
                    break;
            }
        } else {
            include 'beranda_user.php';
        }
        ?>
    </div> 
</div>
<?php include 'footer.php'; ?>

<?php ob_end_flush(); ?>
</body>
</html>
