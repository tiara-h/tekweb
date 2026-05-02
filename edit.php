<?php include 'koneksi.php'; 
$id = $_GET['id'];
$data = mysqli_query($koneksi, "SELECT * FROM produk WHERE id='$id'");
$d = mysqli_fetch_array($data);

if(isset($_POST['update'])){
    mysqli_query($koneksi, "UPDATE produk SET
        nama_produk='$_POST[nama]',
        deskripsi='$_POST[deskripsi]',
        harga='$_POST[harga]',
        stok='$_POST[stok]'
        WHERE id='$id'
    ");

    header("location:index.php");
}
?>

<form method="post" class="container mt-4">
    <input type="text" name="nama" value="<?= $d['nama_produk'] ?>" class="form-control mb-2">
    <textarea name="deskripsi" class="form-control mb-2"><?= $d['deskripsi'] ?></textarea>
    <input type="number" name="harga" value="<?= $d['harga'] ?>" class="form-control mb-2">
    <input type="number" name="stok" value="<?= $d['stok'] ?>" class="form-control mb-2">
    <button name="update" class="btn btn-primary">Update</button>
</form>