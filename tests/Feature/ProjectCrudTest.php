<?php

namespace Tests\Feature;

use App\Models\Project;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProjectCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Semua berkas unggahan ditulis ke disk palsu, bukan ke storage/app/public
        Storage::fake('public');
    }

    private function asAdmin(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    private function makeProject(array $overrides = []): Project
    {
        return Project::create($overrides + [
            'title' => 'Proyek Lama',
            'description' => 'Deskripsi proyek lama yang cukup panjang.',
            'tech' => ['PHP'],
            'is_featured' => true,
            'sort_order' => 3,
        ]);
    }

    private function data(array $overrides = []): array
    {
        return $overrides + [
            'title' => 'Proyek Baru',
            'description' => 'Deskripsi proyek baru yang cukup panjang.',
            'tech' => 'Laravel, MySQL',
            'demo_url' => '',
            'github_url' => '',
            'sort_order' => '',
        ];
    }

    /** PNG asli berukuran 1x1 piksel, ditambah byte kosong bila perlu agar berkas membesar. */
    private function pngContent(int $extraBytes = 0): string
    {
        return base64_decode(
            'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg=='
        ) . str_repeat("\0", $extraBytes);
    }

    private function pngFile(string $name = 'gambar.png', int $extraBytes = 0): UploadedFile
    {
        return UploadedFile::fake()->createWithContent($name, $this->pngContent($extraBytes));
    }

    public function test_berkas_png_uji_adalah_gambar_yang_valid(): void
    {
        $info = getimagesizefromstring($this->pngContent());

        $this->assertIsArray($info);
        $this->assertSame(1, $info[0]);
    }

    public function test_proyek_valid_dengan_gambar_tersimpan(): void
    {
        $this->asAdmin()
            ->post(route('admin.projects.store'), $this->data([
                'title' => 'Aplikasi Kasir',
                'tech' => 'PHP, MySQL, php',
                'demo_url' => 'https://contoh.com/demo',
                'github_url' => 'https://github.com/contoh/kasir',
                'is_featured' => '1',
                'image' => $this->pngFile('foto-asli.png'),
            ]))
            ->assertRedirect(route('admin.projects.index'))
            ->assertSessionHas('status');

        $project = Project::firstWhere('title', 'Aplikasi Kasir');

        $this->assertNotNull($project);
        $this->assertSame(['PHP', 'MySQL'], $project->tech);
        $this->assertTrue($project->is_featured);
        $this->assertSame('https://contoh.com/demo', $project->demo_url);
        $this->assertSame('https://github.com/contoh/kasir', $project->github_url);
        $this->assertStringStartsWith('projects/', $project->image);
        $this->assertStringNotContainsString('foto-asli', $project->image);
        Storage::disk('public')->assertExists($project->image);
    }

    public function test_proyek_tanpa_gambar_dan_tautan_disimpan_dengan_nilai_kosong(): void
    {
        $this->makeProject(['sort_order' => 8]);

        $this->asAdmin()
            ->post(route('admin.projects.store'), $this->data())
            ->assertRedirect(route('admin.projects.index'));

        $project = Project::firstWhere('title', 'Proyek Baru');

        $this->assertNull($project->image);
        $this->assertNull($project->demo_url);
        $this->assertNull($project->github_url);
        $this->assertFalse($project->is_featured);
        $this->assertSame(9, $project->sort_order);
    }

    public function test_proyek_unggulan_tampil_di_beranda_dan_halaman_semua_proyek(): void
    {
        $this->asAdmin()->post(route('admin.projects.store'), $this->data([
            'title' => 'Proyek Unggulan Baru',
            'is_featured' => '1',
        ]));

        $this->get('/')->assertOk()->assertSee('Proyek Unggulan Baru');
        $this->get('/projects')->assertOk()->assertSee('Proyek Unggulan Baru');
    }

    public function test_input_proyek_tidak_valid_ditolak(): void
    {
        $this->makeProject(['title' => 'Proyek Lama']);
        $this->asAdmin();

        $cases = [
            'kosong' => [[], ['title', 'description', 'tech']],
            'judul kembar' => [$this->data(['title' => 'Proyek Lama']), ['title']],
            'deskripsi terlalu pendek' => [$this->data(['description' => 'pendek']), ['description']],
            'teknologi lebih dari 8' => [$this->data(['tech' => 'a,b,c,d,e,f,g,h,i']), ['tech']],
            'teknologi terlalu panjang' => [$this->data(['tech' => str_repeat('x', 31)]), ['tech']],
            'teknologi hanya koma' => [$this->data(['tech' => ',,,']), ['tech']],
            'demo berbahaya' => [$this->data(['demo_url' => 'javascript:alert(1)']), ['demo_url']],
            'demo tanpa skema' => [$this->data(['demo_url' => 'contoh.com']), ['demo_url']],
            'github tanpa skema' => [$this->data(['github_url' => 'github.com/saya']), ['github_url']],
            'urutan negatif' => [$this->data(['sort_order' => -1]), ['sort_order']],
        ];

        foreach ($cases as $label => [$payload, $errors]) {
            $this->post(route('admin.projects.store'), $payload)
                ->assertSessionHasErrors($errors);
        }

        $this->assertDatabaseCount('projects', 1);
    }

    public function test_gambar_tidak_valid_ditolak_dan_tidak_disimpan(): void
    {
        $this->asAdmin();

        $files = [
            'pdf' => UploadedFile::fake()->create('dokumen.pdf', 100, 'application/pdf'),
            'svg' => UploadedFile::fake()->createWithContent(
                'gambar.svg',
                '<svg xmlns="http://www.w3.org/2000/svg"><script>alert(1)</script></svg>'
            ),
            'lebih dari 2 MB' => $this->pngFile('besar.png', 2100 * 1024),
        ];

        foreach ($files as $label => $file) {
            $this->post(route('admin.projects.store'), $this->data(['image' => $file]))
                ->assertSessionHasErrors('image');
        }

        $this->assertDatabaseCount('projects', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }

    public function test_form_edit_terisi_data_proyek(): void
    {
        $project = $this->makeProject();

        $this->asAdmin()
            ->get(route('admin.projects.edit', $project))
            ->assertOk()
            ->assertSee('value="Proyek Lama"', false)
            ->assertSee('value="PHP"', false);
    }

    public function test_proyek_bisa_diperbarui_dan_urutan_dipertahankan(): void
    {
        $project = $this->makeProject(['sort_order' => 3]);

        $this->asAdmin()
            ->put(route('admin.projects.update', $project), $this->data([
                'title' => 'Judul Baru',
                'tech' => 'Laravel, Tailwind CSS',
                'is_featured' => '1',
            ]))
            ->assertRedirect(route('admin.projects.index'))
            ->assertSessionHas('status');

        $project->refresh();

        $this->assertSame('Judul Baru', $project->title);
        $this->assertSame(['Laravel', 'Tailwind CSS'], $project->tech);
        $this->assertSame(3, $project->sort_order);
    }

    public function test_menyimpan_tanpa_mengubah_judul_tidak_dianggap_kembar(): void
    {
        $project = $this->makeProject(['title' => 'Proyek Lama']);

        $this->asAdmin()
            ->put(route('admin.projects.update', $project), $this->data(['title' => 'Proyek Lama']))
            ->assertSessionHasNoErrors();
    }

    public function test_judul_tidak_boleh_sama_dengan_proyek_lain(): void
    {
        $this->makeProject(['title' => 'Proyek Satu']);
        $kedua = $this->makeProject(['title' => 'Proyek Dua', 'sort_order' => 4]);

        $this->asAdmin()
            ->put(route('admin.projects.update', $kedua), $this->data(['title' => 'Proyek Satu']))
            ->assertSessionHasErrors('title');
    }

    public function test_kotak_unggulan_tidak_dicentang_menjadikan_proyek_tidak_unggulan(): void
    {
        $project = $this->makeProject(['is_featured' => true]);

        $this->asAdmin()
            ->put(route('admin.projects.update', $project), $this->data(['title' => 'Proyek Lama']));

        $this->assertFalse($project->fresh()->is_featured);
    }

    public function test_tautan_yang_dikosongkan_menjadi_null(): void
    {
        $project = $this->makeProject(['github_url' => 'https://github.com/contoh/repo']);

        $this->asAdmin()
            ->put(route('admin.projects.update', $project), $this->data(['title' => 'Proyek Lama']));

        $this->assertNull($project->fresh()->github_url);
    }

    public function test_mengganti_gambar_menghapus_berkas_lama(): void
    {
        Storage::disk('public')->put('projects/lama.png', 'isi-lama');
        $project = $this->makeProject(['image' => 'projects/lama.png']);

        $this->asAdmin()
            ->put(route('admin.projects.update', $project), $this->data([
                'title' => 'Proyek Lama',
                'image' => $this->pngFile('baru.png'),
            ]))
            ->assertSessionHasNoErrors();

        $project->refresh();

        $this->assertNotSame('projects/lama.png', $project->image);
        Storage::disk('public')->assertExists($project->image);
        Storage::disk('public')->assertMissing('projects/lama.png');
    }

    public function test_gambar_tidak_berubah_jika_tidak_disentuh(): void
    {
        Storage::disk('public')->put('projects/lama.png', 'isi-lama');
        $project = $this->makeProject(['image' => 'projects/lama.png']);

        $this->asAdmin()
            ->put(route('admin.projects.update', $project), $this->data(['title' => 'Proyek Lama']));

        $this->assertSame('projects/lama.png', $project->fresh()->image);
        Storage::disk('public')->assertExists('projects/lama.png');
    }

    public function test_centang_hapus_gambar_mengosongkan_gambar_dan_menghapus_berkas(): void
    {
        Storage::disk('public')->put('projects/lama.png', 'isi-lama');
        $project = $this->makeProject(['image' => 'projects/lama.png']);

        $this->asAdmin()
            ->put(route('admin.projects.update', $project), $this->data([
                'title' => 'Proyek Lama',
                'remove_image' => '1',
            ]));

        $this->assertNull($project->fresh()->image);
        Storage::disk('public')->assertMissing('projects/lama.png');
    }

    public function test_gambar_baru_lebih_diutamakan_daripada_centang_hapus(): void
    {
        Storage::disk('public')->put('projects/lama.png', 'isi-lama');
        $project = $this->makeProject(['image' => 'projects/lama.png']);

        $this->asAdmin()
            ->put(route('admin.projects.update', $project), $this->data([
                'title' => 'Proyek Lama',
                'remove_image' => '1',
                'image' => $this->pngFile('baru.png'),
            ]));

        $project->refresh();

        $this->assertNotNull($project->image);
        Storage::disk('public')->assertExists($project->image);
        Storage::disk('public')->assertMissing('projects/lama.png');
    }

    public function test_validasi_gagal_tidak_mengubah_gambar_dan_tidak_menyimpan_berkas_baru(): void
    {
        Storage::disk('public')->put('projects/lama.png', 'isi-lama');
        $project = $this->makeProject(['image' => 'projects/lama.png']);

        $this->asAdmin()
            ->put(route('admin.projects.update', $project), $this->data([
                'title' => '',
                'image' => $this->pngFile('baru.png'),
            ]))
            ->assertSessionHasErrors('title');

        $this->assertSame('projects/lama.png', $project->fresh()->image);
        $this->assertSame(['projects/lama.png'], Storage::disk('public')->allFiles());
    }

    public function test_proyek_dihapus_beserta_gambar_unggahannya(): void
    {
        Storage::disk('public')->put('projects/lama.png', 'isi-lama');
        $project = $this->makeProject(['image' => 'projects/lama.png']);

        $this->asAdmin()
            ->delete(route('admin.projects.destroy', $project))
            ->assertRedirect(route('admin.projects.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        Storage::disk('public')->assertMissing('projects/lama.png');
    }

    public function test_gambar_bawaan_tidak_ikut_terhapus_saat_proyek_dihapus(): void
    {
        Storage::disk('public')->put('images/bawaan.png', 'isi-bawaan');
        $project = $this->makeProject(['image' => 'images/bawaan.png']);

        $this->asAdmin()->delete(route('admin.projects.destroy', $project));

        $this->assertDatabaseMissing('projects', ['id' => $project->id]);
        Storage::disk('public')->assertExists('images/bawaan.png');
    }

    public function test_proyek_yang_tidak_ada_menghasilkan_404(): void
    {
        $this->asAdmin();

        $this->get('/admin/projects/9999/edit')->assertNotFound();
        $this->put('/admin/projects/9999', $this->data())->assertNotFound();
        $this->delete('/admin/projects/9999')->assertNotFound();
    }

    public function test_tamu_tidak_bisa_menyimpan_proyek_atau_mengunggah_berkas(): void
    {
        $this->post(route('admin.projects.store'), $this->data(['image' => $this->pngFile()]))
            ->assertRedirect(route('login'));

        $this->assertDatabaseCount('projects', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
}