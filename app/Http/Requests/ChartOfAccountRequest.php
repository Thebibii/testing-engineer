<?php

namespace App\Http\Requests;

use App\Models\ChartOfAccount;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ChartOfAccountRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        /** @var ChartOfAccount|null $coa */
        $coa = $this->route('coa');

        return [
            'kode' => [
                'required',
                'string',
                'max:10',
                'regex:/^[0-9]+$/',
                Rule::unique('chart_of_accounts', 'kode')->ignore($coa?->id),
            ],
            'nama' => ['required', 'string', 'max:100'],
            'coa_category_id' => ['required', 'integer', 'exists:coa_categories,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'unique' => ':attribute sudah digunakan.',
            'max' => ':attribute maksimal :max karakter.',
            'regex' => ':attribute hanya boleh berisi angka.',
            'integer' => ':attribute yang dipilih tidak valid.',
            'exists' => ':attribute yang dipilih tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'kode' => 'kode COA',
            'nama' => 'nama COA',
            'coa_category_id' => 'kategori COA',
        ];
    }
}
