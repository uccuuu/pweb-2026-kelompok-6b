<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UnitKerjaRequest extends FormRequest
{
    /**
     * Akses sudah dijaga oleh middleware auth dan role:admin pada grup route.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Menormalkan input sebelum validasi agar spasi pinggir tidak lolos sebagai duplikat.
     */
    protected function prepareForValidation(): void
    {
        $merged = [];

        if (is_string($this->nama)) {
            $merged['nama'] = trim($this->nama);
        }

        if (is_string($this->keterangan)) {
            $trimmed = trim($this->keterangan);
            $merged['keterangan'] = $trimmed === '' ? null : $trimmed;
        }

        if ($merged !== []) {
            $this->merge($merged);
        }
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama' => [
                'required',
                'string',
                'max:255',
                Rule::unique('unit_kerjas', 'nama')->ignore($this->route('unitKerja')),
            ],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama unit kerja wajib diisi.',
            'nama.string' => 'Nama unit kerja harus berupa teks.',
            'nama.max' => 'Nama unit kerja maksimal 255 karakter.',
            'nama.unique' => 'Nama unit kerja sudah digunakan.',
            'keterangan.string' => 'Keterangan harus berupa teks.',
            'keterangan.max' => 'Keterangan maksimal 1000 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama' => 'nama unit kerja',
            'keterangan' => 'keterangan',
        ];
    }
}
