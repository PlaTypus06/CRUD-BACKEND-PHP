<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit User</title>
</head>
<body>
    <h2>Edit User</h2>
    <?php
    require_once "classes/user.php";
    $users = new users();
    $id = $_GET ["id"];
    $data = $users->readById(["id"]);
    ?>

    <form action="proses_user_update.php" method="POST">
        <input type="hidden" name="id" value="<?php echo $data['id']; ?>">

        <label for="username">Username:</label><br>
        <input type="text" name="username" value="<?php echo $data['username']; ?>"><br>

        <label for="email">Email:</label><br>
        <input type="email" name="email" value="<?php echo $data['email']; ?>"><br>


        <input type="submit" name="update" value="Simpan Perubahan">
    </form>
</body>
</html>