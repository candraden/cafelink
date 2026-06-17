<?php
session_start();
include '../config/database.php';

$email = $_POST['email'];
$password = md5($_POST['password']);

$query = mysqli_query($conn,
    "SELECT * FROM users
    WHERE email='$email'
    AND password='$password'"
);

if(mysqli_num_rows($query) > 0){

    $user = mysqli_fetch_assoc($query);

    $_SESSION['user_id'] = $user['id'];
    $_SESSION['nama'] = $user['nama'];

    header("Location: ../admin/dashboard.php");

}else{
    echo "Login gagal";
}