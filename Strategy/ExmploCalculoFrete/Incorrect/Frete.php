<?php

namespace Frete;

use Exception;

class Frete
{
    public function calcular(string $tipoFrete, float $peso)
    {
        switch ($tipoFrete) {
            case 'SEDEX':
                return $this->calcularSedex($peso);
            case 'PAC':
                return $this->calcularPac($peso);
            case 'Retirada':
                return $this->calcularRetirada($peso);
            default:
                throw new Exception("Tipo de frete inválido");
        }
    }

    private function calcularSedex(float $peso)
    {
        //lógica para calcular o frete sedex
    }

    private function calcularPac(float $peso)
    {
        //lógica para calcular o frete pac
    }

    private function calcularRetirada(float $peso)
    {
        //lógica para calcular o frete retirada
    }
}