<?php

namespace App\Http\Requests\Administrasi\Pemeriksaan;

use App\Models\Pasien;
use Illuminate\Foundation\Http\FormRequest;

class StorePemeriksaanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'id_pasien' => 'required|integer|exists:pasien,id',
            'jenis_kunjungan' => 'required|in:umum,hamil,anak,imunisasi,kb',
            'diagnosa' => 'required|string|max:500|min:3',
            'tensi' => 'nullable|string|max:20',
            'suhu' => ['nullable', 'regex:/^(\-|\d+(\.\d+)?)$/'],
            'tinggi_badan' => ['nullable', 'regex:/^(\-|\d+(\.\d+)?)$/'],
            'berat_badan' => ['nullable', 'regex:/^(\-|\d+(\.\d+)?)$/'],
            'nama_pemeriksa' => 'required|string|max:100|min:3',

            'hpht' => ['nullable', 'date'],
            'hpl' => ['nullable', 'date'],
            'g_preg' => 'nullable|integer|min:0',
            'p_preg' => 'nullable|integer|min:0',
            'a_preg' => 'nullable|integer|min:0',
            'usia_kehamilan' => ['nullable', 'regex:/^(\-|\d+)$/'],
            'lila' => ['nullable', 'regex:/^(\-|\d+(\.\d+)?)$/'],
            'tinggi_fundus' => ['nullable', 'regex:/^(\-|\d+(\.\d+)?)$/'],
            'djj' => 'nullable|string|max:30',

            'keluhan_anak' => 'nullable|string',

            'vaccines' => 'required_if:jenis_kunjungan,imunisasi|nullable|array|min:1',
            'vaccines.*.jenis_imunisasi' => 'required|string|max:100',
            'vaccines.*.dosis_ke' => 'required|integer|min:1',
            'vaccines.*.lokasi_suntik' => 'nullable|string|max:50',
            'vaccines.*.catatan_reaksi' => 'nullable|string',

            'jenis_imunisasi' => 'nullable|string|max:100',
            'dosis_ke' => 'nullable|integer|min:1',
            'lokasi_suntik' => 'nullable|string|max:50',
            'catatan_reaksi' => 'nullable|string',

            'metode_kb' => 'required_if:jenis_kunjungan,kb|nullable|string',
            'jumlah_anak_laki' => 'required_if:jenis_kunjungan,kb|nullable|integer|min:0',
            'jumlah_anak_perempuan' => 'required_if:jenis_kunjungan,kb|nullable|integer|min:0',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if ($this->input('jenis_kunjungan') !== 'imunisasi') {
                return;
            }

            $pasien = Pasien::find($this->input('id_pasien'));

            if (!$pasien || !$pasien->tanggal_lahir) {
                $validator->errors()->add(
                    'jenis_kunjungan',
                    'Tanggal lahir pasien wajib diisi sebelum memilih imunisasi.'
                );
                return;
            }

            if (!$pasien->isEligibleForImmunization()) {
                $validator->errors()->add(
                    'jenis_kunjungan',
                    'Imunisasi hanya dapat dipilih untuk pasien berusia 5 tahun atau kurang.'
                );
            }
        });
    }

    public function messages(): array
    {
        return [
            'id_pasien.required' => 'Pasien harus dipilih',
            'id_pasien.exists' => 'Pasien tidak ditemukan di database',
            'jenis_kunjungan.required' => 'Jenis kunjungan harus dipilih',
            'diagnosa.required' => 'Diagnosa wajib diisi',
            'diagnosa.min' => 'Diagnosa minimal 3 karakter',
            'suhu.regex' => 'Suhu hanya boleh angka atau tanda -',
            'tinggi_badan.regex' => 'Tinggi badan hanya boleh angka atau tanda -',
            'berat_badan.regex' => 'Berat badan hanya boleh angka atau tanda -',
            'nama_pemeriksa.min' => 'Nama pemeriksa minimal 3 karakter',
            'usia_kehamilan.regex' => 'Usia kehamilan hanya boleh angka atau tanda -',
            'lila.regex' => 'LILA hanya boleh angka atau tanda -',
            'tinggi_fundus.regex' => 'TFU hanya boleh angka atau tanda -',
            'vaccines.required_if' => 'Minimal satu vaksin wajib dipilih untuk imunisasi',
            'vaccines.*.jenis_imunisasi.required' => 'Jenis vaksin wajib dipilih',
            'vaccines.*.dosis_ke.required' => 'Dosis ke- wajib diisi',
        ];
    }
}
