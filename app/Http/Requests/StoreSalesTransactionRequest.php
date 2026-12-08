<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSalesTransactionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->isKasir() ?? false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'motor_id' => [
                'required',
                'integer',
                Rule::exists('motors', 'id')->where(function ($query): void {
                    $query->where('status', '!=', 'terjual');
                }),
            ],
            'nama_pembeli' => ['required', 'string', 'max:255'],
            'no_telepon_pembeli' => ['required', 'string', 'max:50'],
            'alamat_pembeli' => ['nullable', 'string', 'max:500'],
            'tanggal_transaksi' => ['required', 'date', 'before_or_equal:today'],
            'harga_jual' => ['required', 'integer', 'min:0'],
            'metode_pembayaran' => ['required', 'string', 'in:Cash,Transfer Bank,Kredit'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    /**
     * Custom validation messages.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'motor_id.exists' => 'Motor yang dipilih tidak ditemukan atau sudah berstatus terjual.',
            'tanggal_transaksi.before_or_equal' => 'Tanggal transaksi tidak boleh di masa depan.',
            'metode_pembayaran.in' => 'Metode pembayaran harus Cash, Transfer Bank, atau Kredit.',
        ];
    }
}
