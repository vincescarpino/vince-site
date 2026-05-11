<?php

namespace App\Services\Converters;

use App\Contracts\ConverterInterface;
use Symfony\Component\Yaml\Yaml;

class YamlToJsonConverter implements ConverterInterface
{
    public function convert(string $inputPath, string $outputPath): string
    {
        $data = Yaml::parseFile($inputPath);

        if (! is_array($data)) {
            throw new \RuntimeException('Invalid YAML.');
        }

        file_put_contents(
            $outputPath,
            json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
        );

        return $outputPath;
    }

    public function supportedInputFormat(): string  { return 'yaml'; }
    public function supportedOutputFormat(): string { return 'json'; }
}