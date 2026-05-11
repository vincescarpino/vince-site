<?php

namespace App\Services\Converters;

use App\Contracts\ConverterInterface;
use RuntimeException;

class XmlToCsvConverter implements ConverterInterface
{
    public function convert(string $inputPath, string $outputPath): string
    {
        $xml = simplexml_load_string(file_get_contents($inputPath));

        if ($xml === false) {
            throw new RuntimeException('Invalid XML file.');
        }

        $rows = [];
        foreach ($xml->children() as $child) {
            $rows[] = json_decode(json_encode($child), true);
        }

        if (empty($rows)) {
            throw new RuntimeException('No rows found in XML.');
        }

        $handle = fopen($outputPath, 'w');
        fputcsv($handle, array_keys($rows[0]));

        foreach ($rows as $row) {
            fputcsv($handle, array_values($row));
        }

        fclose($handle);
        return $outputPath;
    }

    public function supportedInputFormat(): string  { return 'xml'; }
    public function supportedOutputFormat(): string { return 'csv'; }
}