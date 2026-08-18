<?php
global $conn;

// Ambil data user yang sedang login
$username = $_SESSION['username'];
$query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
$user = mysqli_fetch_assoc($query);

// Proses ganti password
$msg = '';
$msg_type = '';

if (isset($_POST['ubah_password'])) {
    $password_lama = $_POST['password_lama'];
    $password_baru = $_POST['password_baru'];
    $konfirmasi    = $_POST['konfirmasi_password'];

    if ($password_lama !== $user['password']) {
        $msg = 'Password lama tidak sesuai!';
        $msg_type = 'danger';
    } elseif ($password_baru !== $konfirmasi) {
        $msg = 'Konfirmasi password baru tidak cocok!';
        $msg_type = 'danger';
    } elseif (strlen($password_baru) < 4) {
        $msg = 'Password baru minimal 4 karakter!';
        $msg_type = 'danger';
    } else {
        $password_baru_escaped = mysqli_real_escape_string($conn, $password_baru);
        $update = mysqli_query($conn, "UPDATE users SET password = '$password_baru_escaped' WHERE id = {$user['id']}");
        if ($update) {
            $msg = 'Password berhasil diubah!';
            $msg_type = 'success';
            // Refresh data user
            $query = mysqli_query($conn, "SELECT * FROM users WHERE username = '$username'");
            $user = mysqli_fetch_assoc($query);
        } else {
            $msg = 'Terjadi kesalahan sistem.';
            $msg_type = 'danger';
        }
    }
}
?>

<style>
    .profile-header {
        background: linear-gradient(135deg, #1a6b3c 0%, #27ae60 50%, #2ecc71 100%);
        border-radius: 16px;
        padding: 0;
        color: white;
        position: relative;
        overflow: hidden;
        margin-bottom: 28px;
    }
    .profile-header .header-bg {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        opacity: 0.08;
        display: flex;
        align-items: center;
        justify-content: flex-end;
        padding-right: 40px;
        font-size: 160px;
    }
    .profile-header .header-content {
        position: relative;
        z-index: 1;
        padding: 32px;
        display: flex;
        align-items: center;
        gap: 24px;
    }
    .profile-avatar {
        width: 80px;
        height: 80px;
        border-radius: 20px;
        background: rgba(255,255,255,0.2);
        backdrop-filter: blur(10px);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 2rem;
        border: 3px solid rgba(255,255,255,0.3);
        flex-shrink: 0;
    }
    .profile-info h3 {
        font-weight: 800;
        font-size: 1.5rem;
        margin-bottom: 4px;
    }
    .profile-info p {
        opacity: 0.85;
        font-size: 0.9rem;
        margin-bottom: 0;
    }

    .info-card {
        border: none;
        border-radius: 16px;
        overflow: hidden;
    }
    .info-card .card-header {
        background: white;
        border-bottom: 2px solid #f1f3f5;
        padding: 20px 24px;
    }
    .info-card .card-body {
        padding: 24px;
    }
    .info-item {
        display: flex;
        align-items: center;
        padding: 16px 0;
        border-bottom: 1px solid #f1f3f5;
    }
    .info-item:last-child {
        border-bottom: none;
        padding-bottom: 0;
    }
    .info-item .info-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1rem;
        flex-shrink: 0;
        margin-right: 16px;
    }
    .info-item .info-label {
        font-size: 0.75rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 1px;
        color: #adb5bd;
    }
    .info-item .info-value {
        font-size: 1rem;
        font-weight: 600;
        color: #2c3e50;
    }

    .password-card .form-control {
        border-radius: 12px;
        border: 2px solid #e9ecef;
        padding: 12px 16px;
        font-size: 0.9rem;
        transition: all 0.3s;
    }
    .password-card .form-control:focus {
        border-color: #198754;
        box-shadow: 0 0 0 0.2rem rgba(25,135,84,0.1);
    }
    .password-card .form-label {
        font-weight: 600;
        font-size: 0.85rem;
        color: #495057;
    }
    .btn-save-password {
        background: linear-gradient(135deg, #198754 0%, #146c43 100%);
        border: none;
        border-radius: 12px;
        padding: 12px 28px;
        font-weight: 600;
        font-size: 0.9rem;
        color: white;
        transition: all 0.3s;
        box-shadow: 0 4px 15px rgba(25,135,84,0.3);
    }
    .btn-save-password:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(25,135,84,0.4);
        color: white;
    }
</style>

<!-- Profile Header -->
<div class="profile-header shadow-sm">
    <div class="header-bg"><i class="fas fa-user-circle"></i></div>
    <div class="header-content">
        <div class="profile-avatar">
            <i class="fas fa-user"></i>
        </div>
        <div class="profile-info">
            <h3><?= ucfirst(htmlspecialchars($user['username'])); ?></h3>
            <p><i class="fas fa-shield-halved me-1"></i> Role: <?= ucfirst($user['role']); ?> &nbsp;•&nbsp; 
               <i class="fas fa-circle-check me-1"></i> Status: <?= $user['flag_active'] == 1 ? 'Aktif' : 'Non-Aktif'; ?></p>
        </div>
    </div>
</div>

<!-- Alert Message -->
<?php if ($msg): ?>
<script>
    Swal.fire({
        icon: '<?= $msg_type === "success" ? "success" : "error" ?>',
        title: '<?= $msg_type === "success" ? "Berhasil!" : "Gagal!" ?>',
        text: '<?= $msg ?>',
        confirmButtonColor: '#198754'
    });
</script>
<?php endif; ?>

<div class="row g-4">
    <!-- Info Akun -->
    <div class="col-lg-5">
        <div class="card info-card shadow-sm">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-id-card text-success me-2"></i>Informasi Akun</h6>
            </div>
            <div class="card-body">
                <div class="info-item">
                    <div class="info-icon" style="background: #e8f5e9; color: #2e7d32;">
                        <i class="fas fa-user"></i>
                    </div>
                    <div>
                        <div class="info-label">Username</div>
                        <div class="info-value"><?= htmlspecialchars($user['username']); ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon" style="background: #e3f2fd; color: #1565c0;">
                        <i class="fas fa-user-shield"></i>
                    </div>
                    <div>
                        <div class="info-label">Role / Hak Akses</div>
                        <div class="info-value"><?= ucfirst($user['role']); ?></div>
                    </div>
                </div>
                <div class="info-item">
                    <div class="info-icon" style="background: <?= $user['flag_active'] == 1 ? '#e8f5e9' : '#fce4ec' ?>; color: <?= $user['flag_active'] == 1 ? '#2e7d32' : '#c62828' ?>;">
                        <i class="fas fa-<?= $user['flag_active'] == 1 ? 'circle-check' : 'circle-xmark' ?>"></i>
                    </div>
                    <div>
                        <div class="info-label">Status Akun</div>
                        <div class="info-value">
                            <?php if($user['flag_active'] == 1): ?>
                                <span class="badge bg-success rounded-pill px-3"><i class="fas fa-check-circle me-1"></i>Aktif</span>
                            <?php else: ?>
                                <span class="badge bg-secondary rounded-pill px-3"><i class="fas fa-times-circle me-1"></i>Non-Aktif</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Ubah Password -->
    <div class="col-lg-7">
        <div class="card info-card password-card shadow-sm">
            <div class="card-header">
                <h6 class="mb-0 fw-bold"><i class="fas fa-key text-warning me-2"></i>Ubah Password</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="">
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-lock me-1 text-muted"></i>Password Lama</label>
                        <input type="password" name="password_lama" class="form-control" placeholder="Masukkan password lama" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label"><i class="fas fa-lock-open me-1 text-muted"></i>Password Baru</label>
                        <input type="password" name="password_baru" class="form-control" placeholder="Masukkan password baru" required>
                    </div>
                    <div class="mb-4">
                        <label class="form-label"><i class="fas fa-check-double me-1 text-muted"></i>Konfirmasi Password Baru</label>
                        <input type="password" name="konfirmasi_password" class="form-control" placeholder="Ulangi password baru" required>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="submit" name="ubah_password" class="btn btn-save-password">
                            <i class="fas fa-save me-2"></i>Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
