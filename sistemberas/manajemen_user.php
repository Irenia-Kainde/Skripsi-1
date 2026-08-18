<div class="container mt-5">
    <div class="row mb-4">
        <div class="col-md-6">
            <h2 class="fw-bold"><i class="fas fa-users-cog text-success me-2"></i>Manajemen User</h2>
            <p class="text-muted">Kelola akun pengguna sistem</p>
        </div>
        <div class="col-md-6 text-end align-self-center">
            <button class="btn btn-success rounded-pill px-4 shadow-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="fas fa-plus me-2"></i>Tambah User
            </button>
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if (isset($_GET['msg'])): ?>
        <?php if ($_GET['msg'] == 'add_success'): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle me-2"></i>User berhasil ditambahkan!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($_GET['msg'] == 'del_success'): ?>
            <div class="alert alert-warning alert-dismissible fade show" role="alert">
                <i class="fas fa-info-circle me-2"></i>User berhasil dihapus!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($_GET['msg'] == 'error'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>Terjadi kesalahan sistem.
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php elseif ($_GET['msg'] == 'exists'): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-circle me-2"></i>Username sudah digunakan!
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
    <?php endif; ?>

    <!-- Table Users -->
    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-success">
                        <tr>
                            <th class="rounded-start">No</th>
                            <th>Username</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th class="rounded-end text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($conn, "SELECT * FROM users ORDER BY id DESC");
                        $no = 1;
                        while ($row = mysqli_fetch_assoc($query)):
                        ?>
                        <tr>
                            <td><?= $no++; ?></td>
                            <td class="fw-bold"><?= htmlspecialchars($row['username']); ?></td>
                            <td>
                                <?php if($row['role'] == 'admin'): ?>
                                    <span class="badge bg-danger rounded-pill px-3">Admin</span>
                                <?php else: ?>
                                    <span class="badge bg-primary rounded-pill px-3">User</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($row['flag_active'] == 1): ?>
                                    <span class="badge bg-success rounded-pill px-3"><i class="fas fa-check-circle me-1"></i> Aktif</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary rounded-pill px-3"><i class="fas fa-times-circle me-1"></i> Non-Aktif</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-center">
                                <?php if ($row['username'] !== $_SESSION['username']): ?>
                                    <?php if($row['flag_active'] == 1): ?>
                                        <button class="btn btn-sm btn-outline-warning rounded-pill px-3 btn-action" data-action="soft_delete" data-id="<?= $row['id']; ?>" data-name="<?= htmlspecialchars($row['username']); ?>" title="Nonaktifkan User">
                                            <i class="fas fa-user-slash me-1"></i>Nonaktifkan
                                        </button>
                                    <?php else: ?>
                                        <button class="btn btn-sm btn-outline-success rounded-pill px-3 btn-action mb-1" data-action="restore" data-id="<?= $row['id']; ?>" data-name="<?= htmlspecialchars($row['username']); ?>" title="Aktifkan Kembali">
                                            <i class="fas fa-user-check me-1"></i>Aktifkan
                                        </button>
                                        <button class="btn btn-sm btn-outline-danger rounded-pill px-3 btn-action mb-1" data-action="hard_delete" data-id="<?= $row['id']; ?>" data-name="<?= htmlspecialchars($row['username']); ?>" title="Hapus Permanen">
                                            <i class="fas fa-trash-alt me-1"></i>Hapus
                                        </button>
                                    <?php endif; ?>
                                <?php else: ?>
                                    <button class="btn btn-sm btn-secondary rounded-pill px-3" disabled>
                                        Sedang Login
                                    </button>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
                <?php if (mysqli_num_rows($query) == 0): ?>
                    <div class="text-center py-4 text-muted">Belum ada data user.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Modal Tambah User -->
<div class="modal fade" id="addUserModal" tabindex="-1" aria-labelledby="addUserModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content rounded-4 border-0 shadow-lg" style="overflow: hidden;">
            <div class="modal-header border-0 pb-0" style="background: linear-gradient(135deg, #198754 0%, #20c997 100%); padding: 30px 20px 20px;">
                <h5 class="modal-title fw-bold text-white w-100 text-center" id="addUserModalLabel">
                    <i class="fas fa-user-plus fs-1 mb-2 d-block"></i>
                    TAMBAH USER BARU
                </h5>
                <button type="button" class="btn-close btn-close-white position-absolute top-0 end-0 m-3" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form action="proses_user.php" method="POST">
                <div class="modal-body p-4 bg-light">
                    <div class="mb-4 form-floating">
                        <input type="text" name="username" id="newUsername" class="form-control rounded-3 border-0 shadow-sm" required autocomplete="off" placeholder="Username">
                        <label for="newUsername" class="text-muted"><i class="fas fa-user me-2"></i>Username</label>
                    </div>
                    <div class="mb-4 form-floating">
                        <input type="password" name="password" id="newPassword" class="form-control rounded-3 border-0 shadow-sm" required placeholder="Password">
                        <label for="newPassword" class="text-muted"><i class="fas fa-lock me-2"></i>Password</label>
                    </div>
                    <div class="mb-2 form-floating">
                        <select name="role" id="newRole" class="form-select rounded-3 border-0 shadow-sm" required>
                            <option value="" disabled selected>Pilih hak akses</option>
                            <option value="admin">Admin</option>
                            <option value="user">User</option>
                        </select>
                        <label for="newRole" class="text-muted"><i class="fas fa-user-shield me-2"></i>Role</label>
                    </div>
                </div>
                <div class="modal-footer border-0 bg-light justify-content-center pb-4 pt-0">
                    <button type="button" class="btn btn-outline-secondary rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="add_user" class="btn btn-success rounded-pill px-5 shadow-sm" style="background: linear-gradient(135deg, #198754 0%, #146c43 100%); border: none;">
                        <i class="fas fa-save me-2"></i>Simpan User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Pindahkan modal ke luar dari div transisi agar tidak tertutup overlay gelap (backdrop)
    document.addEventListener("DOMContentLoaded", function() {
        const modal = document.getElementById('addUserModal');
        if(modal) {
            document.body.appendChild(modal);
        }
    });

    document.querySelectorAll('.btn-action').forEach(btn => {
        btn.addEventListener('click', function() {
            const action = this.getAttribute('data-action');
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            
            let title = '';
            let text = '';
            let confirmText = '';
            let icon = 'warning';
            let confirmColor = '#d33';

            if (action === 'soft_delete') {
                title = 'Nonaktifkan User?';
                text = `Anda yakin ingin menonaktifkan akun <strong class="text-warning">${name}</strong>? User tidak akan bisa login.`;
                confirmText = 'Ya, Nonaktifkan!';
                confirmColor = '#ffca2c';
            } else if (action === 'restore') {
                title = 'Aktifkan User?';
                text = `Anda yakin ingin mengaktifkan kembali akun <strong class="text-success">${name}</strong>?`;
                confirmText = 'Ya, Aktifkan!';
                confirmColor = '#198754';
                icon = 'question';
            } else if (action === 'hard_delete') {
                title = 'Hapus Permanen?';
                text = `PERINGATAN: Anda akan menghapus <strong class="text-danger">${name}</strong> selamanya. Data tidak dapat dikembalikan!`;
                confirmText = 'Ya, Hapus Permanen!';
            }

            Swal.fire({
                title: title,
                html: text,
                icon: icon,
                showCancelButton: true,
                confirmButtonColor: confirmColor,
                cancelButtonColor: '#6c757d',
                confirmButtonText: confirmText,
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `proses_user.php?action=${action}&id=${id}`;
                }
            })
        });
    });
</script>
