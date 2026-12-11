<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FlockRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'code' => ['required', 'string', 'max:30', Rule::unique('flocks', 'code')->ignore($this->route('flock'))],
            'name' => ['required', 'string', 'max:100'],
            'chicken_type' => ['required', Rule::in(['Broiler', 'Layer', 'Ayam Kampung'])],
            'quantity' => ['required', 'integer', 'min:1'],
            'started_at' => ['required', 'date', 'before_or_equal:today'],
            'coop' => ['required', 'string', 'max:100'],
            'status' => ['required', Rule::in(['aktif', 'selesai'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'code.unique' => 'Kode kelompok sudah digunakan.',
            'quantity.min' => 'Jumlah ayam harus lebih dari nol.',
            'started_at.before_or_equal' => 'Tanggal tidak boleh di masa depan.',
        ];
    }
}
