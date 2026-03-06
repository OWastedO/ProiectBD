<?php
try {
    $serverName = "DESKTOP-E82FQAC\\SQLEXPRESS";
    $database = "Proiect"; 
    $uid = "user67";
    $pwd = "1234";

    $conn = new PDO("sqlsrv:Server=$serverName;Database=$database", $uid, $pwd);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Eroare la conectare: " . $e->getMessage());
}
?>