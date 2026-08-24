<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RoleAccessTest extends TestCase
{
    use DatabaseTransactions;

    public function test_super_admin_has_full_access(): void
    {
        $admin = User::query()->where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();

        $this->actingAs($admin)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Kelola Akun')
            ->assertSee('Pengaturan Situs')
            ->assertSee('Arsip Surat')
            ->assertSee('Buku Kas');

        $this->get(route('admin.settings.edit'))->assertOk();
        $this->get(route('admin.akun-pengguna.index'))->assertOk();
        $this->get(route('admin.surat.index'))->assertOk();
        $this->get(route('admin.kas.index'))->assertOk();
        $this->get(route('admin.artikel.index'))->assertOk();
    }

    public function test_sekretaris_only_sees_secretariat_menus(): void
    {
        $sekretaris = User::query()->where('role', User::ROLE_SEKRETARIS)->firstOrFail();

        $this->actingAs($sekretaris)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Arsip Surat')
            ->assertDontSee('Buku Kas')
            ->assertDontSee('Artikel Blog')
            ->assertDontSee('Pengaturan Situs');

        $this->get(route('admin.surat.index'))->assertOk();
        $this->get(route('admin.pendaftarans.index'))->assertOk();
        $this->get(route('admin.kas.index'))->assertForbidden();
        $this->get(route('admin.artikel.index'))->assertForbidden();
        $this->get(route('admin.settings.edit'))->assertForbidden();
    }

    public function test_dokumentasi_only_sees_content_menus(): void
    {
        $dokumentasi = User::query()->where('role', User::ROLE_DOKUMENTASI)->firstOrFail();

        $this->actingAs($dokumentasi)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Artikel Blog')
            ->assertSee('Galeri')
            ->assertDontSee('Arsip Surat')
            ->assertDontSee('Buku Kas')
            ->assertDontSee('Kelola Akun');

        $this->get(route('admin.artikel.index'))->assertOk();
        $this->get(route('admin.galeri.index'))->assertOk();
        $this->get(route('admin.surat.index'))->assertForbidden();
        $this->get(route('admin.kas.index'))->assertForbidden();
        $this->get(route('admin.pendaftarans.index'))->assertForbidden();
    }

    public function test_bendahara_only_sees_kas_menu(): void
    {
        $bendahara = User::query()->where('role', User::ROLE_BENDAHARA)->firstOrFail();

        $this->actingAs($bendahara)->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Saldo Kas')
            ->assertDontSee('Artikel Blog')
            ->assertDontSee('Arsip Surat')
            ->assertDontSee('Pesan Terbaru');

        $this->get(route('admin.kas.index'))->assertOk();
        $this->get(route('admin.surat.index'))->assertForbidden();
        $this->get(route('admin.program.index'))->assertForbidden();
        $this->get(route('admin.messages.index'))->assertForbidden();
    }
}
