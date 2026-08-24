<?php

namespace Database\Seeders;

use App\Models\Agenda;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Gallery;
use App\Models\KasTransaction;
use App\Models\Member;
use App\Models\Message;
use App\Models\Post;
use App\Models\Program;
use App\Models\Setting;
use App\Models\Stat;
use App\Models\Testimonial;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $u = fn (string $id, int $w = 900) => "https://images.unsplash.com/photo-{$id}?q=80&w={$w}&auto=format&fit=crop";

        $admin = User::query()->updateOrCreate(
            ['email' => 'zidanherlangga24@gmail.com'],
            ['name' => 'Administrator', 'password' => Hash::make('password'), 'role' => User::ROLE_SUPER_ADMIN]
        );

        foreach ([
            ['Sekretaris UKKT 01', 'sekretaris@ukkt01.test', User::ROLE_SEKRETARIS],
            ['Dokumentasi UKKT 01', 'dokumentasi@ukkt01.test', User::ROLE_DOKUMENTASI],
            ['Bendahara UKKT 01', 'bendahara@ukkt01.test', User::ROLE_BENDAHARA],
        ] as [$roleName, $roleEmail, $roleValue]) {
            User::query()->updateOrCreate(
                ['email' => $roleEmail],
                ['name' => $roleName, 'password' => Hash::make('password'), 'role' => $roleValue]
            );
        }

        if (KasTransaction::query()->count() === 0) {
            $bendaharaId = User::whereEmail('bendahara@ukkt001.test')->value('id');

            foreach ([
                [KasTransaction::TYPE_MASUK, 750000, 'Donasi warga kegiatan HUT RI ke-81', 'Donasi sukarela', '2026-08-10'],
                [KasTransaction::TYPE_KELUAR, 400000, 'Sewa sound system pentas seni', 'INV-2026-0812', '2026-08-12'],
                [KasTransaction::TYPE_MASUK, 320000, 'Hasil penjualan bank sampah Agustus', 'Bank sampah RW 01', '2026-08-15'],
                [KasTransaction::TYPE_KELUAR, 150000, 'Konsumsi rapat koordinasi panitia', null, '2026-08-18'],
                [KasTransaction::TYPE_MASUK, 500000, 'Bantuan dana kegiatan dari Pak RT 02', null, '2026-08-20'],
            ] as [$type, $amount, $description, $reference, $date]) {
                KasTransaction::create([
                    'user_id' => $bendaharaId,
                    'type' => $type,
                    'amount' => $amount,
                    'description' => $description,
                    'reference' => $reference,
                    'transaction_date' => $date,
                ]);
            }
        }


        Setting::query()->updateOrCreate(['id' => 1], [
            'site_name'     => 'Unit Kerja Karang Taruna (UKKT) 001',
            'tagline'       => 'Wadah Generasi Muda RW 01 Kelurahan Duren Jaya',
            'hero_title'    => 'Berkarya, tumbuh, dan *mengabdi* untuk lingkungan sendiri.',
            'hero_subtitle' => 'UKKT 001 adalah wadah bagi pemuda-pemudi RW 01 Kelurahan Duren Jaya, Kecamatan Bekasi Timur — aktif bergerak di bidang sosial, kepemudaan, olahraga, seni budaya, hingga pemberdayaan warga.',
            'about_title'   => 'Ruang Kolaborasi & Pengembangan Pemuda Duren Jaya.',
            'about_text'    => 'Lebih dari sekadar organisasi, kami adalah ruang belajar memimpin, berkreasi, dan berkontribusi nyata bagi lingkungan. Dari kegiatan gotong royong, peringatan hari besar nasional, kepanitiaan warga, hingga program kepemudaan — semua digerakkan oleh pemuda, untuk warga.',
            'address'       => 'Kantor Sekretariat RW 001, Jl. Prof. Moh. Yamin, Gg. Karya III, Kel. Duren Jaya, Kec. Bekasi Timur, Kota Bekasi 17111',
            'email'         => 'ukkt001.durenjaya@gmail.com',
            'phone'         => '+62 812-3456-7890',
            'instagram'     => 'https://instagram.com/karangtarunarw01',
            'tiktok'        => 'https://tiktok.com/@karangtarunarw01',
            'youtube'       => 'https://youtube.com/@karangtarunarw01',
            'est_year'      => '2004',
            'map_embed_url' => 'https://www.openstreetmap.org/export/embed.html?bbox=107.0100%2C-6.2500%2C107.0300%2C-6.2300&layer=mapnik',
        ]);

        // Daftar Kategori Terpadu (Program, Post, & Galeri)
        foreach ([
            ['Olahraga', 'olahraga', 1],
            ['Seni & Budaya', 'seni-budaya', 2],
            ['Pendidikan', 'pendidikan', 3],
            ['Sosial', 'sosial', 4],
            ['Keagamaan', 'keagamaan', 5],
            ['Lingkungan', 'lingkungan', 6],
            ['Organisasi', 'organisasi', 7],
            ['UMKM & Ekonomi Kreatif', 'umkm', 8],
            ['Humas & Kemitraan', 'humas', 9],
            ['Logistik & Perlengkapan', 'logistik', 10],
            ['Dokumentasi & Media', 'dokumentasi', 11],
        ] as [$name, $slug, $order]) {
            Category::query()->updateOrCreate(
                ['slug' => $slug],
                ['name' => $name, 'sort_order' => $order]
            );
        }

        if (Stat::query()->count() === 0) {
            foreach ([
                ['Anggota Aktif', 25, '+', 1],
                ['Kegiatan / Tahun', 10, '+', 2],
                ['Prestasi Diraih', 4, '', 3],
                ['Divisi Kerja', 7, '', 4],
            ] as [$label, $target, $suffix, $sortOrder]) {
                Stat::query()->create([
                    'label'      => $label,
                    'target'     => $target,
                    'suffix'     => $suffix,
                    'sort_order' => $sortOrder,
                ]);
            }
        }

        // Helper untuk mendapatkan ID kategori secara aman
        $cat = function (string $slug) {
            return Category::query()->firstOrCreate(
                ['slug' => $slug],
                ['name' => Str::headline($slug), 'sort_order' => 99]
            )->id;
        };

        // Seeder Program Kerja UKKT 001 Duren Jaya (idempotent per slug)
        foreach ([
            [
                'category_id'   => $cat('olahraga'),
                'title'         => 'Turnamen Olahraga RW 001',
                'description'   => 'Kompetisi olahraga antar-RT di lingkungan RW 01 (Futsal, Bulu Tangkis, dan Tenis Meja). Diselenggarakan untuk mempererat silaturahmi warga serta menjaring bibit atlet muda tingkat Kelurahan Duren Jaya.',
                'image'         => $u('1461896836934-ffe607ba8211'),
                'schedule_text' => 'Latihan Rutin: Rabu & Jumat, 16.30 WIB',
                'sort_order'    => 1,
            ],
            [
                'category_id'   => $cat('seni-budaya'),
                'title'         => 'Sanggar Kreatif Berkarya',
                'description'   => 'Wadah pengembangan minat bakat seni musik, tari kontemporer, dan teater pemuda. Mengisi panggung apresiasi seni warga serta perayaan malam puncak peringatan HUT RI.',
                'image'         => $u('1470225620780-dba8ba36b745'),
                'schedule_text' => 'Latihan: Selasa & Sabtu, 19.30 WIB',
                'sort_order'    => 2,
            ],
            [
                'category_id'   => $cat('pendidikan'),
                'title'         => 'Bimbel Sahabat Belajar',
                'description'   => 'Bimbingan belajar dan literasi digital gratis bagi anak-anak tingkat SD–SMP di lingkungan RW 01, dimentori langsung oleh rekan-rekan mahasiswa Karang Taruna.',
                'image'         => $u('1503676260728-1c00da094a0b'),
                'schedule_text' => 'Kelas: Sabtu & Minggu, 09.00 WIB',
                'sort_order'    => 3,
            ],
            [
                'category_id'   => $cat('sosial'),
                'title'         => 'UKKT 001 Peduli Sesama',
                'description'   => 'Program aksi tanggap sosial mencakup bakti sosial triwulan, donor darah rutin, santunan anak yatim & lansia dhuafa, serta posko bantuan darurat warga.',
                'image'         => $u('1488521787991-ed7bbaae773c'),
                'schedule_text' => 'Aksi: Pekan ke-3 setiap bulan',
                'sort_order'    => 4,
            ],
            [
                'category_id'   => $cat('keagamaan'),
                'title'         => 'Kajian Remaja & PHBI',
                'description'   => 'Kajian pemuda tematik, gotong royong musala/masjid di sekitar RW 01, pengelolaan takbiran menyambut hari raya, serta peringatan hari besar Islam bersama warga.',
                'image'         => $u('1564769625905-50e93615e769'),
                'schedule_text' => 'Kajian: Ahad Ba’da Maghrib',
                'sort_order'    => 5,
            ],
            [
                'category_id'   => $cat('lingkungan'),
                'title'         => 'Gerakan RW 001 Bersih & Asri',
                'description'   => 'Kerja bakti pembersihan saluran drainase, penataan gang hijau di Gang Karya III, serta inisiasi bank sampah pilah untuk kas pemuda dan pemberdayaan lingkungan.',
                'image'         => $u('1441974231531-c6227db76b6e'),
                'schedule_text' => 'Kerja Bakti: Minggu Pertama, 07.00 WIB',
                'sort_order'    => 6,
            ],
        ] as $program) {
            Program::query()->updateOrCreate(
                ['slug' => Str::slug($program['title'])],
                $program
            );
        }

        $this->seedPosts($admin);

        $seedAgendas = Agenda::query()->count() === 0;

        foreach ([
            [
                'title'      => 'Lomba Cerdas Cermat & Kreativitas Antar-RT',
                'event_date' => '2026-08-17',
                'time_text'  => '08.00 WIB — selesai',
                'location'   => 'Kantor Sekretariat RW 001 Duren Jaya',
            ],
            [
                'title'      => 'Pentas Seni & Malam Apresiasi Pemuda 2026',
                'event_date' => '2026-08-24',
                'time_text'  => '19.30 WIB — selesai',
                'location'   => 'Lapangan Utama RW 001',
            ],
            [
                'title'      => 'Aksi Donor Darah & Cek Kesehatan Gratis',
                'event_date' => '2026-08-31',
                'time_text'  => '08.30 WIB — 12.00 WIB',
                'location'   => 'Posyandu / Balai Warga RW 001',
            ],
            [
                'title'      => 'Pelatihan Digital Marketing & Branding UMKM RW 01',
                'event_date' => '2026-09-07',
                'time_text'  => '13.00 WIB — 16.00 WIB',
                'location'   => 'Aula Pertemuan RW 001 Duren Jaya',
            ],
        ] as $agendaData) {
            if ($seedAgendas) {
                Agenda::query()->create($agendaData);
            }
        }

        $gal = [
            ['olahraga', 'Final Turnamen Olahraga Antar-RT', '1461896836934-ffe607ba8211'],
            ['seni-budaya', 'Penampilan Akustik Sanggar Kreatif', '1459749411175-04bf5292ceea'],
            ['sosial', 'Penyaluran Sembako Berkah Ramadhan', '1593113598332-cd288d649433'],
            ['organisasi', 'Rapat Kerja & Capacity Building UKKT 001', '1529156069898-49953e39b3ac'],
            ['olahraga', 'Jalan Sehat Bersama Warga RW 001', '1552674605-db6ffd4facb5'],
            ['keagamaan', 'Pawai Takbir Idulfitri Remaja RW 01', '1519823551278-64ac92734fb1'],
            ['organisasi', 'Temu Akrab & Silaturahmi Anggota Baru', '1522071820081-009f0129c71c'],
            ['seni-budaya', 'Panggung Apresiasi Seni RW 001', '1517457373958-b7bdd4587205'],
            ['olahraga', 'Sesi Latihan Bulu Tangkis & Tenis Meja', '1546519638-68e109498ffc'],
            ['sosial', 'Santunan Anak Yatim & Dhuafa RW 01', '1488521787991-ed7bbaae773c'],
            ['organisasi', 'Rapat Koordinasi Panitia HUT RI Ke-81', '1544027993-37dbfe43562a'],
            ['seni-budaya', 'Latihan Rutin Sanggar Musik Pemuda', '1470225620780-dba8ba36b745'],
            ['sosial', 'Relawan Kelas Bimbingan Belajar Gratis', '1503676260728-1c00da094a0b'],
            ['keagamaan', 'Halalbihalal Warga & Pengurus RW 001', '1564769625905-50e93615e769'],
            ['organisasi', 'Pelatihan Desain Grafis & Media Sosial', '1521737711867-e3b97375f902'],
            ['organisasi', 'Puncak Peringatan HUT RI Ke-81 RW 001', '1492684223066-81342ee5ff30'],
        ];

        $seedGalleries = Gallery::query()->count() === 0;

        foreach ($gal as $i => [$catSlug, $title, $imgId]) {
            if (! $seedGalleries) {
                continue;
            }

            Gallery::query()->create([
                'category_id' => $cat($catSlug),
                'title'       => $title,
                'image'       => $u($imgId, 700),
                'sort_order'  => $i + 1,
            ]);
        }

        foreach ([
            ['H. Suryana', 'Pembina', false, 1],
            ['Aprizal', 'Ketua', true, 2],
            ['Ardila', 'Wakil Ketua', false, 3],
            ['Zidan Herlangga', 'Sekretaris', false, 4],
            ['Nasrul', 'Bendahara', false, 5],
            ['Bayu Setiawan', 'Koord. Olahraga', false, 6],
            ['Nadia Puspita', 'Koord. Seni & Budaya', false, 7],
            ['Ilham Ramadhan', 'Koord. Sosial', false, 8],
        ] as [$name, $role, $isLeader, $sortOrder]) {
            Member::query()->create([
                'name'       => $name,
                'role'       => $role,
                'is_leader'  => $isLeader,
                'sort_order' => $sortOrder,
            ]);
        }

        if (Faq::query()->count() === 0) {
            foreach ([
                [
                    'Bagaimana cara jadi anggota?',
                    'Cukup isi formulir kontak di website ini atau datang langsung ke Sekretariat RW 001 (Gg. Karya III). Pengurus UKKT 001 akan menghubungi dan mengundangmu ke agenda temu akrab / rapat koordinasi pemuda terdekat.',
                    1,
                ],
                [
                    'Apa syaratnya?',
                    'Berusia 13–35 tahun (sesuai ketentuan Karang Taruna), berdomisili di lingkungan RW 01 Kelurahan Duren Jaya, atau pemuda sekitar yang ingin aktif berkontribusi positif bagi lingkungan bersama.',
                    2,
                ],
                [
                    'Apakah ada iuran bulanan?',
                    'Tidak ada iuran wajib. Operasional kegiatan bersumber dari kas kemandirian pemuda, program pemilahan bank sampah, donasi sukarela swadaya warga, dan sponsorship kegiatan.',
                    3,
                ],
                [
                    'Saya punya ide kegiatan, boleh diajukan?',
                    'Sangat boleh! Kami terbuka terhadap kolaborasi dan gagasan baru. Sampaikan ide tersebut lewat formulir kontak atau saat sesi diskusi pemuda bulanan di balai sekretariat.',
                    4,
                ],
            ] as [$question, $answer, $sort_order]) {
                Faq::query()->create(compact('question', 'answer', 'sort_order'));
            }
        }

        if (Testimonial::query()->count() === 0) {
            Testimonial::query()->create([
                'quote'  => 'Karang taruna itu wadah belajar paling nyata — memimpin, bekerja sama, dan mengabdi untuk lingkungan sendiri.',
                'author' => 'Raka Pratama',
                'role'   => 'Demisioner Ketua UKKT 001',
            ]);
        }
    }

    public function seedPosts(?User $admin = null): void
    {
        $u = fn (string $id, int $w = 900) => "https://images.unsplash.com/photo-{$id}?q=80&w={$w}&auto=format&fit=crop";
        $cat = fn (string $slug) => Category::whereSlug($slug)->value('id') ?? Category::firstOrCreate(['slug' => $slug], ['name' => Str::headline($slug)])->id;
        $admin = $admin ?? User::query()->first();

        foreach ([
            [
                'category_id'  => $cat('seni-budaya'),
                'title'        => 'Malam Apresiasi Seni 2026: Panggung Kreativitas Pemuda Duren Jaya',
                'excerpt'      => 'Pentas seni tahunan UKKT 001 kembali digelar di lapangan warga. Dari pertunjukan musik hingga tari kreasi, semua unjuk karya.',
                'content'      => '<p>Lapangan RW 001 Kelurahan Duren Jaya Minggu malam lalu disulap menjadi panggung terbuka. Pentas seni persembahan Unit Kerja Karang Taruna (UKKT) 001 menampilkan belasan kreasi anggota, mulai dari tarian, seni akustik, hingga pertunjukan pemuda lingkungan.</p><p>Ratusan warga memadati area sejak sore untuk mengapresiasi talenta muda. "Kami ingin anak muda punya wadah berekspresi yang positif di lingkungannya sendiri," jelas koordinator divisi Seni & Budaya.</p><p>Seluruh hasil stan bazar warga dan dana apresiasi dialokasikan untuk pemeliharaan inventaris sanggar pemuda. Sampai jumpa di panggung seni tahun berikutnya!</p>',
                'image'        => $u('1517457373958-b7bdd4587205', 1000),
                'status'       => 'published',
                'published_at' => '2026-08-25 09:00:00',
            ],
            [
                'category_id'  => $cat('pendidikan'),
                'title'        => 'Bimbel Sahabat Belajar Buka Modul Literasi Digital untuk Remaja',
                'excerpt'      => 'Mulai bulan ini, program belajar gratis UKKT 001 membuka sesi pengenalan komputer dan pemanfaatan internet positif.',
                'content'      => '<p>Kabar baik untuk adik-adik pelajar di lingkungan RW 01 Duren Jaya. Program bimbingan belajar yang rutin diselenggarakan di balai sekretariat kini resmi menambah sesi literasi digital.</p><p>Materi meliputi pengenalan dasar komputer, etika bermedia digital, hingga pembuatan dokumen sederhana yang dimentori langsung oleh relawan mahasiswa Karang Taruna RW 01.</p><p>Pendaftaran dibuka langsung di Sekretariat RW 001 (Gg. Karya III) atau melalui formulir kontak situs ini. Kuota terbatas 20 peserta per sesi dan sepenuhnya gratis tanpa dipungut biaya.</p>',
                'image'        => $u('1503676260728-1c00da094a0b', 1000),
                'status'       => 'published',
                'published_at' => '2026-08-10 08:30:00',
            ],
            [
                'category_id'  => $cat('lingkungan'),
                'title'        => 'Bank Sampah RW 001: Ubah Sampah Pilah Jadi Kas Sosial Warga',
                'excerpt'      => 'Memasuki bulan keenam, inisiasi bank sampah pemuda UKKT 001 kumpulkan lebih dari 1 ton anorganik untuk pendanaan aksi sosial.',
                'content'      => '<p>Gerakan RW 001 Bersih & Asri yang digerakkan bersama kader PKK membuktikan hasil positif. Bank sampah pilah yang dirintis oleh pemuda telah menghimpun lebih dari 1,2 ton sampah anorganik siap daur ulang.</p><p>Hasil konversi penjualan tersebut langsung dialokasikan ke kas sosial pemuda untuk mendukung program santunan dhuafa, baksos sembako, dan kas darurat lingkungan.</p><p>"Aksi pilah dari rumah mulai menjadi kebiasaan warga di sekitar Gg. Karya III," ujar koordinator divisi Sosial & Lingkungan Hidup. Direncanakan penambahan tempat penampungan terpilah di titik RT lainnya.</p>',
                'image'        => $u('1441974231531-c6227db76b6e', 1000),
                'status'       => 'published',
                'published_at' => '2026-07-28 14:00:00',
            ],
            [
                'category_id'  => null,
                'title'        => 'Draft: Rencana Raker & Capacity Building Pengurus Akhir Tahun',
                'excerpt'      => 'Rancangan awal kegiatan evaluasi program tahunan dan penguatan kepemimpinan bagi seluruh anggota aktif.',
                'content'      => '<p>Catatan rapat pengurus: agenda rapat kerja (raker) dan *capacity building* pengurus UKKT 001 masih dalam tahap finalisasi teknis.</p><p>Agenda berfokus pada evaluasi program semester berjalan, penguatan manajemen organisasi kepemudaan, serta perumusan target program kerja tahun 2027.</p><p>Catatan ini berstatus draf internal dan akan diperbarui setelah keputusan rapat pleno pengurus bersama pengurus RW 01.</p>',
                'image'        => $u('1529156069898-49953e39b3ac', 1000),
                'status'       => 'draft',
                'published_at' => null,
            ],
        ] as $post) {
            Post::query()->updateOrCreate(
                ['slug' => Str::slug($post['title'])],
                $post + ['user_id' => $admin?->id]
            );
        }
    }
}