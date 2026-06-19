<?php
session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax']);
session_start();
require_once __DIR__ . '/../charpente/Servant.php';

$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $alias = trim($_POST['alias'] ?? '');
    $clair = $_POST['mdp'] ?? '';
    $s = Servant::entrer($alias, $clair);
    if ($s !== null) {
        session_regenerate_id(true);
        $_SESSION['s_id']    = $s['id'];
        $_SESSION['s_alias'] = $s['alias'];
        $_SESSION['s_poste'] = $s['poste'];
        header('Location: bord.php'); exit;
    }
    $err = 'Alias ou mot de passe incorrect.';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Wakdo table - acces</title>
    <link rel="stylesheet" href="../media/style-table.css">
</head>
<body class="quartier-entree">
    <main class="boite">
        <p class="signe">Wakdo</p>
        <h1>Acces table</h1>
        <?php if ($err !== null): ?>
            <p class="rappel" role="alert"><?= htmlspecialchars($err) ?></p>
        <?php endif; ?>
        <form method="post">
            <label>Alias
                <input type="text" name="alias" required autofocus autocomplete="username">
            </label>
            <label>Mot de passe
                <input type="password" name="mdp" required autocomplete="current-password">
            </label>
            <button type="submit">Entrer</button>
        </form>
        <p class="demo">Demo (mdp <code>wakdo123</code>) :
            <code>admin</code>, <code>cuisine</code>, <code>comptoir</code></p>
    </main>
</body>
</html>
