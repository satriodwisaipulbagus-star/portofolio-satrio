<?php

namespace App\Http\Controllers\Admin;

use App\Models\Certificate;

class CertificateController extends CredentialController
{
    protected function modelClass(): string
    {
        return Certificate::class;
    }

    protected function meta(): array
    {
        return ['route' => 'admin.certificates', 'title' => 'Certificates', 'noun' => 'sertifikat'];
    }
}
