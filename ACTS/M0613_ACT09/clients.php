<?php

session_start();

require_once 'config.php';
require_once 'funcions.php';

// el portero de la act08: sin sesion, fuera
if (!isset($_SESSION['usuari'])) {
    header('Location: login.php');
    exit;
}



// no sabe si es csv o json y no le hace falta
$clients = llegeixClients();

$titolPagina = 'Clients registrats';

require 'header.php';

?>

<h2>Clients registrats</h2>

<?php if (count($clients) === 0): ?>

    <p>Encara no hi ha cap client registrat.</p>

    <a class="tornar" href="<?= PAG_FORMULARI ?>">Anar al formulari de registre</a>

<?php else: ?>

    <p>Total de clients: <strong><?= count($clients) ?></strong></p>

    <!-- ojo: array_keys($clients[0]) solo va aqui dentro, con 0 clientes no existe la posicion 0 -->
    <div class="scroll">
        <table>
            <tr>
                <?php foreach (array_keys($clients[0]) as $camp): ?>
                    <th><?= etiqueta($camp) ?></th>
                <?php endforeach; ?>
            </tr>

            <?php foreach ($clients as $client): ?>
                <tr>
                    <?php foreach ($client as $valor): ?>
                        <td><?= htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8') ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>

<?php endif; ?>

<?php require 'footer.php'; ?>
