<?php

namespace App\Http\Requests;

use App\Services\LoveStoryCopywritingService;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GenerateLoveStoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tone' => ['required', 'string', Rule::in(array_keys(LoveStoryCopywritingService::TONES))],
            'language' => ['nullable', 'string', Rule::in(['id', 'en'])],
            'milestones' => ['required', 'array', 'min:1', 'max:5'],
            'milestones.*.date_label' => ['required', 'string', 'max:100'],
            'milestones.*.raw_notes' => ['required', 'string', 'min:5', 'max:300'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'tone.required' => 'Pilih gaya bahasa terlebih dahulu.',
            'tone.in' => 'Gaya bahasa yang dipilih tidak tersedia.',
            'milestones.required' => 'Masukkan minimal satu momen perjalanan cinta.',
            'milestones.min' => 'Masukkan minimal satu momen perjalanan cinta.',
            'milestones.max' => 'Maksimal lima momen yang dapat dirangkai sekaligus.',
            'milestones.*.date_label.required' => 'Tanggal atau tahun momen wajib diisi.',
            'milestones.*.date_label.max' => 'Tanggal atau tahun momen maksimal 100 karakter.',
            'milestones.*.raw_notes.required' => 'Catatan singkat momen wajib diisi.',
            'milestones.*.raw_notes.min' => 'Catatan momen minimal 5 karakter agar cerita dapat dirangkai dengan baik.',
            'milestones.*.raw_notes.max' => 'Catatan momen maksimal 300 karakter.',
        ];
    }
}
