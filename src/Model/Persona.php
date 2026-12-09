<?php

namespace Model;



class Persona extends Cliente
{

    private string $cedula;
    private int $edad;
    

    public function __construct(string $nombre, int $edad, string $cedula)
    {
        parent::__construct($nombre);
        $this->cedula = $cedula;
        $this->edad = $edad;
    }

    public function getEdad()
    {
        return $this->edad;
    }

    public function cumplirAños()
    {
        return $this->edad++;
    }

    public function getIdentificacion(): string
    {
        return $this->cedula;
    }
}
