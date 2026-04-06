<?php
namespace Pedido;

use Exception;

class Pedido
{
    public function calcularTotal(string $tipoCalculo, float $valor)
    {
        switch ($tipoCalculo) {
            case 'black-friday':
                return $this->calcularBlackFriday($valor);
                break;
            case 'cliente-vip':
                return $this->calcularClienteVip($valor);
                break;
            case 'sem-desconto':
                return $this->calcularSemDesconto($valor);
                break;
            default:
                throw new Exception("Tipo de cálculo inválido");
        }
    }

    private function calcularBlackFriday(float $valor)
    {
        //lógica para calcular o total com desconto de black friday
    }

    private function calcularClienteVip(float $valor)
    {
        //lógica para calcular o total com desconto de cliente vip
    }

    private function calcularSemDesconto(float $valor)
    {
        //lógica para calcular o total sem desconto
    }
}