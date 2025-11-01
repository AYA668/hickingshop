<?php
session_start();
if(!isset($_SESSION['user'])){
    header("Location: login.php");
    exit;
}
?>

<h1>Bienvenue, <?php echo $_SESSION['user']; ?> !</h1>
<a href="logout.php">Se déconnecter</a>
