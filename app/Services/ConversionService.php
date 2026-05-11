<?php

namespace App\Services;

use App\Contracts\ConverterInterface;
use App\Services\Converters\CsvToJsonConverter;
use App\Services\Converters\JsonToCsvConverter;
use App\Services\Converters\CsvToXmlConverter;
use App\Services\Converters\XmlToCsvConverter;
use App\Services\Converters\JsonToXmlConverter;
use App\Services\Converters\XmlToJsonConverter;
use App\Services\Converters\JsonToYamlConverter;
use App\Services\Converters\YamlToJsonConverter;
use App\Services\Converters\CsvToYamlConverter;
use App\Services\Converters\YamlToCsvConverter;
use InvalidArgumentException;

class ConversionService
{
    /** @var ConverterInterface[] */
    private array $converters;

    public function __construct()
    {
        $this->converters = [
            new CsvToJsonConverter(),
            new CsvToXmlConverter(),
            new CsvToYamlConverter(),

            new JsonToCsvConverter(),
            new JsonToXmlConverter(),
            new JsonToYamlConverter(),

            new XmlToCsvConverter(),
            new XmlToJsonConverter(),

            new YamlToCsvConverter(),
            new YamlToJsonConverter(),
        ];
    }

    public function convert(
        string $inputPath,
        string $outputPath,
        string $fromFormat,
        string $toFormat
    ): string {
        $converter = $this->resolve($fromFormat, $toFormat);
        return $converter->convert($inputPath, $outputPath);
    }

    public function supports(string $fromFormat, string $toFormat): bool
    {
        return $this->resolve($fromFormat, $toFormat) !== null;
    }

    /** @return array<string, string[]> */
    public function supportedFormats(): array
    {
        $map = [];
        foreach ($this->converters as $converter) {
            $from          = $converter->supportedInputFormat();
            $to            = $converter->supportedOutputFormat();
            $map[$from][]  = $to;
        }
        return $map;
    }

    private function resolve(string $from, string $to): ConverterInterface
    {
        foreach ($this->converters as $converter) {
            if (
                $converter->supportedInputFormat() === $from &&
                $converter->supportedOutputFormat() === $to
            ) {
                return $converter;
            }
        }

        throw new InvalidArgumentException(
            "No converter found for {$from} → {$to}"
        );
    }
}