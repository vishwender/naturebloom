@extends('layouts.store')
@section('title','Checkout | Nature Bloom')
@section('content')
<div class="nb-wrap nb-list">
<h1>Checkout</h1>
@guest<p>Continue as a guest or <a href="{{ route('login') }}">sign in</a> to use your saved address.</p>@endguest
@foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
<form action="{{ route('checkout.store') }}" method="post" class="checkout-layout" target="_blank" rel="noopener" data-checkout>
@csrf
<input type="hidden" name="submission_id" value="{{ $submission }}">
<div class="nb-fields">
<label>Full name<input required name="customer_name" autocomplete="name" value="{{ old('customer_name',auth()->user()?->name) }}"></label>
<label>Mobile number<input required type="tel" name="phone" autocomplete="tel" value="{{ old('phone',auth()->user()?->delivery_address['phone'] ?? '') }}"></label>
<label>Email (optional)<input type="email" name="email" value="{{ old('email',auth()->user()?->email) }}" autocomplete="email"></label>
<label>Delivery method<select name="delivery_method"><option value="delivery">Home Delivery</option><option value="pickup" @selected(old('delivery_method')==='pickup')>Nursery Pickup</option></select></label>
<div data-address class="nb-address">
@foreach(['address_line1'=>'Delivery address','address_line2'=>'Landmark (optional)','city'=>'City','state'=>'State','postal_code'=>'PIN code'] as $key=>$label)
<label>{{ $label }}<input name="{{ $key }}" value="{{ old($key,auth()->user()?->delivery_address[$key] ?? '') }}"></label>
@endforeach
</div>
<label>Additional instructions (optional)<textarea name="customer_note" maxlength="500">{{ old('customer_note') }}</textarea></label>
<label>Order via<select name="payment_method">
@foreach(['whatsapp'=>'WhatsApp','cod'=>'Cash on delivery','razorpay'=>'Razorpay'] as $value=>$label)
<option value="{{ $value }}" @selected(old('payment_method')===$value)>{{ $label }}</option>
@endforeach
</select></label>
</div>
<aside class="checkout-card">
<h2>Order summary</h2>
@foreach($cart as $line)
<p>{{ $line['name'] }} {{ $line['variant_name'] ?? '' }} × {{ $line['quantity'] }} — ₹{{ number_format($line['price']*$line['quantity'],2) }}</p>
@endforeach
<strong>Subtotal ₹{{ number_format($subtotal,2) }}</strong>
<p data-disclosure>Your order and contact details will be shared with WhatsApp. Review and send the message to request confirmation. The nursery will confirm stock, delivery charges and payment details.</p>
<p data-cost hidden>Delivery ₹{{ $subtotal>=999?0:100 }} · Total ₹{{ number_format($subtotal+($subtotal>=999?0:100),2) }}</p>
<button class="nb-btn" type="submit">Send Order on WhatsApp</button>
</aside>
</form></div>
@endsection
