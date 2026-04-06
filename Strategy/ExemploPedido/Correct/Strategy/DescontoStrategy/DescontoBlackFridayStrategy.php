<?php
namespace Strategy\DescontoStrategy;

class DescontoBlackFridayStrategy implements DescontoStrategyInterface
{
    public function aplicar(float $valor): float
    {
        return $valor - ($valor * 0.3);
    }
}