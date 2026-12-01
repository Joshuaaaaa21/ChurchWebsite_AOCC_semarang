<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class StoreMemberRegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'first_name' => ['required', 'string', 'max:80'],
            'last_name' => ['required', 'string', 'max:80'],
            'church_origin' => ['required', 'string', 'max:150'],
            'member_status' => ['required', 'string', 'max:80'],
            'birth_info' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['required', 'string', 'min:8', 'max:40'],
            'website' => ['prohibited'],
            'form_loaded_at' => ['required', 'integer'],
        ];
    }

    /**
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                $loadedAt = (int) $this->input('form_loaded_at', 0);

                if ($loadedAt <= 0 || (now()->timestamp - $loadedAt) < 3) {
                    $validator->errors()->add(
                        'first_name',
                        'Mohon tunggu beberapa detik sebelum mengirim formulir pendaftaran.'
                    );
                }
            },
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'first_name.required' => 'Nama depan wajib diisi.',
            'last_name.required' => 'Nama belakang wajib diisi.',
            'church_origin.required' => 'Asal gereja wajib diisi.',
            'member_status.required' => 'Status keanggotaan wajib diisi.',
            'birth_info.required' => 'Tempat dan tanggal lahir wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'phone.required' => 'Nomor HP/WhatsApp wajib diisi.',
            'website.prohibited' => 'Permintaan tidak valid.',
        ];
    }
}
