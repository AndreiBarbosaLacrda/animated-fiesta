<?php 
$server = "localhost";
$banco ="crazygames";
$usuario = "root";
$senha = "";
try {
    $conn = new PDO("mysql:host=$server;dbname=$banco", $usuario, $senha);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException$e) {
    die ("Connection failed:) " . $e->getMessage());
}
?>
