<?php

namespace Strategy\Export;

class ExportJSONStrategy implements ExportStrategyInterface
{
    public function export(array $data): string
    {
        return json_encode($data);
    }
}
