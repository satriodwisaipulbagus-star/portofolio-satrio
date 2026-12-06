<?php

namespace App\Http\Controllers\Admin;

use App\Models\Award;

class AwardController extends CredentialController
{
    protected function modelClass(): string
    {
        return Award::class;
    }

    protected function meta(): array
    {
        return ['route' => 'admin.awards', 'title' => 'Awards', 'noun' => 'penghargaan'];
    }
}
