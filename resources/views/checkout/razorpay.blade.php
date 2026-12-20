@extends('layouts.store')


@section(
'title',
'Pay for Order | Nature Bloom Flower Nursery'
)


@section('content')

@if($order->payment_expires_at)

<p class="payment-expiry-note">

    Your order is reserved until

    <strong>
        {{ $order->payment_expires_at
                ->format('h:i A') }}
    </strong>.

    Complete payment before then
    to keep the items reserved.

</p>

@endif
<section class="razorpay-payment-page">

    <div class="container">

        <div class="razorpay-payment-card">

            <div class="razorpay-payment-icon">

                <i data-lucide="shield-check"></i>

            </div>


            <p class="section-eyebrow">
                Secure Payment
            </p>


            <h1>
                Complete Your Payment
            </h1>


            <p>

                Order

                <strong>
                    {{ $order->order_number }}
                </strong>

            </p>


            <div class="razorpay-payment-total">

                <span>
                    Amount to pay
                </span>

                <strong>

                    ₹{{ number_format(
                        (float) $order->total,
                        2
                    ) }}

                </strong>

            </div>


            <button
                type="button"
                id="razorpayPayButton"
                class="btn btn-primary">

                <i data-lucide="lock"></i>

                Pay Securely

            </button>


            <p
                id="paymentError"
                class="razorpay-error validation-alert" role="alert"
                hidden>
            </p>

        </div>

    </div>

</section>


<script src="https://checkout.razorpay.com/v1/checkout.js"></script>


<script>
    document.addEventListener(
        'DOMContentLoaded',
        function() {

            const button =
                document.getElementById(
                    'razorpayPayButton'
                );

            const errorBox =
                document.getElementById(
                    'paymentError'
                );


            const options = {

                key: @json($razorpayKey),

                amount: {
                    {
                        (int) round(
                            ((float) $order - > total) *
                            100
                        )
                    }
                },

                currency: 'INR',

                name: 'Nature Bloom Flower Nursery',

                description: @json(
                    'Order '
                    .$order - > order_number
                ),

                order_id: @json(
                    $order - > razorpay_order_id
                ),


                handler: async function(response) {

                    button.disabled = true;

                    button.textContent =
                        'Verifying payment...';


                    try {

                        const verifyResponse =
                            await fetch(
                                @json(
                                    route(
                                        'razorpay.verify',
                                        [
                                            'token' =>
                                            $order -
                                            >
                                            public_token,
                                        ]
                                    )
                                ), {
                                    method: 'POST',

                                    headers: {
                                        'Content-Type': 'application/json',

                                        'Accept': 'application/json',

                                        'X-CSRF-TOKEN': @json(
                                            csrf_token()
                                        ),
                                    },

                                    body: JSON.stringify({
                                        razorpay_payment_id: response
                                            .razorpay_payment_id,

                                        razorpay_order_id: response
                                            .razorpay_order_id,

                                        razorpay_signature: response
                                            .razorpay_signature,
                                    }),
                                }
                            );


                        const result =
                            await verifyResponse.json();


                        if (
                            !verifyResponse.ok ||
                            !result.success
                        ) {

                            throw new Error(
                                result.message ||
                                'Payment verification failed.'
                            );

                        }


                        window.location.href =
                            result.redirect;

                    } catch (error) {

                        errorBox.hidden = false;

                        errorBox.textContent =
                            'We could not confirm your payment. Check your order status or contact the nursery before paying again.';


                        button.disabled = false;

                        button.textContent =
                            'Try Payment Again';

                    }

                },


                prefill: {

                    name: @json(
                        $order - > customer_name
                    ),

                    email: @json(
                        $order - > email ?? ''
                    ),

                    contact: @json(
                        $order - > phone
                    ),

                },


                theme: {
                    color: '#1d4830',
                },

            };


            const razorpay =
                new Razorpay(options);


            button.addEventListener(
                'click',
                function() {

                    razorpay.open();

                }
            );


            razorpay.on(
                'payment.failed',
                function() {

                    errorBox.hidden = false;

                    errorBox.textContent =
                        'Payment was not completed. You can try again.';

                }
            );

        }
    );
</script>


@endsection