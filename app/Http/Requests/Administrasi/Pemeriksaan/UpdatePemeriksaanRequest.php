<?php

namespace App\Http\Requests\Administrasi\Pemeriksaan;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePemeriksaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tindakan' => 'required|string',
            'total_harga' => 'required|numeric|min:0',
            'obat' => 'nullable|array',
            'obat.*.id_obat' => 'nullable|exists:obat,id',
            'obat.*.jumlah' => 'nullable|integer|min:1',
        ];
    }
}
