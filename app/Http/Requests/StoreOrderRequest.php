<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class StoreOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return ['client_name' => ['required', 'string', 'max:120'], 'client_whatsapp' => ['required', 'string', 'max:30', 'regex:/^\+?[0-9\s\-]{8,20}$/'], 'client_email' => ['nullable', 'email', 'max:150'], 'business_name' => ['nullable', 'string', 'max:150'], 'package_id' => ['nullable', 'integer', Rule::exists('packages', 'id')->where('is_active', true)], 'addon_ids' => ['nullable', 'array'], 'addon_ids.*' => ['integer', 'distinct', Rule::exists('addons', 'id')->where('is_active', true)], 'notes' => ['nullable', 'string', 'max:2000']];
    }

    public function messages(): array
    {
        return ['client_name.required' => 'Nama wajib diisi.', 'client_whatsapp.required' => 'Nomor WhatsApp wajib diisi.', 'client_whatsapp.regex' => 'Format nomor WhatsApp tidak valid.', 'client_email.email' => 'Format email tidak valid.', 'package_id.exists' => 'Paket tidak tersedia.', 'addon_ids.*.exists' => 'Add-on tidak tersedia.'];
    }

    public function after(): array
    {
        return [function (Validator $validator): void {
            if ($validator->errors()->isNotEmpty()) {
                return;
            } if (blank($this->input('package_id')) && ! (is_array($this->input('addon_ids')) && count($this->input('addon_ids')) > 0) && trim((string) $this->input('notes', '')) === '') {
                $validator->errors()->add('package_id', 'Pilih minimal satu paket atau add-on, atau jelaskan kebutuhan Anda di kolom catatan.');
            }
        }];
    }
}
