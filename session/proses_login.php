<?php
session_start();

if (isset($_POST['Login'])) {

    $nama = $_POST['nama'] ?? "";
    $pass = $_POST['pass'] ?? "";

    if ($nama == "" || $pass == "") {
        echo "Username dan Password masih kosong";
    } else {

        if ($nama == "admin" && $pass == "11111111") {

            $_SESSION['login'] = true;
            $_SESSION['username'] = $nama;

            header("Location: sumbit.fromlogin.php");
            exit();
        } else {
            echo "Username atau Password salah";
        }

    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login Session</title>
</head>
<body>

<form method="post">

<p>Username</p>
<input type="text" name="nama">

<p>Password</p>
<input type="password" name="pass">

<br><br>

<input type="submit" name="Login" value="Login">

</form>

</body>
</html>