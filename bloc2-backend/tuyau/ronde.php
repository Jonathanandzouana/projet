<?php
// recoit une ronde (commande) envoyee par la borne (POST JSON)
// transaction : si une ligne plante on annule tout
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/../charpente/Ronde.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['erreur' => 'POST attendu']);
    exit;
}

$json = json_decode(file_get_contents('php://input'), true);

if (!is_array($json) || empty($json['appel']) || empty($json['lignes'])) {
    http_response_code(400);
    echo json_encode(['erreur' => 'donnees invalides']);
    exit;
}

$pdo = Cable::pdo();
$pdo->beginTransaction();

try {
    $r = new Ronde();
    $r->appel = (int) $json['appel'];
    $r->voie  = ($json['voie'] ?? 'sur_place') === 'emporter' ? 'emporter' : 'sur_place';
    $r->somme = (float) ($json['somme'] ?? 0);
    $r->pas   = 'placee';
    $id = $r->couler();

    foreach ($json['lignes'] as $l) {
        Ronde::ajouterLigne(
            $id,
            (string) ($l['nom'] ?? 'recette'),
            (float)  ($l['cout'] ?? 0),
            (int)    ($l['quantite'] ?? 1)
        );
    }

    $pdo->commit();
} catch (Throwable $e) {
    $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['erreur' => 'enregistrement impossible']);
    exit;
}

$attente = random_int(4, 12);
echo json_encode(['ok' => true, 'ronde_id' => $id, 'attente' => $attente]);
