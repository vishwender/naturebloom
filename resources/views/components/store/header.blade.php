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
{{-- <a href="{{ route(auth()->check() ? 'account.index':'login') }}" aria-label="Account"><i data-lucide="user-round"></i><span>Account</span></a> --}}
<a href="{{ route('cart.index') }}" aria-label="Shopping cart"><i data-lucide="shopping-cart"></i><span>Cart</span><b>{{ collect(session('cart',[]))->sum('quantity') }}</b></a>
</div>
<nav class="nb-nav nb-wrap" aria-label="Main">
@foreach(['Plants', 'Flowering Plants', 'Pots & Planters', 'Garden Essentials'] as $label)
    @php($roots = $menuGroups->get($label, collect()))
    @if($roots->isEmpty())
        @continue
    @endif
    @if($label !== 'Plants' && $roots->count() === 1 && $roots->first()->name === $label && !$menuChildren->has($roots->first()->id))
        <a href="{{ route('shop.category', $roots->first()->slug) }}">{{ $label }}</a>
    @else
        <details name="navigation">
            <summary>{{ $label }} <i data-lucide="chevron-down"></i></summary>
            <div>
                @if($label === 'Plants')
                    <a href="{{ route('shop.index') }}">All Plants</a>
                @endif
                @foreach($roots as $root)
                    <a href="{{ route('shop.category', $root->slug) }}">{{ $root->name === $label ? 'All '.$label : $root->name }}</a>
                    @if($label !== 'Plants')
                        @foreach($menuChildren->get($root->id, []) as $child)
                            <a href="{{ route('shop.category', $child->slug) }}">{{ $child->name }}</a>
                        @endforeach
                    @endif
                @endforeach
            </div>
        </details>
    @endif
@endforeach
<a href="{{ route('home') }}#services">Garden Services</a>
<a href="{{ route('about') }}">About Us</a>
</nav>
</header>
