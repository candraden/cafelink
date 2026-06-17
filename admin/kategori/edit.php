<?php
include '../../config/database.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn,"
        SELECT * FROM categories
        WHERE id='$id'
    ")
);

if(isset($_POST['update'])){

    $nama = $_POST['nama_kategori'];

    mysqli_query($conn,"
        UPDATE categories
        SET nama_kategori='$nama'
        WHERE id='$id'
    ");

    header("Location:index.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Kategori</title>
</head>
<body>

<h2>Edit Kategori</h2>

<form method="POST">

    <label>Nama Kategori</label>
    <br>
    <input
        type="text"
        name="nama_kategori"
        value="<?= $data['nama_kategori']; ?>"
        required
    >

    <br><br>

    <button type="submit" name="update">
        Update
    </button>

</form>

</body>
</html>