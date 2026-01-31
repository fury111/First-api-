@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
    <div class="container-fluid px-4">
        <h1 class="mt-4">Order Details</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="{{ route('admin.orders.index') }}">Orders</a></li>
            <li class="breadcrumb-item active">Order #{{ $order->id }}</li>
        </ol>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-info-circle me-1"></i>
                Order Information
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h5>Customer Details</h5>
                        <p><strong>Name:</strong> {{ $order->user->name ?? 'N/A' }}</p>
                        <p><strong>Email:</strong> {{ $order->user->email ?? 'N/A' }}</p>
                        <p><strong>Address:</strong><br>
                            {{ $order->address->full_name ?? '' }}<br>
                            {{ $order->address->address_line1 ?? '' }}<br>
                            {{ $order->address->city ?? '' }}, {{ $order->address->state ?? '' }}
                            {{ $order->address->postal_code ?? '' }}
                        </p>
                    </div>
                    <div class="col-md-6">
                        <h5>Order Status</h5>
                        <p><strong>Status:</strong> <span
                                class="badge bg-{{ $order->order_status == 'delivered' ? 'success' : ($order->order_status == 'cancelled' ? 'danger' : 'warning') }}">{{ ucfirst(str_replace('_', ' ', $order->order_status)) }}</span>
                        </p>
                        <p><strong>Date Placed:</strong> {{ $order->created_at->format('M d, Y H:i') }}</p>
                        <p><strong>Estimated Delivery:</strong>
                            {{ $order->estimated_delivery ? $order->estimated_delivery->format('M d, Y') : 'Not Set' }}</p>
                        <p><strong>Payment Intent ID:</strong> {{ $order->payment_intent_id ?? 'N/A' }}</p>
                    </div>
                </div>
            </div>
        </div>

        <div class="card mb-4">
            <div class="card-header">
                <i class="fas fa-box me-1"></i>
                Order Items
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Quantity</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($order->items as $item)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($item->product->image_path)
                                            <img src="{{ Storage::url($item->product->image_path) }}"
                                                alt="{{ $item->product->name }}" width="50" class="me-2">
                                        @else
                                            <img src="https://placehold.co/50x50" alt="No Image" width="50" class="me-2">
                                        @endif
                                        {{ $item->product->name }}
                                    </div>
                                </td>
                                <td>{{ $item->quantity }}</td>
                                <td>${{ number_format($item->price_at_time ?? $item->product->price, 2) }}</td>
                                <td>${{ number_format(($item->price_at_time ?? $item->product->price) * $item->quantity, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total Amount:</th>
                            <th>${{ number_format($order->total_amount, 2) }}</th>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <div class="mb-4">
            <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">Back to Orders</a>
            <a href="{{ route('admin.orders.edit', $order->id) }}" class="btn btn-primary">Edit Order</a>
        </div>
    </div>
@endsection