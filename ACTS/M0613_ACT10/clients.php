<?php

session_start();

require_once 'config.php';
require_once 'Client.php';
require_once 'funcions.php';

// el portero de la act08: sin sesion, fuera
if (!isset($_SESSION['usuari'])) {
    header('Location: login.php');
    exit;
}



// ahora llegeixClients() devuelve objetos Client, ya no arrays
$clients = llegeixClients();

$titolPagina = 'Clientes registrados';

require 'header.php';

?>

<h2>Clientes registrados</h2>

<?php if (count($clients) === 0): ?>

    <p>Todavia no hay ningun cliente registrado.</p>

    <a class="tornar" href="<?= PAG_FORMULARI ?>">Ir al formulario de registro</a>

<?php else: ?>

    <p>Total de clientes: <strong><?= count($clients) ?></strong></p>

    <!-- antes habia dos foreach (cabeceras y datos) y habia que recordar las claves.
         ahora las cabeceras son texto y cada celda dice lo que contiene -->
    <table>
        <tr>
            <th>Iniciales</th>
            <th>Nombre completo</th>
            <th>Correo</th>
            <th>Poblacion</th>
        </tr>

        <?php foreach ($clients as $client): ?>
            <tr>
                <td><?= htmlspecialchars($client->inicials()) ?></td>
                <td><?= htmlspecialchars($client->nomComplet()) ?></td>
                <td><?= htmlspecialchars($client->getCorreu()) ?></td>
                <td><?= htmlspecialchars($client->getPoblacio()) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

<?php endif; ?>

<?php require 'footer.php'; ?>
