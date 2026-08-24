<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">
    <url>
        <loc>{{ route('home') }}</loc>
        <lastmod>{{ optional($latestPost?->updated_at ?? $settings->updated_at)->toAtomString() }}</lastmod>
        <changefreq>weekly</changefreq>
        <priority>1.0</priority>
    </url>
    @foreach (['tentang' => 'monthly', 'program' => 'weekly', 'galeri' => 'weekly', 'blog' => 'daily', 'kontak' => 'monthly', 'gabung' => 'monthly'] as $page => $freq)
        <url>
            <loc>{{ route($page) }}</loc>
            <changefreq>{{ $freq }}</changefreq>
            <priority>0.8</priority>
        </url>
    @endforeach
    @foreach ($programs as $program)
        <url>
            <loc>{{ route('program.show', $program->slug) }}</loc>
            <lastmod>{{ $program->updated_at?->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.6</priority>
        </url>
    @endforeach
    @foreach ($posts as $post)
        <url>
            <loc>{{ route('blog.show', $post->slug) }}</loc>
            <lastmod>{{ $post->updated_at->toAtomString() }}</lastmod>
            <changefreq>monthly</changefreq>
            <priority>0.6</priority>
        </url>
    @endforeach
</urlset>
