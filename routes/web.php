<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\LlmsController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminBlogController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminTopicController;
use App\Http\Controllers\AdminMediaController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\BlogController;
use App\Models\Post;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::view('/', 'home')->name('home');

// Legacy auth URLs redirected to current admin auth entry.
Route::redirect('/login', '/authorize', 301);
Route::redirect('/admin/login', '/authorize', 301);

Route::get('/privacy-policy', fn () => view('legal.privacy'))->name('privacy');
Route::get('/terms', fn () => view('legal.terms'))->name('terms');

// Content pages (AdSense compliance — unique, high-quality content)
Route::get('/about', fn () => view('pages.about'))->name('about');
Route::get('/contact', fn () => view('pages.contact'))->name('contact');

// Individual tool landing pages (SEO — crawlable dedicated pages)
Route::get('/compress', fn () => view('tools.compress'))->name('tool.compress');
Route::get('/compress-jpg', fn () => view('tools.compress-jpg'))->name('tool.compress.jpg');
Route::get('/compress-webp', fn () => view('tools.compress-webp'))->name('tool.compress.webp');
Route::get('/compress-gif', fn () => view('tools.compress-gif'))->name('tool.compress.gif');
Route::get('/convert', fn () => view('tools.convert'))->name('tool.convert');
Route::get('/resize', fn () => view('tools.resize'))->name('tool.resize');
Route::get('/batch-compress', fn () => view('tools.batch-compress'))->name('tool.batch');
Route::get('/compress-from-url', fn () => view('tools.url-compress'))->name('tool.url');
Route::get('/watermark', fn () => view('tools.watermark'))->name('tool.watermark');
Route::get('/image-to-pdf', fn () => view('tools.image-to-pdf'))->name('tool.img2pdf');
Route::get('/pdf-to-image', fn () => view('tools.pdf-to-image'))->name('tool.pdf2img');

// Legacy /tools/* URLs permanently redirect to canonical tool pages.
Route::redirect('/tools/compress', '/compress', 301);
Route::redirect('/tools/convert', '/convert', 301);
Route::redirect('/tools/resize', '/resize', 301);
Route::redirect('/tools/batch-compress', '/batch-compress', 301);
Route::redirect('/tools/watermark', '/watermark', 301);
Route::redirect('/tools/image-to-pdf', '/image-to-pdf', 301);
Route::redirect('/tools/pdf-to-image', '/pdf-to-image', 301);

// Blog
 $blogSlugs = [
    'how-to-compress-images-for-web',
    'webp-vs-jpg-vs-png',
    'image-seo-best-practices',
    'reduce-image-size-for-email',
    'core-web-vitals-image-optimization',
    'batch-image-compression-workflow',
    'best-image-formats-for-social-media',
    'how-to-add-watermark-to-photos',
    'optimize-images-for-wordpress',
    'convert-images-to-pdf-guide',
];

Route::get('/blog', [BlogController::class, 'index'])->name('blog');
Route::get('/blog/feed.xml', [BlogController::class, 'feed'])->name('blog.feed');
Route::get('/blog/category/{slug}', [BlogController::class, 'byCategory'])->name('blog.category');
Route::get('/blog/tag/{slug}', [BlogController::class, 'byTag'])->name('blog.tag');
Route::get('/blog/author/{name}', [BlogController::class, 'byAuthor'])->name('blog.author')->where('name', '[a-zA-Z0-9\-\s]+');
Route::get('/sitemap', fn () => view('pages.sitemap', [
    'guides' => \App\Http\Controllers\BlogController::guideIndex(),
    'posts' => Post::published()->latest('published_at')->get(['slug', 'title']),
    'tools' => config('seo_tools'),
]))->name('sitemap.html');

Route::get('/sitemap.xml', function () use ($blogSlugs) {
    $baseUrl = rtrim(config('app.url', 'https://compresslypro.com'), '/');
    // lastmod reflects when the page's own files last changed, not "today".
    $mod = fn (string ...$files) => date('Y-m-d', max(array_map(fn ($f) => @filemtime(base_path($f)) ?: time(), $files)));

    $entries = [['/', '1.0', 'weekly', $mod('resources/views/home.blade.php', 'config/seo_home.php'), true]];
    foreach (config('seo_tools') as $key => $tool) {
        $view = 'resources/views/tools/' . (['compress-from-url' => 'url-compress'][basename($tool['path'])] ?? basename($tool['path'])) . '.blade.php';
        $entries[] = [$tool['path'], '0.9', 'weekly', $mod($view, 'config/seo_tools.php'), true];
    }
    $entries[] = ['/blog', '0.7', 'weekly', $mod('resources/views/blog/index.blade.php'), false];
    foreach (config('seo_guides') as $slug => $guide) {
        $entries[] = ['/blog/' . $slug, '0.7', 'monthly', $guide['modified'] ?? $guide['published'] ?? $mod('config/seo_guides.php'), false];
    }
    foreach ($blogSlugs as $slug) {
        $file = 'resources/views/blog/' . $slug . '.blade.php';
        $entries[] = ['/blog/' . $slug, '0.6', 'monthly', file_exists(base_path($file)) ? $mod($file) : null, false];
    }
    foreach (Post::published()->latest('published_at')->get(['slug', 'updated_at']) as $post) {
        $entries[] = ['/blog/' . $post->slug, '0.6', 'monthly', $post->updated_at?->toDateString(), false];
    }
    foreach (\App\Models\Category::all(['slug']) as $cat) {
        $entries[] = ['/blog/category/' . $cat->slug, '0.4', 'weekly', null, false];
    }
    foreach (\App\Models\Topic::all(['slug']) as $topic) {
        $entries[] = ['/blog/tag/' . $topic->slug, '0.4', 'weekly', null, false];
    }
    foreach (['/about' => ['0.5', 'resources/views/pages/about.blade.php'], '/contact' => ['0.4', 'resources/views/pages/contact.blade.php'],
              '/privacy-policy' => ['0.3', 'resources/views/legal/privacy.blade.php'], '/terms' => ['0.3', 'resources/views/legal/terms.blade.php'],
              '/sitemap' => ['0.2', 'resources/views/pages/sitemap.blade.php']] as $path => [$prio, $file]) {
        $entries[] = [$path, $prio, 'monthly', $mod($file), false];
    }

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n"
        . '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:image="http://www.google.com/schemas/sitemap-image/1.1">' . "\n";
    $seen = [];
    foreach ($entries as [$path, $priority, $freq, $lastmod, $image]) {
        if (isset($seen[$path])) {
            continue;
        }
        $seen[$path] = true;
        $xml .= '  <url><loc>' . htmlspecialchars($baseUrl . $path) . '</loc>'
            . ($lastmod ? '<lastmod>' . $lastmod . '</lastmod>' : '')
            . '<changefreq>' . $freq . '</changefreq><priority>' . $priority . '</priority>'
            . ($image ? '<image:image><image:loc>' . htmlspecialchars($baseUrl . '/og-image.png') . '</image:loc></image:image>' : '')
            . '</url>' . "\n";
    }

    return response($xml . '</urlset>', 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
})->name('sitemap.xml');

// Plain-text guides for AI assistants and answer engines (see https://llmstxt.org)
Route::get('/llms.txt', [LlmsController::class, 'index'])->name('llms');
Route::get('/llms-full.txt', [LlmsController::class, 'full'])->name('llms.full');

Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show')->where('slug', '[a-z0-9\-]+');

// Anonymous usage stats (numbers only — files never leave the browser)
Route::post('/stats/event', [AnalyticsController::class, 'collect'])
    ->name('analytics.collect')
    ->middleware('throttle:60,1');

// Admin authentication routes (using /authorize instead of /login)
Route::get('/authorize', [AdminController::class, 'showLogin'])->name('admin.login');
Route::post('/authorize', [AdminController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminController::class, 'logout'])->name('admin.logout');

// Admin protected routes
Route::middleware('admin.auth')->group(function () {
    Route::get('/admin', [AdminController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/admin/reports', [ReportController::class, 'index'])->name('reports');
    Route::get('/admin/api/reports', [ReportController::class, 'data'])->name('reports.data');
    Route::get('/admin/export', [ReportController::class, 'export'])->name('reports.export');

    // Admin Blog Management
    Route::get('/admin/blogs', [AdminBlogController::class, 'index'])->name('admin.blogs.index');
    Route::get('/admin/blogs/create', [AdminBlogController::class, 'create'])->name('admin.blogs.create');
    Route::post('/admin/blogs', [AdminBlogController::class, 'store'])->name('admin.blogs.store');
    Route::post('/admin/blogs/auto-save', [AdminBlogController::class, 'ajaxAutoSave'])->name('admin.blogs.autoSave');
    Route::get('/admin/blogs/{post}/edit', [AdminBlogController::class, 'edit'])->name('admin.blogs.edit');
    Route::put('/admin/blogs/{post}', [AdminBlogController::class, 'update'])->name('admin.blogs.update');
    Route::delete('/admin/blogs/{post}', [AdminBlogController::class, 'destroy'])->name('admin.blogs.destroy');
    Route::post('/admin/blogs/{post}/toggle', [AdminBlogController::class, 'togglePublish'])->name('admin.blogs.toggle');

    // Admin Category Management CRUD
    Route::get('/admin/categories', [AdminCategoryController::class, 'index'])->name('admin.categories.index');
    Route::post('/admin/categories', [AdminCategoryController::class, 'store'])->name('admin.categories.store');
    Route::put('/admin/categories/{category}', [AdminCategoryController::class, 'update'])->name('admin.categories.update');
    Route::delete('/admin/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('admin.categories.destroy');

    // Admin Topic Tag Management CRUD
    Route::get('/admin/topics', [AdminTopicController::class, 'index'])->name('admin.topics.index');
    Route::post('/admin/topics', [AdminTopicController::class, 'store'])->name('admin.topics.store');
    Route::put('/admin/topics/{topic}', [AdminTopicController::class, 'update'])->name('admin.topics.update');
    Route::delete('/admin/topics/{topic}', [AdminTopicController::class, 'destroy'])->name('admin.topics.destroy');

    // Admin Media Manager Panel & API
    Route::get('/admin/media', [AdminMediaController::class, 'index'])->name('admin.media.index');
    Route::get('/admin/api/media', [AdminMediaController::class, 'apiIndex'])->name('admin.media.api');
    Route::get('/admin/api/media/folders', [AdminMediaController::class, 'folders'])->name('admin.media.folders');
    Route::post('/admin/api/media/folders', [AdminMediaController::class, 'createFolder'])->name('admin.media.folders.create');
    Route::post('/admin/media', [AdminMediaController::class, 'store'])->name('admin.media.store');
    Route::put('/admin/media/{media}', [AdminMediaController::class, 'update'])->name('admin.media.update');
    Route::post('/admin/media/{media}/edit', [AdminMediaController::class, 'edit'])->name('admin.media.edit');
    Route::delete('/admin/media/{media}', [AdminMediaController::class, 'destroy'])->name('admin.media.destroy');

    // Admin Site Settings
    Route::get('/admin/settings', [AdminSettingController::class, 'index'])->name('admin.settings.index');
    Route::put('/admin/settings', [AdminSettingController::class, 'update'])->name('admin.settings.update');
    Route::post('/admin/settings/regenerate-slugs', [AdminSettingController::class, 'regenerateSlugs'])->name('admin.settings.slugs');
});

Route::fallback(fn () => response('Not Found', 404, [
    'X-Robots-Tag' => 'noindex, nofollow, noarchive',
]));
