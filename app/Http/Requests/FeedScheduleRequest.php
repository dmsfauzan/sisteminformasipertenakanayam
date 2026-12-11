<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class FeedScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'flock_id' => ['required', Rule::exists('flocks', 'id')->whereNull('deleted_at')],
            'feed_date' => ['required', 'date'],
            'feed_time' => ['required', 'date_format:H:i'],
            'feed_type' => ['required', 'string', 'max:100'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'unit' => ['required', 'string', 'max:20'],
            'status' => ['required', Rule::in(['terjadwal', 'selesai', 'terlewat'])],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function messages(): array
    {
        return [
            'quantity.gt' => 'Jumlah pakan harus lebih dari nol.',
            'flock_id.exists' => 'Kelompok ternak tidak ditemukan atau sudah dihapus.',
        ];
    }
}
