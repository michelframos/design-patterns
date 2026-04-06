<?php

namespace Relatorios;

use Strategy\Export\ExportStrategyInterface;

class RelatorioEusuarios
{
    private ExportStrategyInterface $exportStrategy;

    public function __construct(ExportStrategyInterface $exportStrategy)
    {
        $this->exportStrategy = $exportStrategy;
    }

    public function export(array $data): string
    {
        return $this->exportStrategy->export($data);
    }
}