<x-filament-panels::page><x-filament::section>
@foreach(\App\Modules\Foundation\Models\Setting::modules() as $key=>$enabled)
<div style="display:flex;justify-content:space-between;align-items:center;padding:10px">{{ __('ui.'.$key) }}
<x-filament::button :color="$enabled?'primary':'gray'" wire:click="toggle('{{ $key }}')" aria-pressed="{{ $enabled?'true':'false' }}">{{ __('ui.'.($enabled?'on':'off')) }}</x-filament::button></div>
@endforeach</x-filament::section></x-filament-panels::page>
