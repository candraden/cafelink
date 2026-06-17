<?php
include '../../config/database.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Kategori</title>
</head>
<body>

<h2>Data Kategori</h2>

<a href="tambah.php">+ Tambah Kategori</a>

<br><br>

<table border="1" cellpadding="10">
    <tr>
        <th>No</th>
        <th>Nama Kategori</th>
        <th>Aksi</th>
    </tr>

    <?php
    $no = 1;
    $query = mysqli_query($conn,"SELECT * FROM categories ORDER BY id DESC");

    while($data = mysqli_fetch_assoc($query)){
    ?>

    <tr>
        <td><?= $no++; ?></td>
        <td><?= $data['nama_kategori']; ?></td>
        <td>
            <a href="edit.php?id=<?= $data['id']; ?>">Edit</a>
            |
            <a href="hapus.php?id=<?= $data['id']; ?>" onclick="return confirm('Yakin hapus?')">
                Hapus
            </a>
        </td>
    </tr>

    <?php } ?>

</table>

</body>
</html>