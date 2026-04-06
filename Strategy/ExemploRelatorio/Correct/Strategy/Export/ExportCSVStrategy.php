<?php

namespace Strategy\Export;

class ExportCSVStrategy implements ExportStrategyInterface
{
    public function export(array $data): string
    {
        $csv = "";
        foreach ($data as $usuario) {
            $csv .= implode(",", $usuario) . PHP_EOL;
        }
        return $csv;
    }
}