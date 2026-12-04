<?php
/**
 * Funciones propias del proyecto.
 * Este fichero no escribe nada en pantalla.
 */

function camp(string $camp, string $defecte = ''): string
{
    return trim($_POST[$camp] ?? $defecte);
}

function etiqueta(string $clau): string
{
    $noms = [
        'nom'       => 'Nombre',
        'cognoms'   => 'Apellidos',
        'correu'    => 'Correo electronico',
        'usuari'    => 'Nombre de usuario',
        'naixement' => 'Fecha de nacimiento',
        'adreca'    => 'Direccion',
        'cp'        => 'Codigo postal',
        'poblacio'  => 'Poblacion',
        'telefon'   => 'Telefono',
        'origen'    => 'Como nos has conocido',
        'butlleti'  => 'Boletin',
    ];
    return $noms[$clau] ?? ucfirst($clau);
}

function validaCorreu(string $correu): bool
{
    return strpos($correu, '@') !== false && strpos($correu, '.') !== false;
}

function validaCodiPostal(string $cp): bool
{
    return strlen($cp) === 5 && is_numeric($cp);
}

/**
 * Comprueba las credenciales contra la lista de usuarios.
 * Devuelve los datos del usuario o null si no son correctas.
 */
function comprovaCredencials(string $usuari, string $clau): ?array
{
    if (!isset(USUARIS[$usuari])) {
        return null;
    }

    if (!password_verify($clau, USUARIS[$usuari]['hash'])) {
        return null;
    }

    return USUARIS[$usuari];
}


/* ------------------------------------------------------------------
   apartado 2: csv
   ------------------------------------------------------------------ */

/**
 * anade un cliente al final del csv
 *
 * @param array $client datos del cliente (array asociativo)
 * @return bool true si se ha podido guardar
 */
function desaClientCsv(array $client): bool
{
    if (!is_dir(CARPETA_DADES)) {
        mkdir(CARPETA_DADES, 0777, true);
    }

    $esNou = !file_exists(FITXER_CSV);

    // 'a' = anadir al final. con 'w' se borrarian los clientes anteriores
    $fitxer = fopen(FITXER_CSV, 'a');

    if ($fitxer === false) {
        return false;
    }

    // la fila de cabeceras solo la primera vez
    // (los 3 ultimos parametros son separador, comillas y escape, puestos a mano para php 8.4)
    if ($esNou) {
        fputcsv($fitxer, array_keys($client), ',', '"', '\\');
    }

    // fputcsv y no implode: si la direccion lleva una coma, implode rompe el fichero
    fputcsv($fitxer, array_values($client), ',', '"', '\\');

    fclose($fitxer);

    return true;
}

/**
 * lee todos los clientes del csv
 *
 * @return array lista de arrays asociativos (vacia si no hay fichero)
 */
function llegeixClientsCsv(): array
{
    // si no existe el fichero, lista vacia y sin quejarse
    if (!file_exists(FITXER_CSV)) {
        return [];
    }

    $fitxer = fopen(FITXER_CSV, 'r');

    if ($fitxer === false) {
        return [];
    }

    // la primera linea son los nombres de las claves
    $capcaleres = fgetcsv($fitxer, null, ',', '"', '\\');

    if ($capcaleres === false) {
        fclose($fitxer);
        return [];
    }

    $clients = [];

    while (($fila = fgetcsv($fitxer, null, ',', '"', '\\')) !== false) {
        // una linea en blanco da otro numero de columnas y array_combine peta
        if (count($fila) !== count($capcaleres)) {
            continue;
        }

        $clients[] = array_combine($capcaleres, $fila);
    }

    fclose($fitxer);

    return $clients;
}



/* ------------------------------------------------------------------
   apartado 3: json
   ------------------------------------------------------------------ */

/**
 * lee todos los clientes del json
 *
 * @return array lista de arrays asociativos (vacia si no hay fichero o esta roto)
 */
function llegeixClientsJson(): array
{
    if (!file_exists(FITXER_JSON)) {
        return [];
    }

    $text = file_get_contents(FITXER_JSON);

    // el true hace que devuelva arrays asociativos y no objetos
    $clients = json_decode($text, true);

    // si el fichero esta roto json_decode devuelve null
    if (!is_array($clients)) {
        return [];
    }

    return $clients;
}

/**
 * anade un cliente al json
 * con json no hay FILE_APPEND: se lee todo, se anade y se reescribe todo
 *
 * @param array $client datos del cliente (array asociativo)
 * @return bool true si se ha podido guardar
 */
function desaClientJson(array $client): bool
{
    if (!is_dir(CARPETA_DADES)) {
        mkdir(CARPETA_DADES, 0777, true);
    }

    // 1. leer todo lo que habia
    $clients = llegeixClientsJson();

    // 2. anadir el nuevo
    $clients[] = $client;

    // 3. reescribir todo (pretty_print = saltos de linea, unescaped_unicode = acentos de verdad)
    $text = json_encode($clients, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

    return file_put_contents(FITXER_JSON, $text) !== false;
}



/* ------------------------------------------------------------------
   act10: aqui los objetos se convierten en arrays (y al reves).
   las 4 funciones de csv y json de arriba no se tocan: trabajan con arrays
   ------------------------------------------------------------------ */

/**
 * guarda un cliente (objeto) en el formato de FORMAT_DADES.
 * el parametro es de tipo Client: si alguien pasa un array php se para
 * antes de entrar (con arrays esto no se podia hacer).
 *
 * @param Client $client el cliente a guardar
 * @return bool true si se ha podido guardar
 */
function desaClient(Client $client): bool
{
    // el objeto se convierte en array justo antes de ir al fichero
    $dades = $client->toArray();

    if (FORMAT_DADES === 'json') {
        return desaClientJson($dades);
    }

    return desaClientCsv($dades);
}

/**
 * lee los clientes del formato de FORMAT_DADES.
 *
 * @return Client[] lista de objetos Client
 */
function llegeixClients(): array
{
    if (FORMAT_DADES === 'json') {
        $files = llegeixClientsJson();
    } else {
        $files = llegeixClientsCsv();
    }

    // cada fila del fichero entra en un objeto
    $clients = [];

    foreach ($files as $fila) {
        $clients[] = Client::desDeArray($fila);
    }

    return $clients;
}
