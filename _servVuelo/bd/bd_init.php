<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "vuelos"; 

try {
    $pdo = new PDO("mysql:host=$host", $user, $pass, [
        PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES utf8",
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
    ]);

    $pathSQL = __DIR__ . "/bd.sql";
    $sql = ""; 

    if (file_exists($pathSQL)) {
        $sql = file_get_contents($pathSQL);
    }

    if (!empty($sql)) {
        $pdo->exec("CREATE DATABASE IF NOT EXISTS `$dbname` COLLATE utf8_spanish_ci");
        $pdo->exec("USE `$dbname`");

        $queries = array_filter(array_map('trim', explode(';', $sql)));

        foreach ($queries as $query) {
            if (!empty($query)) {
                $pdo->exec($query);
            }
        }
    }

} catch (PDOException $e) {
    error_log("Error en la inicialización de la BD: " . $e->getMessage());
    exit;
}