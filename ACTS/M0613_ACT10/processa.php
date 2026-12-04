<?php

session_start(); // para q la cabecera sepa quien eres

require_once 'config.php';
require_once 'Client.php';
require_once 'funcions.php';



// 1. Si entran directamente a esta pagina, sin pasar por el formulario
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    $titolPagina = 'Acceso directo';

    require 'header.php';

    echo '<h2>Aqui no se llega directamente</h2>';
    echo '<a class="tornar" href="' . PAG_FORMULARI . '">Ir al formulario</a>';

    require 'footer.php';

    exit;
}



// 2. Recoger los datos y guardarlos en el array asociativo
$clau  = camp('clau');
$clau2 = camp('clau2');

$condicions = isset($_POST['condicions']);

if (isset($_POST['butlleti'])) {
    $butlleti = 'Si';
} else {
    $butlleti = 'No';
}

$usuari = [
    'nom'       => camp('nom'),
    'cognoms'   => camp('cognoms'),
    'correu'    => camp('correu'),
    'usuari'    => camp('usuari'),
    'naixement' => camp('naixement'),
    'adreca'    => camp('adreca'),
    'cp'        => camp('cp'),
    'poblacio'  => camp('poblacio'),
    'telefon'   => camp('telefon'),
    'origen'    => camp('origen', 'no lo ha dicho'),
    'butlleti'  => $butlleti
];



// 3. Validar y llenar el array de errores
$errors = [];

if ($usuari['nom'] === '') {
    $errors[] = 'El nombre es obligatorio.';
}

if ($usuari['cognoms'] === '') {
    $errors[] = 'Los apellidos son obligatorios.';
}

if (!validaCorreu($usuari['correu'])) {
    $errors[] = 'El correo electronico no es correcto.';
}

if (strlen($usuari['usuari']) < MIN_USUARI) {
    $errors[] = 'El nombre de usuario debe tener como minimo ' . MIN_USUARI . ' caracteres.';
}

if (strlen($clau) < MIN_CLAU) {
    $errors[] = 'La contraseña debe tener como minimo ' . MIN_CLAU . ' caracteres.';
}

if ($clau !== $clau2) {
    $errors[] = 'Las dos contraseñas no coinciden.';
}

if ($usuari['naixement'] === '') {
    $errors[] = 'La fecha de nacimiento es obligatoria.';
}

if (!validaCodiPostal($usuari['cp'])) {
    $errors[] = 'El codigo postal debe tener 5 cifras.';
}

if (!$condicions) {
    $errors[] = 'Debes aceptar las condiciones de uso.';
}



// 3b. guardar SOLO si no hay errores (si no, el fichero se llena de registros a medias)
if (count($errors) === 0) {

    // del array del formulario a un objeto Client (solo los 5 campos que le interesan)
    $client = new Client(
        $usuari['nom'],
        $usuari['cognoms'],
        $usuari['correu'],
        $usuari['telefon'],
        $usuari['poblacio']
    );

    if (!desaClient($client)) {
        $errors[] = 'No se han podido guardar los datos.';
    }
}



// 4. Calcular el titulo ANTES de incluir la cabecera
if (count($errors) > 0) {
    $titolPagina = 'No se ha creado la cuenta';
} else {
    $titolPagina = 'Cuenta creada';
}

require 'header.php';

?>

    <?php if (count($errors) > 0): ?>

        <h2>No se ha creado la cuenta</h2>

        <div class="error">
            <ul>
                <?php foreach ($errors as $error): ?>
                    <li><?= htmlspecialchars($error) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>

        <a class="tornar" href="<?= PAG_FORMULARI ?>">Volver al formulario</a>

    <?php else: ?>

        <h2>Cuenta creada</h2>

        <table>
            <?php foreach ($usuari as $clauCamp => $valor): ?>
                <tr>
                    <th><?= etiqueta($clauCamp) ?></th>
                    <td><?= htmlspecialchars($valor) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>

        <!-- antes esto era gracies.php -->
        <h3>Gracias por registrarte</h3>

        <div class="ok">
            <p>Tu cuenta de <?= BOTIGA_NOM ?> ya esta activa.
               Si tienes algun problema, escribenos a <?= BOTIGA_CORREU ?>.</p>
        </div>

        <a class="tornar" href="<?= PAG_FORMULARI ?>">Registrar otra cuenta</a>

    <?php endif; ?>

<?php

require 'footer.php';
