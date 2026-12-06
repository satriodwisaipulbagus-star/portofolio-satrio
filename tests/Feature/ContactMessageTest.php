<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    private function valid(array $overrides = []): array
    {
        return $overrides + [
            'name' => 'Budi',
            'email' => 'budi@contoh.com',
            'subject' => 'Halo Dunia',
            'message' => 'Pesan percobaan yang cukup panjang.',
        ];
    }

    private function makeMessage(array $overrides = []): ContactMessage
    {
        return ContactMessage::create($this->valid($overrides));
    }

    private function admin(): User
    {
        return User::factory()->create();
    }

    // ===== Formulir publik =====

    public function test_pesan_valid_tersimpan_ke_database(): void
    {
        $this->post('/contact', $this->valid())
            ->assertRedirect(route('home') . '#contact')
            ->assertSessionHas('status');

        $this->assertDatabaseCount('contact_messages', 1);
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Budi',
            'email' => 'budi@contoh.com',
            'subject' => 'Halo Dunia',
            'read_at' => null,
        ]);
    }

    public function test_pesan_tidak_valid_ditolak_dan_tidak_disimpan(): void
    {
        $this->post('/contact', [])
            ->assertRedirect(route('home') . '#contact')
            ->assertSessionHasErrors(['name', 'email', 'subject', 'message']);

        $this->post('/contact', $this->valid(['email' => 'abc']))->assertSessionHasErrors('email');
        $this->post('/contact', $this->valid(['message' => 'halo']))->assertSessionHasErrors('message');
        $this->post('/contact', $this->valid(['name' => str_repeat('a', 101)]))->assertSessionHasErrors('name');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_pesan_dari_bot_honeypot_tidak_disimpan(): void
    {
        $this->post('/contact', $this->valid(['website' => 'http://spam.example']))
            ->assertRedirect(route('home') . '#contact')
            ->assertSessionHas('status');

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_pengunjung_tidak_bisa_menandai_pesannya_sudah_dibaca(): void
    {
        $this->post('/contact', $this->valid(['read_at' => now()->toDateTimeString()]));

        $this->assertNull(ContactMessage::first()->read_at);
    }

    public function test_pengiriman_dibatasi_lima_kali_per_sepuluh_menit(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post('/contact', $this->valid())->assertRedirect();
        }

        $this->post('/contact', $this->valid())->assertStatus(429);

        $this->assertDatabaseCount('contact_messages', 5);
    }

    // ===== Pesan di dashboard admin =====

    public function test_membaca_pesan_otomatis_menandai_sudah_dibaca(): void
    {
        $message = $this->makeMessage();
        $this->assertNull($message->read_at);

        $this->actingAs($this->admin())
            ->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertSee('Halo Dunia');

        $this->assertNotNull($message->fresh()->read_at);
    }

    public function test_isi_pesan_ditampilkan_sebagai_teks_bukan_html(): void
    {
        $message = $this->makeMessage([
            'subject' => '<script>alert(1)</script>',
            'message' => 'Teks <img src=x onerror=alert(1)>',
        ]);

        $this->actingAs($this->admin())
            ->get(route('admin.messages.show', $message))
            ->assertOk()
            ->assertDontSee('<script>alert(1)</script>', false)
            ->assertDontSee('<img src=x onerror=alert(1)>', false)
            ->assertSee('&lt;script&gt;alert(1)&lt;/script&gt;', false);
    }

    public function test_pesan_bisa_ditandai_belum_dibaca(): void
    {
        $message = $this->makeMessage();
        $message->forceFill(['read_at' => now()])->save();

        $this->actingAs($this->admin())
            ->patch(route('admin.messages.unread', $message))
            ->assertRedirect(route('admin.messages.index'))
            ->assertSessionHas('status');

        $this->assertNull($message->fresh()->read_at);
    }

    public function test_filter_belum_dibaca_hanya_menampilkan_pesan_belum_dibaca(): void
    {
        $this->makeMessage(['name' => 'Pengirim Satu']);
        $read = $this->makeMessage(['name' => 'Pengirim Dua']);
        $read->forceFill(['read_at' => now()])->save();

        $this->actingAs($this->admin())
            ->get(route('admin.messages.index', ['filter' => 'unread']))
            ->assertOk()
            ->assertSee('Pengirim Satu')
            ->assertDontSee('Pengirim Dua');
    }

    public function test_daftar_pesan_dibagi_per_sepuluh(): void
    {
        foreach (range(1, 12) as $n) {
            $this->makeMessage(['name' => 'Penguji ' . $n, 'subject' => 'Subjek ' . $n]);
        }

        $this->actingAs($this->admin())
            ->get(route('admin.messages.index'))
            ->assertOk()
            ->assertSee('Penguji 12')
            ->assertDontSee('Penguji 1<', false);

        $this->actingAs($this->admin())
            ->get(route('admin.messages.index', ['page' => 2]))
            ->assertOk()
            ->assertSee('Penguji 1');
    }

    public function test_pesan_bisa_dihapus(): void
    {
        $message = $this->makeMessage();

        $this->actingAs($this->admin())
            ->delete(route('admin.messages.destroy', $message))
            ->assertRedirect(route('admin.messages.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('contact_messages', ['id' => $message->id]);
    }

    public function test_pesan_yang_tidak_ada_menghasilkan_404(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/messages/9999')
            ->assertNotFound();
    }
}