<?php
include 'koneksi.php';
$pesan = "";

if (isset($_POST['simpan'])) {
    $kode_obat = mysqli_real_escape_string($koneksi, $_POST['kode_obat']);
    $nama_obat = mysqli_real_escape_string($koneksi, $_POST['nama_obat']);
    $stok      = (int) $_POST['stok'];
    $harga     = (int) $_POST['harga'];

    $sql = "INSERT INTO obat (kode_obat, nama_obat, stok, harga) VALUES ('$kode_obat', '$nama_obat', '$stok', '$harga')";
    if (mysqli_query($koneksi, $sql)) {
        $pesan = "<div class='alert alert-success'>Data obat berhasil ditambahkan!</div>";
    } else {
        $pesan = "<div class='alert alert-danger'>Gagal: " . mysqli_error($koneksi) . "</div>";
    }
}

$data = mysqli_query($koneksi, "SELECT * FROM obat ORDER BY kode_obat ASC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Data Obat - Bootstrap</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">
    <h3 class="text-center fw-bold text-primary mb-4">Data Obat (Create & Read)</h3>
    <?= $pesan; ?>
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white fw-semibold">Tambah Data Obat</div>
        <div class="card-body">
            <form method="POST">
                <div class="row g-2">
                    <div class="col-6 col-md-3">
                        <label class="form-label">Kode Obat</label>
                        <input type="number" name="kode_obat" class="form-control" placeholder="106" required>
                    </div>
                    <div class="col-6 col-md-4">
                        <label class="form-label">Nama Obat</label>
                        <input type="text" name="nama_obat" class="form-control" placeholder="Bodrex" required>
                    </div>
                    <div class="col-6 col-md-2">
                        <label class="form-label">Stok</label>
                        <input type="number" name="stok" class="form-control" placeholder="30" required>
                    </div>
                    <div class="col-6 col-md-3">
                        <label class="form-label">Harga</label>
                        <input type="number" name="harga" class="form-control" placeholder="8000" required>
                    </div>
                </div>
                <button type="submit" name="simpan" class="btn btn-success mt-3 w-100">+ Simpan Data</button>
            </form>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white fw-semibold">Daftar Obat</div>
        <div class="card-body table-responsive">
            <table class="table table-bordered table-striped align-middle mb-0">
                <thead class="table-primary text-center">
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Obat</th>
                        <th>Stok</th>
                        <th>Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; while ($row = mysqli_fetch_assoc($data)) : ?>
                    <tr>
                        <td class="text-center"><?= $no++; ?></td>
                        <td class="text-center fw-bold"><?= htmlspecialchars($row['kode_obat']); ?></td>
                        <td><?= htmlspecialchars($row['nama_obat']); ?></td>
                        <td class="text-center"><?= $row['stok']; ?></td>
                        <td class="text-end">Rp <?= number_format($row['harga'], 0, ',', '.'); ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>
</body>
</html>
