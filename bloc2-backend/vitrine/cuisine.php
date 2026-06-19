<?php
session_start();
require_once __DIR__ . '/../charpente/Ronde.php';

if (empty($_SESSION['s_id']) || !in_array($_SESSION['s_poste'] ?? '', ['admin','cuisine'], true)) {
    header('Location: connexion.php'); exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['id'], $_POST['vers'])) {
    $row = Ronde::reperer((int) $_POST['id']);
    if ($row !== null && in_array($_POST['vers'], ['piano','quai'], true)) {
        $r = new Ronde();
        $r->id = (int) $row['id'];
        $r->suivant($_POST['vers']);
    }
    header('Location: cuisine.php'); exit;
}

$list = Ronde::pourCuisine();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wakdo - cuisine</title>
    <link rel="stylesheet" href="../media/style-table.css">
</head>
<body>
    <header class="passe">
        <h1>Cuisine</h1>
        <nav><a href="bord.php">retour</a></nav>
    </header>
    <main class="surface">
        <p><?= count($list) ?> ronde<?= count($list) > 1 ? 's' : '' ?> en cours</p>
        <table class="planche">
            <thead><tr><th>#</th><th>Appel</th><th>Pas</th><th>Heure</th><th></th></tr></thead>
            <tbody>
                <?php foreach ($list as $r): ?>
                <tr>
                    <td><?= htmlspecialchars($r['id']) ?></td>
                    <td><?= htmlspecialchars($r['appel']) ?></td>
                    <td><?= htmlspecialchars($r['pas']) ?></td>
                    <td><?= date('H:i', strtotime($r['debut_le'])) ?></td>
                    <td>
                        <form method="post">
                            <input type="hidden" name="id" value="<?= $r['id'] ?>">
                            <?php if ($r['pas'] === 'placee'): ?>
                                <button name="vers" value="piano">Au piano</button>
                            <?php else: ?>
                                <button name="vers" value="quai">Au quai</button>
                            <?php endif; ?>
                        </form>
                    </td>
                </tr>
                <?php endforeach; ?>
                <?php if (count($list) === 0): ?>
                    <tr><td colspan="5">aucune ronde en cours</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </main>
</body>
</html>
