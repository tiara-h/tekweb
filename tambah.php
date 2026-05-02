<?php include 'koneksi.php'; ?>

<?php
if(isset($_POST['submit'])){

    $nama = $_POST['nama'];
    $deskripsi = $_POST['deskripsi'];
    $harga = $_POST['harga'];
    $stok = $_POST['stok'];

    $namaFile = "";

    if(isset($_FILES['gambar']) && $_FILES['gambar']['name'] != ""){
        $namaFile = time() . "_" . $_FILES['gambar']['name'];
        $tmpFile = $_FILES['gambar']['tmp_name'];

        move_uploaded_file($tmpFile, "uploads/" . $namaFile);
    }

    mysqli_query($koneksi, "INSERT INTO produk
    (nama_produk, deskripsi, harga, stok, gambar)
    VALUES
    ('$nama', '$deskripsi', '$harga', '$stok', '$namaFile')");

    header("Location: produk.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Produk</title>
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
    <h3>Tambah Produk</h3>

    <form method="post" enctype="multipart/form-data">

        <input type="text" name="nama" class="form-control mb-3" placeholder="Nama Produk" required>

        <textarea name="deskripsi" class="form-control mb-3" placeholder="Deskripsi"></textarea>

        <input type="number" name="harga" class="form-control mb-3" placeholder="Harga" required>

        <input type="number" name="stok" class="form-control mb-3" placeholder="Stok" required>

        <input type="file" name="gambar" class="form-control mb-3">

        <button type="submit" name="submit" class="btn btn-success">Simpan</button>
        <a href="produk.php" class="btn btn-secondary">Kembali</a>

    </form>
</div>

</body>
</html>