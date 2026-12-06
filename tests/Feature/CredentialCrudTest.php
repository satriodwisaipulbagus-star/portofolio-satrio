<?php

namespace Tests\Feature;

use App\Models\Award;
use App\Models\Certificate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CredentialCrudTest extends TestCase
{
    use RefreshDatabase;

    /** Certificates dan Awards memakai kode yang sama, jadi diuji bersamaan. */
    private function kinds(): array
    {
        return [
            'certificates' => [Certificate::class, 'certificates', 'admin.certificates'],
            'awards' => [Award::class, 'awards', 'admin.awards'],
        ];
    }

    private function asAdmin(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    public function test_tamu_dialihkan_ke_halaman_login(): void
    {
        foreach ($this->kinds() as [, , $route]) {
            $this->get(route($route . '.index'))->assertRedirect(route('login'));
        }
    }

    public function test_data_valid_tersimpan_dengan_urutan_otomatis(): void
    {
        $this->asAdmin();

        foreach ($this->kinds() as [$model, $table, $route]) {
            $model::create(['title' => 'Lama', 'sort_order' => 5]);

            $this->post(route($route . '.store'), [
                'title' => 'Juara Satu',
                'issuer' => 'Kampus',
                'year' => '2026',
                'sort_order' => '',
            ])->assertRedirect(route($route . '.index'))->assertSessionHas('status');

            $this->assertDatabaseHas($table, [
                'title' => 'Juara Satu',
                'issuer' => 'Kampus',
                'year' => '2026',
                'sort_order' => 6,
            ]);
        }
    }

    public function test_judul_wajib_diisi_dan_ada_batas_panjang(): void
    {
        $this->asAdmin();

        foreach ($this->kinds() as [, $table, $route]) {
            $this->post(route($route . '.store'), [])
                ->assertSessionHasErrors(['title' => 'Judul wajib diisi.']);

            $this->post(route($route . '.store'), ['title' => str_repeat('a', 121)])
                ->assertSessionHasErrors('title');

            $this->assertDatabaseCount($table, 0);
        }
    }

    public function test_data_bisa_diperbarui_dan_urutan_dipertahankan(): void
    {
        $this->asAdmin();

        foreach ($this->kinds() as [$model, , $route]) {
            $item = $model::create(['title' => 'Awal', 'sort_order' => 4]);

            $this->put(route($route . '.update', $item->id), ['title' => 'Berubah', 'year' => '2025'])
                ->assertRedirect(route($route . '.index'));

            $this->assertDatabaseHas($item->getTable(), [
                'id' => $item->id,
                'title' => 'Berubah',
                'year' => '2025',
                'sort_order' => 4,
            ]);
        }
    }

    public function test_data_bisa_dihapus(): void
    {
        $this->asAdmin();

        foreach ($this->kinds() as [$model, $table, $route]) {
            $item = $model::create(['title' => 'Hapus saya']);

            $this->delete(route($route . '.destroy', $item->id))
                ->assertRedirect(route($route . '.index'));

            $this->assertDatabaseMissing($table, ['id' => $item->id]);
        }
    }

    public function test_data_yang_tidak_ada_menghasilkan_404(): void
    {
        $this->asAdmin();

        $this->get('/admin/certificates/9999/edit')->assertNotFound();
        $this->get('/admin/awards/9999/edit')->assertNotFound();
        $this->delete('/admin/awards/9999')->assertNotFound();
    }

    public function test_data_tampil_di_halaman_publik(): void
    {
        Certificate::create(['title' => 'Sertifikat Laravel', 'issuer' => 'Dicoding', 'year' => '2026']);
        Award::create(['title' => 'Juara Lomba Web']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sertifikat Laravel')
            ->assertSee('Dicoding')
            ->assertSee('Juara Lomba Web')
            ->assertDontSee('Belum ada sertifikat yang ditampilkan.')
            ->assertDontSee('Belum ada penghargaan yang ditampilkan.');
    }

    public function test_pesan_kosong_tampil_jika_belum_ada_data(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Belum ada sertifikat yang ditampilkan.')
            ->assertSee('Belum ada penghargaan yang ditampilkan.');
    }
}
