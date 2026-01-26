<?php

namespace App\Livewire;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Address;
use App\Models\Coupon;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Exception\ApiErrorException;

class CheckoutComponent extends Component
{
    public $selectedAddressId;
    public $clientSecret; // Stripe Payment Intent client secret

    public $cartItems = [];
    public $addresses = [];
    public $subtotal = 0;
    public $tax = 0;
    public $discountAmount = 0;
    public $finalTotal = 0;
    public $appliedCouponCode = null;

    public $processing = false;
    public $error = null;
    public $stripeKey;

    public function mount()
    {
        $cart = $this->getOrCreateCart();
        $this->cartItems = $cart->items()->with('product.category')->get()->toArray();

        if (empty($this->cartItems)) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }

        $this->addresses = Address::where('user_id', Auth::id())->get()->toArray();

        if (!empty($this->addresses)) {
            $defaultAddress = collect($this->addresses)->firstWhere('is_default', true);
            $this->selectedAddressId = $defaultAddress ? $defaultAddress['id'] : $this->addresses[0]['id'];
        }

        $this->calculateTotals();
        $this->createPaymentIntent();
        $this->stripeKey = env('STRIPE_KEY');
    }

    public function calculateTotals()
    {
        $this->subtotal = collect($this->cartItems)->sum(function ($item) {
            return $item['quantity'] * $item['product']['price'];
        });

        $taxRate = 0.08; // 8% tax rate
        $this->tax = $this->subtotal * $taxRate;

        // Get applied coupon from session
        $this->appliedCouponCode = Session::get('applied_coupon');
        $this->discountAmount = 0;

        if ($this->appliedCouponCode) {
            $coupon = Coupon::where('code', $this->appliedCouponCode)
                ->where('is_active', true)
                ->where('expires_at', '>=', now())
                ->first();

            if ($coupon) {
                if ($coupon->type === 'percentage') {
                    $this->discountAmount = ($this->subtotal * $coupon->value) / 100;
                } elseif ($coupon->type === 'fixed') {
                    $this->discountAmount = min($coupon->value, $this->subtotal);
                }
            } else {
                Session::forget('applied_coupon');
                $this->appliedCouponCode = null;
            }
        }

        $this->finalTotal = $this->subtotal - $this->discountAmount + $this->tax;
    }

    private function createPaymentIntent()
    {
        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            $paymentIntent = PaymentIntent::create([
                'amount' => (int)($this->finalTotal * 100), // Convert to cents
                'currency' => 'usd',
                'automatic_payment_methods' => [
                    'enabled' => true,
                ],
                'metadata' => [
                    'user_id' => Auth::id(),
                    'order_total' => $this->finalTotal,
                ],
            ]);

            $this->clientSecret = $paymentIntent->client_secret;
            // Store the ID temporarily if needed, but clientSecret is sufficient for client-side init
            $this->temporaryPaymentIntentId = $paymentIntent->id; // Add this temporary property
        } catch (\Exception $e) {
            $this->error = 'Failed to initialize payment: ' . $e->getMessage();
        }
    }

    // Add a temporary property to hold the PI ID from JS
    public $temporaryPaymentIntentId;

    // Function called by JavaScript with the confirmed PI ID
    public function handlePaymentSuccess($paymentIntentId)
    {
        // Store the ID received from JS
        $this->temporaryPaymentIntentId = $paymentIntentId;
        $this->processOrder();
    }

    public function processOrder()
    {
        $this->validate([
            'selectedAddressId' => 'required|exists:addresses,id',
        ], [
            'selectedAddressId.required' => 'Please select a delivery address.',
        ]);

        if (!$this->temporaryPaymentIntentId) {
            $this->error = 'Payment Intent ID not received. Please try again.';
            $this->processing = false;
            return;
        }

        $this->processing = true;
        $this->error = null;

        try {
            Stripe::setApiKey(env('STRIPE_SECRET'));

            // Retrieve the PaymentIntent using the ID received from JS
            $paymentIntent = PaymentIntent::retrieve($this->temporaryPaymentIntentId);

            // Verify the status is what we expect (succeeded or requires_capture)
            if (!in_array($paymentIntent->status, ['succeeded', 'requires_capture'])) {
                 $this->error = 'Payment status is not successful (' . $paymentIntent->status . '). Cannot process order.';
                 $this->processing = false;
                 return;
            }

            // --- Order Creation Logic ---
            $cart = $this->getOrCreateCart();
            $items = $cart->items()->with('product')->get();

            if ($items->isEmpty()) {
                $this->error = 'Your cart is empty.';
                $this->processing = false;
                return;
            }

            $address = Address::where('user_id', Auth::id())->findOrFail($this->selectedAddressId);

            $estimatedDelivery = now()->addDays(rand(3, 7));

            $order = Order::create([
                'user_id' => Auth::id(),
                'address_id' => $address->id,
                'order_status' => 'pending_admin_approval',
                'total_amount' => $this->finalTotal, // Use finalTotal calculated earlier
                'estimated_delivery' => $estimatedDelivery,
                'payment_intent_id' => $paymentIntent->id,
            ]);

            foreach ($items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                ]);

                $product = $item->product;
                $product->decrement('stock_quantity', $item->quantity);
            }

            $cart->items()->delete();
            Session::forget('applied_coupon');

            $this->processing = false;

            return redirect()->route('order.confirmation', $order->id);

        } catch (ApiErrorException $e) {
            $this->error = 'Payment verification error: ' . $e->getError()->message;
            $this->processing = false;
        } catch (\Exception $e) {
            $this->error = 'An error occurred: ' . $e->getMessage();
            $this->processing = false;
        }
    }

    private function getOrCreateCart()
    {
        if (Auth::check()) {
            $cart = Cart::firstOrCreate(
                ['user_id' => Auth::id()],
                ['session_id' => session()->getId()]
            );
        } else {
            $cart = Cart::firstOrCreate(
                ['session_id' => session()->getId()],
                ['user_id' => null]
            );
        }

        return $cart;
    }

    public function render()
    {
        return view('livewire.checkout-component')
            ->layout('layouts.master');
    }
}