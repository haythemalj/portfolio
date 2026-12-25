<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\AccountController;
use App\Http\Controllers\Admin\ContactMessageAdminController;
use App\Http\Controllers\Admin\ProjectAdminController;
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\LeadAdminController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\InviteController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;

Auth::routes(['register' => false]);

Route::get('/', function () {
    $projects = \App\Models\Project::active()->get();
    return view('home', ['projects' => $projects]);
})->name('landing');

// One URL for the home page: /portfolio duplicated it, which splits ranking.
Route::permanentRedirect('/portfolio', '/#projects')->name('portfolio.index');

Route::get('/blog', function () {
    return redirect()->route('landing');
})->name('blog.index');

// Visinova promo video. Served through Laravel (not as a static file) so the
// response supports HTTP range requests, which Safari and iOS require for video.
Route::get('/media/visinova-video', function () {
    return response()->file(resource_path('media/visinova-video.mp4'), [
        'Content-Type' => 'video/mp4',
        'Cache-Control' => 'public, max-age=604800',
    ]);
})->name('media.visinova-video');

Route::post('/contact', [ContactController::class, 'send'])->name('contact.send');
Route::post('/chat', [ChatController::class, 'reply'])->middleware('throttle:20,1')->name('chat.reply');

// WhatsApp chat: redirects to wa.me so the phone number never appears in the
// page HTML. ?lang= picks the language of the prefilled greeting.
Route::get('/whatsapp', function (\Illuminate\Http\Request $request) {
    $greetings = [
        'en' => 'Hi Haythem, I saw your website and would like to talk about a project.',
    ];
    // From a client-work card ("I want a site like this"): names the project.
    $likeProject = [
        'en' => 'I would like a site like ":name".',
    ];
    $lang = array_key_exists($request->query('lang'), $greetings) ? $request->query('lang') : 'en';
    $text = $greetings[$lang];
    // From a price card: mention the package, e.g. "I am interested in the "Online shop" package."
    if ($plan = \App\Support\Pricing::packageName($request->query('plan'), $lang)) {
        $text .= ' '.str_replace(':name', $plan, \App\Support\Pricing::text($lang)['wa_interest']);
    }
    // Only known keys from the client and concept lists, never free text from the URL.
    $project = $request->query('project');
    $known = is_string($project) ? (config('client_work.'.$project) ?: config('concept_work.'.$project)) : null;
    if (is_array($known) && isset($known['title'])) {
        $text .= ' '.str_replace(':name', $known['title'], $likeProject[$lang]);
    }
    try {
        \App\Http\Middleware\TrackPageView::record($request, 'whatsapp', array_key_exists($request->query('lang'), $greetings) ? $request->query('lang') : 'en');
    } catch (\Throwable $e) {
        // Counting the click must never block the chat.
    }
    $number = preg_replace('/\D/', '', (string) config('portfolio.whatsapp'));
    abort_if($number === '', 404);
    return redirect()->away('https://wa.me/'.$number.'?text='.rawurlencode($text))
        ->header('X-Robots-Tag', 'noindex, nofollow');
})->name('whatsapp');

// Fiverr profile: /fiverr redirects to the configured URL so every page can
// link to one path (same pattern as /whatsapp).
Route::get('/fiverr', function (\Illuminate\Http\Request $request) {
    $url = trim((string) config('portfolio.fiverr'));
    abort_if($url === '' || ! filter_var($url, FILTER_VALIDATE_URL), 404);
    try {
        \App\Http\Middleware\TrackPageView::record($request, 'fiverr', 'en');
    } catch (\Throwable $e) {
        // Counting the click must never block the redirect.
    }
    return redirect()->away($url)
        ->header('X-Robots-Tag', 'noindex, nofollow');
})->name('fiverr');

// CV for recruiters. Kept off the homepage, which is for clients.
Route::get('/cv', function () {
    return view('cv');
})->name('cv');

// Service pages, one per kind of client or job (restaurant websites, site vitrine...).
// Copy lives in config/service_pages.php; each entry carries its own path.
foreach (config('service_pages', []) as $serviceSlug => $servicePage) {
    Route::get($servicePage['path'], function () use ($serviceSlug, $servicePage) {
        return view('services.page', ['slug' => $serviceSlug, 'page' => $servicePage]);
    })->name('service.'.$serviceSlug);
}

// The site is English only. Old French, Arabic and Turkish addresses send
// visitors (and search engines) to the matching English page.
Route::permanentRedirect('/fr', '/');
Route::permanentRedirect('/ar', '/');
Route::permanentRedirect('/tr', '/');
Route::permanentRedirect('/fr/creation-site-internet-restaurant', '/restaurant-websites');
Route::permanentRedirect('/fr/creation-site-vitrine', '/#services');
Route::permanentRedirect('/fr/refonte-maintenance-site-internet', '/#services');

// Old restaurant demo address. Static files in public/ are served first, so
// these routes only run after the folder was renamed to smoke-and-meat.
// Laravel's URL generator trims a trailing slash, and the demo loads images
// from ./assets/, so the Location header must keep that slash.
Route::get('/demos/smoke-house', function () {
    return new \Illuminate\Http\RedirectResponse('/demos/smoke-and-meat/', 301);
});
Route::get('/demos/smoke-house/', function () {
    return new \Illuminate\Http\RedirectResponse('/demos/smoke-and-meat/', 301);
});
Route::get('/demos/smoke-house/{path}', function (?string $path = null) {
    // /demos/smoke-house%2F matches this route with an empty path.
    if ($path === null || $path === '') {
        return new \Illuminate\Http\RedirectResponse('/demos/smoke-and-meat/', 301);
    }

    return new \Illuminate\Http\RedirectResponse('/demos/smoke-and-meat/'.$path, 301);
})->where('path', '.*');

// Case studies: one page per selected project, content in config/case_studies.php.
Route::get('/case-studies', function () {
    return view('case-studies.index', ['studies' => config('case_studies')]);
})->name('case-studies.index');

Route::get('/case-studies/{slug}', function (string $slug) {
    $studies = config('case_studies');
    abort_unless(isset($studies[$slug]), 404);
    return view('case-studies.show', [
        'slug' => $slug,
        'study' => $studies[$slug],
        'others' => array_slice(array_diff_key($studies, [$slug => true]), 0, 3, true),
    ]);
})->where('slug', '[a-z0-9-]+')->name('case-studies.show');

// Digital products and the full list of services.
Route::get('/shop', function () {
    return view('shop.index');
})->name('shop');
Route::get('/services', function () {
    return view('services.catalog');
})->name('services');

// Free short e-book in exchange for an email (with consent). The download only
// works through a signed, time-limited link.
Route::get('/free-guide', [LeadController::class, 'show'])->name('free-guide.show');
Route::post('/free-guide', [LeadController::class, 'store'])->middleware('throttle:5,1')->name('free-guide.store');
Route::get('/free-guide/thanks/{lead}', [LeadController::class, 'thanks'])->middleware('signed')->name('free-guide.thanks');
Route::get('/free-guide/download/{lead}', [LeadController::class, 'download'])->middleware(['signed', 'throttle:20,1'])->name('free-guide.download');

Route::redirect('/about', '/cv');
Route::get('/contact', function () {
    return redirect('/#contact');
});

// Unofficial concept redesign preview for Le Bar des Vedettes (Nancy).
// Shared by direct link only — noindex so it never competes with the real venue site.
Route::get('/demos/bar-des-vedettes', function () {
    return response()
        ->view('demos.bar-des-vedettes')
        ->header('X-Robots-Tag', 'noindex, nofollow');
})->name('demos.bar-des-vedettes');

// Dashboard. Roles: viewer (read only) < editor (projects, messages) < owner (team, everything).
Route::middleware(['auth', 'admin:viewer'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/stats', [DashboardController::class, 'stats'])->name('stats');
    Route::get('/api/unread', [DashboardController::class, 'unread'])->name('api.unread'); // polled by the app for its badge

    Route::get('/messages', [ContactMessageAdminController::class, 'index'])->name('messages.index');
    Route::get('/messages/{message}', [ContactMessageAdminController::class, 'show'])->name('messages.show');
    Route::get('/projects', [ProjectAdminController::class, 'index'])->name('projects.index');
    Route::get('/leads', [LeadAdminController::class, 'index'])->middleware('admin:editor')->name('leads.index');

    // Account: every team member manages their own name, email and password.
    Route::get('/account', [AccountController::class, 'edit'])->name('account.edit');
    Route::put('/account', [AccountController::class, 'update'])->name('account.update');
    Route::put('/account/profile', [AccountController::class, 'updateProfile'])->name('account.profile');

    Route::middleware('admin:editor')->group(function () {
        Route::post('/messages/read-all', [ContactMessageAdminController::class, 'markAllRead'])->name('messages.read-all');
        Route::post('/messages/{message}/toggle-read', [ContactMessageAdminController::class, 'toggleRead'])->name('messages.toggle-read');
        Route::delete('/messages/{message}', [ContactMessageAdminController::class, 'destroy'])->name('messages.destroy');

        Route::resource('projects', ProjectAdminController::class)->except(['index', 'show']);
        Route::post('/projects/{project}/toggle-visibility', [ProjectAdminController::class, 'toggleVisibility'])->name('projects.toggle-visibility');
        Route::post('/projects/{project}/move/{direction}', [ProjectAdminController::class, 'move'])->where('direction', 'up|down')->name('projects.move');
    });

    Route::middleware('admin:owner')->group(function () {
        Route::get('/leads/export', [LeadAdminController::class, 'export'])->name('leads.export');
        Route::delete('/leads/{lead}', [LeadAdminController::class, 'destroy'])->name('leads.destroy');
        Route::get('/team', [TeamController::class, 'index'])->name('team.index');
        Route::post('/team', [TeamController::class, 'store'])->name('team.store');
        Route::put('/team/{member}', [TeamController::class, 'update'])->name('team.update');
        Route::post('/team/{member}/invite-link', [TeamController::class, 'regenerate'])->name('team.regenerate');
        Route::delete('/team/{member}', [TeamController::class, 'destroy'])->name('team.destroy');
    });
});

// Invitation links: an invited person sets their password and joins the dashboard.
Route::middleware('guest')->group(function () {
    Route::get('/invite/{token}', [InviteController::class, 'show'])->where('token', '[A-Za-z0-9]{40,80}')->name('invite.show');
    Route::post('/invite/{token}', [InviteController::class, 'accept'])->where('token', '[A-Za-z0-9]{40,80}')->middleware('throttle:10,1')->name('invite.accept');
});

Route::get('/home', function () {
    return redirect()->route('admin.dashboard');
})->name('home');
