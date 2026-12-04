<?php

// herramienta de trabajo mia, no es parte del proyecto
require_once 'Client.php';

echo '<pre>';

$aina = new Client('Aina', 'Puig Serra', 'aina@exemple.cat');
$marc = new Client('Marc', 'Soler', 'marc@exemple.cat');



echo "--- parte 2: los objetos\n";
var_dump($aina);
var_dump($marc);

// un client a medias tiene que dar error (el segundo agujero del array tapado)
echo "\n--- parte 2: new Client('Aina') sin el resto de argumentos\n";
try {
    $roto = new Client('Aina');
} catch (ArgumentCountError $e) {
    echo $e->getMessage() . "\n";
}



echo "\n--- parte 3: propiedad privada y getters\n";
try {
    echo $aina->nom;
} catch (Error $e) {
    echo $e->getMessage() . "\n";
}
echo $aina->getNom() . ' / ' . $aina->getCorreu() . "\n";



echo "\n--- parte 4: metodos que hacen cosas\n";
echo $aina->nomComplet() . "\n";
echo $aina->inicials() . "\n";
var_dump($marc->teTelefon());



echo "\n--- parte 5: entrar y salir del objeto\n";
print_r($aina->toArray());

$fila = ['nom' => 'Laia', 'cognoms' => 'Vidal', 'correu' => 'laia@exemple.cat'];
$laia = Client::desDeArray($fila);
echo $laia->nomComplet() . ' (' . $laia->inicials() . ")\n";

echo '</pre>';
