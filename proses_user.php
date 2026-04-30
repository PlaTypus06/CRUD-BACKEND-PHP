<?php

require_once "classes/user.php";
$users = new Users();

if ($_SERVER ["REQUEST_METHOD"] == "POST") {
    $username = $_POST ["username"];
    $email = $_POST ["email"];
    $password = password_hash($_POST ["password"], PASSWORD_DEFAULT);

    if ($users -> create ($username, $email, $password)) {
        echo "Data berhasil disimpan";
    } else {
        echo "Data gagal disimpan";
    }

}else {
    echo "method tidak valid";
}

header ("Location: form_user.php");
exit();
?>