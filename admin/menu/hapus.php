<?php

include '../../config/database.php';

$id = $_GET['id'];

$data = mysqli_fetch_assoc(
    mysqli_query($conn,
    "SELECT * FROM menus WHERE id='$id'")
);

if(file_exists("../../uploads/menu/".$data['foto'])){
    unlink("../../uploads/menu/".$data['foto']);
}

mysqli_query(
    $conn,
    "DELETE FROM menus WHERE id='$id'"
);

header("Location:index.php");