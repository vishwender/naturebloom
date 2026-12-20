@extends('layouts.store')
@section('title','Nature Bloom Flower Nursery | Bring Nature Home')
@php
$site = config('services.nursery');
$business = ['@context'=>'https://schema.org','@type'=>'GardenStore','name'=>'Nature Bloom Flower Nursery','url'=>route('home'),'telephone'=>'+'.config('services.whatsapp.enquiry_number'),'address'=>$site['address'],'image'=>url($site['hero'])];
@endphp
@push('seo')
<script type="application/ld+json">{!! Illuminate\Support\Js::encode($business) !!}</script>
@endpush
@section('content')
<section class="nb-hero">
<img src="{{ url($site['hero']) }}" alt="" fetchpriority="high">
<div class="nb-wrap">
<strong>Dharamshala’s local plant nursery</strong>
<h1>{{ $site['headline'] }} <i data-lucide="leaf"></i></h1>
<p>Discover flowering plants, ornamental greenery and garden essentials for your home and garden.</p>
<div class="nb-actions">
<a class="nb-btn" href="{{ route('shop.index') }}"><i data-lucide="shopping-cart"></i>Explore Plants →</a>
<a class="nb-btn outline" target="_blank" rel="noopener noreferrer" href="{{ config('services.whatsapp.catalog') ?: 'https://wa.me/c/'.config('services.whatsapp.enquiry_number') }}"><x-store.chat-icon/> Shop WhatsApp<br>Catalogue</a>
</div>
</div>
</section>
<div class="nb-trust"><div class="nb-wrap">
@foreach([['leaf','Nursery-grown Plants','Healthy and well-nurtured'],['truck','Local Delivery','In and around Dharamshala'],['hand-heart','Plant Care Guidance','Tips to keep your plants thriving'],['headset','Personalised Assistance','Chat with our nursery team']] as [$icon,$title,$sub])
<div><i data-lucide="{{ $icon }}"></i><span>{{ $title }}<small>{{ $sub }}</small></span></div>
@endforeach
</div></div>
<div class="nb-wrap nb-home">
@if($categories->isNotEmpty())
<div class="nb-section"><h2>Shop by Category <i data-lucide="sprout"></i></h2><a href="{{ route('shop.index') }}">View All Categories →</a></div>
<div class="nb-categories">
@foreach($categories as $category)
<a href="{{ $category->slug === 'garden-services' ? '#services' : route('shop.category',$category->slug) }}">
@if($category->image)<img src="{{ asset('storage/'.$category->image) }}" alt="">
@elseif($category->slug === 'garden-services')<img src="{{ asset('gardening.webp') }}" alt="">
@elseif(in_array($category->slug,['indoor-plants','flowering-plants']))<img src="{{ asset($category->slug==='indoor-plants'?'indoor.webp':'bloom.webp') }}" alt="">
@else<span><i data-lucide="{{ ['pots-planters'=>'amphora','fruit-plants'=>'apple','seeds'=>'sprout','garden-essentials'=>'shovel','outdoor-plants'=>'trees'][$category->slug] ?? 'leaf' }}"></i></span>@endif
{{ $category->name }}</a>
@endforeach
</div>
@endif
@if($bestSellers->isNotEmpty())
<div class="nb-section"><h2>Best Sellers <i data-lucide="sprout"></i></h2><a href="{{ route('shop.index') }}">View All Plants →</a></div>
<div class="nb-grid" style="--items:{{ $bestSellers->count() }}">@foreach($bestSellers as $product)<x-store.product-card :product="$product"/>@endforeach</div>
@endif
<div class="nb-pair" id="seasonal">
@foreach([['seasonal','Let Your Garden Bloom','Explore our beautiful collection of flowering plants.','Shop Flowering Plants','flowering-plants','flower'],['indoor','Bring Home a Little Green','Discover beautiful indoor plants for your living space.','Indoor & Ornamental Plants','indoor-plants','indoor']] as [$key,$title,$copy,$cta,$slug,$query])
@php($target = $catalogue->firstWhere('slug',$slug))
<article class="nb-promo">
<img src="{{ url($site[$key]) }}" loading="lazy" alt="">
<h2>{{ $title }}</h2><p>{{ $copy }}</p>
<a class="nb-btn" href="{{ $target ? route('shop.category',$target->slug) : route('shop.index',['q'=>$query]) }}">{{ $cta }} →</a>
</article>
@endforeach
</div>
<section class="nb-steps" id="how"><h2>How to Order via WhatsApp</h2>
@foreach([['shopping-cart','Select Your Plants','Browse the catalogue and add your favourite plants to the cart.'],['clipboard-list','Review Quantities','Check your quantities in the cart. Unit prices may vary by quantity.'],['message-circle','Request a Quote','Send your cart on WhatsApp. We’ll confirm prices, availability and delivery charges.']] as [$icon,$title,$copy])
<div><i data-lucide="{{ $icon }}"></i><strong>{{ $loop->iteration }}. {{ $title }}</strong>{{ $copy }}</div>
@endforeach</section>
<div class="nb-pair" id="services">
<article class="nb-service"><img src="{{ asset('gardening.webp') }}" loading="lazy" alt="Gardening"><div><h2>Garden Services</h2>
<p>From garden design to plant setup and maintenance, we help you create and care for your green space.</p>
<a class="nb-btn" target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::chat('Hello Nature Bloom! I would like a quote for garden services.') }}">Request a Quote →</a></div></article>
<section class="nb-reasons"><h2>Why Choose Nature Bloom?</h2><div>
@foreach(['leaf'=>'Wide Variety of Plants','shield-check'=>'Healthy & Well Maintained','map-pin'=>'Local & Reliable','sprout'=>'Plant Care Support'] as $icon=>$label)
<span><i data-lucide="{{ $icon }}"></i>{{ $label }}</span>
@endforeach</div></section>
</div>
@if($site['gallery'])
<div class="nb-section"><h2>From Our Nursery <i data-lucide="sprout"></i></h2><button data-gallery>View Gallery →</button></div>
<div class="nb-gallery">@foreach($site['gallery'] as $photo)<button data-zoom><img loading="lazy" src="{{ url($photo) }}" alt="Nature Bloom nursery, photo {{ $loop->iteration }}"></button>@endforeach</div>
@endif
</div>
@endsection
