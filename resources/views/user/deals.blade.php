@extends('layouts.master')

@section('title', 'Deals & Offers')

@section('content')
    <!-- Page Header -->
    <div class="page-header">
        <div class="container text-center">
            <h1>Deals & Offers</h1>
            <p>Don't miss out on our amazing discounts!</p>
        </div>
    </div>

    <div class="container pb-5">
        <!-- Flash Sale Banner -->
        <div class="alert alert-danger d-flex align-items-center mb-4" role="alert">
            <i class="bi bi-lightning-charge-fill fs-4 me-3"></i>
            <div>
                <strong>Flash Sale!</strong> Ends in 23:45:12 - Up to 50% off select items
            </div>
        </div>

        <!-- Featured Deals -->
        <section class="mb-5">
            <h2 class="h4 mb-4">Today's Best Deals</h2>
            <div class="row g-4">
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm overflow-hidden">
                        <div class="row g-0">
                            <div class="col-5">
                                <img src="https://placehold.co/300x250/fee2e2/DC3545?text=50%25+OFF  "
                                    class="img-fluid h-100 object-fit-cover" alt="Deal">
                            </div>
                            <div class="col-7">
                                <div class="card-body">
                                    <span class="badge bg-danger mb-2">50% OFF</span>
                                    <h5 class="card-title">Vitamin C Supplements</h5>
                                    <p class="text-muted small mb-2">Boost your immunity with our premium supplements</p>
                                    <div class="mb-3">
                                        <span class="fs-4 fw-bold text-primary">$11.99</span>
                                        <span class="text-muted text-decoration-line-through ms-2">$23.99</span>
                                    </div>
                                    <a href="{{ route('product') }}" class="btn btn-primary">Shop Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card border-0 shadow-sm overflow-hidden">
                        <div class="row g-0">
                            <div class="col-5">
                                <img src="https://placehold.co/300x250/fef3c7/E67E22?text=40%25+OFF  "
                                    class="img-fluid h-100 object-fit-cover" alt="Deal">
                            </div>
                            <div class="col-7">
                                <div class="card-body">
                                    <span class="badge bg-warning text-dark mb-2">40% OFF</span>
                                    <h5 class="card-title">Organic Rice 5kg</h5>
                                    <p class="text-muted small mb-2">Premium quality organic rice for your family</p>
                                    <div class="mb-3">
                                        <span class="fs-4 fw-bold text-primary">$8.99</span>
                                        <span class="text-muted text-decoration-line-through ms-2">$14.99</span>
                                    </div>
                                    <a href="{{ route('product') }}" class="btn btn-primary">Shop Now</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- All Sale Items -->
        <section>
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="h4 mb-0">All Sale Items</h2>
                <select class="form-select form-select-sm" style="width: auto;">
                    <option>Biggest Discount</option>
                    <option>Price: Low to High</option>
                    <option>Price: High to Low</option>
                    <option>Newest</option>
                </select>
            </div>
            <div class="row g-4">
                @forelse($deals as $product)
                    <div class="col-6 col-md-4 col-lg-3">
                        @include('components.product-card', [
                            'product' => [
                                'name' => $product->name,
                                'price' => $product->price,
                                'old_price' => $product->old_price ?? null,
                                'category' => $product->category->name ?? 'Uncategorized',
                                'image' => $product->image_path,
                                'slug' => $product->slug,
                                'stock' => $product->stock_quantity,
                                'sale' => true
                            ]
                        ])
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <i class="bi bi-tag fs-1 text-muted mb-3"></i>
                        <h3>No deals active right now.</h3>
                        <p>Check back later for amazing offers!</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            <div class="mt-5">
                {{ $deals->links() }}
            </div>
        </section>
    </div>
@endsection