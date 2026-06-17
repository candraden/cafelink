<?php
include 'config/database.php';

$query = mysqli_query($conn,"
SELECT menus.*, categories.nama_kategori
FROM menus
JOIN categories ON menus.kategori_id = categories.id
");
?>

<!DOCTYPE html>
<html>
<head>
<title>Daftar Menu</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h1>Daftar Menu</h1>

<div class="row">

<?php while($row = mysqli_fetch_assoc($query)){ ?>

<div class="col-md-4 mb-4">

<div class="card">

<img
src="uploads/menu/<?= $row['foto']; ?>"
class="card-img-top"
style="height:200px;object-fit:cover;">

<div class="card-body">

<h5><?= $row['nama_menu']; ?></h5>

<p><?= $row['nama_kategori']; ?></p>

<h6>
Rp <?= number_format($row['harga']); ?>
</h6>

</div>

</div>

</div>

<?php } ?>

</div>

</div>

</body>
</html>