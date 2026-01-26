<?php

namespace App\Livewire; // Make sure this is correct

use App\Models\Order;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log; // Add this
use Carbon\Carbon;

class ConfirmationComponent extends Component
{
    public $order;
    public $orderId; // Add this public property to hold the ID if needed elsewhere

    public function mount($id) // The parameter name $id must match the route placeholder {id}
    {
        Log::info("ConfirmationComponent: mount() called with ID: " . $id);

        $this->orderId = $id; // Assign the ID to the public property

        try {
            $this->order = Order::with(['items.product', 'address'])
                ->where('user_id', Auth::id())
                ->findOrFail($id);

            Log::info("ConfirmationComponent: Order loaded successfully. ID: " . $this->order->id);

            // Convert estimated_delivery if it's a string
            if ($this->order->estimated_delivery && !($this->order->estimated_delivery instanceof Carbon)) {
                $this->order->estimated_delivery = Carbon::parse($this->order->estimated_delivery);
                Log::info("ConfirmationComponent: Converted estimated_delivery to Carbon instance.");
            }

        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            Log::error("ConfirmationComponent: Order not found for ID: " . $id . " and user: " . Auth::id());
            abort(404); // Or handle as needed
        } catch (\Exception $e) {
            Log::error("ConfirmationComponent: Error loading order: " . $e->getMessage());
            throw $e; // Re-throw to see error clearly
        }
    }

    public function render()
    {
        Log::info("ConfirmationComponent: render() called for order ID: " . ($this->order->id ?? 'UNKNOWN'));
        return view('livewire.confirmation-component');
    }
}