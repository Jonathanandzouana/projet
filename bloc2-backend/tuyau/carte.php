<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../charpente/Recette.php';

$f = $_GET['famille'] ?? null;
$data = $f ? Recette::parFamille($f) : Recette::parcourir();

echo json_encode($data, JSON_UNESCAPED_UNICODE);
