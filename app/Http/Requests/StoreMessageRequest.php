<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StoreMessageRequest extends FormRequest
{
    /**
     * Form kontak ini bersifat PUBLIK (siapa saja boleh mengirim pesan),
     * jadi otorisasi harus bernilai true. Nilai false akan memicu HTTP 403.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Aturan validasi untuk input pengunjung.
     *
     * email:rfc,dns memeriksa format sesuai standar RFC dan memastikan
     * domain email punya DNS record aktif. Pemeriksaan DNS butuh koneksi
     * internet; kalau komputer sedang offline, ganti sementara menjadi
     * 'email:rfc'.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'sender_name'  => ['required', 'string', 'min:3', 'max:100'],
            'sender_email' => ['required', 'email:rfc,dns', 'max:255'],
            'subject'      => ['required', 'string', 'min:3', 'max:150'],
            'body'         => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    /**
     * Pesan kesalahan kustom dalam Bahasa Indonesia.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'sender_name.required'  => 'Nama pengirim wajib diisi.',
            'sender_name.string'    => 'Nama pengirim harus berupa teks.',
            'sender_name.min'       => 'Nama pengirim minimal terdiri dari :min karakter.',
            'sender_name.max'       => 'Nama pengirim maksimal :max karakter.',
            'sender_email.required' => 'Alamat email pengirim wajib diisi.',
            'sender_email.email'    => 'Format alamat email tidak valid.',
            'sender_email.max'      => 'Alamat email maksimal :max karakter.',
            'subject.required'      => 'Subjek pesan wajib diisi.',
            'subject.string'        => 'Subjek pesan harus berupa teks.',
            'subject.min'           => 'Subjek pesan minimal terdiri dari :min karakter.',
            'subject.max'           => 'Subjek pesan maksimal :max karakter.',
            'body.required'         => 'Isi pesan wajib diisi.',
            'body.string'           => 'Isi pesan harus berupa teks.',
            'body.min'              => 'Isi pesan terlalu pendek, minimal :min karakter agar maksud pesan jelas.',
            'body.max'              => 'Isi pesan melebihi batas maksimal (:max karakter).',
        ];
    }

    /**
     * Respons validasi gagal SELALU berupa JSON dengan HTTP 422,
     * walaupun klien lupa mengirim header "Accept: application/json".
     */
    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(response()->json([
            'status'  => 'error',
            'message' => 'Validasi data gagal. Silakan periksa kembali form isian Anda.',
            'errors'  => $validator->errors(),
        ], 422));
    }
}
