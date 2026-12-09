<?php

namespace Model;

class Empresa extends Cliente
{
    private string $nit;
    private string $representante;

    public function __construct(string $nit, string $nombre, string $representante)
    {
        parent::__construct($nombre);
            $this->nit = $nit;
            $this->representante = $representante;      

    }

    public function getIdentificacion(): string
    {
        return $this->nit;
    }

    public function getRepresentante(): string
    {
        return $this->representante;
    }

    public function setRepresentante(string $representante)
    {
        $this->representante = $representante;
    }
}
