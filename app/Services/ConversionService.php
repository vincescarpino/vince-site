<?php

namespace App\Services;

use App\Contracts\ConverterInterface;
use App\Services\Converters\CsvToJsonConverter;
use InvalidArgumentException;

class ConversionService
{
    /** @var ConverterInterface[] */
    private array $converters;

    public function __construct()
    {
        $this->converters = [
            new CsvToJsonConverter(),
            // Register new converters here as you add them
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