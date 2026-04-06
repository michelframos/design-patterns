<?php
namespace Strategy\DescontoStrategy;

class SemDescontoStrategy implements DescontoStrategyInterface
{
    public function aplicar(float $valor): float
    {
        return $valor;
    }
}
