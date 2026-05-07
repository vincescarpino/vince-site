<?php

namespace App\Jobs;

use App\Models\Conversion;
use App\Services\ConversionService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ConvertFileJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly Conversion $conversion
    ) {}

    public function handle(ConversionService $service): void
    {
        $this->conversion->markProcessing();

        $inputPath = Storage::path($this->conversion->input_path);

        Storage::makeDirectory('conversions/output');

        $outputFilename = pathinfo($this->conversion->original_filename, PATHINFO_FILENAME)
            . '.' . $this->conversion->target_format;

        $outputPath = Storage::path('conversions/output/' . $outputFilename);

        $service->convert(
            $inputPath,
            $outputPath,
            $this->conversion->original_format,
            $this->conversion->target_format,
        );

        $this->conversion->markDone('conversions/output/' . $outputFilename);
    }

    public function failed(Throwable $e): void
    {
        $this->conversion->markFailed($e->getMessage());
    }
}