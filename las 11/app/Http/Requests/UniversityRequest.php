<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UniversityRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $universityId = $this->route('university') ?? $this->route('id');

        return [
            'name' => 'required|string|max:255',
            'type' => 'required|string',
            'location' => 'required|string|max:255',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
            'description' => 'nullable|string',
            'whatsapp' => 'nullable|string',
            'facebook' => ['nullable', 'string', Rule::unique('universities', 'facebook')->ignore($universityId)],
            'instagram' => ['nullable', 'string', Rule::unique('universities', 'instagram')->ignore($universityId)],
            'website' => ['nullable', 'string', 'url', Rule::unique('universities', 'website')->ignore($universityId)],
            'faculties' => 'nullable|array',
            'faculties.*.name' => 'required|string|max:255',
            'faculties.*.departments' => 'nullable|array',
            'faculties.*.departments.*.name' => 'required|string|max:255',
            'faculties.*.departments.*.description' => 'nullable|string',
            'faculties.*.departments.*.logo' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم الجامعة مطلوب.',
            'name.max' => 'اسم الجامعة يجب ألا يزيد عن 255 حرف.',
            'type.required' => 'نوع الجامعة مطلوب.',
            'location.required' => 'الموقع مطلوب.',
            'latitude.required' => 'خط العرض مطلوب.',
            'longitude.required' => 'خط الطول مطلوب.',
            'logo.image' => 'يجب أن يكون الشعار صورة.',
            'logo.mimes' => 'امتداد الصورة يجب أن يكون jpeg أو png أو gif أو svg.',
            'logo.max' => 'حجم الصورة لا يجب أن يتجاوز 2 ميجابايت.',
            'website.url' => 'رابط الموقع غير صالح.',
            'faculties.*.name.required' => 'اسم الكلية مطلوب.',
            'faculties.*.departments.*.name.required' => 'اسم القسم مطلوب.',
            'faculties.*.departments.*.logo.image' => 'يجب أن يكون شعار القسم صورة.',
            'faculties.*.departments.*.logo.mimes' => 'امتداد شعار القسم غير صالح.',
        ];
    }
}