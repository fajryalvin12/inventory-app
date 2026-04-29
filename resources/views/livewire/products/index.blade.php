<div style="max-width: 800px; margin: 20px auto; font-family: Arial;">
    <h2>Inventory Products</h2>

    <input type="text" wire:model.live="search" placeholder="Search product...">

    <hr>

    <h3>{{ $isEdit ? 'Edit Product' : 'Add Product' }}</h3>

    <input type="text" wire:model="name" placeholder="Name" style="margin:5px;">
    @error('name') <span>{{ $message }}</span> @enderror

    <input type="text" wire:model="category" placeholder="Category" style="margin:5px;">
    @error('category') <span>{{ $message }}</span> @enderror

    <input type="number" wire:model="stock" placeholder="Stock" style="margin:5px;">
    @error('stock') <span>{{ $message }}</span> @enderror

    <input type="text" wire:model="price" placeholder="Price" style="margin:5px;">
    @error('price') <span>{{ $message }}</span> @enderror

    <br><br>

    @if($isEdit)
        <button wire:click="update">Update</button>
        <button wire:click="resetForm">Cancel</button>
    @else
        <button wire:click="store" style="padding:5px 10px; cursor:pointer;">Save</button>
    @endif

    <hr>

    <table border="1" cellpadding="10" style="border-collapse: collapse; width:100%;">
        <thead>
            <tr>
                <th>Name</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Price</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category }}</td>
                    <td>{{ $product->stock }}</td>
                    <td>{{ $product->price }}</td>
                    <td>
                        <button wire:click="edit({{ $product->id }})">Edit</button>
                        <button 
                            onclick="confirm('Delete this data?') || event.stopImmediatePropagation()" 
                            wire:click="delete({{ $product->id }})"
                        >
                            Delete
                        </button>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">No data found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>