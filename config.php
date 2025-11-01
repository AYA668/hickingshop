<?php
$host = "localhost";
$db   = "lets_go_hike";
$user = "root";
$pass = ""; // mot de passe XAMPP par défaut

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Erreur de connexion : " . $e->getMessage());
}
?>
