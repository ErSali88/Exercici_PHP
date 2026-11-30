<?php
session_start();
require_once 'config.php';
require_once 'funcions.php';

// sortir: antes esto era sortir.php (se llama con login.php?sortir=1)
if (isset($_GET['sortir'])) {

    // 1. vaciar los datos de la sesion
    $_SESSION = [];

    // 2. borrar la cookie del navegador (el paso q se olvida todo el mundo)
    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params['path'], $params['domain'],
            $params['secure'], $params['httponly']);
    }

    // 3. destruir la sesion en el servidor
    session_destroy();

    header('Location: login.php');
    exit;
}

if (isset($_SESSION['usuari'])) {
    header('Location: privat.php');
    exit;
}

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuari = camp('usuari');
    $clau = $_POST['clau'] ?? '';
    $dades = comprovaCredencials($usuari, $clau);

    if ($dades === null) {
        $errors[] = 'Usuari o contrasenya incorrectes.';
    } else {
        session_regenerate_id(true);
        $_SESSION['usuari'] = $usuari;
        $_SESSION['nom'] = $dades['nom'];
        $_SESSION['entrada'] = date('H:i:s');
        header('Location: privat.php');
        exit;
    }
}

$titolPagina = 'Iniciar sessió';
require 'header.php';
?>
<h2>Entra al teu compte</h2>
<?php if (count($errors) > 0): ?>
    <div class="error"><ul>
        <?php foreach ($errors as $error): ?><li><?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?></li><?php endforeach; ?>
    </ul></div>
<?php endif; ?>
<form action="login.php" method="post">
    <label for="usuari">Nom d'usuari</label>
    <input type="text" id="usuari" name="usuari" autocomplete="username" required>
    <label for="clau">Contrasenya</label>
    <input type="password" id="clau" name="clau" autocomplete="current-password" required>
    <button type="submit">Entrar</button>
</form>
<?php require 'footer.php'; ?>
