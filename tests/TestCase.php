<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        // PENGAMAN: tes hanya boleh memakai database di memori atau berakhiran "_test".
        // Diperiksa SEBELUM aplikasi dijalankan, jadi RefreshDatabase tidak sempat menghapus
        // database nyata. Jika pengaturan tidak terbaca, tes juga dihentikan.
        $database = $_ENV['DB_DATABASE'] ?? $_SERVER['DB_DATABASE'] ?? getenv('DB_DATABASE');

        if ($database !== ':memory:' && ! str_ends_with((string) $database, '_test')) {
            throw new \RuntimeException(
                "Tes dihentikan: database '{$database}' bukan database tes. "
                . "Periksa DB_DATABASE di phpunit.xml (harus ':memory:' atau berakhiran '_test')."
            );
        }

        parent::setUp();

        // Tes tidak bergantung pada hasil build Vite
        $this->withoutVite();
    }
}