<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StafRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $merged = [];

        if (is_string($this->name)) {
            $merged['name'] = trim($this->name);
        }

        if (is_string($this->email)) {
            $merged['email'] = strtolower(trim($this->email));
        }

        if (is_string($this->jabatan)) {
            $trimmed = trim($this->jabatan);
            $merged['jabatan'] = $trimmed === '' ? null : $trimmed;
        }

        if ($this->unit_kerja_id === '') {
            $merged['unit_kerja_id'] = null;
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
        $staf = $this->route('staf');

        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($staf),
            ],
            'unit_kerja_id' => ['nullable', 'integer', 'exists:unit_kerjas,id'],
            'jabatan' => ['nullable', 'string', 'max:255'],
        ];

        if ($this->isMethod('POST')) {
            $rules['password'] = ['required', 'string', 'min:8', 'confirmed'];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'name.required' => 'Nama lengkap wajib diisi.',
            'name.max' => 'Nama lengkap maksimal 255 karakter.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar dalam sistem.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal harus terdiri dari 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'unit_kerja_id.exists' => 'Unit kerja yang dipilih tidak valid.',
            'jabatan.max' => 'Jabatan maksimal 255 karakter.',
        ];
    }
}
