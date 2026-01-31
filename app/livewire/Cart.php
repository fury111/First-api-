<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Cart as CartModel;
use App\Models\CartItem;
use App\Models\Coupon;
use Illuminate\Support\Facades\Auth;

class Cart extends Component
{
    public $couponCode = '';

    protected $listeners = ['cartUpdated' => '$refresh'];

    public function getCartProperty()
    {
        if (Auth::check()) {
            return CartModel::firstOrCreate(
                ['user_id' => Auth::id()],
                ['session_id' => session()->getId()]
            );
        } else {
            return CartModel::firstOrCreate(
                ['session_id' => session()->getId()],
                ['user_id' => null]
            );
        }
    }

    public function getItemsProperty()
    {
        return $this->cart->items()->with('product.category')->get();
    }

    public function getTotalsProperty()
    {
        $subtotal = $this->items->sum(function ($item) {
            return $item->quantity * $item->product->price;
        });

        $taxRate = 0.08;
        $tax = $subtotal * $taxRate;
        $total = $subtotal + $tax;

        $discountAmount = 0;
        $discountPercentage = 0;
        $appliedCoupon = session('applied_coupon');

        if ($appliedCoupon) {
            $coupon = Coupon::where('code', $appliedCoupon)
                ->where('is_active', true)
                ->where('expires_at', '>=', now())
                ->first();

            if ($coupon) {
                if ($coupon->type === 'percentage') {
                    $discountPercentage = $coupon->value;
                    $discountAmount = ($subtotal * $coupon->value) / 100;
                } elseif ($coupon->type === 'fixed') {
                    $discountAmount = min($coupon->value, $subtotal);
                }
            } else {
                session()->forget('applied_coupon');
                $appliedCoupon = null;
            }
        }

        $finalTotal = max(0, $subtotal - $discountAmount + $tax);

        return [
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discountAmount' => $discountAmount,
            'discountPercentage' => $discountPercentage,
            'finalTotal' => $finalTotal,
            'appliedCoupon' => $appliedCoupon
        ];
    }

    public function updateQuantity($itemId, $qty)
    {
        $item = CartItem::find($itemId);

        if (!$item)
            return;

        // Security check
        if ($item->cart_id !== $this->cart->id)
            return;

        $qty = max(1, intval($qty));

        if ($qty > $item->product->stock_quantity) {
            $this->dispatch('swal', ['title' => 'Error', 'text' => 'Requested quantity exceeds stock.', 'icon' => 'error']);
            return;
        }

        $item->update(['quantity' => $qty]);
        $this->dispatch('toast', ['title' => 'Cart updated', 'icon' => 'success']);
        $this->dispatch('cartUpdated');
    }

    public function removeItem($itemId)
    {
        $item = CartItem::find($itemId);
        if ($item && $item->cart_id === $this->cart->id) {
            $item->delete();
            $this->dispatch('toast', ['title' => 'Item removed', 'icon' => 'success']);
            $this->dispatch('cartUpdated');
        }
    }

    public function clearCart()
    {
        $this->cart->items()->delete();
        session()->forget('applied_coupon');
        $this->dispatch('swal', ['title' => 'Cart Cleared', 'text' => 'All items have been removed.', 'icon' => 'success']);
        $this->dispatch('cartUpdated');
    }

    public function applyCoupon()
    {
        $this->validate(['couponCode' => 'required|string']);

        $coupon = Coupon::where('code', $this->couponCode)
            ->where('is_active', true)
            ->where('expires_at', '>=', now())
            ->first();

        if (!$coupon) {
            $this->dispatch('swal', ['title' => 'Error', 'text' => 'Invalid or expired coupon code.', 'icon' => 'error']);
            return;
        }

        $subtotal = $this->totals['subtotal'];
        if ($subtotal < $coupon->minimum_amount) {
            $this->dispatch('swal', ['title' => 'Error', 'text' => 'Minimum order amount not met for this coupon.', 'icon' => 'error']);
            return;
        }

        session(['applied_coupon' => $this->couponCode]);
        $this->couponCode = '';
        $this->dispatch('swal', ['title' => 'Success', 'text' => 'Coupon applied successfully!', 'icon' => 'success']);
    }

    public function removeCoupon()
    {
        session()->forget('applied_coupon');
        $this->dispatch('toast', ['title' => 'Coupon removed', 'icon' => 'info']);
    }

    public function render()
    {
        // Get recommended products
        $cartProductIds = $this->items->pluck('product_id')->toArray();
        $recommended = \App\Models\Product::whereNotIn('id', $cartProductIds)
            ->where('stock_quantity', '>', 0)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('livewire.cart', [
            'items' => $this->items,
            'totals' => $this->totals,
            'recommended' => $recommended
        ]);
    }
}
