@php echo '<?xml version="1.0" encoding="UTF-8"?>'; @endphp
<rss version="2.0" xmlns:atom="http://www.w3.org/2005/Atom">
    <channel>
        <title>{{ $siteName }} Blog</title>
        <link>{{ $siteUrl }}/blog</link>
        <atom:link href="{{ $siteUrl }}/blog/feed.xml" rel="self" type="application/rss+xml" />
        <description>Expert guides on image compression, web performance, and image SEO.</description>
        <language>en-us</language>
        <lastBuildDate>{{ now()->toRssString() }}</lastBuildDate>
        @foreach($posts as $post)
        <item>
            <title>{{ $post->title }}</title>
            <link>{{ $siteUrl }}/blog/{{ $post->slug }}</link>
            <guid isPermaLink="true">{{ $siteUrl }}/blog/{{ $post->slug }}</guid>
            <pubDate>{{ $post->published_at ? $post->published_at->toRssString() : $post->created_at->toRssString() }}</pubDate>
            <description><![CDATA[{{ $post->excerpt ?? Str::limit(strip_tags($post->content), 300) }}]]></description>
            @if(is_array($post->topics))
            @foreach($post->topics as $topic)
            <category>{{ $topic }}</category>
            @endforeach
            @endif
            @if($post->author_name)
            <author>{{ $post->author_name }}</author>
            @endif
        </item>
        @endforeach
    </channel>
</rss>
