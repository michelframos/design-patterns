<?php
namespace Importer;

class JSONImporter
{

    public function process(string $filePath)
    {
        $filePath = $this->openFile($filePath);
        $rawData = $this->dataParser($filePath);
        $this->validateFields($rawData);
        $this->closeFile();
    }

    public function openFile(string $filePath): string
    {
        return 'file_path';
    }

    public function dataParser(string $data): array
    {
        return ['parsed_data' => 'json_parsed_data'];
    }

    public function validateFields(array $data): array
    {
        return ['validated' => true];
    }

    public function closeFile()
    {
        echo "File closed";
    }
}