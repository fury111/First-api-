<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;

class ProductForm extends Component
{
    use WithFileUploads;

    public $product;
    public $name;
    public $category_id;
    public $price;
    public $stock_quantity;
    public $description;
    public $image;
    public $existingImage;

    public function mount($product = null)
    {
        if ($product) {
            $this->product = $product;
            $this->name = $product->name;
            $this->category_id = $product->category_id;
            $this->price = $product->price;
            $this->stock_quantity = $product->stock_quantity;
            $this->description = $product->description;
            $this->existingImage = $product->image_path;
        }
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048', // 2MB Max
        ];
    }

    public function save()
    {
        $this->validate();

        $imagePath = $this->existingImage;

        if ($this->image) {
            // Delete old image if exists and we are updating
            if ($this->existingImage) {
                Storage::disk('public')->delete($this->existingImage);
            }
            $imagePath = $this->image->store('product_images', 'public');
        }

        if ($this->product) {
            // Update
            $this->product->update([
                'name' => $this->name,
                'category_id' => $this->category_id,
                'price' => $this->price,
                'stock_quantity' => $this->stock_quantity,
                'description' => $this->description,
                'image_path' => $imagePath,
            ]);
            $message = 'Product updated successfully!';
        } else {
            // Create
            Product::create([
                'name' => $this->name,
                'category_id' => $this->category_id,
                'price' => $this->price,
                'stock_quantity' => $this->stock_quantity,
                'description' => $this->description,
                'image_path' => $imagePath,
                'sales_count' => 0,
            ]);
            $message = 'Product created successfully!';
        }

        session()->flash('success', $message);
        return redirect()->route('admin.products.index');
    }

    public function render()
    {
        $categories = Category::all();
        return view('livewire.admin.product-form', compact('categories'))
            ->extends('layouts.admin_master')
            ->section('content');
    }
}
