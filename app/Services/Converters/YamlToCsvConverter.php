<?php

namespace App\Services\Converters;

use App\Contracts\ConverterInterface;
use Symfony\Component\Yaml\Yaml;

class YamlToCsvConverter implements ConverterInterface
{
    public function convert(string $inputPath, string $outputPath): string
    {
        $data = Yaml::parseFile($inputPath);

        if (! is_array($data) || empty($data)) {
            throw new \RuntimeException('YAML must contain a non-empty array.');
        }

        if (! isset($data[0])) {
            $data = [$data];
        }

        $handle  = fopen($outputPath, 'w');
        fputcsv($handle, array_keys($data[0]));

        foreach ($data as $row) {
            fputcsv($handle, array_values($row));
        }

        fclose($handle);
        return $outputPath;
    }

    public function supportedInputFormat(): string  { return 'yaml'; }
    public function supportedOutputFormat(): string { return 'csv'; }
}