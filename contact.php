<?php
include 'config/database.php';

$data = mysqli_fetch_assoc(
    mysqli_query($conn,"SELECT * FROM profiles LIMIT 1")
);
?>

<!DOCTYPE html>
<html>
<head>
<title>Kontak</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-5">

<h1>Hubungi Kami</h1>

<p>
<strong>WhatsApp:</strong><br>
<?= $data['whatsapp']; ?>
</p>

<p>
<strong>Alamat:</strong><br>
<?= $data['alamat']; ?>
</p>

<a
href="https://wa.me/<?= $data['whatsapp']; ?>"
class="btn btn-success"
target="_blank">
Chat WhatsApp
</a>

<?php if($data['maps_link']){ ?>

<a
href="<?= $data['maps_link']; ?>"
class="btn btn-primary"
target="_blank">
Lihat Maps
</a>

<?php } ?>

</div>

</body>
</html>