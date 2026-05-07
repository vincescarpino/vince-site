<?php

namespace App\Services\Converters;

use App\Contracts\ConverterInterface;
use RuntimeException;

class CsvToJsonConverter implements ConverterInterface
{
    public function convert(string $inputPath, string $outputPath): string
    {
        if (! file_exists($inputPath)) {
            throw new RuntimeException("Input file not found: {$inputPath}");
        }

        $handle = fopen($inputPath, 'r');
        if ($handle === false) {
            throw new RuntimeException("Could not open file: {$inputPath}");
        }

        $headers = fgetcsv($handle);
        $rows    = [];

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) === count($headers)) {
                $rows[] = array_combine($headers, $row);
            }
        }

        fclose($handle);

        $json = json_encode($rows, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);

        if ($json === false) {
            throw new RuntimeException('Failed to encode JSON.');
        }

        file_put_contents($outputPath, $json);

        return $outputPath;
    }

    public function supportedInputFormat(): string
    {
        return 'csv';
    }

    public function supportedOutputFormat(): string
    {
        return 'json';
    }
}