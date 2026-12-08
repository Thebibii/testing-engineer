<?php

namespace App\Http\Requests;

use App\Models\CoaCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CoaCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var CoaCategory|null $category */
        $category = $this->route('category');

        return [
            'nama' => [
                'required',
                'string',
                'max:100',
                Rule::unique('coa_categories', 'nama')->ignore($category?->id),
            ],
            'type' => [
                'required',
                Rule::in(array_keys(CoaCategory::typeLabels())),
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah digunakan.',
            'max' => ':attribute maksimal :max karakter.',
            'in' => ':attribute yang dipilih tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'nama' => 'nama kategori',
            'type' => 'tipe kategori',
        ];
    }
}
