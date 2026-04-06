<?php

namespace Importer;

class JSONImporter extends ImporterAbstract
{
    protected function dataParser(string $data): array
    {
        return ['parsed_data' => 'json_parsed_data'];
    }
}