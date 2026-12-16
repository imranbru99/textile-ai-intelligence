<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => auth()->check() ? redirect('/admin') : redirect(config('textile.demo') ? '/demo-login' : '/admin/login'));
Route::get('/demo-login', function () {
    abort_unless(config('textile.demo'), 404);
    app()->setLocale(session('locale', 'en'));

    return view('demo', ['roles' => array_keys(config('textile.roles'))]);
});
Route::post('/demo-login/{role}', function (string $role) {
    abort_unless(config('textile.demo') && isset(config('textile.roles')[$role]), 404);
    $user = User::whereDemoRole($role)->firstOrFail();
    abort_unless($user->hasExactRoles([$role]), 403);
    if (session()->has('locale')) {
        $user->forceFill(['locale' => session('locale')])->save();
    }
    Auth::login($user);
    request()->session()->regenerate();

    return redirect('/admin');
})->middleware('throttle:20,1');
Route::post('/preferences', function () {
    $data = request()->validate(['locale' => 'required|in:en,bn', 'units' => 'required|in:metric,imperial']);
    request()->user()->forceFill($data)->save();
    session(['locale' => $data['locale']]);

    return redirect('/admin');
})->middleware('auth')->name('preferences');
Route::get('/login', fn () => redirect('/admin/login'))->name('login');
Route::post('/language/{locale}', function (string $locale) {
    abort_unless(in_array($locale, ['en', 'bn']), 404);
    session(compact('locale'));

    return back();
});
