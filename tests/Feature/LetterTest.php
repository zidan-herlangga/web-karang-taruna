<?php

namespace Tests\Feature;

use App\Models\Letter;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LetterTest extends TestCase
{
    use DatabaseTransactions;

    public function test_edit_surat_terbit_tanpa_jenis_dan_tanggal_berhasil(): void
    {
        $admin = User::query()->where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();

        $letter = Letter::create([
            'type' => 'undangan',
            'subject' => 'Undangan Rapat',
            'recipient_name' => 'Kepala Desa Wukirsari',
            'letter_date' => '2026-08-20',
            'body' => '<p>Hadir tepat waktu.</p>',
            'status' => 'terbit',
            'number' => '001/KT-TM/UND/VIII/2026',
            'sequence' => 1,
            'number_year' => 2026,
        ]);

        // Form men-disable jenis & tanggal, sehingga tidak ikut terkirim.
        $this->actingAs($admin)
            ->from(route('admin.surat.edit', $letter))
            ->put(route('admin.surat.update', $letter), [
                'subject' => 'Undangan Rapat Pleno',
                'recipient_name' => 'Kepala Desa Wukirsari',
                'body' => '<p>Mohon hadir.</p>',
            ])
            ->assertRedirect(route('admin.surat.index'))
            ->assertSessionHasNoErrors();

        $letter->refresh();
        $this->assertSame('Undangan Rapat Pleno', $letter->subject);
        $this->assertSame('undangan', $letter->type);
        $this->assertSame('2026-08-20', $letter->letter_date->toDateString());
    }

    public function test_jenis_dan_tanggal_surat_terbit_tidak_bisa_diubah(): void
    {
        $admin = User::query()->where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();

        $letter = Letter::create([
            'type' => 'undangan',
            'subject' => 'Undangan Rapat',
            'recipient_name' => 'Kepala Desa Wukirsari',
            'letter_date' => '2026-08-20',
            'body' => '<p>Hadir tepat waktu.</p>',
            'status' => 'terbit',
            'number' => '001/KT-TM/UND/VIII/2026',
            'sequence' => 1,
            'number_year' => 2026,
        ]);

        $this->actingAs($admin)
            ->put(route('admin.surat.update', $letter), [
                'type' => 'permohonan',
                'subject' => 'Undangan Rapat Pleno',
                'recipient_name' => 'Kepala Desa Wukirsari',
                'letter_date' => '2025-01-01',
                'body' => '<p>Mohon hadir.</p>',
            ])
            ->assertRedirect(route('admin.surat.index'))
            ->assertSessionHasNoErrors();

        $letter->refresh();
        $this->assertSame('undangan', $letter->type);
        $this->assertSame('2026-08-20', $letter->letter_date->toDateString());
    }

    public function test_publish_mengeluarkan_nomor_surat(): void
    {
        $admin = User::query()->where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();

        // Nomor berikutnya dihitung relatif terhadap arsip yang sudah ada
        // (database uji memakai berkas SQLite yang sama dengan development).
        $year = now()->year;
        $next = (int) Letter::query()
            ->where('type', 'undangan')
            ->where('number_year', $year)
            ->max('sequence') + 1;

        $letter = Letter::create([
            'type' => 'undangan',
            'subject' => 'Undangan Lomba',
            'recipient_name' => 'Warga Dusun',
            'letter_date' => now()->toDateString(),
            'body' => '<p>Undangan.</p>',
        ]);

        $this->actingAs($admin)
            ->post(route('admin.surat.publish', $letter))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $letter->refresh();
        $this->assertSame('terbit', $letter->status);
        $this->assertNotNull($letter->number);
        $this->assertSame(
            sprintf('%03d/KT-TM/UND/%s/%d', $next, Letter::romanMonth(now()->month), $year),
            $letter->number
        );
    }

    public function test_pdf_draft_dapat_diunduh(): void
    {
        $admin = User::query()->where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();

        $letter = Letter::create([
            'type' => 'keterangan',
            'subject' => 'Surat Keterangan Aktif',
            'recipient_name' => 'Panitia Lomba',
            'letter_date' => '2026-08-20',
            'body' => '<p>Bersama ini menyatakan.</p>',
        ]);

        $response = $this->actingAs($admin)->get(route('admin.surat.pdf', $letter));

        $response->assertOk();
        $this->assertStringStartsWith('application/pdf', $response->headers->get('Content-Type'));
        $this->assertSame("attachment; filename=\"Surat-Draft-{$letter->id}.pdf\"", $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_pdf_surat_terbit_memakai_nomor_sebagai_nama_file(): void
    {
        $admin = User::query()->where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();

        $letter = Letter::create([
            'type' => 'undangan',
            'subject' => 'Undangan Rapat Pleno',
            'recipient_name' => 'Kepala Desa Wukirsari',
            'letter_date' => '2026-08-20',
            'body' => '<p>Mohon hadir.</p>',
            'status' => 'terbit',
            'number' => '001/KT-TM/UND/VIII/2026',
            'sequence' => 1,
            'number_year' => 2026,
        ]);

        $response = $this->actingAs($admin)->get(route('admin.surat.pdf', $letter));

        $response->assertOk();
        $this->assertSame('attachment; filename="Surat-001-KT-TM-UND-VIII-2026.pdf"', $response->headers->get('Content-Disposition'));
        $this->assertStringStartsWith('%PDF', $response->getContent());
    }

    public function test_label_ukuran_kertas_sesuai_standar(): void
    {
        $options = Setting::paperSizeOptions();

        $this->assertSame('A4 (21 × 29,7 cm)', $options['a4']);
        $this->assertSame('F4 / Folio (21 × 33 cm)', $options['f4']);
        $this->assertSame('Quarto (21,5 × 27,5 cm)', $options['quarto']);
        $this->assertSame('Letter (21,59 × 27,94 cm)', $options['letter']);
        $this->assertSame('Legal (21,59 × 35,56 cm)', $options['legal']);
        $this->assertSame('A3 (29,7 × 42 cm)', $options['a3']);
    }

    public function test_pdf_mendukung_semua_ukuran_kertas(): void
    {
        $admin = User::query()->where('role', User::ROLE_SUPER_ADMIN)->firstOrFail();

        $letter = Letter::create([
            'type' => 'umum',
            'subject' => 'Surat Umum',
            'recipient_name' => 'Warga',
            'letter_date' => '2026-08-25',
            'body' => '<p>Isi surat.</p>',
        ]);

        foreach (array_keys(Setting::PAPER_SIZES) as $size) {
            Setting::current()->update(['paper_size' => $size]);

            $response = $this->actingAs($admin)->get(route('admin.surat.pdf', $letter));

            $response->assertOk();
            $this->assertStringStartsWith('%PDF', $response->getContent(), "Ukuran {$size} gagal dirender.");
        }
    }
}
