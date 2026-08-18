<?php
global $conn;

// 1. Ambil ID dari URL
$id = mysqli_real_escape_string($conn, $_GET['id']);

// 2. Ambil data lama untuk ditampilkan di form
$query_ambil = mysqli_query($conn, "SELECT * FROM permintaan WHERE id = '$id'");
$data = mysqli_fetch_assoc($query_ambil);

if (!$data) {
    echo "<script>alert('Data tidak ditemukan!'); window.location.href='index.php?page=permintaan';</script>";
    exit;
}

// 3. Proses update (PERBAIKAN: Nama isset harus sama dengan nama tombol di bawah)
if (isset($_POST['update_kebutuhan'])) {
    // PERBAIKAN: Ambil 'wilayah' dari name="wilayah" di form
    $wilayah  = mysqli_real_escape_string($conn, $_POST['wilayah']);
    $kategori = mysqli_real_escape_string($conn, $_POST['kategori']);
    $jumlah   = $_POST['jumlah'];

    $query_update = "UPDATE permintaan SET 
                     nama_kios = '$wilayah', 
                     harian_mingguan = '$kategori', 
                     jumlah = '$jumlah' 
                     WHERE id = '$id'";

    if (mysqli_query($conn, $query_update)) {
        echo "
        <script>
            Swal.fire({
                title: 'Data Diupdate!',
                text: 'Data kebutuhan wilayah $wilayah berhasil diubah.',
                icon: 'success',
                confirmButtonColor: '#0d6efd'
            }).then(() => {
                window.location.href='index.php?page=permintaan';
            });
        </script>";
    }
}
?>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow border-0 border-top border-4 border-primary">
            <div class="card-header bg-white py-3 d-flex justify-content-between">
                <h5 class="mb-0 fw-bold text-primary"><i class="fas fa-edit me-2"></i> Edit Data Permintaan</h5>
                <a href="index.php?page=permintaan" class="btn btn-sm btn-outline-secondary">Batal</a>
            </div>
            <div class="card-body p-4">
                <form action="" method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-bold">Nama Kios / Sumber Permintaan</label>
                            <input type="text" name="wilayah" class="form-control" value="<?= $data['nama_kios']; ?>" required>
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
                    <button type="submit" name="update_kebutuhan" class="btn btn-primary px-4 fw-bold">
                        <i class="fas fa-save me-2"></i> Perbarui Data
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>