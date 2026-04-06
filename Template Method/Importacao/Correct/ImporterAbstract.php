<?php

namespace Importer;

abstract class ImporterAbstract
{
    final public function process(string $filePath)
    {
        $filePath = $this->openFile($filePath);
        $rawData = $this->dataParser($filePath);
        $this->validateFields($rawData);
        $this->closeFile();
    }

    protected function openFile(string $filePath): string
    {
        return 'data';
    }

    abstract protected function dataParser(string $data): array;

    protected function validateFields(array $data): array
    {
        return ['validated' => true];
    }

    protected function closeFile()
    {
        echo "File closed";
    }
}