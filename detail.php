<?php

$id = $_GET['id'];

$produk = [

1 => [
'nama' => 'Chocolate Cake',
'harga' => '35000',
'gambar' => 'https://images.unsplash.com/photo-1578985545062-69928b1d9587',
'deskripsi' => 'Kue coklat premium dengan lapisan coklat yang melimpah dan tekstur lembut.'
],

2 => [
'nama' => 'Strawberry Dessert',
'harga' => '28000',
'gambar' => 'https://images.unsplash.com/photo-1488477181946-6428a0291777',
'deskripsi' => 'Perpaduan krim lembut dan stroberi segar yang menyegarkan.'
],

3 => [
'nama' => 'Ice Cream Sundae',
'harga' => '25000',
'gambar' => 'https://images.unsplash.com/photo-1563729784474-d77dbb933a9e',
'deskripsi' => 'Es krim premium dengan topping coklat dan buah segar.'
]

];

$data = $produk[$id];

?>

<!DOCTYPE html>
<html>
<head>
<title><?= $data['nama']; ?></title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
rel="stylesheet">
</head>

<body>

<div class="container py-5">

<div class="row">

<div class="col-md-6">
<img src="<?= $data['gambar']; ?>"
class="img-fluid rounded">
</div>

<div class="col-md-6">

<h1><?= $data['nama']; ?></h1>

<h3 class="text-danger">
Rp<?= number_format($data['harga']); ?>
</h3>

<p>
<?= $data['deskripsi']; ?>
</p>

<form action="keranjang.php" method="POST">

<input type="hidden"
name="produk"
value="<?= $data['nama']; ?>">

<input type="hidden"
name="harga"
value="<?= $data['harga']; ?>">

<button type="submit"
name="tambah"
class="btn btn-success btn-lg">

🛒 Tambah ke Keranjang

</button>

</form>

</div>

</div>

</div>

</body>
</html>