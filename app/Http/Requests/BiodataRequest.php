<?php

namespace App\Http\Requests;

use App\Models\Biodata;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BiodataRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Aturan validasi terpusat untuk Tambah dan Ubah biodata.
     */
    public function rules(): array
    {
        $biodata = $this->route('biodata');
        $nimRule = Rule::unique('biodatas', 'nim');

        // Saat update, NIM milik data yang sedang diedit tidak boleh dianggap duplikat.
        if ($biodata instanceof Biodata) {
            $nimRule->ignore($biodata->id);
        }

        return [
            'nim'           => ['required', 'string', 'max:20', 'regex:/^[0-9]+$/', $nimRule],
            'nama_lengkap'  => ['required', 'string', 'max:100'],
            'program_studi' => ['required', 'in:TI,SI,MI'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tanggal_lahir' => ['required', 'date', 'before:today'],
            'no_hp'         => ['required', 'string', 'max:15', 'regex:/^[0-9]+$/'],
            'alamat'        => ['required', 'string', 'max:1000'],
            'foto'          => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ];
    }

    public function messages(): array
    {
        return [
            'nim.required' => 'NIM wajib diisi.',
            'nim.max' => 'NIM maksimal 20 karakter.',
            'nim.regex' => 'NIM hanya boleh berisi angka.',
            'nim.unique' => 'NIM tersebut sudah terdaftar.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'nama_lengkap.max' => 'Nama lengkap maksimal 100 karakter.',
            'program_studi.required' => 'Program studi wajib dipilih.',
            'program_studi.in' => 'Program studi tidak valid.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.date' => 'Tanggal lahir tidak valid.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.max' => 'Nomor HP maksimal 15 karakter.',
            'no_hp.regex' => 'Nomor HP hanya boleh berisi angka.',
            'alamat.required' => 'Alamat wajib diisi.',
            'foto.image' => 'File foto harus berupa gambar.',
            'foto.mimes' => 'Format foto harus jpg, jpeg, atau png.',
            'foto.max' => 'Ukuran foto maksimal 2MB.',
        ];
    }
}
