<div>
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3">{{ $product ? 'Edit Product' : 'Create New Product' }}</h1>
        <a href="{{ route('admin.products.index') }}" class="btn btn-outline-secondary">
            <i class="bi bi-arrow-left me-2"></i>Back to List
        </a>
    </div>

    <div class="card">
        <div class="card-body">
            <form wire:submit="save">
                <div class="row">
                    <div class="col-md-8">
                        <!-- Name -->
                        <div class="mb-3">
                            <label class="form-label">Product Name</label>
                            <input type="text" wire:model="name"
                                class="form-control @error('name') is-invalid @enderror">
                            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Description -->
                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea wire:model="description"
                                class="form-control @error('description') is-invalid @enderror" rows="5"></textarea>
                            @error('description') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Price ($)</label>
                                <input type="number" wire:model="price" step="0.01"
                                    class="form-control @error('price') is-invalid @enderror">
                                @error('price') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Stock Quantity</label>
                                <input type="number" wire:model="stock_quantity"
                                    class="form-control @error('stock_quantity') is-invalid @enderror">
                                @error('stock_quantity') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <!-- Category -->
                        <div class="mb-3">
                            <label class="form-label">Category</label>
                            <select wire:model="category_id"
                                class="form-select @error('category_id') is-invalid @enderror">
                                <option value="">Select Category</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>

                        <!-- Image Upload -->
                        <div class="mb-3">
                            <label class="form-label">Product Image</label>

                            <!-- Image Preview -->
                            @if ($image)
                                <div class="mb-2">
                                    <img src="{{ $image->temporaryUrl() }}" class="img-thumbnail"
                                        style="max-height: 200px;">
                                </div>
                            @elseif ($existingImage)
                                <div class="mb-2">
                                    <img src="{{ asset('storage/' . $existingImage) }}" class="img-thumbnail"
                                        style="max-height: 200px;">
                                </div>
                            @endif

                            <input type="file" wire:model="image"
                                class="form-control @error('image') is-invalid @enderror">
                            <div wire:loading wire:target="image" class="text-sm text-muted mt-1">Uploading...</div>
                            @error('image') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>

                <div class="mt-4 border-top pt-3">
                    <button type="submit" class="btn btn-primary btn-lg">
                        <i class="bi bi-save me-2"></i>{{ $product ? 'Update Product' : 'Create Product' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>