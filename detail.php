<?php
include 'koneksi.php';
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
$d = mysqli_fetch_array($data);
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Detail Produk</title>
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

<div class="container mt-5">
    <div class="row">

        <div class="col-md-5">
            <?php if($d['gambar'] != ""){ ?>
                <img src="uploads/<?= $d['gambar'] ?>" class="img-fluid rounded">
            <?php } ?>
        </div>

        <div class="col-md-7">
            <h2><?= $d['nama_produk'] ?></h2>
            <h4 class="text-primary">Rp <?= number_format($d['harga']) ?></h4>
            <p><strong>Stok:</strong> <?= $d['stok'] ?></p>
            <p><?= $d['deskripsi'] ?></p>

            <a href="produk.php" class="btn btn-secondary">Kembali</a>
        </div>

    </div>
</div>

</body>
</html>