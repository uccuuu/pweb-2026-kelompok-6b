<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KategoriRequest extends FormRequest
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

        if (is_string($this->deskripsi)) {
            $trimmed = trim($this->deskripsi);
            $merged['deskripsi'] = $trimmed === '' ? null : $trimmed;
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
                Rule::unique('kategoris', 'nama')->ignore($this->route('kategori')),
            ],
            'deskripsi' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'nama.required' => 'Nama kategori wajib diisi.',
            'nama.string' => 'Nama kategori harus berupa teks.',
            'nama.max' => 'Nama kategori maksimal 255 karakter.',
            'nama.unique' => 'Nama kategori sudah digunakan.',
            'deskripsi.string' => 'Deskripsi harus berupa teks.',
            'deskripsi.max' => 'Deskripsi maksimal 1000 karakter.',
        ];
    }

    /**
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'nama' => 'nama kategori',
            'deskripsi' => 'deskripsi',
        ];
    }
}
