<?php

namespace App\Services\Converters;

use App\Contracts\ConverterInterface;
use RuntimeException;

class JsonToCsvConverter implements ConverterInterface
{
    public function convert(string $inputPath, string $outputPath): string
    {
        $data = json_decode(file_get_contents($inputPath), true);

        if (! is_array($data) || empty($data)) {
            throw new RuntimeException('JSON must contain a non-empty array of objects.');
        }

        if (! isset($data[0])) {
            $data = [$data];
        }

        $handle = fopen($outputPath, 'w');
        fputcsv($handle, array_keys($data[0]));

        foreach ($data as $row) {
            fputcsv($handle, array_values($row));
        }

        fclose($handle);
        return $outputPath;
    }

    public function supportedInputFormat(): string  { return 'json'; }
    public function supportedOutputFormat(): string { return 'csv'; }
}