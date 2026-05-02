<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Optik Store</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<nav class="navbar navbar-dark bg-dark">
    <div class="container">
        <span class="navbar-brand">Optik Store</span>
    </div>
</nav>

<div class="container mt-4">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Produk</h3>

        <div>
            <a href="tambah.php" class="btn btn-success">Tambah Produk</a>
        </div>
    </div>

    <table class="table table-bordered table-hover align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Nama Produk</th>
                <th>Harga</th>
                <th>Stok</th>
                <th width="180">Pilihan</th>
            </tr>
        </thead>
        <tbody>

        <?php
        $no = 1;
        $data = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
        while($d = mysqli_fetch_array($data)){
        ?>

        <tr>
            <td><?= $no++ ?></td>

            <td>
                <?php if($d['gambar'] != ""){ ?>
                    <img src="uploads/<?= $d['gambar'] ?>" width="70">
                <?php } ?>
            </td>

            <td><?= $d['nama_produk'] ?></td>
            <td>Rp <?= number_format($d['harga']) ?></td>
            <td><?= $d['stok'] ?></td>

            <td>
                <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">
                    Edit
                </a>

                <a href="hapus.php?id=<?= $d['id'] ?>"
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Yakin ingin menghapus produk ini?')">
                    Hapus
                </a>
            </td>
        </tr>

        <?php } ?>

        </tbody>
    </table>

</div>

</body>
</html>