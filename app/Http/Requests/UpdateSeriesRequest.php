<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSeriesRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'show_id' => 'sometimes|exists:shows,id',
            'season' => 'sometimes|integer|min:1',
            'episode' => 'sometimes|integer|min:1',
            'duration' => 'sometimes|string|date_format:H:i:s',
        ];
    }
}



