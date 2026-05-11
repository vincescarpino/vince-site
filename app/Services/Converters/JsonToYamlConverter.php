<?php

namespace App\Services\Converters;

use App\Contracts\ConverterInterface;
use Symfony\Component\Yaml\Yaml;

class JsonToYamlConverter implements ConverterInterface
{
    public function convert(string $inputPath, string $outputPath): string
    {
        $data = json_decode(file_get_contents($inputPath), true);

        if (! is_array($data)) {
            throw new \RuntimeException('Invalid JSON.');
        }

        file_put_contents($outputPath, Yaml::dump($data, 4, 2));
        return $outputPath;
    }

    public function supportedInputFormat(): string  { return 'json'; }
    public function supportedOutputFormat(): string { return 'yaml'; }
}