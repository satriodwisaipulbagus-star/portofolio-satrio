<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    /**
     * Kategori yang diizinkan. Dipakai oleh validasi dan form admin.
     */
    public const CATEGORIES = [
        'Frontend',
        'Backend & Database',
        'Tools',
    ];

    protected $fillable = [
        'name',
        'category',
        'level',
        'sort_order',
    ];
}