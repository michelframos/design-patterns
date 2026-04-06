<?php
namespace Pedido;

use Strategy\DescontoStrategy\DescontoStrategyInterface;

class Pedido
{
    private DescontoStrategyInterface $descontoStrategy;

    public function __construct(DescontoStrategyInterface $descontoStrategy)
    {
        $this->descontoStrategy = $descontoStrategy;
    }

    public function calcularTotal(float $valor): float
    {
        return $this->descontoStrategy->aplicar($valor);
    }
}