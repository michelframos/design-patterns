<?php

namespace Strategy\Export;

interface ExportStrategyInterface
{
    public function export(array $data): string;
}

