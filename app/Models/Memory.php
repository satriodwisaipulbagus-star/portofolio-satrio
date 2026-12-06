<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;

class Memory extends Model
{
    protected $fillable = [
        'caption',
        'image',
        'sort_order',
    ];

    /**
     * Alamat foto yang siap dipakai di <img>.
     * - "images/..." berarti foto bawaan di folder public/images
     * - selain itu berarti foto unggahan admin di storage (public/storage)
     */
    protected function imageUrl(): Attribute
    {
        return Attribute::get(function () {
            if (blank($this->image)) {
                return null;
            }

            if (str_starts_with($this->image, 'images/')) {
                return asset($this->image);
            }

            return asset('storage/' . $this->image);
        });
    }
}
