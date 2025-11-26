<?php

namespace Modules\Cancellations\Presentation\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CancelSequenceNumberRequest extends FormRequest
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
            'cancellations' => ['required', 'array'],
            'cancellations.*.type' => ['required', 'string'],
            'cancellations.*.sequence_ranges' => ['required', 'array'],
            'cancellations.*.sequence_ranges.*.from' => ['required', 'string'],
            'cancellations.*.sequence_ranges.*.to' => ['required', 'string'],
            'cancellations.*.quantity' => ['required', 'integer'],
        ];
    }
}
