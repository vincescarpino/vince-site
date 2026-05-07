<?php

namespace App\Contracts;

interface ConverterInterface
{
    /**
     * Convert the file at $inputPath and return the output path.
     */
    public function convert(string $inputPath, string $outputPath): string;

    public function supportedInputFormat(): string;

    public function supportedOutputFormat(): string;
}