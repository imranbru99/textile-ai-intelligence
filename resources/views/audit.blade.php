<x-filament-panels::page><x-filament::section>
@foreach(\Spatie\Activitylog\Models\Activity::with('causer')->latest('id')->limit(100)->get() as $event)
<p style="padding:10px">{{ $event->created_at }} UTC · {{ $event->causer?->name }} · {{ __('ui.'.($event->description==='login'?'signed':'toggle')) }}
@if($event->description==='toggle'){{ __('ui.'.$event->properties['key']) }} · {{ __('ui.'.($event->properties['enabled']?'on':'off')) }}@endif</p>
@endforeach</x-filament::section></x-filament-panels::page>
