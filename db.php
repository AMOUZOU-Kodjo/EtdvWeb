<?php
$DB_HOST = "sql206.infinityfree.com"; // adapter
$DB_NAME = "if0_40090412_etdv";
$DB_USER = "if0_40090412"; // adapter
$DB_PASS = "Etdv2025";     // adapter

try {
  $pdo = new PDO("mysql:host={$DB_HOST};dbname={$DB_NAME};charset=utf8mb4", $DB_USER, $DB_PASS, [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
  ]);
} catch (PDOException $e) {
  http_response_code(500);
  echo json_encode(["error" => "Erreur connexion DB"]);
  exit;
}