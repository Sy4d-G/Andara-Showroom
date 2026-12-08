<?php

namespace App\Http\Requests;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateShowroomSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'nama_showroom' => ['required', 'string', 'max:255'],
            'tagline' => ['nullable', 'string', 'max:255'],
            'no_whatsapp' => ['required', 'string', 'max:50'],
            'alamat' => ['nullable', 'string'],
            'jam_operasional' => ['nullable', 'string', 'max:150'],
            'maps_embed_url' => [
                'nullable',
                'url',
                'max:1000',
                'starts_with:https://',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if ($value === null || $value === '') {
                        return;
                    }
                    $host = strtolower((string) parse_url((string) $value, PHP_URL_HOST));
                    $allowedHosts = ['www.google.com', 'maps.google.com', 'google.com'];
                    if (! in_array($host, $allowedHosts, true)) {
                        $fail('URL embed peta hanya boleh menggunakan domain resmi Google Maps.');
                    }
                },
            ],
            'instagram_url' => ['nullable', 'url', 'starts_with:https://', 'max:255'],
            'facebook_url' => ['nullable', 'url', 'starts_with:https://', 'max:255'],
            'tiktok_url' => ['nullable', 'url', 'starts_with:https://', 'max:255'],
            'template_pesan_wa' => ['nullable', 'string'],
        ];
    }
}
