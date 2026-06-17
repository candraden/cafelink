<?php
include 'config/database.php';

$data = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM profiles LIMIT 1")
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Profil Usaha</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h1><?= $data['nama_usaha']; ?></h1>

<p><?= $data['deskripsi']; ?></p>

<p>
<strong>Alamat:</strong><br>
<?= $data['alamat']; ?>
</p>

<p>
<strong>Jam Operasional:</strong><br>
<?= $data['jam_operasional']; ?>
</p>

</div>

</body>
</html>