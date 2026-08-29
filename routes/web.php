<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\GaleriController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JoinController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\ProgramController;
use App\Models\Post;
use App\Models\Program;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Halaman Publik
|--------------------------------------------------------------------------
*/

Route::get('/', HomeController::class)->name('home');
Route::get('/tentang', [PageController::class, 'tentang'])->name('tentang');
Route::get('/program', ProgramController::class)->name('program');
Route::get('/program/{program:slug}', [ProgramController::class, 'show'])->name('program.show');
Route::get('/galeri', GaleriController::class)->name('galeri');
Route::get('/blog', BlogController::class)->name('blog');
Route::get('/blog/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/blog/{post:slug}/komentar', [BlogController::class, 'storeComment'])
    ->middleware('throttle:5,10')
    ->name('blog.comments.store');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak');
Route::post('/kontak', [KontakController::class, 'store'])->middleware('throttle:5,10')->name('kontak.store');
Route::get('/gabung', [JoinController::class, 'index'])->name('gabung');
Route::post('/gabung', [JoinController::class, 'store'])->middleware('throttle:3,10')->name('gabung.store');

/*
|--------------------------------------------------------------------------
| SEO
|--------------------------------------------------------------------------
*/

Route::get('/sitemap.xml', function () {
    return response()
        ->view('sitemap', [
            'programs' => Program::query()->orderBy('sort_order')->get(['slug', 'updated_at']),
            'posts' => Post::published()->orderByDesc('published_at')->get(['slug', 'published_at', 'updated_at']),
            'latestPost' => Post::published()->latest('published_at')->first(['updated_at']),
        ])
        ->header('Content-Type', 'text/xml');
})->name('sitemap');

Route::get('/robots.txt', function () {
    $lines = [
        'User-agent: *',
        'Allow: /',
        'Disallow: /admin/',
        '',
        'Sitemap: '.route('sitemap'),
    ];

    return response(implode("\n", $lines))
        ->header('Content-Type', 'text/plain; charset=utf-8');
})->name('robots');

Route::get('/feed.xml', function () {
    return response()
        ->view('feed', [
            'posts' => Post::published()->with('author:id,name')->orderByDesc('published_at')->limit(20)->get(),
        ])
        ->header('Content-Type', 'application/rss+xml; charset=utf-8');
})->name('feed');

/*
|--------------------------------------------------------------------------
| Admin
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::get('login', [Admin\AuthController::class, 'showLogin'])->name('login');
        Route::post('login', [Admin\AuthController::class, 'login'])->middleware('throttle:6,1')->name('login.attempt');
    });

    Route::post('logout', [Admin\AuthController::class, 'logout'])->name('logout');

    Route::middleware('auth')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

        Route::middleware('can:akses-pengaturan')->group(function () {
            Route::get('pengaturan', [Admin\SettingController::class, 'edit'])->name('settings.edit');
            Route::put('pengaturan', [Admin\SettingController::class, 'update'])->name('settings.update');
        });

        Route::middleware('can:kelola-akun')->group(function () {
            Route::resource('akun-pengguna', Admin\UserController::class)
                ->except('show')
                ->parameters(['akun-pengguna' => 'account']);
        });

        Route::middleware('can:akses-konten')->group(function () {
            Route::get('komentar', [Admin\CommentController::class, 'index'])->name('comments.index');
            Route::patch('komentar/{comment}/setujui', [Admin\CommentController::class, 'approve'])->name('comments.approve');
            Route::patch('komentar/{comment}/sembunyikan', [Admin\CommentController::class, 'hide'])->name('comments.hide');
            Route::delete('komentar/{comment}', [Admin\CommentController::class, 'destroy'])->name('comments.destroy');
            Route::resource('statistik', Admin\StatController::class)->except('show')->parameters(['statistik' => 'stat']);
            Route::resource('kategori', Admin\CategoryController::class)->except('show')->parameters(['kategori' => 'category']);
            Route::resource('program', Admin\ProgramController::class)->except('show')->parameters(['program' => 'program']);
            Route::resource('artikel', Admin\PostController::class)->except('show')->parameters(['artikel' => 'post']);
            Route::resource('galeri', Admin\GalleryController::class)->except('show')->parameters(['galeri' => 'gallery']);
            Route::resource('faq', Admin\FaqController::class)->except('show')->parameters(['faq' => 'faq']);
            Route::resource('testimoni', Admin\TestimonialController::class)->except('show')->parameters(['testimoni' => 'testimonial']);
        });

        Route::middleware('can:akses-agenda')->group(function () {
            Route::resource('agenda', Admin\AgendaController::class)->except('show')->parameters(['agenda' => 'agenda']);
        });

        Route::middleware('can:akses-pengurus')->group(function () {
            Route::resource('pengurus', Admin\MemberController::class)->except('show')->parameters(['pengurus' => 'member']);
        });

        Route::middleware('can:akses-surat')->group(function () {
            Route::get('surat/{letter}/cetak', [Admin\LetterController::class, 'print'])->name('surat.print');
            Route::get('surat/{letter}/pdf', [Admin\LetterController::class, 'pdf'])->name('surat.pdf');
            Route::post('surat/{letter}/terbitkan', [Admin\LetterController::class, 'publish'])->name('surat.publish');
            Route::resource('surat', Admin\LetterController::class)->except('show')->parameters(['surat' => 'letter']);
        });

        Route::middleware('can:akses-kas')->group(function () {
            Route::get('kas/export/pdf', [Admin\KasController::class, 'exportPdf'])->name('kas.export.pdf');
            Route::get('kas/export/xlsx', [Admin\KasController::class, 'exportXlsx'])->name('kas.export.xlsx');
            Route::resource('kas', Admin\KasController::class)->except('show')->parameters(['kas' => 'transaksi']);
        });

        Route::middleware('can:akses-peminjaman')->group(function () {
            Route::get('peminjaman/export/pdf', [Admin\LoanController::class, 'exportPdf'])->name('peminjaman.export.pdf');
            Route::get('peminjaman/export/xlsx', [Admin\LoanController::class, 'exportXlsx'])->name('peminjaman.export.xlsx');
            Route::patch('peminjaman/{peminjaman}/kembalikan', [Admin\LoanController::class, 'return'])->name('peminjaman.return');
            Route::resource('peminjaman', Admin\LoanController::class)->except('show')->parameters(['peminjaman' => 'peminjaman']);
        });

        Route::middleware('can:akses-pesan')->group(function () {
            Route::get('pesan', [Admin\MessageController::class, 'index'])->name('messages.index');
            Route::get('pesan/{message}', [Admin\MessageController::class, 'show'])->name('messages.show');
            Route::patch('pesan/{message}/baca', [Admin\MessageController::class, 'markRead'])->name('messages.read');
            Route::delete('pesan/{message}', [Admin\MessageController::class, 'destroy'])->name('messages.destroy');
        });

        Route::middleware('can:akses-pendaftaran')->group(function () {
            Route::get('pendaftaran', [Admin\PendaftaranController::class, 'index'])->name('pendaftarans.index');
            Route::patch('pendaftaran/{application}/terima', [Admin\PendaftaranController::class, 'approve'])->name('pendaftarans.approve');
            Route::patch('pendaftaran/{application}/tolak', [Admin\PendaftaranController::class, 'reject'])->name('pendaftarans.reject');
            Route::delete('pendaftaran/{application}', [Admin\PendaftaranController::class, 'destroy'])->name('pendaftarans.destroy');
        });

        Route::get('akun', [Admin\AccountController::class, 'edit'])->name('akun.edit');
        Route::put('akun', [Admin\AccountController::class, 'update'])->name('akun.update');
    });
});
