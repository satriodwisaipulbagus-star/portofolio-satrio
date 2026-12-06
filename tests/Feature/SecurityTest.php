<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class SecurityTest extends TestCase
{
    use RefreshDatabase;

    public function test_semua_route_admin_kecuali_login_dilindungi_middleware_auth(): void
    {
        $diperiksa = 0;

        foreach (Route::getRoutes() as $route) {
            $uri = $route->uri();

            if (! str_starts_with($uri, 'admin') || $uri === 'admin/login') {
                continue;
            }

            $this->assertContains(
                'auth',
                $route->gatherMiddleware(),
                "Route '{$uri}' tidak dilindungi middleware auth."
            );

            $diperiksa++;
        }

        // Memastikan pemeriksaan benar-benar menemukan route admin
        $this->assertGreaterThan(10, $diperiksa);
    }

    public function test_halaman_admin_tidak_boleh_diindeks_mesin_pencari(): void
    {
        $this->actingAs(User::factory()->create())
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('noindex', false);
    }

    public function test_cookie_sesi_tidak_bisa_dibaca_javascript(): void
    {
        $this->assertTrue(config('session.http_only'));
        $this->assertSame('lax', config('session.same_site'));
    }

    public function test_password_memakai_bcrypt(): void
    {
        $this->assertSame('bcrypt', config('hashing.driver'));
    }

    public function test_env_example_tidak_berisi_rahasia(): void
    {
        $values = [];

        foreach (file(base_path('.env.example'), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
            if (str_starts_with(trim($line), '#') || ! str_contains($line, '=')) {
                continue;
            }

            [$key, $value] = explode('=', $line, 2);
            $values[trim($key)] = trim($value);
        }

        foreach (['APP_KEY', 'ADMIN_EMAIL', 'ADMIN_PASSWORD', 'DB_PASSWORD'] as $key) {
            $this->assertSame('', $values[$key] ?? '', "{$key} di .env.example harus kosong.");
        }
    }

    public function test_halaman_404_memakai_tampilan_kustom(): void
    {
        $this->get('/tidak-ada')
            ->assertNotFound()
            ->assertSee('Halaman tidak ditemukan')
            ->assertSee('Kembali ke beranda');
    }

    public function test_halaman_429_memakai_tampilan_kustom(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', []);
        }

        $this->post('/contact', [])
            ->assertStatus(429)
            ->assertSee('Terlalu banyak permintaan');
    }
}