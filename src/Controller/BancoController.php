<?php

namespace Controller;

use Model\Banco;
use Model\Persona;
use Model\Empresa;
use View\BancoView;

class BancoController
{
    private BancoView $vista;

    public function __construct(BancoView $vista)
    {
        $this->vista = $vista;
    }

    public function mostrarBanco(): void
    {
        $banco = new Banco('Bancolombia');

        $persona1 = new Persona('Javier Barón', 16, '12345678');
        $persona2 = new Persona('Martin Puertas', 23, '11223344');
        $persona3 = new Persona('Andrea Rincon', 21, "10223023");
        $persona4 = new Persona('Fabian Duran', 17, '10022033');

        $empresa1 = new Empresa('900.123.456-7', 'Velvet Vibe', 'Mauricio Cardona');
        $empresa2 = new Empresa('120.222.319-4', 'Cosntructora Innova', 'Laura Sanchez');

        $banco->adCliente($persona1);
        $banco->adCliente($persona2);
        $banco->adCliente($persona3);
        $banco->adCliente($persona4);
        $banco->adCliente($empresa1);
        $banco->adCliente($empresa2);

        $this->vista->mostrarResumen($banco);
    }
}