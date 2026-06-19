<?php
session_start();
require_once __DIR__ . '/../charpente/Ronde.php';

if (empty($_SESSION['s_id']) || !in_array($_SESSION['s_poste'] ?? '', ['admin','comptoir'], true)) {
    header('Location: connexion.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'])) {
    $row = Ronde::reperer((int) $_POST['id']);
    if ($row !== null && $row['pas'] === 'quai') {
        $r = new Ronde();
        $r->id = (int) $row['id'];
        $r->suivant('envoyee');
    }
    header('Location: comptoir.php'); exit;
}

$list = Ronde::pourComptoir();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wakdo - comptoir</title>
    <link rel="stylesheet" href="../media/style-table.css">
</head>
<body>
    <header class="passe">
        <h1>Comptoir - envoi</h1>
        <nav><a href="bord.php">retour</a></nav>
    </header>
    <main class="surface">
        <p><?= count($list) ?> ronde<?= count($list) > 1 ? 's' : '' ?> au quai</p>
        <ul class="enchainement">
            <?php foreach ($list as $r): ?>
                <li>
                    <strong>Appel <?= htmlspecialchars($r['appel']) ?></strong>
                    - <?= $r['voie'] === 'sur_place' ? 'sur place' : 'a emporter' ?>
                    - <?= number_format($r['somme'], 2) ?> €
                    <form method="post" style="display:inline">
                        <input type="hidden" name="id" value="<?= $r['id'] ?>">
                        <button>Envoyer</button>
                    </form>
                </li>
            <?php endforeach; ?>
            <?php if (count($list) === 0): ?>
                <li>rien a envoyer pour le moment</li>
            <?php endif; ?>
        </ul>
    </main>
</body>
</html>
