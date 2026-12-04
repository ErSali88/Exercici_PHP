<?php

session_start(); // para q la cabecera sepa quien eres

require_once 'config.php';



$titolPagina = 'Crea tu cuenta';

require 'header.php';

?>

        <h2>Crea tu cuenta</h2>

        <form action="processa.php" method="post">

            <label for="nom">Nombre</label>
            <input type="text" id="nom" name="nom">

            <label for="cognoms">Apellidos</label>
            <input type="text" id="cognoms" name="cognoms">

            <label for="correu">Correo electronico</label>
            <input type="text" id="correu" name="correu">

            <label for="usuari">Nombre de usuario (minimo <?= MIN_USUARI ?> caracteres)</label>
            <input type="text" id="usuari" name="usuari">

            <label for="clau">Contraseña (minimo <?= MIN_CLAU ?> caracteres)</label>
            <input type="password" id="clau" name="clau">

            <label for="clau2">Repite la contraseña</label>
            <input type="password" id="clau2" name="clau2">

            <label for="naixement">Fecha de nacimiento</label>
            <input type="date" id="naixement" name="naixement">

            <label for="adreca">Direccion</label>
            <input type="text" id="adreca" name="adreca">

            <label for="cp">Codigo postal</label>
            <input type="text" id="cp" name="cp">

            <label for="poblacio">Poblacion</label>
            <input type="text" id="poblacio" name="poblacio">

            <label for="telefon">Telefono</label>
            <input type="text" id="telefon" name="telefon">

            <label for="origen">Como nos has conocido?</label>
            <select id="origen" name="origen">
                <option value="Amigos">Por amigos</option>
                <option value="Redes sociales">Por redes sociales</option>
                <option value="Buscador">Por un buscador</option>
            </select>

            <label>
                <input type="checkbox" name="butlleti">
                Quiero recibir el boletin
            </label>

            <label>
                <input type="checkbox" name="condicions">
                Acepto las condiciones de uso
            </label>

            <button type="submit">Crear la cuenta</button>

        </form>

<?php

require 'footer.php';
