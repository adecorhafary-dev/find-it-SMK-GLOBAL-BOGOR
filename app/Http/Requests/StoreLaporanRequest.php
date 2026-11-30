<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreLaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'student';
    }

    public function rules(): array
    {
        return [
            'jenis_laporan' => ['required', 'in:hilang,ditemukan'],
            'nama_barang' => ['required', 'string', 'max:255'],
            'kategori' => ['required', 'string', 'max:255'],
            'merk' => ['nullable', 'string', 'max:255'],
            'deskripsi' => ['required', 'string', 'max:5000'],
            'lokasi' => ['required', 'string', 'max:255'],
            'tanggal_kejadian' => ['required', 'date', 'before_or_equal:today'],
            'foto' => [
                'required',
                'file',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'mimetypes:image/jpeg,image/png,image/webp',
                'max:2048',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'foto.required' => 'Foto barang wajib diunggah.',
            'foto.image' => 'File yang diunggah harus berupa gambar.',
            'foto.mimes' => 'Format foto yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'foto.mimetypes' => 'Tipe konten foto tidak valid.',
            'foto.max' => 'Ukuran foto maksimal 2 MB.',
            'tanggal_kejadian.before_or_equal' => 'Tanggal kejadian tidak boleh melewati hari ini.',
        ];
    }
}
