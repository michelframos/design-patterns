<?php
namespace Strategy\DescontoStrategy;

interface DescontoStrategyInterface
{
    public function aplicar(float $valor): float;
}