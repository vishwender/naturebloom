@props(['productName'=>null])
<a target="_blank" rel="noopener noreferrer" href="{{ \App\Support\WhatsApp::chat($productName ? 'Hello Nature Bloom! I would like to buy '.$productName.' '.url()->current() : null) }}" class="whatsapp-order" data-buy><x-store.chat-icon/> {{ $productName ? 'Buy via WhatsApp' : 'Chat on WhatsApp' }}</a>
