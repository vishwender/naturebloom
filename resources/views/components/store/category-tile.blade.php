@props(['category', 'href' => null])

<a href="{{ $href ?? route('shop.category', $category->slug) }}">
@if($category->image)<img src="{{ asset('storage/'.$category->image) }}" alt="">
@elseif($category->slug === 'garden-services')<img src="{{ asset('gardening.webp') }}" alt="">
@elseif(in_array($category->slug,['indoor-plants','flowering-plants']))<img src="{{ asset($category->slug==='indoor-plants'?'indoor.webp':'bloom.webp') }}" alt="">
@else<span><i data-lucide="{{ ['pots-planters'=>'amphora','fruit-plants'=>'apple','seeds'=>'sprout','garden-essentials'=>'shovel','outdoor-plants'=>'trees'][$category->slug] ?? 'leaf' }}"></i></span>@endif
{{ $category->name }}</a>
