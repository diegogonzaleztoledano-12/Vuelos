<?php
class Pasaje
{
    public $idpasaje;
    public $pasajerocod;
    public $identificador;
    public $numasiento;
    public $clase;
    public $pvp;

    public function __construct($pasajerocod = null, $identificador = null, $numasiento = null, $clase = null, $pvp = null, $idpasaje = null)
    {
        $this->pasajerocod = $pasajerocod;
        $this->identificador = $identificador;
        $this->numasiento = $numasiento;
        $this->clase = $clase;
        $this->pvp = $pvp;
        $this->idpasaje = $idpasaje; 
    }
}
