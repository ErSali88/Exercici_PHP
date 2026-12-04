<?php

/**
 * un cliente de BitBazar.
 * este fichero no escribe nada en pantalla (ni un echo ni un espacio antes del <?php)
 */
class Client
{
    /**
     * constructor con propiedades promocionadas (php 8): la visibilidad delante del
     * parametro declara la propiedad y le da el valor. nom, cognoms y correu son
     * obligatorios; telefon y poblacio son opcionales (valor por defecto = cadena vacia)
     *
     * @param string $nom      nombre
     * @param string $cognoms  apellidos
     * @param string $correu   correo electronico
     * @param string $telefon  telefono (opcional)
     * @param string $poblacio poblacion (opcional)
     */
    public function __construct(
        private string $nom,
        private string $cognoms,
        private string $correu,
        private string $telefon = '',
        private string $poblacio = ''
    ) {
    }

    // getters: una sola linea cada uno
    public function getNom(): string { return $this->nom; }
    public function getCognoms(): string { return $this->cognoms; }
    public function getCorreu(): string { return $this->correu; }
    public function getTelefon(): string { return $this->telefon; }
    public function getPoblacio(): string { return $this->poblacio; }

    /**
     * el nombre y los apellidos, juntos.
     *
     * @return string nombre completo
     */
    public function nomComplet(): string
    {
        return $this->nom . ' ' . $this->cognoms;
    }

    /**
     * las dos iniciales en mayuscula. con mb_ porque hay nombres que empiezan
     * con tilde y las funciones normales parten la letra por la mitad.
     *
     * @return string iniciales, por ejemplo AP
     */
    public function inicials(): string
    {
        $i1 = mb_substr($this->nom, 0, 1);
        $i2 = mb_substr($this->cognoms, 0, 1);

        return mb_strtoupper($i1 . $i2);
    }

    /**
     * dice si el cliente ha dejado telefono.
     *
     * @return bool true si hay telefono, false si esta vacio
     */
    public function teTelefon(): bool
    {
        return $this->telefon !== '';
    }

    /**
     * salir del objeto: los datos como array asociativo.
     * es lo que se guarda en el fichero y las claves seran las columnas.
     *
     * @return array nom, cognoms, correu, telefon y poblacio
     */
    public function toArray(): array
    {
        return [
            'nom'      => $this->nom,
            'cognoms'  => $this->cognoms,
            'correu'   => $this->correu,
            'telefon'  => $this->telefon,
            'poblacio' => $this->poblacio,
        ];
    }

    /**
     * entrar en el objeto: de una fila del fichero a un Client.
     * es static porque fabrica el objeto, asi que todavia no hay ninguno
     * (se llama con Client::desDeArray, no con flecha). el ?? pone cadena
     * vacia si al fichero le falta una columna.
     *
     * @param array $dades fila leida del fichero
     * @return self un cliente nuevo
     */
    public static function desDeArray(array $dades): self
    {
        return new self(
            $dades['nom'] ?? '',
            $dades['cognoms'] ?? '',
            $dades['correu'] ?? '',
            $dades['telefon'] ?? '',
            $dades['poblacio'] ?? ''
        );
    }
}
