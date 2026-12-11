<?php

// ejercicio 5.3: cada vez que se abre, anade una linea a visites.csv y muestra todas

session_start(); // solo para leer quien ha entrado, si hay alguien

const FITXER_VISITES = 'visites.csv';



// 1. quien es: el usuario de la sesion o anonimo
$usuari = $_SESSION['usuari'] ?? 'anonimo';



// 2. anadir UNA linea al final ('a' = append. con 'w' se borraria todo y siempre habria una)
$fitxer = fopen(FITXER_VISITES, 'a');

fputcsv($fitxer, [date('Y-m-d'), date('H:i:s'), $usuari], ',', '"', '\\');

fclose($fitxer);



// 3. leer todas las lineas (sin fila de cabeceras: 5 aperturas = 5 lineas)
$visites = [];

$fitxer = fopen(FITXER_VISITES, 'r');

while (($fila = fgetcsv($fitxer, null, ',', '"', '\\')) !== false) {
    // una linea en blanco da otro numero de columnas, se salta
    if (count($fila) === 3) {
        $visites[] = $fila;
    }
}

fclose($fitxer);

?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Visitas</title>
</head>
<body>

    <h1>Visitas</h1>

    <p>Total de visitas: <strong><?= count($visites) ?></strong></p>

    <table border="1" cellpadding="6">
        <tr>
            <th>Fecha</th>
            <th>Hora</th>
            <th>Usuario</th>
        </tr>

        <?php foreach ($visites as $visita): ?>
            <tr>
                <td><?= htmlspecialchars($visita[0]) ?></td>
                <td><?= htmlspecialchars($visita[1]) ?></td>
                <td><?= htmlspecialchars($visita[2]) ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

</body>
</html>
