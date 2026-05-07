<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AdvancedSearchRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'university' => ['nullable', 'string', 'max:255', 'regex:/^[^0-9]*$/'],
            'location'   => ['nullable', 'string', 'max:255', 'regex:/^[^0-9]*$/'],
            'type'       => ['nullable', 'string', 'max:255'],
            'specialty'  => ['nullable', 'string', 'max:255', 'regex:/^[^0-9]*$/'],
        ];
    }

    public function messages(): array
    {
        return [
            // الجامعة
            'university.regex' => 'اسم الجامعة لا يجب أن يحتوي على أرقام.',
            'university.string' => 'اسم الجامعة يجب أن يكون نصاً.',
            'university.max' => 'اسم الجامعة لا يجب أن يتجاوز 255 حرفاً.',

            // الموقع
            'location.regex' => 'اسم الموقع لا يجب أن يحتوي على أرقام.',
            'location.string' => 'اسم الموقع يجب أن يكون نصاً.',
            'location.max' => 'اسم الموقع لا يجب أن يتجاوز 255 حرفاً.',

            // النوع
            'type.string' => 'نوع الجامعة يجب أن يكون نصاً.',
            'type.max' => 'نوع الجامعة لا يجب أن يتجاوز 255 حرفاً.',

            // التخصص
            'specialty.regex' => 'اسم التخصص لا يجب أن يحتوي على أرقام.',
            'specialty.string' => 'اسم التخصص يجب أن يكون نصاً.',
            'specialty.max' => 'اسم التخصص لا يجب أن يتجاوز 255 حرفاً.',
        ];
    }
}
