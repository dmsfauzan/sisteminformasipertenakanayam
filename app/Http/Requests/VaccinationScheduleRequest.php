<?php

namespace App\Http\Requests;

use App\Models\VaccinationSchedule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class VaccinationScheduleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'flock_id' => ['required', Rule::exists('flocks', 'id')->whereNull('deleted_at')],
            'vaccine_name' => ['required', 'string', 'max:100'],
            'scheduled_date' => ['required', 'date'],
            'method' => ['nullable', 'string', 'max:100'],
            'status' => ['required', Rule::in(['terjadwal', 'selesai', 'terlewat', 'dibatalkan'])],
            'next_date' => ['nullable', 'date', 'after_or_equal:scheduled_date'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            if ($validator->errors()->hasAny(['flock_id', 'vaccine_name', 'scheduled_date'])) {
                return;
            }

            $exists = VaccinationSchedule::query()
                ->where('flock_id', $this->input('flock_id'))
                ->where('vaccine_name', $this->input('vaccine_name'))
                ->whereDate('scheduled_date', $this->input('scheduled_date'))
                ->when($this->route('vaccination'), fn ($query, $record) => $query->whereKeyNot($record->id))
                ->exists();

            if ($exists) {
                $validator->errors()->add('vaccine_name', 'Jadwal imunisasi untuk kelompok dan vaksin ini pada tanggal tersebut sudah ada.');
            }
        });
    }

    public function messages(): array
    {
        return [
            'next_date.after_or_equal' => 'Tanggal imunisasi berikutnya tidak boleh sebelum tanggal jadwal.',
        ];
    }
}
