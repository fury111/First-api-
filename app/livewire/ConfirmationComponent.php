<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class ConfirmationComponent extends Component
{
    public $order = null; // Initialize as null
    public $orderId;
    public $loading = true;
    public $error = null;

    public function mount($id)
    {
        Log::info("ConfirmationComponent: mount() called with ID: " . $id);

        // Validate ID
        if (empty($id) || !is_numeric($id)) {
            $this->error = 'Invalid order ID provided.';
            $this->loading = false;
            return;
        }

        $this->orderId = (int) $id;

        try {
            // Load order with required relationships
            $this->order = Order::with(['items.product', 'address', 'user'])
                ->where('user_id', Auth::id())
                ->findOrFail($this->orderId);

            Log::info("ConfirmationComponent: Order loaded successfully. ID: " . $this->order->id);

            // Convert estimated_delivery if needed
            if ($this->order->estimated_delivery && !($this->order->estimated_delivery instanceof Carbon)) {
                $this->order->estimated_delivery = Carbon::parse($this->order->estimated_delivery);
                Log::info("ConfirmationComponent: Converted estimated_delivery to Carbon instance.");
            }

            $this->loading = false;

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            $this->error = 'Order not found or you don\'t have permission to view it.';
            $this->loading = false;
            Log::error("ConfirmationComponent: Order not found for ID: {$this->orderId} and user: " . Auth::id());
        } catch (\Exception $e) {
            $this->error = 'An error occurred while loading your order.';
            $this->loading = false;
            Log::error("ConfirmationComponent: Error loading order: " . $e->getMessage());
        }
    }

    public function render()
    {
        return view('livewire.confirmation-component');
    }
}