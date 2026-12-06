<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

/**
 * Dasar untuk Certificate dan Award (kolomnya sama).
 */
abstract class Credential extends Model
{
    protected $fillable = [
        'title',
        'issuer',
        'year',
        'image',
        'sort_order',
    ];

    /**
     * Alamat foto siap pakai di <img>:
     * "images/..." = file bawaan di public/images; selain itu = unggahan admin (storage).
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if (blank($this->image)) {
                return null;
            }

            return str_starts_with($this->image, 'images/')
                ? asset($this->image)
                : asset('storage/' . $this->image);
        });
    }
}
