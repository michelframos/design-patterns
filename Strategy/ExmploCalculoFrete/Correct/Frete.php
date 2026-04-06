<?php

namespace Frete;

use Strategy\FreteStrategy\FreteStrategyInterface;

class Frete
{
    private FreteStrategyInterface $freteStrategy;

    public function __construct(FreteStrategyInterface $freteStrategy)
    {
        $this->freteStrategy = $freteStrategy;
    }

    public function calcular(float $peso): float
    {
        return $this->freteStrategy->calcular($peso);
    }
}