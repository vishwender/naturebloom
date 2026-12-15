@props(['product'])
@php($link = route('products.show',$product->slug))
<article class="nb-card">
<a href="{{ $link }}">
@if($product->display_image)<img src="{{ asset('storage/'.$product->display_image->image) }}" loading="lazy" alt="{{ $product->name }}">
@else<x-store.plant-illustration :slug="$product->slug" :name="$product->name"/>@endif
<h3>{{ $product->name }}</h3></a>
@if($product->enquiry_only)
<small>Price on request</small>
@else
<div>₹{{ number_format($product->current_price, fmod((float)$product->current_price,1) ? 2 : 0) }}
@if($product->sale_price !== null)<del>₹{{ $product->price }}</del>@endif</div>
<small>{{ $product->in_stock ? '● In Stock' : 'Out of stock' }}</small>
@endif
<form method="post" action="{{ route('cart.store') }}">@csrf
<input type="hidden" name="product_id" value="{{ $product->id }}"><input type="hidden" name="quantity" value="1">
@if($product->variants->isNotEmpty())<a class="nb-btn" href="{{ $link }}">Choose option</a>
@else<button class="nb-btn" @disabled(!$product->enquiry_only && !$product->in_stock)><i data-lucide="shopping-cart"></i>Add to Cart</button>@endif
<a class="nb-btn outline" aria-label="Enquire about {{ $product->name }}" target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::chat('Hello Nature Bloom! I would like to enquire about '.$product->name.' '.$link) }}"><x-store.chat-icon/></a></form>
</article>
