<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class TransactionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Kolom lawan yang dikosongkan dianggap 0, bukan "wajib diisi";
     * aturan "tepat satu kolom" ditangani di after().
     */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'debit' => $this->input('debit') === null || $this->input('debit') === '' ? 0 : $this->input('debit'),
            'credit' => $this->input('credit') === null || $this->input('credit') === '' ? 0 : $this->input('credit'),
        ]);
    }

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date', 'before_or_equal:today'],
            'chart_of_account_id' => ['required', 'integer', 'exists:chart_of_accounts,id'],
            'description' => ['nullable', 'string', 'max:255'],
            'debit' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
            'credit' => ['nullable', 'numeric', 'min:0', 'max:999999999999'],
        ];
    }

    public function after(): array
    {
        return [
            function (Validator $validator) {
                $debit = (float) $this->input('debit', 0);
                $credit = (float) $this->input('credit', 0);

                if (($debit > 0) === ($credit > 0)) {
                    $validator->errors()->add(
                        'debit',
                        'Isi tepat satu kolom: debit atau kredit.'
                    );
                }
            },
        ];
    }

    public function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'date' => ':attribute harus berupa tanggal yang valid.',
            'before_or_equal' => ':attribute tidak boleh melebihi hari ini.',
            'numeric' => ':attribute harus berupa angka.',
            'min' => ':attribute tidak boleh kurang dari :min.',
            'max' => ':attribute tidak boleh lebih dari :max.',
            'integer' => ':attribute yang dipilih tidak valid.',
            'exists' => ':attribute yang dipilih tidak valid.',
        ];
    }

    public function attributes(): array
    {
        return [
            'tanggal' => 'tanggal',
            'chart_of_account_id' => 'COA',
            'description' => 'keterangan',
            'debit' => 'debit',
            'credit' => 'kredit',
        ];
    }
}
