<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Edit Product
        </h2>
    </x-slot>

    <div class="py-8 farm-page-bg">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="farm-panel p-6">
                <x-alert-messages />

                <form method="POST" action="{{ route('staff.products.update', $product) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="farm-label">Product Name</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="farm-input">
                    </div>

                    <div>
                        <label class="farm-label">Category</label>
                        <input type="text" name="category" value="{{ old('category', $product->category) }}" required class="farm-input">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="farm-label">Price</label>
                            <input type="number" step="0.01" min="0.01" name="price" value="{{ old('price', $product->price) }}" required class="farm-input">
                        </div>
                        <div>
                            <label class="farm-label">Stock</label>
                            <input type="number" min="0" name="stock" value="{{ old('stock', $product->stock) }}" required class="farm-input">
                        </div>
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="farm-btn-primary">Update Product</button>
                        <a href="{{ route('staff.products.index') }}" class="farm-btn-ghost">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
