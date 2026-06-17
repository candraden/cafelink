<?php
include '../../config/database.php';

if(isset($_POST['simpan'])){

    $nama = $_POST['nama_kategori'];

    mysqli_query($conn,"
        INSERT INTO categories(nama_kategori)
        VALUES('$nama')
    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah Kategori</title>
</head>
<body>

<h2>Tambah Kategori</h2>

<form method="POST">

    <label>Nama Kategori</label>
    <br>
    <input type="text" name="nama_kategori" required>

    <br><br>

    <button type="submit" name="simpan">
        Simpan
    </button>

</form>

</body>
</html>