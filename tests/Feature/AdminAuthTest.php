<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthTest extends TestCase
{
    use RefreshDatabase;

    private const EMAIL = 'admin@contoh.com';
    private const PASSWORD = 'rahasia-12345';

    private function admin(): User
    {
        // Password di-hash otomatis oleh cast "hashed" pada model User
        return User::factory()->create([
            'email' => self::EMAIL,
            'password' => self::PASSWORD,
        ]);
    }

    public function test_tamu_dialihkan_ke_login_dari_semua_halaman_admin(): void
    {
        $urls = [
            '/admin/dashboard',
            '/admin/skills',
            '/admin/skills/create',
            '/admin/projects',
            '/admin/projects/create',
            '/admin/messages',
        ];

        foreach ($urls as $url) {
            $this->get($url)->assertRedirect(route('login'));
        }
    }

    public function test_tamu_tidak_bisa_mengubah_atau_menghapus_data(): void
    {
        $skill = Skill::create(['name' => 'PHP', 'category' => 'Tools', 'level' => 50, 'sort_order' => 1]);

        $this->delete(route('admin.skills.destroy', $skill))->assertRedirect(route('login'));
        $this->post(route('admin.skills.store'), ['name' => 'X', 'category' => 'Tools', 'level' => 10])
            ->assertRedirect(route('login'));

        $this->assertModelExists($skill);
        $this->assertDatabaseCount('skills', 1);
    }

    public function test_halaman_login_dapat_dibuka(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Masuk ke Dashboard');
    }

    public function test_login_berhasil_dengan_data_benar(): void
    {
        $this->admin();

        $this->post('/admin/login', ['email' => self::EMAIL, 'password' => self::PASSWORD])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticated();
    }

    public function test_login_gagal_dengan_password_salah(): void
    {
        $this->admin();

        $this->post('/admin/login', ['email' => self::EMAIL, 'password' => 'salah-salah'])
            ->assertSessionHasErrors(['email' => 'Email atau password salah.']);

        $this->assertGuest();
    }

    public function test_pesan_error_sama_untuk_email_tidak_terdaftar(): void
    {
        $this->admin();

        $this->post('/admin/login', ['email' => 'tidakada@contoh.com', 'password' => self::PASSWORD])
            ->assertSessionHasErrors(['email' => 'Email atau password salah.']);

        $this->assertGuest();
    }

    public function test_input_login_divalidasi_di_server(): void
    {
        $this->post('/admin/login', [])->assertSessionHasErrors(['email', 'password']);
        $this->post('/admin/login', ['email' => 'abc', 'password' => 'x'])->assertSessionHasErrors(['email']);

        $this->assertGuest();
    }

    public function test_password_tersimpan_sebagai_hash(): void
    {
        $user = $this->admin();

        $this->assertNotSame(self::PASSWORD, $user->password);
        $this->assertTrue(Hash::check(self::PASSWORD, $user->password));
        $this->assertStringStartsWith('$2y$', $user->password);
    }

    public function test_login_dikunci_setelah_lima_kali_gagal(): void
    {
        $this->admin();

        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => self::EMAIL, 'password' => 'salah-salah'])
                ->assertSessionHasErrors('email');
        }

        // Password benar sekalipun ditolak selama dikunci
        $this->post('/admin/login', ['email' => self::EMAIL, 'password' => self::PASSWORD])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_admin_yang_sudah_login_dialihkan_dari_halaman_login(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/login')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_dashboard_dapat_dibuka_admin(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/dashboard')
            ->assertOk()
            ->assertSee('Total Projects')
            ->assertSee('Total Skills');
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $this->actingAs($this->admin())
            ->post('/admin/logout')
            ->assertRedirect(route('home'));

        $this->assertGuest();
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }
}