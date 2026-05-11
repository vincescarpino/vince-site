<?php

namespace App\Services\Converters;

use App\Contracts\ConverterInterface;
use RuntimeException;
use SimpleXMLElement;

class JsonToXmlConverter implements ConverterInterface
{
    public function convert(string $inputPath, string $outputPath): string
    {
        $data = json_decode(file_get_contents($inputPath), true);

        if (! is_array($data)) {
            throw new RuntimeException('Invalid JSON.');
        }

        $xml = new SimpleXMLElement('<root/>');
        $this->arrayToXml($data, $xml);
        $xml->asXML($outputPath);

        return $outputPath;
    }

    private function arrayToXml(array $data, SimpleXMLElement &$xml): void
    {
        foreach ($data as $key => $value) {
            $key = is_numeric($key)
                ? 'item'
                : preg_replace('/[^a-zA-Z0-9_]/', '_', $key);

            if (is_array($value)) {
                $child = $xml->addChild($key);
                $this->arrayToXml($value, $child);
            } else {
                $xml->addChild($key, htmlspecialchars((string) $value));
            }
        }
    }

    public function supportedInputFormat(): string  { return 'json'; }
    public function supportedOutputFormat(): string { return 'xml'; }
}