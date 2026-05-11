<?php

namespace App\Services\Converters;

use App\Contracts\ConverterInterface;
use Symfony\Component\Yaml\Yaml;

class CsvToYamlConverter implements ConverterInterface
{
    public function convert(string $inputPath, string $outputPath): string
    {
        $handle  = fopen($inputPath, 'r');
        $headers = fgetcsv($handle);
        $rows    = [];

        while (($row = fgetcsv($handle)) !== false) {
            if (count($row) === count($headers)) {
                $rows[] = array_combine($headers, $row);
            }
        }

        fclose($handle);
        file_put_contents($outputPath, Yaml::dump($rows, 4, 2));
        return $outputPath;
    }

    public function supportedInputFormat(): string  { return 'csv'; }
    public function supportedOutputFormat(): string { return 'yaml'; }
}