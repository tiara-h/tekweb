<?php
$koneksi = mysqli_connect("localhost", "root", "", "optik_store");

if (!$koneksi) {
    die("Koneksi gagal: " . mysqli_connect_error());
}
?>