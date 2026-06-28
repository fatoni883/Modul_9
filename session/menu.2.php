<?php
session_start();
if((isset($_GET['aksi'])) and ($_GET['aksi']=="logout")){
session_destroy();
header("Location: proses_login.php");
exit();     
}
if(isset($_SESSION['login'])) {
    $nama = $_SESSION['username'];
    echo "<center>";
    echo "<h1>Ini Halaman Kedua</h1>";
    echo "<p>Selamat Datang<b> $nama. </b></p>";
    echo "<p>Berikut ini menu navigasi anda </p>";
    echo "<p>
    <a href='menu.1.php'>Menu 1&nbsp</a>
    <a href='menu.2.php'>Menu 2&nbsp</a>
    <a href='menu.3.php'>Menu 3&nbsp</a>
    </p>";
    ?>
<a href="?aksi=logout">Logout</a> </body>
</center>
    <?php
}else {
    header("location:proses_login.php");
}
?>