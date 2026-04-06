<?php
$host = "sql309.infinityfree.com";
$db   = "if0_41596471_dblibreria";
$user = "if0_41596471";
$pass = "101962042120Ya";

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Error de conexión: " . $e->getMessage());
}
?>