<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Cart;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;

class ProductCard extends Component
{
    public $product;

    public function mount($product)
    {
        // Handle both Array and Model
        $this->product = $product;
    }

    public function addToCart()
    {
        $productModel = $this->product instanceof Product ? $this->product : Product::find($this->product['id'] ?? null);

        if (!$productModel) {
            $this->dispatch('swal', ['title' => 'Error', 'text' => 'Product not found.', 'icon' => 'error']);
            return;
        }

        if ($productModel->stock_quantity < 1) {
            $this->dispatch('swal', ['title' => 'Out of Stock', 'text' => 'This item is currently out of stock.', 'icon' => 'warning']);
            return;
        }

        $cart = $this->getOrCreateCart();
        $existingItem = $cart->items()->where('product_id', $productModel->id)->first();

        if ($existingItem) {
            if ($existingItem->quantity + 1 > $productModel->stock_quantity) {
                $this->dispatch('toast', ['title' => 'Stock limit reached', 'icon' => 'warning']);
                return;
            }
            $existingItem->increment('quantity');
        } else {
            $cart->items()->create([
                'product_id' => $productModel->id,
                'quantity' => 1,
            ]);
        }

        $this->dispatch('cartUpdated'); // To update the cart counter in navbar
        $this->dispatch('toast', ['title' => 'Added to cart', 'icon' => 'success']);
    }

    private function getOrCreateCart()
    {
        if (Auth::check()) {
            return Cart::firstOrCreate(
                ['user_id' => Auth::id()],
                ['session_id' => session()->getId()]
            );
        } else {
            return Cart::firstOrCreate(
                ['session_id' => session()->getId()],
                ['user_id' => null]
            );
        }
    }

    public function render()
    {
        return view('livewire.product-card');
    }
}
