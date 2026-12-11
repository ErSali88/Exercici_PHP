<?php

// ejercicio 2.3: pagina nueva dentro de la act06 (misma carpeta que config.php, header.php y footer.php)

require_once 'config.php';

// el titulo va ANTES del require de la cabecera, si no la cabecera no lo ve
$titolPagina = 'Ofertas';

require 'header.php';

?>

        <h2>Ofertas de la semana</h2>

        <ul>
            <li>Teclado mecanico RGB - 39,90 EUR</li>
            <li>Raton inalambrico silencioso - 12,50 EUR</li>
            <li>Auriculares con microfono - 24,95 EUR</li>
        </ul>

<?php

require 'footer.php';
