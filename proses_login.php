<?php
session_start();
include "koneksi.php";
$email   = $_POST['email'];
$password   = $_POST['password'];
$sql = mysqli_query($koneksi,"SELECT * FROM login WHERE email='$email' AND password='$password'");
if(mysqli_num_rows($sql) > 0){
    $_SESSION['role']
    $_SESSION['email'] = $email;
    header('location: index.php');
}else{
    echo "Sorry your password wrong!";
}
?> 