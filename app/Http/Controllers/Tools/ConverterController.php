<?php

namespace App\Http\Controllers\Tools;

use App\Http\Controllers\Controller;
use App\Http\Requests\ConversionRequest;
use App\Jobs\ConvertFileJob;
use App\Models\Conversion;
use App\Services\ConversionService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;
use Inertia\Response;

class ConverterController extends Controller
{
    public function __construct(
        private readonly ConversionService $service
    ) {}

    public function index(): Response
    {
        return Inertia::render('tools/Converter', [
            'supportedFormats' => $this->service->supportedFormats(),
        ]);
    }

    public function store(ConversionRequest $request): JsonResponse
    {
        $file = $request->file('file');
        $from = strtolower($request->input('from_format'));
        $to   = strtolower($request->input('to_format'));

        $path = $file->storeAs(
            'conversions/input',
            $file->getClientOriginalName()
        );

        $conversion = Conversion::create([
            'original_filename' => $file->getClientOriginalName(),
            'original_format'   => $from,
            'target_format'     => $to,
            'input_path'        => $path,
            'expires_at'        => now()->addHour(),
        ]);

        ConvertFileJob::dispatch($conversion);

        return response()->json(['id' => $conversion->id], 202);
    }

    public function status(Conversion $conversion): JsonResponse
    {
        return response()->json([
            'status'        => $conversion->status,
            'error_message' => $conversion->error_message,
        ]);
    }

    public function download(Conversion $conversion): mixed
    {
        abort_unless($conversion->isDone(), 404);

        return Storage::download(
            $conversion->output_path,
            pathinfo($conversion->original_filename, PATHINFO_FILENAME)
                . '.' . $conversion->target_format
        );
    }
}