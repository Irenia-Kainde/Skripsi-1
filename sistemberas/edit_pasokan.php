<?php
global $conn;

// 1. Ambil ID dari URL
$id = mysqli_real_escape_string($conn, $_GET['id']);

// 2. Ambil data lama untuk ditampilkan di form
$query_ambil = mysqli_query($conn, "SELECT * FROM pasokan WHERE id = '$id'");
$data = mysqli_fetch_assoc($query_ambil);

// 3. Ganti bagian proses update pada edit_pasokan.php
if (isset($_POST['update_pasokan'])) {
    $nama_kios = mysqli_real_escape_string($conn, $_POST['nama_kios']);
    $kategori  = mysqli_real_escape_string($conn, $_POST['kategori']);
    $jumlah    = $_POST['jumlah'];

    $query_update = "UPDATE pasokan SET 
                     nama_kios = '$nama_kios', 
                     harian_mingguan = '$kategori', 
                     jumlah = '$jumlah' 
                     WHERE id = '$id'";

    if (mysqli_query($conn, $query_update)) {
        echo "
        <script>
            Swal.fire({
                title: 'Berhasil Diperbarui!',
                text: 'Data pasokan $nama_kios telah diperbarui.',
                icon: 'success',
                confirmButtonColor: '#198754'
            }).then(() => {
                window.location.href='index.php?page=pasokan';
            });
        </script>";
    }
}
?>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow border-0 border-top border-4 border-warning">
            <div class="card-header bg-white py-3 d-flex justify-content-between">
                <h5 class="mb-0 fw-bold text-warning"><i class="fas fa-edit me-2"></i> Edit Data Pasokan</h5>
                <a href="index.php?page=pasokan" class="btn btn-sm btn-outline-secondary">Batal</a>
            </div>
            <div class="card-body p-4">
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Kios / Sumber Pasokan</label>
                            <input type="text" name="nama_kios" class="form-control" value="<?= $data['nama_kios']; ?>" required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Kategori</label>
                            <select name="kategori" class="form-select" required>
                                <option value="Harian" <?= ($data['harian_mingguan'] == 'Harian') ? 'selected' : ''; ?>>Harian</option>
                                <option value="Mingguan" <?= ($data['harian_mingguan'] == 'Mingguan') ? 'selected' : ''; ?>>Mingguan</option>
                            </select>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label class="form-label fw-bold">Jumlah (Ton)</label>
                            <input type="number" step="0.01" name="jumlah" class="form-control" value="<?= $data['jumlah']; ?>" required>
                        </div>
                    </div>
                    <hr>
                    <button type="submit" name="update_pasokan" class="btn btn-warning px-4 fw-bold">
                        <i class="fas fa-save me-2"></i> Perbarui Data
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>