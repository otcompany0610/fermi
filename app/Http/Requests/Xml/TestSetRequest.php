<?php

namespace App\Http\Requests\Xml;

use App\Enums\XmlType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TestSetRequest extends FormRequest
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
            'test_set' => ['required', 'file', 'mimes:xlsx,xls'],
            'type' => ['required', 'integer', Rule::enum(XmlType::class)],
            'company_id' => ['required', 'uuid'],
        ];
    }
}
