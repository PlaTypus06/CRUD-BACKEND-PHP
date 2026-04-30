<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>Input User</h2>
    <form action="proses_user.php" method="POST">
        <label for="username">Username:</label><br>
        <input type="text" name="username" required><br>
        <label for="email">Email:</label><br>
        <input type="email" name="email" required><br>
        <label for="password">Password:</label><br>
        <input type="password" name="password" required><br><br>
        <input type="submit" value="Simpan">
    </form>
<table>
    <thead>
        <tr>
            <th>No</th>
            <th>Username</th>
            <th>Email</th>
        </tr>
    </thead>
    <tbody></tbody>
        <?php
        require_once "classes/user.php";
        $users = new Users();
        $result = $users->read();

        if ($result->num_rows > 0) {
            $no = 1;
            while ($data = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $no++ . "</td>";
                echo "<td>" . $data["username"] . "</td>";
                echo "<td>" . $data["email"] . "</td>";
                echo "</tr>";
                echo "<td>
                            <a href='edit_user.php?id=" . $data["id"] . "'>Edit</a>
                          </td>";
                    echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='4'>No data found</td></tr>";
        }
        ?>
</table>

</body>
</html>