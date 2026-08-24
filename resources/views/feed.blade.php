<?php echo '<?xml version="1.0" encoding="UTF-8"?>'; ?>

<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ $site->site_name }}</title>
        <link>{{ route('home') }}</link>
        <description>{{ $site->tagline }}</description>
        <language>id-ID</language>
        <lastBuildDate>{{ optional($posts->first()?->published_at)->toRfc7231String() ?? now()->toRfc7231String() }}</lastBuildDate>
        <atom:link href="{{ route('feed') }}" rel="self" type="application/rss+xml" />
        @foreach ($posts as $post)
            <item>
                <title>{{ $post->title }}</title>
                <link>{{ route('blog.show', $post->slug) }}</link>
                <guid isPermaLink="true">{{ route('blog.show', $post->slug) }}</guid>
                <pubDate>{{ $post->published_at->toRfc7231String() }}</pubDate>
                <description><![CDATA[{{ Str::limit($post->excerpt ?: strip_tags($post->content), 300) }}]]></description>
                @if ($post->category)
                    <category><![CDATA[{{ $post->category->name }}]]></category>
                @endif
            </item>
        @endforeach
    </channel>
</rss>
