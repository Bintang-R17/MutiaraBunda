<?php

namespace App\Http\Requests\Administrasi\Pemeriksaan;

use Illuminate\Foundation\Http\FormRequest;

class CompletePemeriksaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'diagnosa' => 'required|string|max:500|min:3',
            'tindakan' => 'nullable|string',
            'catatan_medis' => 'nullable|string',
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
            'hpht' => 'nullable|date',
            'usia_kehamilan' => ['nullable', 'regex:/^(\-|\d+)$/'],
            'lila' => ['nullable', 'regex:/^(\-|\d+(\.\d+)?)$/'],
            'tinggi_fundus' => ['nullable', 'regex:/^(\-|\d+(\.\d+)?)$/'],
            'djj' => 'nullable|string|max:30',
            'tindakan_saran' => 'nullable|string',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            $pemeriksaan = $this->route('pemeriksaan');
            $jenisKunjungan = $pemeriksaan?->jenis_kunjungan
                ?? $pemeriksaan?->visit?->jenis_kunjungan;

            if ($jenisKunjungan !== 'imunisasi') {
                return;
            }

            $vaccines = $this->input('vaccines', []);

            if (!is_array($vaccines) || count($vaccines) === 0) {
                $validator->errors()->add(
                    'vaccines',
                    'Minimal satu vaksin wajib diisi untuk menyelesaikan imunisasi.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'diagnosa.required' => 'Diagnosa wajib diisi',
            'diagnosa.min' => 'Keluhan minimal 3 karakter',
            'total_harga.required' => 'Total biaya pemeriksaan wajib diisi',
            'total_harga.min' => 'Total biaya tidak boleh negatif',
            'vaccines.required' => 'Minimal satu vaksin wajib diisi untuk imunisasi',
            'vaccines.*.jenis_imunisasi.required' => 'Jenis vaksin wajib diisi',
            'vaccines.*.dosis_ke.required' => 'Dosis vaksin wajib diisi',
            'usia_kehamilan.regex' => 'Usia kehamilan hanya boleh angka atau tanda -',
            'lila.regex' => 'LILA hanya boleh angka atau tanda -',
            'tinggi_fundus.regex' => 'TFU hanya boleh angka atau tanda -',
        ];
    }
}
