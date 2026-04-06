<?php
namespace Relatorios;

class RelatorioUsuarios
{

    public function exportar(array $usuarios, string $tipo): string
    {
        switch ($tipo) {
            case 'json':
                return $this->JSON($usuarios);
            case 'xml':
                return $this->XML($usuarios);
            case 'csv':
                return $this->CSV($usuarios);
            default:
                throw new \InvalidArgumentException("Tipo de relatório inválido.");
        }
    }

    private function JSON(array $usuarios): string
    {
        return json_encode($usuarios);
    }

    private function XML(array $usuarios): string
    {
        $header = "<?xml version=\"1.0\" encoding=\"UTF-8\"?>\n<root>\n";

        $body = array_map(function ($usuario) {
            $item = "<item>\n";
            foreach ($usuario as $key => $value) {
                $item .= "    <$key>$value</$key>\n";
            }
            $item .= "</item>\n";
            return $item;
        }, $usuarios);

        $footer = "</root>";
        return $header . $body . $footer;
    }

    private function CSV(array $usuarios): string
    {
        $csv = "";
        foreach ($usuarios as $usuario) {
            $csv .= implode(",", $usuario) . PHP_EOL;
        }
        return $csv;
    }

}