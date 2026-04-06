<?php
namespace Strategy\FreteStrategy;

class SedexStrategy implements FreteStrategyInterface
{
    public function calcular(float $peso): float
    {
        return 10 + ($peso * 2);
    }
}