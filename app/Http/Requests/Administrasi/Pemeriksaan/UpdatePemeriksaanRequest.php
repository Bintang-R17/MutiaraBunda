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
            'vaccines' => 'nullable|array',
            'vaccines.*.id' => 'nullable|integer|exists:immunization_records,id',
            'vaccines.*.jenis_imunisasi' => 'required|string|max:100',
            'vaccines.*.dosis_ke' => 'required|integer|min:1',
            'vaccines.*.lokasi_suntik' => 'nullable|string|max:50',
            'vaccines.*.catatan_reaksi' => 'nullable|string',
            'vaccines.*.harga' => 'required|numeric|min:0',
        ];
    }
}
