@props(['productName' => null])

@php
    $number = (string) config('services.whatsapp.enquiry_number');
@endphp

@if(preg_match('/\A[1-9][0-9]{6,14}\z/', $number))
    @php
        $message = $productName
            ? "Hi Nature Bloom, I'd like to ask about {$productName}."
            : "Hi Nature Bloom, I'd like to make an enquiry.";
    @endphp

    <a href="https://wa.me/{{ $number }}?text={{ rawurlencode($message) }}" class="whatsapp-order">
        <i data-lucide="message-circle" aria-hidden="true"></i>
        Enquire on WhatsApp
    </a>
@elseif($productName)
    <a href="{{ route('contact.index') }}" class="whatsapp-order">
        <i data-lucide="message-circle" aria-hidden="true"></i>
        Ask about this product
    </a>
@endif
