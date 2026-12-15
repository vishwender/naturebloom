@php $site = config('services.nursery'); @endphp
<div class="nb-bar"><div class="nb-wrap">
@foreach(['map-pin'=>'Dharamshala, Himachal Pradesh','sprout'=>$site['announcement'],'leaf'=>'Plant Care Guidance','truck'=>$site['delivery'],'headset'=>'Nursery Support'] as $icon=>$label)
<span><i data-lucide="{{ $icon }}"></i>{{ $label }}</span>
@endforeach
</div></div>
<header class="nb-top">
<div class="nb-wrap nb-main">
<button class="mobile-menu-button" aria-label="Toggle navigation" aria-expanded="false"><i data-lucide="menu"></i></button>
<a class="nb-logo" href="{{ route('home') }}"><img src="{{ asset('nature-bloom-logo.jpg') }}" width="58" height="58" alt=""><span>Nature Bloom<small>Flower Nursery</small><em>Bringing Nature Closer to You</em></span></a>
<form action="{{ route('shop.index') }}" role="search"><input type="search" name="q" aria-label="Search products" placeholder="Search for plants, flowers, pots and more..." value="{{ is_string(request('q')) ? request('q') : '' }}"><button aria-label="Search"><i data-lucide="search"></i></button></form>
<a class="nb-talk" target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::chat() }}"><x-store.chat-icon/>Chat on<br>WhatsApp</a>
<a href="{{ route(auth()->check() ? 'account.index':'login') }}" aria-label="Account"><i data-lucide="user-round"></i><span>Account</span></a>
<a href="{{ route('cart.index') }}" aria-label="Shopping cart"><i data-lucide="shopping-cart"></i><span>Cart</span><b>{{ collect(session('cart',[]))->sum('quantity') }}</b></a>
</div>
<nav class="nb-nav nb-wrap" aria-label="Main">
@foreach(['Plants'=>null,'Flowering Plants'=>'flowering-plants','Pots & Planters'=>'pots-planters','Garden Essentials'=>'garden-essentials'] as $label=>$slug)
@php
$parent = $slug ? $navigation->firstWhere('slug',$slug) : null;
if($label === 'Pots & Planters') { $parent ??= $navigation->firstWhere('slug','pots-and-planters'); }
$links = !$slug ? $navigation : ($parent ? $navigation->where('parent_id',$parent->id) : collect());
@endphp
@if($links->count())
<details name="navigation"><summary>{{ $label }} <i data-lucide="chevron-down"></i></summary><div>
<a href="{{ $parent ? route('shop.category',$parent->slug) : route('shop.index') }}">All {{ $label }}</a>
@foreach($links as $link)<a href="{{ route('shop.category',$link->slug) }}">{{ $link->name }}</a>@endforeach
</div></details>
@else
<a href="{{ $parent ? route('shop.category',$parent->slug) : route('shop.index',['q'=>$slug ? explode(' ',$label)[0] : '']) }}">{{ $label }}</a>
@endif
@endforeach
<a href="{{ route('home') }}#services">Garden Services</a>
<a href="{{ route('about') }}">About Us</a>
</nav>
</header>
