<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\QuoteRequestController;
use App\Http\Controllers\RegionController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Models\Testimonial;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products.json', [ProductController::class, 'json'])->name('products.json');
Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

Route::get('/regions/{region}', [RegionController::class, 'show'])->name('regions.show');

Route::get('/insights',[PostController::class, 'index'])->name('posts.index');
Route::get('/insights/{post}', [PostController::class, 'show'])->name('posts.show');

Route::view('/contact', 'contact')->name('contact');

Route::get('/sitemap.xml', [SitemapController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [SitemapController::class, 'robots'])->name('robots');

Route::post('/quote-requests',[QuoteRequestController::class, 'store'])->middleware('throttle:5,1')->name('quote-requests.store');

if (config('app.debug')) {
    Route::get('/dev/testimonials-wall', function () {
        $testimonials = Testimonial::all();

        return view('dev.testimonials-wall', compact('testimonials'));
    })->name('dev.testimonials-wall');

    // Design concept: the home page and 404 rebuilt around the supply route.
    Route::view('/dev/concept', 'dev.concept')->name('dev.concept');
    Route::view('/dev/concept-404', 'dev.concept-404')->name('dev.concept-404');
}

// TEMPORARY (delete after mail is fixed): rebuild caches after a .env edit and check
// whether the server can reach the mail server. Only the key's hash is in the repo, and
// the route stops working after 3 Dec 2026 even if it is never deleted.
Route::get('/ops/mail-check', function (\Illuminate\Http\Request $request) {
    abort_unless(
        now()->lt('2026-12-04') && hash_equals('c5014f5a8f7b5756ae18cc503cf183c9dd1a79a621da38c97ee9e8f2be6ca440', hash('sha256', (string) $request->query('key'))),
        404
    );

    // Clearing (not rebuilding) is enough for a .env edit: the site then reads .env directly
    // until the next deploy caches it again. "optimize" itself can't run inside a web request.
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
    $out = ['caches cleared: the site now reads .env directly'];

    // Read straight from .env, since this request started with the old cached config.
    $env = \Dotenv\Dotenv::parse(file_get_contents(base_path('.env')));
    $host = $env['MAIL_HOST'] ?? '?';
    $out[] = "mail settings: host={$host} port=".($env['MAIL_PORT'] ?? '?').' scheme='.($env['MAIL_SCHEME'] ?? '(none)').' timeout='.($env['MAIL_TIMEOUT'] ?? '10 (default)');

    foreach ([465, 587] as $port) {
        $t = microtime(true);
        $socket = @fsockopen($host, $port, $errno, $errstr, 8);
        $out[] = "port {$port}: ".($socket ? 'open' : "blocked ({$errstr})").' in '.round(microtime(true) - $t, 1).'s';
        if ($socket) {
            fclose($socket);
        }
    }

    $log = storage_path('logs/laravel.log');
    $lines = is_file($log) ? preg_grep('/^\[\d{4}-.*\.ERROR: /', array_slice(file($log), -400)) : [];
    $out[] = '';
    $out[] = 'last errors:';
    foreach (array_slice($lines, -3) as $line) {
        $out[] = mb_strimwidth(trim($line), 0, 300, '…');
    }

    return response(implode("\n", $out), 200, ['Content-Type' => 'text/plain', 'Cache-Control' => 'no-store']);
})->middleware('throttle:5,1');
