<?php
session_start();

if(isset($_GET['aksi']) && $_GET['aksi']=="logout"){
    session_destroy();
    header("Location: proses_login.php");
    exit();
}

if(!isset($_SESSION['login'])){
    header("Location: proses_login.php");
    exit();
}

$nama=$_SESSION['username'];
?>

<!DOCTYPE html>
<html>
<head>
<title>Menu 1</title>
</head>
<body>

<center>

<h1>Ini Halaman Pertama</h1>

<p>Selamat Datang <b><?php echo $nama; ?></b></p>

<p>

<a href="menu.1.php">Menu 1</a> |

<a href="menu.2.php">Menu 2</a> |

<a href="menu.3.php">Menu 3</a>

</p>

<p>

<a href="?aksi=logout">Logout</a>

</p>

</center>

</body>
</html>