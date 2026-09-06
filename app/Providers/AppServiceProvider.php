<?php

namespace App\Providers;

use App\Models\Agenda;
use App\Models\Category;
use App\Models\Gallery;
use App\Models\Post;
use App\Models\Program;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (Schema::hasTable('settings')) {
            View::share('site', Setting::current());
        }

        View::composer('partials.footer', function ($view) {
            $view->with('footerPrograms', Program::query()
                ->orderBy('sort_order')
                ->limit(4)
                ->get(['title', 'slug']));
        });

        View::composer('partials.navbar', function ($view) {
            $view->with([
                'navCategories' => Category::query()
                    ->orderBy('sort_order')
                    ->get(['id', 'name', 'slug']),
                'navGalleryCategories' => Category::query()
                    ->whereIn('id', Gallery::query()->select('category_id'))
                    ->orderBy('sort_order')
                    ->get(['name', 'slug']),
                'navGalleryPhotos' => Gallery::query()
                    ->orderByDesc('created_at')
                    ->limit(4)
                    ->get(['title', 'image']),
                'navFeaturedProgram' => Program::featured()
                    ->whereNotNull('image')
                    ->orderBy('sort_order')
                    ->first(['title', 'slug', 'description', 'image']),
                'navNextAgenda' => Agenda::query()
                    ->whereDate('event_date', '>=', today())
                    ->orderBy('event_date')
                    ->first(['title', 'event_date']),
                'navLatestPosts' => Post::published()
                    ->orderByDesc('published_at')
                    ->limit(3)
                    ->get(['title', 'slug', 'image', 'excerpt', 'content', 'published_at']),
            ]);
        });

        Gate::before(function (User $user) {
            return $user->isSuperAdmin() ? true : null;
        });

        Gate::define('akses-surat', fn (User $user) => $user->role === User::ROLE_SEKRETARIS);
        Gate::define('akses-agenda', fn (User $user) => $user->role === User::ROLE_SEKRETARIS);
        Gate::define('akses-pengurus', fn (User $user) => $user->role === User::ROLE_SEKRETARIS);
        Gate::define('akses-pesan', fn (User $user) => $user->role === User::ROLE_SEKRETARIS);
        Gate::define('akses-pendaftaran', fn (User $user) => $user->role === User::ROLE_SEKRETARIS);
        Gate::define('akses-peminjaman', fn (User $user) => $user->role === User::ROLE_SEKRETARIS);
        Gate::define('akses-konten', fn (User $user) => $user->role === User::ROLE_DOKUMENTASI);
        Gate::define('akses-kas', fn (User $user) => $user->role === User::ROLE_BENDAHARA);
        Gate::define('akses-pengaturan', fn (User $user) => $user->isSuperAdmin());
        Gate::define('kelola-akun', fn (User $user) => $user->isSuperAdmin());
    }
}
