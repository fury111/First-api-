<div>
    <!-- Error State -->
    @if($error)
        <div class="alert alert-danger text-center mb-4">
            <i class="bi bi-exclamation-triangle me-2"></i>
            {{ $error }}
        </div>
        <div class="text-center">
            <a href="{{ route('orders') }}" class="btn btn-outline-primary">
                <i class="bi bi-list me-2"></i>View Your Orders
            </a>
        </div>
        @return
    @endif

    <!-- Loading State -->
    @if($loading || !$order)
        <div class="text-center py-5">
            <div class="spinner-border text-primary mb-3" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
            <p class="text-muted">Loading your order details...</p>
        </div>
        @return
    @endif

    <!-- SUCCESS: Order loaded - render full confirmation page -->
    <!-- Breadcrumb -->
    <div class="breadcrumb-wrapper">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('cart') }}">Cart</a></li>
                    <li class="breadcrumb-item active">Order Confirmation</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="container pb-5">
        <!-- Success Message -->
        <div class="text-center mb-5">
            <div class="mb-3">
                <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
            </div>
            <h2 class="mb-2">Order Placed Successfully!</h2>
            <p class="text-muted">Thank you for your order. We've received your payment and will process it shortly.</p>
        </div>

        <!-- Order Details Card -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0"><i class="bi bi-receipt me-2"></i>Order Details</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Order ID:</strong> #{{ str_pad($order->id, 6, '0', STR_PAD_LEFT) }}
                    </div>
                    <div class="col-md-6">
                        <strong>Order Date:</strong> {{ $order->created_at->format('F d, Y') }}
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Status:</strong> 
                        <span class="badge bg-info">
                            {{ ucfirst(str_replace('_', ' ', $order->order_status)) }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <strong>Estimated Delivery:</strong> 
                        {{ $order->estimated_delivery ? $order->estimated_delivery->format('F d, Y') : 'TBD' }}
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <h5 class="mb-0">Order Items</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Product</th>
                                <th class="text-center">Quantity</th>
                                <th class="text-end">Price</th>
                                <th class="text-end pe-4">Total</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($order->items as $item)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <img src="{{ $item->product->image_path ?? 'https://placehold.co/60x60' }}" 
                                             class="rounded me-3" 
                                             alt="{{ $item->product->name }}" 
                                             style="width: 60px; height: 60px; object-fit: cover;"
                                             onerror="this.src='https://placehold.co/60x60?text=Not+Found'">
                                        <div>
                                            <a href="{{ route('product', $item->product->slug) }}" 
                                               class="text-decoration-none fw-semibold">
                                                {{ $item->product->name }}
                                            </a>
                                        </div>
                                    </div>
                                </td>
                                <td class="text-center">{{ $item->quantity }}</td>
                                <td class="text-end">${{ number_format($item->price_at_time, 2) }}</td>
                                <td class="text-end pe-4">
                                    <strong>${{ number_format($item->quantity * $item->price_at_time, 2) }}</strong>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="row g-4">
            <!-- Shipping Address -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="bi bi-geo-alt me-2"></i>Shipping Address</h6>
                    </div>
                    <div class="card-body">
                        <address class="mb-0">
                            <strong>{{ $order->address->full_name ?? 'N/A' }}</strong><br>
                            {{ $order->address->address_line1 ?? 'N/A' }}<br>
                            @if($order->address->address_line2)
                                {{ $order->address->address_line2 }}<br>
                            @endif
                            {{ $order->address->city ?? 'N/A' }}, 
                            {{ $order->address->state ?? 'N/A' }} 
                            {{ $order->address->postal_code ?? 'N/A' }}<br>
                            {{ $order->address->country ?? 'N/A' }}
                        </address>
                    </div>
                </div>
            </div>

            <!-- Order Summary -->
            <div class="col-md-6">
                <div class="card h-100">
                    <div class="card-header bg-white">
                        <h6 class="mb-0"><i class="bi bi-receipt me-2"></i>Order Summary</h6>
                    </div>
                    <div class="card-body">
                        <?php
                            $subtotal = $order->total_amount / 1.08;
                            $tax = $order->total_amount - $subtotal;
                        ?>
                        
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Subtotal</span>
                            <span>${{ number_format($subtotal, 2) }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Shipping</span>
                            <span class="text-success">Free</span>
                        </div>
                        <div class="d-flex justify-content-between mb-2">
                            <span class="text-muted">Tax</span>
                            <span>${{ number_format($tax, 2) }}</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between">
                            <strong>Total</strong>
                            <strong class="fs-5" style="color: var(--dd-primary);">
                                ${{ number_format($order->total_amount, 2) }}
                            </strong>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions -->
        <div class="mt-4 d-flex gap-2 justify-content-center">
            <a href="{{ route('orders') }}" class="btn btn-outline-primary">
                <i class="bi bi-list me-2"></i>View All Orders
            </a>
            <a href="{{ route('home') }}" class="btn btn-primary">
                <i class="bi bi-house me-2"></i>Continue Shopping
            </a>
        </div>
    </div>
</div>