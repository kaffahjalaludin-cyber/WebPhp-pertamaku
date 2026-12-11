<?php
session_start();

if(isset($_POST['tambah']))
{
    $_SESSION['produk'] = $_POST['produk'];
    $_SESSION['harga'] = $_POST['harga'];
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Keranjang</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
</head>

<body>

<div class="container py-5">

<h1>Keranjang Belanja</h1>

<?php if(isset($_SESSION['produk'])): ?>

<div class="card p-4">

<h4><?= $_SESSION['produk']; ?></h4>

<p>
Harga :
Rp<?= number_format($_SESSION['harga']); ?>
</p>

</div>

<hr>

<form method="POST">

<div class="mb-3">
<label>Nama Pemesan</label>

<input type="text"
name="nama"
class="form-control"
required>
</div>

<button class="btn btn-primary"
name="pesan">

Pesan Sekarang

</button>

</form>

<?php endif; ?>

<?php

if(isset($_POST['pesan']))
{
echo "

<div class='alert alert-success mt-3'>

Pesanan atas nama <b>{$_POST['nama']}</b>
berhasil dibuat.

</div>

";
}
?>

</div>

</body>
</html>