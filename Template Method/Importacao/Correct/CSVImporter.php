<?php
namespace Importer;

class CSVImporter extends ImporterAbstract
{
    protected function dataParser(string $data): array
    {
        return ['parsed_data' => 'csv_parsed_data'];
    }
}