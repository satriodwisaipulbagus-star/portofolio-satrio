<?php

namespace Tests\Feature;

use App\Models\Skill;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillCrudTest extends TestCase
{
    use RefreshDatabase;

    private function makeSkill(array $overrides = []): Skill
    {
        return Skill::create($overrides + [
            'name' => 'PHP',
            'category' => 'Backend & Database',
            'level' => 70,
            'sort_order' => 1,
        ]);
    }

    private function data(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Python',
            'category' => 'Tools',
            'level' => 60,
            'sort_order' => '',
        ];
    }

    private function asAdmin(): static
    {
        return $this->actingAs(User::factory()->create());
    }

    public function test_daftar_skill_menampilkan_semua_skill(): void
    {
        $this->makeSkill(['name' => 'Laravel', 'sort_order' => 1]);
        $this->makeSkill(['name' => 'MySQL', 'sort_order' => 2]);

        $this->asAdmin()
            ->get(route('admin.skills.index'))
            ->assertOk()
            ->assertSee('Laravel')
            ->assertSee('MySQL');
    }

    public function test_skill_valid_tersimpan_dengan_urutan_otomatis(): void
    {
        $this->makeSkill(['sort_order' => 5]);

        $this->asAdmin()
            ->post(route('admin.skills.store'), $this->data())
            ->assertRedirect(route('admin.skills.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('skills', [
            'name' => 'Python',
            'category' => 'Tools',
            'level' => 60,
            'sort_order' => 6,
        ]);
    }

    public function test_skill_baru_langsung_tampil_di_halaman_publik(): void
    {
        $this->asAdmin()->post(route('admin.skills.store'), $this->data(['name' => 'Rust']));

        $this->get('/')->assertOk()->assertSee('Rust');
    }

    public function test_input_skill_tidak_valid_ditolak(): void
    {
        $this->asAdmin();

        $cases = [
            'kosong' => [[], ['name', 'category', 'level']],
            'level terlalu besar' => [$this->data(['level' => 101]), ['level']],
            'level negatif' => [$this->data(['level' => -1]), ['level']],
            'level bukan angka' => [$this->data(['level' => 'abc']), ['level']],
            'level desimal' => [$this->data(['level' => '50.5']), ['level']],
            'kategori palsu' => [$this->data(['category' => 'Palsu']), ['category']],
            'nama terlalu panjang' => [$this->data(['name' => str_repeat('a', 51)]), ['name']],
            'urutan negatif' => [$this->data(['sort_order' => -1]), ['sort_order']],
        ];

        foreach ($cases as $label => [$payload, $errors]) {
            $this->post(route('admin.skills.store'), $payload)
                ->assertSessionHasErrors($errors);
        }

        $this->assertDatabaseCount('skills', 0);
    }

    public function test_nama_kembar_ditolak_di_kategori_sama_tetapi_boleh_di_kategori_lain(): void
    {
        $this->makeSkill(['name' => 'Git', 'category' => 'Tools']);
        $this->asAdmin();

        $this->post(route('admin.skills.store'), $this->data(['name' => 'Git', 'category' => 'Tools']))
            ->assertSessionHasErrors('name');
        $this->assertDatabaseCount('skills', 1);

        $this->post(route('admin.skills.store'), $this->data(['name' => 'Git', 'category' => 'Frontend']))
            ->assertSessionHasNoErrors();
        $this->assertDatabaseCount('skills', 2);
    }

    public function test_form_edit_terisi_data_skill(): void
    {
        $skill = $this->makeSkill(['name' => 'Laravel', 'level' => 70]);

        $this->asAdmin()
            ->get(route('admin.skills.edit', $skill))
            ->assertOk()
            ->assertSee('value="Laravel"', false)
            ->assertSee('value="70"', false);
    }

    public function test_skill_bisa_diperbarui_dan_urutan_dipertahankan(): void
    {
        $skill = $this->makeSkill(['sort_order' => 4]);

        $this->asAdmin()
            ->put(route('admin.skills.update', $skill), $this->data([
                'name' => 'PHP 8',
                'category' => 'Backend & Database',
                'level' => 75,
            ]))
            ->assertRedirect(route('admin.skills.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('skills', [
            'id' => $skill->id,
            'name' => 'PHP 8',
            'level' => 75,
            'sort_order' => 4,
        ]);
    }

    public function test_menyimpan_tanpa_mengubah_nama_tidak_dianggap_kembar(): void
    {
        $skill = $this->makeSkill(['name' => 'PHP', 'category' => 'Backend & Database']);

        $this->asAdmin()
            ->put(route('admin.skills.update', $skill), $this->data([
                'name' => 'PHP',
                'category' => 'Backend & Database',
                'level' => 80,
            ]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('admin.skills.index'));
    }

    public function test_perubahan_tidak_boleh_menyamai_skill_lain_di_kategori_sama(): void
    {
        $this->makeSkill(['name' => 'PHP', 'category' => 'Backend & Database']);
        $kedua = $this->makeSkill(['name' => 'Laravel', 'category' => 'Backend & Database', 'sort_order' => 2]);

        $this->asAdmin()
            ->put(route('admin.skills.update', $kedua), $this->data([
                'name' => 'PHP',
                'category' => 'Backend & Database',
            ]))
            ->assertSessionHasErrors('name');

        $this->assertDatabaseHas('skills', ['id' => $kedua->id, 'name' => 'Laravel']);
    }

    public function test_skill_bisa_dihapus(): void
    {
        $skill = $this->makeSkill();

        $this->asAdmin()
            ->delete(route('admin.skills.destroy', $skill))
            ->assertRedirect(route('admin.skills.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('skills', ['id' => $skill->id]);
    }

    public function test_skill_yang_tidak_ada_menghasilkan_404(): void
    {
        $this->asAdmin();

        $this->get('/admin/skills/9999/edit')->assertNotFound();
        $this->put('/admin/skills/9999', $this->data())->assertNotFound();
        $this->delete('/admin/skills/9999')->assertNotFound();
    }

    public function test_pesan_validasi_berbahasa_indonesia(): void
    {
        $this->asAdmin()
            ->post(route('admin.skills.store'), [])
            ->assertSessionHasErrors([
                'name' => 'Nama wajib diisi.',
                'category' => 'Kategori wajib diisi.',
                'level' => 'Level wajib diisi.',
            ]);

        $this->post(route('admin.skills.store'), $this->data(['level' => 101]))
            ->assertSessionHasErrors(['level' => 'Level harus antara 0 sampai 100.']);
    }
}