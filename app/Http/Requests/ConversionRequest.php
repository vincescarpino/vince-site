<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ConversionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'file'        => ['required', 'file', 'max:51200'], // 50MB max
            'from_format' => ['required', 'string', 'max:10'],
            'to_format'   => ['required', 'string', 'max:10'],
        ];
    }
}