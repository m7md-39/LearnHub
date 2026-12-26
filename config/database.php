<?php // PDO connection to learnhub_db
$pdo = new PDO("mysql:host=localhost;dbname=learnhub_db;charset=utf8mb4", "root", "", [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
]);
