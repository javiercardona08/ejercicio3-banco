<?php

namespace Model;

abstract class Cliente
{
    protected string $nombre;

    public function __construct(string $nombre)
    {
        $this->nombre = $nombre;
    }

    public function getNombre()
    {
        return $this->nombre;
    }

    abstract public function getIdentificacion(): string;
}
