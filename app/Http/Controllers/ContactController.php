<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ContactController extends Controller
{
    private const SUCCESS_TEXT = 'Terima kasih! Pesan Anda sudah terkirim dan akan segera saya baca.';

    /**
     * Terima pesan dari formulir kontak publik.
     */
    public function store(Request $request): RedirectResponse
    {
        // Kembali ke bagian Contact, bukan ke puncak halaman
        $target = route('home') . '#contact';

        // Jebakan bot: kolom "website" tersembunyi, manusia tidak pernah mengisinya.
        // Bot diberi respons sukses agar tidak belajar bahwa ia terdeteksi.
        if (filled($request->input('website'))) {
            return redirect($target)->with('status', self::SUCCESS_TEXT);
        }

        $validator = Validator::make(
            $request->all(),
            [
                'name' => ['required', 'string', 'max:100'],
                'email' => ['required', 'email', 'max:255'],
                'subject' => ['required', 'string', 'max:150'],
                'message' => ['required', 'string', 'min:10', 'max:2000'],
            ],
            [
                'required' => ':attribute wajib diisi.',
                'email' => 'Format email tidak valid.',
                'max' => ':attribute terlalu panjang (maksimal :max karakter).',
                'min' => ':attribute terlalu pendek (minimal :min karakter).',
            ],
            [
                'name' => 'Nama',
                'email' => 'Email',
                'subject' => 'Subjek',
                'message' => 'Pesan',
            ]
        );

        if ($validator->fails()) {
            return redirect($target)->withErrors($validator)->withInput();
        }

        try {
            // validated() hanya berisi empat kolom di atas
            ContactMessage::create($validator->validated());
        } catch (\Throwable $e) {
            report($e);

            return redirect($target)
                ->withInput()
                ->with('error', 'Maaf, pesan gagal dikirim. Silakan coba lagi beberapa saat lagi.');
        }

        return redirect($target)->with('status', self::SUCCESS_TEXT);
    }
}