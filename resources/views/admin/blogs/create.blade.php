<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Blog Post – CompresslyPro Admin</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32.png') }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand:  { 50:'#eef2ff',100:'#e0e7ff',200:'#c7d2fe',300:'#a5b4fc',400:'#818cf8',500:'#6366f1',600:'#4f46e5',700:'#4338ca',800:'#3730a3',900:'#312e81' },
                    },
                    fontFamily: { sans: ['Inter', 'system-ui', 'sans-serif'] },
                }
            }
        }
    </script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body class="min-h-screen font-sans bg-gray-50 text-gray-900 dark:bg-gray-950 dark:text-gray-100 transition-colors">

    <div class="max-w-4xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="{{ route('admin.blogs.index') }}" class="text-xs font-bold text-brand-600 dark:text-brand-400 hover:underline inline-flex items-center gap-1 mb-2">
                    &larr; Back to Blog Posts
                </a>
                <h1 class="text-3xl font-extrabold">Create New Blog Post</h1>
            </div>
        </div>

        @if($errors->any())
        <div class="mb-6 bg-red-50 dark:bg-red-900/30 border border-red-200 dark:border-red-800 text-red-800 dark:text-red-300 p-4 rounded-xl text-sm">
            <ul class="list-disc pl-5 space-y-1">
                @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('admin.blogs.store') }}" method="POST" class="bg-white dark:bg-gray-900 border border-gray-200 dark:border-gray-800 rounded-2xl p-6 sm:p-8 space-y-6 shadow-sm">
            @csrf

            {{-- Title --}}
            <div>
                <label class="block text-sm font-bold mb-2">Post Title</label>
                <input type="text" name="title" value="{{ old('title') }}" required placeholder="e.g. How to Compress Images for Web: Ultimate Guide"
                       class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>

            {{-- Slug --}}
            <div>
                <label class="block text-sm font-bold mb-2">URL Slug <span class="text-xs font-normal text-gray-500">(Leave blank to auto-generate from title)</span></label>
                <input type="text" name="slug" value="{{ old('slug') }}" placeholder="how-to-compress-images-for-web"
                       class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 text-sm font-mono focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>

            {{-- Excerpt --}}
            <div>
                <label class="block text-sm font-bold mb-2">Excerpt</label>
                <textarea name="excerpt" rows="2" placeholder="Brief summary of the article..."
                          class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">{{ old('excerpt') }}</textarea>
            </div>

            {{-- Meta Description --}}
            <div>
                <label class="block text-sm font-bold mb-2">SEO Meta Description</label>
                <input type="text" name="meta_description" value="{{ old('meta_description') }}" placeholder="SEO description tag for Google..."
                       class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">
            </div>

            {{-- Content --}}
            <div>
                <label class="block text-sm font-bold mb-2">Article Content <span class="text-xs font-normal text-gray-500">(Supports HTML tags: &lt;h2&gt;, &lt;p&gt;, &lt;ul&gt;, &lt;li&gt;, &lt;strong&gt;, etc.)</span></label>
                <textarea name="content" rows="14" required placeholder="Write your full article content here..."
                          class="w-full bg-gray-50 dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-xl px-4 py-3 font-mono text-sm focus:outline-none focus:ring-2 focus:ring-brand-500">{{ old('content') }}</textarea>
            </div>

            {{-- Publish Checkbox --}}
            <div class="flex items-center gap-3 pt-2">
                <input type="checkbox" name="is_published" id="is_published" value="1" {{ old('is_published', true) ? 'checked' : '' }} class="w-5 h-5 rounded text-brand-600 focus:ring-brand-500">
                <label for="is_published" class="text-sm font-bold cursor-pointer">Publish immediately</label>
            </div>

            {{-- Submit --}}
            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-200 dark:border-gray-800">
                <a href="{{ route('admin.blogs.index') }}" class="px-5 py-2.5 rounded-xl border border-gray-300 dark:border-gray-700 text-sm font-semibold hover:bg-gray-100 dark:hover:bg-gray-800 transition-all">
                    Cancel
                </a>
                <button type="submit" class="bg-brand-600 hover:bg-brand-500 text-white font-bold px-6 py-2.5 rounded-xl shadow-lg shadow-brand-500/25 transition-all text-sm">
                    Save Blog Post
                </button>
            </div>
        </form>
    </div>

</body>
</html>
