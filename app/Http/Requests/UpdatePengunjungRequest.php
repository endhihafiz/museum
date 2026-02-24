<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePengunjungRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'tanggal' => 'required|date',
            'paud' => 'nullable|integer|min:0',
            'sd' => 'nullable|integer|min:0',
            'smp' => 'nullable|integer|min:0',
            'sma' => 'nullable|integer|min:0',
            'wna' => 'nullable|integer|min:0',
            'umum' => 'nullable|integer|min:0',
            'penelitian' => 'nullable|integer|min:0',
            'gratis' => 'nullable|integer|min:0',
            'detail_kategori' => 'nullable|array',
            'detail_kategori.*' => 'required_with:detail_kategori|string',
            'detail_institusi' => 'nullable|array',
            'detail_institusi.*' => 'required_with:detail_institusi|string|max:255',
            'detail_jumlah' => 'nullable|array',
            'detail_jumlah.*' => 'required_with:detail_jumlah|integer|min:1',
        ];
    }
}
