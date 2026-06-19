<?php
session_start();
if (empty($_SESSION['s_id'])) { header('Location: connexion.php'); exit; }
$poste = $_SESSION['s_poste'] ?? '';
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wakdo table - bord</title>
    <link rel="stylesheet" href="../media/style-table.css">
</head>
<body>
    <header class="passe">
        <h1>Wakdo - tableau de bord</h1>
        <nav>
            <span><?= htmlspecialchars($_SESSION['s_alias']) ?> (<?= htmlspecialchars($poste) ?>)</span>
            <a href="deconnexion.php">Sortir</a>
        </nav>
    </header>
    <main class="surface">
        <h2>Que veux-tu faire ?</h2>
        <ul class="liens">
            <?php if ($poste === 'admin' || $poste === 'cuisine'): ?>
                <li><a href="cuisine.php">Ecran cuisine</a></li>
            <?php endif; ?>
            <?php if ($poste === 'admin' || $poste === 'comptoir'): ?>
                <li><a href="comptoir.php">Ecran comptoir</a></li>
            <?php endif; ?>
        </ul>
    </main>
</body>
</html>
