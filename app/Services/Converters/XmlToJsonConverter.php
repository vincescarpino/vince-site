<?php

namespace App\Services\Converters;

use App\Contracts\ConverterInterface;
use RuntimeException;

class XmlToJsonConverter implements ConverterInterface
{
    public function convert(string $inputPath, string $outputPath): string
    {
        $xml = simplexml_load_string(file_get_contents($inputPath));

        if ($xml === false) {
            throw new RuntimeException('Invalid XML file.');
        }

        file_put_contents(
            $outputPath,
            json_encode($xml, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return $outputPath;
    }

    public function supportedInputFormat(): string  { return 'xml'; }
    public function supportedOutputFormat(): string { return 'json'; }
}