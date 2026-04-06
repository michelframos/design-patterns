<?php
namespace Strategy\FreteStrategy;

class JadlogStrategy implements FreteStrategyInterface
{
    public function calcular(float $peso): float
    {
        return $peso <= 30 ? 15 : 15 + ($peso * 1.5);
    }
}
