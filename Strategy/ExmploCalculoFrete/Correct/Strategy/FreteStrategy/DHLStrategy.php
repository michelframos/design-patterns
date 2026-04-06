<?php
namespace Strategy\FreteStrategy;

class DHLStrategy implements FreteStrategyInterface
{
    public function calcular(float $peso): float
    {
        return 20 + ($peso * 4.5);
    }
}