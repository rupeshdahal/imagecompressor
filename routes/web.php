<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AdminBlogController;
use App\Http\Controllers\AdminCategoryController;
use App\Http\Controllers\AdminTopicController;
use App\Http\Controllers\AdminMediaController;
use App\Http\Controllers\AdminSettingController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\T2Controller;
use App\Models\Post;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public routes
Route::get('/', [ImageController::class, 'index'])->name('home');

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
Route::get('/sitemap', fn () => view('pages.sitemap', ['blogSlugs' => $blogSlugs]))->name('sitemap.html');

Route::get('/sitemap.xml', function () use ($blogSlugs) {
    $baseUrl = config('app.url', 'https://compresslypro.com');
    $staticUrls = [
        '/',
        '/compress',
        '/compress-jpg',
        '/compress-webp',
        '/compress-gif',
        '/convert',
        '/resize',
        '/batch-compress',
        '/watermark',
        '/image-to-pdf',
        '/pdf-to-image',
        '/about',
        '/contact',
        '/privacy-policy',
        '/terms',
        '/sitemap',
        '/blog',
    ];

    $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
    $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";

    foreach ($staticUrls as $url) {
        $xml .= '  <url><loc>' . htmlspecialchars($baseUrl . $url) . '</loc><changefreq>weekly</changefreq><priority>0.8</priority></url>' . "\n";
    }

    foreach ($blogSlugs as $slug) {
        $xml .= '  <url><loc>' . htmlspecialchars($baseUrl . '/blog/' . $slug) . '</loc><changefreq>monthly</changefreq><priority>0.6</priority></url>' . "\n";
    }

    // Dynamic published posts
    foreach (Post::published()->latest('published_at')->get(['slug', 'updated_at']) as $post) {
        $xml .= '  <url><loc>' . htmlspecialchars($baseUrl . '/blog/' . $post->slug) . '</loc>';
        if ($post->updated_at) {
            $xml .= '<lastmod>' . $post->updated_at->toDateString() . '</lastmod>';
        }
        $xml .= '<changefreq>monthly</changefreq><priority>0.6</priority></url>' . "\n";
    }

    // Blog category and tag pages
    foreach (\App\Models\Category::all(['slug']) as $cat) {
        $xml .= '  <url><loc>' . htmlspecialchars($baseUrl . '/blog/category/' . $cat->slug) . '</loc><changefreq>weekly</changefreq><priority>0.4</priority></url>' . "\n";
    }
    foreach (\App\Models\Topic::all(['slug']) as $topic) {
        $xml .= '  <url><loc>' . htmlspecialchars($baseUrl . '/blog/tag/' . $topic->slug) . '</loc><changefreq>weekly</changefreq><priority>0.4</priority></url>' . "\n";
    }

    $xml .= '</urlset>';

    return response($xml, 200, ['Content-Type' => 'text/xml; charset=UTF-8']);
})->name('sitemap.xml');

Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show')->where('slug', '[a-z0-9\-]+');

// ── All image-processing routes get the MemoryGuard middleware ──────────────
Route::middleware('memory.guard')->group(function () {

    Route::post('/api/' . config('api_routes.compress'), [ImageController::class, 'compress'])
        ->name('image.compress')
        ->middleware('throttle:30,1');

    Route::post('/api/' . config('api_routes.convert'), [ImageController::class, 'convert'])
        ->name('image.convert')
        ->middleware('throttle:30,1');

    Route::post('/api/' . config('api_routes.chunk'), [ImageController::class, 'uploadChunk'])
        ->name('upload.chunk')
        ->middleware('throttle:300,1');

    Route::post('/api/' . config('api_routes.finalize'), [ImageController::class, 'finalizeUpload'])
        ->name('upload.finalize')
        ->middleware('throttle:60,1');

    // T2 Routes
    Route::post('/api/' . config('api_routes.batch'), [T2Controller::class, 'compressBatch'])
        ->name('batch.compress')
        ->middleware('throttle:30,1');

    Route::post('/api/' . config('api_routes.batch_zip'), [T2Controller::class, 'downloadBatchZip'])
        ->name('batch.zip')
        ->middleware('throttle:30,1');

    Route::post('/api/' . config('api_routes.resize'), [T2Controller::class, 'resize'])
        ->name('image.resize')
        ->middleware('throttle:30,1');

    Route::post('/api/' . config('api_routes.img_to_pdf'), [T2Controller::class, 'imageToPdf'])
        ->name('image.to.pdf')
        ->middleware('throttle:30,1');

    Route::post('/api/' . config('api_routes.pdf_to_img'), [T2Controller::class, 'pdfToImage'])
        ->name('pdf.to.image')
        ->middleware('throttle:30,1');

    Route::post('/api/' . config('api_routes.watermark'), [T2Controller::class, 'watermark'])
        ->name('image.watermark')
        ->middleware('throttle:30,1');

    Route::post('/api/' . config('api_routes.url_press'), [T2Controller::class, 'compressFromUrl'])
        ->name('url.compress')
        ->middleware('throttle:30,1');

    // T2 Chunked upload routes
    Route::post('/api/' . config('api_routes.t2_chunk'), [T2Controller::class, 'uploadChunk'])
        ->name('t2.chunk')
        ->middleware('throttle:300,1');

    Route::post('/api/' . config('api_routes.t2_finalize'), [T2Controller::class, 'finalizeChunked'])
        ->name('t2.finalize')
        ->middleware('throttle:60,1');

    Route::post('/api/' . config('api_routes.batch_finalize'), [T2Controller::class, 'finalizeBatch'])
        ->name('batch.finalize')
        ->middleware('throttle:60,1');
});

// Download routes
Route::get('/dl/{filename}', [ImageController::class, 'download'])
    ->name('image.download');

Route::get('/pdf/{filename}', [T2Controller::class, 'downloadPdf'])
    ->name('pdf.download');

// Graceful GET fallback for POST-only API routes (prevents MethodNotAllowedHttpException)
Route::get('/api/' . config('api_routes.batch_zip'), fn () => response()->json([
    'success' => false,
    'message' => 'This endpoint only accepts POST requests.',
], 405))->name('batch.zip.get');

Route::get('/api/{any}', fn () => response()->json([
    'success' => false,
    'message' => 'API endpoints only accept POST requests.',
], 405, ['X-Robots-Tag' => 'noindex, nofollow, noarchive']))
    ->where('any', '.*')
    ->name('api.get.fallback');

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
