<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    // Tabel ini menerima input dari pengunjung, jadi memakai whitelist.
    // Kolom is_read sengaja tidak dimasukkan agar tidak bisa diisi dari luar.
    protected $fillable = [
        'sender_name',
        'sender_email',
        'subject',
        'body',
    ];

    protected $casts = [
        'is_read' => 'boolean',
    ];
}
