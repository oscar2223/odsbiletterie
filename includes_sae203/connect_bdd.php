<?php
// includes_sae203/connect_bdd.php
error_reporting(E_ALL);
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);

try {
    $db = new PDO(
        'mysql:host=localhost;dbname=db-dasilosc;charset=utf8mb4',
        'usr-dasilosc',
        'KobEkL22Ax~7',
        [
            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES   => false,
        ]
    );
} catch (PDOException $e) {
    die('Erreur de connexion BDD : ' . $e->getMessage());
}
?>