<?php
namespace Strategy\Export;

class ExportXMLStrategy implements ExportStrategyInterface
{
    public function export(array $data): string
    {
        $header = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<root>\n";

        $body = array_map(function ($usuario) {
            $item = "<item>\n";
            foreach ($usuario as $key => $value) {
                $item .= "    <$key>$value</$key>\n";
            }
            $item .= "</item>\n";
            return $item;
        }, $data);

        $footer = "</root>";
        return $header . $body . $footer;
    }
}