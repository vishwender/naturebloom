@props(['slug','name'])
@php
$index = array_search($slug,['areca-palm','monstera-deliciosa','snake-plant','peace-lily','zz-plant','red-aglaonema','jade-plant','hibiscus'],true);
@endphp
@if($index !== false)
<span class="nb-illustration" role="img" aria-label="Illustration of {{ $name }}" title="Illustration of {{ $name }}" style="background-image:url('{{ asset('plant-illustrations.webp') }}');background-position:{{ ($index%4)*100/3 }}% {{ intdiv($index,4)*100 }}%"></span>
@else
<span class="nb-empty"><i data-lucide="sprout"></i></span>
@endif
