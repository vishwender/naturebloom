@props(['productName'=>null])
<a target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::chat($productName ? 'Hello Nature Bloom! please quote a price for '.$productName.' '.url()->current() : null) }}" class="whatsapp-order" data-buy><x-store.chat-icon/> {{ $productName ? 'Request a Quote on WhatsApp' : 'Chat on WhatsApp' }}</a>
