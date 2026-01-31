<div>
    <!-- ... (Breadcrumb, Progress Steps, Error Message) ... -->
    <div class="container pb-5">
        <h1 class="h3 mb-4">Checkout</h1>

        <!-- Progress Steps -->
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center text-white mb-2" style="width: 40px; height: 40px; background-color: var(--dd-primary);">
                            <i class="bi bi-check"></i>
                        </div>
                        <small class="d-block">Cart</small>
                    </div>
                    <div class="flex-grow-1 mx-2" style="height: 2px; background-color: var(--dd-primary);"></div>
                    <div class="text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center text-white mb-2" style="width: 40px; height: 40px; background-color: var(--dd-primary);">
                            2
                        </div>
                        <small class="d-block fw-bold">Checkout</small>
                    </div>
                    <div class="flex-grow-1 mx-2" style="height: 2px; background-color: var(--dd-border);"></div>
                    <div class="text-center">
                        <div class="rounded-circle d-inline-flex align-items-center justify-content-center text-muted bg-light mb-2" style="width: 40px; height: 40px;">
                            3
                        </div>
                        <small class="d-block text-muted">Confirmation</small>
                    </div>
                </div>
            </div>
        </div>

        @if($error)
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ $error }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
        @endif

        <div class="row g-4">
            <!-- Checkout Form -->
            <div class="col-lg-8">
                <!-- Address Selection -->
                <div class="card mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Select Address</h5>
                    </div>
                    <div class="card-body">
                        @if(count($addresses) > 0)
                            <div class="mb-3">
                                @foreach($addresses as $address)
                                <div class="form-check mb-2 p-3 border rounded">
                                    <input class="form-check-input" type="radio" wire:model="selectedAddressId"
                                           id="address_{{ $address['id'] }}" value="{{ $address['id'] }}">
                                    <label class="form-check-label w-100" for="address_{{ $address['id'] }}">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $address['full_name'] }}</strong>
                                                <p class="text-muted small mb-0">
                                                    {{ $address['address_line1'] }}, {{ $address['city'] }},
                                                    {{ $address['state'] }} {{ $address['postal_code'] }}
                                                </p>
                                                <span class="badge bg-secondary">{{ $address['label'] }}</span>
                                                @if($address['is_default'])
                                                    <span class="badge bg-primary">Default</span>
                                                @endif
                                            </div>
                                        </div>
                                    </label>
                                </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-warning">
                                No saved addresses found. Please <a href="{{ route('addresses.create') }}">add an address</a> first.
                            </div>
                        @endif

                        <a href="{{ route('addresses.create') }}" class="btn btn-outline-primary">
                            <i class="bi bi-plus me-1"></i>Add New Address
                        </a>
                    </div>
                </div>

                <!-- Payment Method -->
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="bi bi-credit-card me-2"></i>Payment Method</h5>
                    </div>
                    <div class="card-body">
                        <!-- Stripe Elements Container -->
                        <div id="payment-element"></div>
                        <!-- Error display container for Stripe -->
                        <div id="payment-errors" class="text-danger mt-2" role="alert"></div>
                    </div>
                </div>
            </div>

            <!-- Order Summary Sidebar -->
            <div class="col-lg-4">
                <div class="card sticky-top" style="top: 100px;">
                    <div class="card-header bg-white">
                        <h5 class="mb-0">Order Summary</h5>
                    </div>
                    <div class="card-body">
                        <!-- Order Items -->
                        <div class="mb-3">
                            @foreach($cartItems as $item)
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <div class="d-flex align-items-center">
                                    <img src="{{ $item['product']['image_path'] ?? 'https://placehold.co/50x50' }}"
                                         class="rounded me-2" alt="{{ $item['product']['name'] }}"
                                         style="width: 50px; height: 50px; object-fit: cover;">
                                    <div>
                                        <small class="d-block">{{ $item['product']['name'] }}</small>
                                        <small class="text-muted">x{{ $item['quantity'] }}</small>
                                    </div>
                                </div>
                                <span>${{ number_format($item['quantity'] * $item['product']['price'], 2) }}</span>
                            </div>
                            @endforeach
                        </div>

                        <a href="{{ route('cart') }}" class="small text-decoration-none"><i class="bi bi-pencil me-1"></i>Edit Cart</a>

                        <hr>

                        <!-- Totals -->
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        @if($appliedCouponCode && $discountAmount > 0)
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Discount</span>
                            <span class="text-success">-${{ number_format($discountAmount, 2) }}</span>
                        </div>
                        @endif
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Shipping</span>
                            <span class="text-success">Free</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tax</span>
                            <span>${{ number_format($tax, 2) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-4">
                            <strong>Total</strong>
                            <strong class="fs-4" style="color: var(--dd-primary);">${{ number_format($finalTotal, 2) }}</strong>
                        </div>

                        <button type="button" id="pay-button"
                                class="btn btn-primary btn-lg w-100"
                                @if($processing || !$clientSecret) disabled @endif>
                            @if($processing)
                                <span class="spinner-border spinner-border-sm me-2"></span> Processing...
                            @else
                                <i class="bi bi-lock me-2"></i>Pay Now
                            @endif
                        </button>

                        <div class="text-center mt-3">
                            <small class="text-muted">
                                <i class="bi bi-shield-check me-1"></i>
                                Your payment is secure and encrypted
                            </small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script src="https://js.stripe.com/v3/"></script>
    <script>
        document.addEventListener('livewire:initialized', () => {
            const stripe = Stripe('{{ $stripeKey }}');

            // Initialize Elements
            const elements = stripe.elements({
                clientSecret: '{{ $clientSecret }}',
            });

            // Create the Payment Element
            const paymentElement = elements.create('payment', {
                layout: 'tabs',
                appearance: {
                    theme: 'stripe',
                    variables: {
                        colorPrimary: '#2D5A27',
                        fontFamily: 'system-ui, -apple-system, sans-serif',
                        spacingUnit: '4px',
                        borderRadius: '8px',
                    }
                }
            });

            // Mount the Payment Element to the container
            paymentElement.mount('#payment-element');

            // Listen for errors from the Payment Element
            paymentElement.on('change', function(event) {
                const displayError = document.getElementById('payment-errors');
                if (event.error) {
                    displayError.textContent = event.error.message;
                } else {
                    displayError.textContent = '';
                }
            });

            const payButton = document.getElementById('pay-button');

            payButton.addEventListener('click', async function() {
                if (!@this.get('selectedAddressId')) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Address Required',
                        text: 'Please select a delivery address.',
                    });
                    return;
                }

                // Disable button
                payButton.disabled = true;
                payButton.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Processing...';

                // Confirm the Payment Intent
                const {error, paymentIntent} = await stripe.confirmPayment({
                    elements,
                    confirmParams: {
                        // returnUrl: 'YOUR_RETURN_URL_HERE', // Optional for redirects
                    },
                    redirect: 'if_required',
                });

                if (error) {
                    console.error('Stripe error:', error);
                    document.getElementById('payment-errors').textContent = error.message;
                    Swal.fire({
                        icon: 'error',
                        title: 'Payment Failed',
                        text: error.message,
                    });
                    payButton.disabled = false;
                    payButton.innerHTML = '<i class="bi bi-lock me-2"></i>Pay Now';
                } else if (paymentIntent) {
                    console.log('Payment Intent Status:', paymentIntent.status);
                    
                    if (paymentIntent.status === 'succeeded' || paymentIntent.status === 'requires_capture') {
                        // Pass the confirmed Payment Intent ID to Livewire
                        @this.call('handlePaymentSuccess', paymentIntent.id);
                    } else {
                        // Handle other statuses
                        console.warn('Payment requires further action:', paymentIntent.status);
                        Swal.fire({
                            icon: 'info',
                            title: 'Payment Status',
                            text: 'Payment requires further action. Status: ' + paymentIntent.status,
                        });
                        payButton.disabled = false;
                        payButton.innerHTML = '<i class="bi bi-lock me-2"></i>Pay Now';
                    }
                } else {
                    console.error('Unexpected state after confirmPayment.');
                    Swal.fire({
                        icon: 'error',
                        title: 'Error',
                        text: 'An unexpected error occurred during payment.',
                    });
                    payButton.disabled = false;
                    payButton.innerHTML = '<i class="bi bi-lock me-2"></i>Pay Now';
                }
            });
        });
    </script>
    @endpush
</div>