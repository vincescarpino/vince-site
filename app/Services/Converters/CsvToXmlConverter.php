<?php

namespace App\Services\Converters;

use App\Contracts\ConverterInterface;
use SimpleXMLElement;

class CsvToXmlConverter implements ConverterInterface
{
    public function convert(string $inputPath, string $outputPath): string
        {
            $handle  = fopen($inputPath, 'r');
            $headers = fgetcsv($handle);
            $xml     = new SimpleXMLElement('<root/>');

            while (($row = fgetcsv($handle)) !== false) {
                if (count($row) !== count($headers)) continue;
                $item = $xml->addChild('row');
                foreach (array_combine($headers, $row) as $key => $value) {
                    $safeName = preg_replace('/[^a-zA-Z0-9_]/', '_', (string) $key);
                    $safeName = trim($safeName, '_');
                    if ($safeName === '') $safeName = 'field';
                    if (preg_match('/^[0-9]/', $safeName)) $safeName = 'field_' . $safeName;
                    $item->addChild($safeName, htmlspecialchars((string) $value));
                }
            }

            fclose($handle);
            $xml->asXML($outputPath);
            return $outputPath;
        }

    public function supportedInputFormat(): string  { return 'csv'; }
    public function supportedOutputFormat(): string { return 'xml'; }
}