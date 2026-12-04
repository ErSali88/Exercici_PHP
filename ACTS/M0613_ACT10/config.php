<?php
/**
 * Configuracion general del proyecto BitBazar.
 * Este fichero no escribe nada en pantalla.
 */
const BOTIGA_NOM    = 'BitBazar';
const BOTIGA_LEMA   = 'Tu tienda de tecnologia';
const BOTIGA_CORREU = 'info@bitbazar.cat';

const MIN_USUARI = 4;
const MIN_CLAU   = 6;

const FULL_ESTILS   = 'estils.css';
const PAG_FORMULARI = 'registre.php';

/**
 * Usuarios de prueba de la actividad.
 * Claves de prueba: Aina = BitBazar2026; Marc = Marc2026!
 * Lo que se guarda son hashes, nunca las claves en claro.
 */
const USUARIS = [
    'aina' => [
        'nom'  => 'Aina Puig',
        'hash' => '$2y$12$9G3ezOWmkYN1fjmmkPeDX.GI/5xMsfQ5wGBrA0buI2OTsEXihAxvK',
    ],
    'marc' => [
        'nom'  => 'Marc Soler',
        'hash' => '$2y$12$G9jq8y1c6S/ISq9AsxqAdOLh9h76SD5DzdzFt.QNnvveRypLbAHC6',
    ],
];

/* carpeta y ficheros donde se guardan los clientes */
const CARPETA_DADES = 'dades';
const FITXER_CSV    = 'dades/clients.csv';
const FITXER_JSON   = 'dades/clients.json';

/* formato con el que se guarda: 'csv' o 'json'. cambiando SOLO esta linea cambia todo el proyecto */
const FORMAT_DADES = 'csv';
