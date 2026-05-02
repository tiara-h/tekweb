<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Produk</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{
    background: #fff7fb;
    font-family: Arial, sans-serif;
}

.navbar{
    background: linear-gradient(90deg, #f8a5c2, #fbcfe8) !important;
}

.navbar .navbar-brand,
.navbar .nav-link{
    color: #5b2148 !important;
    font-weight: 600;
}

.card{
    border: none;
    border-radius: 18px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.06);
    transition: 0.2s ease;
    background: #ffffff;
}

.card:hover{
    transform: translateY(-4px);
}

.btn-primary{
    background: #ec4899;
    border: none;
}

.btn-primary:hover{
    background: #db2777;
}

.btn-success{
    background: #f472b6;
    border: none;
}

.btn-success:hover{
    background: #ec4899;
}

.btn-warning{
    border: none;
}

.btn-danger{
    border: none;
}

h1, h2, h3, h4, h5{
    color: #7c2d5a;
    font-weight: 700;
}

.table{
    background: white;
    border-radius: 12px;
    overflow: hidden;
}

input, textarea{
    border-radius: 12px !important;
    border: 1px solid #f9a8d4 !important;
}

input:focus, textarea:focus{
    box-shadow: 0 0 0 0.2rem rgba(236,72,153,.15) !important;
    border-color: #ec4899 !important;
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-4">

    <div class="d-flex justify-content-between mb-4">
        <h3>Daftar Produk</h3>
        <a href="tambah.php" class="btn btn-success">Tambah Produk</a>
    </div>

    <div class="row">
        <?php
        $data = mysqli_query($koneksi, "SELECT * FROM produk ORDER BY id DESC");
        while($d = mysqli_fetch_array($data)){
        ?>
        <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm">

                <?php if($d['gambar'] != ""){ ?>
                    <img src="uploads/<?= $d['gambar'] ?>" class="card-img-top" style="height:220px; object-fit:cover;">
                <?php } ?>

                <div class="card-body">
                    <h5><?= $d['nama_produk'] ?></h5>
                    <p>Rp <?= number_format($d['harga']) ?></p>
                    <p>Stok: <?= $d['stok'] ?></p>

                    <a href="detail.php?id=<?= $d['id'] ?>" class="btn btn-primary btn-sm">Detail</a>
                    <a href="edit.php?id=<?= $d['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="hapus.php?id=<?= $d['id'] ?>" class="btn btn-danger btn-sm">Hapus</a>
                </div>

            </div>
        </div>
        <?php } ?>
    </div>

</div>

</body>
</html>