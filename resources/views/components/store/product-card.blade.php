@props(['product'])
@php($link = route('products.show',$product->slug))
<article class="nb-card">
<a href="{{ $link }}">
@if($product->display_image)<img src="{{ asset('storage/'.$product->display_image->image) }}" loading="lazy" alt="{{ $product->name }}">
@else<x-store.plant-illustration :slug="$product->slug" :name="$product->name"/>@endif
<h3>{{ $product->name }}</h3></a>
@if($product->price_on_request)
<small>Price on request</small>
@else
<div>₹{{ number_format($product->current_price, fmod((float)$product->current_price,1) ? 2 : 0) }}
@if($product->sale_price !== null)<del>₹{{ $product->price }}</del>@endif</div>
<small>{{ $product->in_stock ? '● In Stock' : 'Out of stock' }}</small>
@endif
@if(config('services.quote_only') && $product->variants->contains('colour', '!=', null))
<div class="card-colours">
    @foreach($product->variants->whereNotNull('colour') as $variant)
        <a href="{{ $link }}?colour={{ $variant->id }}" title="{{ $variant->name }}"
           aria-label="{{ $product->name }} · {{ $variant->name }}" class="option-swatch"
           style="background-color: {{ $variant->colour }}"></a>
    @endforeach
</div>
@endif
<form method="post" action="{{ route('cart.store') }}">@csrf
<input type="hidden" name="product_id" value="{{ $product->id }}"><input type="hidden" name="quantity" value="1">
@if(!config('services.quote_only') && $product->variants->isNotEmpty())<a class="nb-btn" href="{{ $link }}">View product</a>
@else<button class="nb-btn" @disabled(!$product->price_on_request && !$product->in_stock)><i data-lucide="shopping-cart"></i>Add to Cart</button>@endif
<a class="nb-btn outline" aria-label="Enquire about {{ $product->name }}" target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::chat('Hello Nature Bloom! please quote a price for '.$product->name.' '.$link) }}"><x-store.chat-icon/></a></form>
</article>
