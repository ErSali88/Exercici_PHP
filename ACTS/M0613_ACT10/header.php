<?php
if (!isset($titolPagina)) {
    $titolPagina = 'Inicio';
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($titolPagina, ENT_QUOTES, 'UTF-8') ?> - <?= BOTIGA_NOM ?></title>
    <link rel="stylesheet" href="<?= FULL_ESTILS ?>">
</head>
<body>
<header>
    <h1><?= BOTIGA_NOM ?></h1>
    <p><?= BOTIGA_LEMA ?></p>
    <p class="usuari">
        <?php if (isset($_SESSION['usuari'])): ?>
            Hola, <strong><?= htmlspecialchars($_SESSION['nom'], ENT_QUOTES, 'UTF-8') ?></strong>
            &middot; <a href="clients.php">Clientes</a>
            &middot; <a href="login.php?salir=1">Salir</a>
        <?php else: ?>
            <a href="login.php">Iniciar sesion</a>
        <?php endif; ?>
    </p>
</header>
<main>
