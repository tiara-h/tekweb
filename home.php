<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Home</title>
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

.hero-banner{
    width: 100%;
    max-width: 950px;
    height: 320px;
    object-fit: cover;
    border-radius: 22px;
    box-shadow: 0 10px 28px rgba(0,0,0,0.08);
}
</style>
</head>
<body>

<?php include 'navbar.php'; ?>

<div class="container mt-5">
    <div class="text-center py-5">
        <h1>AydavGlasses Store</h1>
        <p class="lead">
            Visual jernih, gaya tetep on point. Temukan frame yang paling "kamu" banget!
        </p>

        <a href="produk.php" class="btn btn-primary mb-4">Lihat Produk</a>

        <div>
            <img src="uploads/home.jpg"
                 alt="Banner AyyGlasses"
                 class="img-fluid hero-banner">
        </div>
    </div>
</div>

</body>
</html>