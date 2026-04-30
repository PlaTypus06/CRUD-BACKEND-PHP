<?php

require_once "classes/user.php";
$users = new users ();

if ($_SERVER ["REQUEST_METHOD"] == "POST"){
    $username = $_POST ["username"];
    $email = $_POST ["email"];
    $id = $_POST ["id"];

    if ($users->update($username, $email, $id)){
        echo "<script>alert('Data berhasil diupdate'); window.location.href='form_user.php';</script>";
    } else {
        echo "<script>alert('Data gagal diupdate'); window.location.href='form_user.php';</script>";
    }
}else {
    echo "Method tidak valid";
}

?>