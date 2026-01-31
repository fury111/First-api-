<div class="card h-100 product-card">
    <div class="product-image position-relative">
        @php
            $imagePath = $product instanceof \App\Models\Product ? $product->image_path : ($product['image'] ?? 'https://placehold.co/300x200/e8f5e9/2D5A27?text=Product');
            $name = $product instanceof \App\Models\Product ? $product->name : ($product['name'] ?? 'Sample Product');
            $isSale = $product instanceof \App\Models\Product ? ($product->flashSale ? true : false) : ($product['sale'] ?? false);
            $stock = $product instanceof \App\Models\Product ? $product->stock_quantity : ($product['stock'] ?? 0);
            $slug = $product instanceof \App\Models\Product ? $product->slug : ($product['slug'] ?? '#');
            $categoryName = $product instanceof \App\Models\Product ? ($product->category->name ?? 'Uncategorized') : ($product['category'] ?? 'Uncategorized');
            $price = $product instanceof \App\Models\Product ? $product->price : ($product['price'] ?? 0);
            $oldPrice = $product instanceof \App\Models\Product ? ($product->flashSale ? $product->price * 1.2 : null) : ($product['old_price'] ?? null);
        @endphp

        <a href="{{ route('product', ['slug' => $slug]) }}" class="text-decoration-none">
            <img src="{{ $imagePath }}" class="card-img-top" alt="{{ $name }}">
        </a>

        @if($isSale)
            <span class="badge bg-danger position-absolute top-0 start-0 m-2">Sale</span>
        @endif

        @if($stock <= 0)
            <div
                class="position-absolute top-0 start-0 w-100 h-100 bg-dark bg-opacity-50 d-flex align-items-center justify-content-center">
                <span class="text-white fw-bold">Out of Stock</span>
            </div>
        @endif
    </div>

    <div class="card-body d-flex flex-column">
        <a href="{{ route('product', ['slug' => $slug]) }}" class="text-decoration-none text-dark">
            <h6 class="card-title">{{ $name }}</h6>
        </a>
        <p class="text-muted small">Category: {{ $categoryName }}</p>

        <div class="d-flex align-items-center mb-3">
            @if($oldPrice && $isSale)
                <p class="text-primary fw-bold mb-0 me-2">${{ number_format($oldPrice, 2) }}</p>
                <p class="text-muted text-decoration-line-through small mb-0 me-2">${{ number_format($price, 2) }}</p>
            @else
                <p class="text-primary fw-bold mb-0">${{ number_format($price, 2) }}</p>
            @endif
        </div>

        <div class="mt-auto">
            @if($stock > 0)
                <div class="d-flex gap-2">
                    <a href="{{ route('product', ['slug' => $slug]) }}"
                        class="btn btn-outline-primary btn-sm flex-grow-1">View</a>
                    <button wire:click.prevent="addToCart" class="btn btn-primary btn-sm flex-grow-1">
                        <i class="bi bi-cart-plus"></i> Add
                    </button>
                </div>
            @else
                <button class="btn btn-secondary btn-sm w-100" disabled>Out of Stock</button>
            @endif
        </div>
    </div>
</div>