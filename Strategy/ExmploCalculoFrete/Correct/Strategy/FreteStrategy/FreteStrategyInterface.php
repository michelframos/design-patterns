<?php
namespace Strategy\FreteStrategy;

interface FreteStrategyInterface
{
    public function calcular(float $peso): float;
}