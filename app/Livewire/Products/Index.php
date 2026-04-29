<?php

namespace App\Livewire\Products;

use Livewire\Component;
use App\Models\Product;

class Index extends Component
{
    public $name, $category, $stock, $price;
    public $search = '';

    public $productId;
    public $isEdit = false;

    // 🔍 READ + SEARCH
    public function render()
    {
        $products = Product::where('name', 'like', "%{$this->search}%")
            ->latest()
            ->get();

        return view('livewire.products.index', compact('products'));
    }

    // ✅ VALIDATION
    public function rules()
    {
        return [
            'name' => 'required|min:3',
            'category' => 'required',
            'stock' => 'required|integer|min:0',
            'price' => 'required|numeric',
        ];
    }

    // ➕ CREATE
    public function store()
    {
        $this->validate();

        Product::create([
            'name' => $this->name,
            'category' => $this->category,
            'stock' => $this->stock,
            'price' => $this->price,
        ]);

        $this->resetForm();
    }

    // ✏️ EDIT (fill form)
    public function edit($id)
    {
        $product = Product::findOrFail($id);

        $this->productId = $id;
        $this->name = $product->name;
        $this->category = $product->category;
        $this->stock = $product->stock;
        $this->price = $product->price;

        $this->isEdit = true;
    }

    // 🔄 UPDATE
    public function update()
    {
        $this->validate();

        Product::find($this->productId)->update([
            'name' => $this->name,
            'category' => $this->category,
            'stock' => $this->stock,
            'price' => $this->price,
        ]);

        $this->resetForm();
        $this->isEdit = false;
    }

    // ❌ DELETE
    public function delete($id)
    {
        Product::find($id)->delete();
    }

    // 🔄 RESET FORM
    public function resetForm()
    {
        $this->name = '';
        $this->category = '';
        $this->stock = '';
        $this->price = '';
        $this->productId = null;
    }
}