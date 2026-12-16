<!doctype html>
<html lang="{{ app()->getLocale() }}"><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>{{ config('app.name') }}</title>
<style>
:root{--ink:#1e1b4b;--paper:#faf9f5;--accent:#fbbf24}
body{margin:0;background:repeating-linear-gradient(90deg,#ffffff06 0 1px,transparent 1px 22px),repeating-linear-gradient(#ffffff06 0 1px,transparent 1px 22px),var(--ink);color:var(--paper);font:16px system-ui}
main{max-width:920px;margin:10vh auto;padding:24px}h1{font-size:clamp(32px,6vw,64px);letter-spacing:-.04em;margin:24px 0 8px}
section{display:grid;grid-template-columns:repeat(auto-fit,minmax(min(245px,100%),1fr));gap:14px;margin:32px 0}
button{cursor:pointer;background:var(--paper);color:var(--ink);text-align:left;border:0;padding:22px;width:100%;border-radius:10px;font:inherit}button:hover,button:focus-visible{background:var(--accent)}strong{display:block;margin-top:12px;font-size:20px}b,a{color:var(--accent)}header{display:flex;justify-content:space-between;align-items:center}header button{padding:6px 14px}
</style>
<main><header><b>▧ &nbsp; Demo / Simulated</b><form method="post" action="/language/{{ app()->isLocale('en')?'bn':'en' }}">@csrf<button>{{ app()->isLocale('en')?'বাংলা':'English' }}</button></form></header>
<h1>Textile AI Intelligence</h1>{{ __('ui.choose') }}
<section>@foreach($roles as $role)<form method="post" action="/demo-login/{{ rawurlencode($role) }}">@csrf<button>{{ __('ui.as') }} ↗<strong>{{ __('ui.'.$role) }}</strong></button></form>@endforeach</section>
<a href="/admin/login">{{ __('ui.login') }}</a></main></html>
