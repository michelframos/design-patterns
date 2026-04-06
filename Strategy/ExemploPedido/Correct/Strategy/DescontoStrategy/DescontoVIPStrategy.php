<?php
namespace Strategy\DescontoStrategy;

class DescontoVIPStrategy implements DescontoStrategyInterface
{
    public function aplicar(float $valor): float
    {
        return $valor - ($valor * 0.1);
    }
}