<?php

namespace View;

use Model\Empresa;
use Model\Banco;
use Model\Persona;

class BancoView
{
    public function mostrarResumen(Banco $banco): void
    {
        $clientes = $banco->getClientes();
        $masJoven = null;
        $masViejo = null;

        echo "=== Banco: {$banco->getNombre()} ===<br>";

        echo "<h4> Nombres de los Clientes:</h4>";
        foreach ($clientes as $cliente) {
            echo "- {$cliente->getNombre()}<br>";
        }

        echo "<br> <h4> Nombres y cédulas de las personas clientes del banco:</h4>";
        foreach ($clientes as $cliente) {
            if ($cliente instanceof Persona) {
                echo "- {$cliente->getNombre()} / Cédula: {$cliente->getIdentificacion()}<br>";
            }
        }

        echo "<br><h4> Nombre de empresa y su representante: </h4>";
        foreach ($clientes as $cliente) {
            if ($cliente instanceof Empresa) {
                echo "- {$cliente->getNombre()} / {$cliente->getRepresentante()}<br>";
            }
        }

        echo "<br><h4>Nombres de los clientes menores de edad:</h4>";
        foreach ($clientes as $cliente) {
            if ($cliente instanceof Persona && $cliente->getEdad() < 18) {
                echo "- {$cliente->getNombre()} : ({$cliente->getEdad()} años) <br>";
            }
        }

        foreach ($clientes as $cliente) {
            if ($cliente instanceof Persona) {
                if ($masJoven === null || $cliente->getEdad() < $masJoven->getEdad()) {
                    $masJoven = $cliente;
                }
                if ($masViejo === null || $cliente->getEdad() > $masViejo->getEdad()) {
                    $masViejo = $cliente;
                }
            }
        }

        echo "<br>5. Cliente más joven:<br>";
        if ($masJoven !== null) {
            echo "- {$masJoven->getNombre()} ({$masJoven->getEdad()} años)<br>";
        }

        echo "<br>6. Cliente más viejo:<br>";
        if ($masViejo !== null) {
            echo "- {$masViejo->getNombre()} ({$masViejo->getEdad()} años)<br>";
        }
    }
}