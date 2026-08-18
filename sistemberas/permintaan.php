<?php
global $conn;

// Proses Nonaktifkan Data (Soft Delete)
if (isset($_GET['nonaktifkan'])) {
    $id = mysqli_real_escape_string($conn, $_GET['nonaktifkan']);
    $query = "UPDATE permintaan SET flag_active = 0 WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        echo "
        <script>
            Swal.fire({
                title: 'Dinonaktifkan!',
                text: 'Data kebutuhan telah berhasil dinonaktifkan.',
                icon: 'success',
                confirmButtonColor: '#0d6efd'
            }).then(() => {
                window.location.href='index.php?page=permintaan';
            });
        </script>";
    }
}

// Proses Aktifkan Kembali (Restore)
if (isset($_GET['aktifkan'])) {
    $id = mysqli_real_escape_string($conn, $_GET['aktifkan']);
    $query = "UPDATE permintaan SET flag_active = 1 WHERE id = '$id'";
    if (mysqli_query($conn, $query)) {
        echo "
        <script>
            Swal.fire({
                title: 'Diaktifkan!',
                text: 'Data kebutuhan telah berhasil diaktifkan kembali.',
                icon: 'success',
                confirmButtonColor: '#0d6efd'
            }).then(() => {
                window.location.href='index.php?page=permintaan';
            });
        </script>";
    }
}

// Proses Simpan Data
if (isset($_POST['simpan_kebutuhan'])) {
    $wilayah  = mysqli_real_escape_string($conn, $_POST['wilayah']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']); 
    $jumlah   = $_POST['jumlah'];

    $query = "INSERT INTO permintaan (nama_kios, harian_mingguan, jumlah) VALUES ('$wilayah', '$kategori', '$jumlah')";
    if (mysqli_query($conn, $query)) {
        echo "
        <script>
            Swal.fire({
                title: 'Data Tersimpan',
                text: 'Kebutuhan wilayah $wilayah berhasil dicatat.',
                icon: 'success',
                confirmButtonColor: '#0d6efd',
                borderRadius: '15px'
            }).then(() => {
                window.location.href='index.php?page=permintaan';
            });
        </script>";
    }
}

// Ambil Data untuk Ditampilkan (semua data, termasuk yang nonaktif)
$tampil = mysqli_query($conn, "SELECT * FROM permintaan ORDER BY id DESC");
?>

<div class="row">
    <div class="col-md-12 mb-4">
        <div class="card shadow border-0 border-top border-4 border-primary">
            <div class="card-header bg-white py-3">
                <h5 class="mb-0 fw-bold text-primary">
                    <i class="fas fa-shopping-cart me-2"></i> Form Input Data Kebutuhan
                </h5>
            </div>
            <div class="card-body p-4">
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold text-muted">Wilayah / Nama Kios Peminta</label>
                            <input type="text" name="wilayah" class="form-control bg-light" placeholder="Contoh: Kecamatan Tomohon Utara" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold text-muted">Kategori</label>
                            <select name="kategori" class="form-select bg-light" required>
                                <option value="Harian">Harian</option>
                                <option value="Mingguan">Mingguan</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold text-muted">Total Kebutuhan (Ton)</label>
                            <input type="number" step="0.01" name="jumlah" class="form-control bg-light" placeholder="0.00" required>
                        </div>
                    </div>
                    <button type="submit" name="simpan_kebutuhan" class="btn btn-primary px-4 fw-bold shadow-sm">
                        <i class="fas fa-save me-2"></i> Simpan Data Kebutuhan
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-12">
        <div class="card shadow border-0">
            <div class="card-header bg-light py-3">
                <h6 class="mb-0 fw-bold"><i class="fas fa-list me-2"></i> Daftar Riwayat Kebutuhan</h6>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal Input</th> 
                                <th>Wilayah/Kios</th>
                                <th>Kategori</th>
                                <th>Jumlah (Ton)</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            $no = 1; 
                            while($row = mysqli_fetch_assoc($tampil)) : 
                            ?>
                            <tr class="<?= $row['flag_active'] == 0 ? 'table-secondary text-muted' : ''; ?>">
                                <td><?= $no++; ?></td>
                                <td class="text-muted">
                                    <small><i class="far fa-calendar-alt me-1"></i></small>
                                    <?= date('d/m/Y H:i', strtotime($row['tgl_input'])); ?>
                                </td>
                                <td><?= $row['nama_kios']; ?></td>
                                <td>
                                    <span class="badge <?= $row['harian_mingguan'] == 'Harian' ? 'bg-info' : 'bg-secondary' ?>">
                                        <?= $row['harian_mingguan']; ?>
                                    </span>
                                </td>
                                <td class="fw-bold text-primary"><?= number_format($row['jumlah'], 2); ?> Ton</td>
                                <td>
                                    <?php if($row['flag_active'] == 1): ?>
                                        <span class="badge bg-success rounded-pill px-3"><i class="fas fa-check-circle me-1"></i> Aktif</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary rounded-pill px-3"><i class="fas fa-times-circle me-1"></i> Non-Aktif</span>
                                    <?php endif; ?>
                                </td>
                                <td class="text-center">
                                    <div class="btn-group btn-group-sm shadow-sm">
                                        <?php if($row['flag_active'] == 1): ?>
                                            <a href="index.php?page=edit_permintaan&id=<?= $row['id']; ?>" class="btn btn-warning text-dark" title="Edit">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <a href="javascript:void(0)" class="btn btn-secondary" title="Nonaktifkan"
                                               onclick="konfirmasiNonaktif('<?= $row['id']; ?>', '<?= $row['nama_kios']; ?>')">
                                                <i class="fas fa-ban"></i>
                                            </a>
                                        <?php else: ?>
                                            <a href="javascript:void(0)" class="btn btn-success" title="Aktifkan Kembali"
                                               onclick="konfirmasiAktifkan('<?= $row['id']; ?>', '<?= $row['nama_kios']; ?>')">
                                                <i class="fas fa-undo"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function konfirmasiNonaktif(id, nama) {
    Swal.fire({
        title: 'Nonaktifkan Data Kebutuhan?',
        html: 'Data kebutuhan dari <strong>' + nama + '</strong> akan dinonaktifkan.<br><small class="text-muted">Data tetap tersimpan dan bisa diaktifkan kembali.</small>',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#6c757d',
        cancelButtonColor: '#0d6efd',
        confirmButtonText: '<i class="fas fa-ban me-1"></i> Ya, Nonaktifkan!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "index.php?page=permintaan&nonaktifkan=" + id;
        }
    })
}

function konfirmasiAktifkan(id, nama) {
    Swal.fire({
        title: 'Aktifkan Kembali?',
        html: 'Data kebutuhan dari <strong>' + nama + '</strong> akan diaktifkan kembali.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#198754',
        cancelButtonColor: '#6c757d',
        confirmButtonText: '<i class="fas fa-undo me-1"></i> Ya, Aktifkan!',
        cancelButtonText: 'Batal',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = "index.php?page=permintaan&aktifkan=" + id;
        }
    })
}
</script>