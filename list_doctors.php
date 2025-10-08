<?php
// list_doctors.php
header('Content-Type: application/json; charset=utf-8');
require 'config.php';

$stmt = $pdo->query("SELECT id, name, specialization FROM doctors ORDER BY name");
$docs = $stmt->fetchAll();
echo json_encode($docs);
