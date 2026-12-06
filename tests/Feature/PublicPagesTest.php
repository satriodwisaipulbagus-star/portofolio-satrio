<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\Skill;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    use RefreshDatabase;

    private function makeProject(array $overrides = []): Project
    {
        return Project::create($overrides + [
            'title' => 'Proyek Uji',
            'description' => 'Deskripsi proyek uji yang cukup panjang.',
            'tech' => ['PHP', 'MySQL'],
            'is_featured' => true,
            'sort_order' => 1,
        ]);
    }

    public function test_beranda_dapat_dibuka_walau_database_kosong(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Satrio Dwi Saipul Bagus')
            ->assertSee('Belum ada proyek unggulan yang ditampilkan.')
            ->assertSee('Belum ada skill yang ditampilkan.');
    }

    public function test_beranda_menampilkan_proyek_unggulan_dan_skill_dari_database(): void
    {
        $this->makeProject(['title' => 'Proyek Unggulan']);
        $this->makeProject(['title' => 'Proyek Biasa', 'is_featured' => false, 'sort_order' => 2]);
        Skill::create(['name' => 'Python', 'category' => 'Tools', 'level' => 55, 'sort_order' => 1]);

        $this->get('/')
            ->assertOk()
            ->assertSee('Proyek Unggulan')
            ->assertDontSee('Proyek Biasa')
            ->assertSee('Python')
            ->assertSee('55%');
    }

    public function test_halaman_semua_proyek_menampilkan_semua_proyek(): void
    {
        $this->makeProject(['title' => 'Proyek Unggulan']);
        $this->makeProject(['title' => 'Proyek Biasa', 'is_featured' => false, 'sort_order' => 2]);

        $this->get('/projects')
            ->assertOk()
            ->assertSee('Semua Proyek')
            ->assertSee('Proyek Unggulan')
            ->assertSee('Proyek Biasa');
    }

    public function test_halaman_semua_proyek_menangani_data_kosong(): void
    {
        $this->get('/projects')->assertOk()->assertSee('Belum ada proyek.');
    }

    public function test_tombol_demo_dan_github_hanya_tampil_jika_tautan_diisi(): void
    {
        $this->makeProject(['title' => 'Tanpa Tautan']);

        $this->get('/')
            ->assertDontSee('>Demo</a>', false)
            ->assertDontSee('>GitHub</a>', false);

        Project::query()->delete();

        $this->makeProject([
            'title' => 'Dengan Tautan',
            'demo_url' => 'https://contoh.com/demo',
            'github_url' => 'https://github.com/contoh/repo',
        ]);

        $this->get('/')
            ->assertSee('https://contoh.com/demo', false)
            ->assertSee('>Demo</a>', false)
            ->assertSee('https://github.com/contoh/repo', false)
            ->assertSee('>GitHub</a>', false);
    }

    public function test_alamat_gambar_bawaan_dan_unggahan_berbeda(): void
    {
        $this->makeProject(['title' => 'Gambar Bawaan', 'image' => 'images/project-1.png']);
        $this->makeProject(['title' => 'Gambar Unggahan', 'image' => 'projects/abc123.jpg', 'sort_order' => 2]);

        $this->get('/')
            ->assertSee('/images/project-1.png', false)
            ->assertSee('/storage/projects/abc123.jpg', false);
    }

    public function test_alamat_yang_tidak_terdaftar_menghasilkan_404(): void
    {
        $this->get('/uji')->assertNotFound();
        $this->get('/tidak-ada')->assertNotFound();
    }
}