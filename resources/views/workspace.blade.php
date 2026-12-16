<x-filament-panels::page>
<x-filament::section>
<x-slot name="heading">{{ __('ui.'.auth()->user()->getRoleNames()->first()) }} · {{ \App\Modules\Foundation\Models\Factory::find(auth()->user()->factory_id)?->name }}</x-slot>
@if(config('textile.demo'))<x-filament::badge color="warning">Demo / Simulated</x-filament::badge>@endif
<h3 style="margin:18px 0 8px">{{ __('ui.access') }}</h3>
<div style="display:flex;flex-wrap:wrap;gap:10px">
@foreach(config('modules') as $key=>$default)
@can('module',$key)<x-filament::badge>{{ __('ui.'.$key) }}</x-filament::badge>@endcan
@endforeach</div>
</x-filament::section>
<x-filament::section><x-slot name="heading">{{ __('ui.preferences') }}</x-slot>
<form action="/preferences" method="post" style="display:flex;gap:14px;flex-wrap:wrap">@csrf
<select aria-label="Language" name="locale" style="color:#1e1b4b;background:white;padding:8px"><option value="en">English</option><option value="bn" @selected(app()->isLocale('bn'))>বাংলা</option></select>
<select aria-label="Units" name="units" style="color:#1e1b4b;background:white;padding:8px">@foreach(['metric','imperial'] as $unit)<option @selected(auth()->user()->units===$unit) value="{{ $unit }}">{{ __('ui.'.$unit) }}</option>@endforeach</select>
<x-filament::button type="submit">{{ __('ui.save') }}</x-filament::button></form></x-filament::section>
</x-filament-panels::page>

