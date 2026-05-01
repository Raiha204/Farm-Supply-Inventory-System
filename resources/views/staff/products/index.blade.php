<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl leading-tight">
                Product Management
            </h2>
            <a href="{{ route('staff.products.create') }}" class="farm-btn-primary">
                Add Product
            </a>
        </div>
    </x-slot>

    <div class="py-8 farm-page-bg">
        <div class="farm-container">
            <div class="farm-panel p-5">
                <x-alert-messages />

                <div class="overflow-x-auto">
                    <table class="farm-table">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Category</th>
                                <th>Price</th>
                                <th>Stock</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($products as $product)
                                <tr>
                                    <td>{{ $product->name }}</td>
                                    <td>{{ $product->category }}</td>
                                    <td>PHP {{ number_format($product->price, 2) }}</td>
                                    <td>
                                        <span class="farm-badge {{ $product->stock <= 10 ? 'farm-badge-warning' : 'farm-badge-success' }}">{{ $product->stock }}</span>
                                    </td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('staff.products.edit', $product) }}" class="farm-link-blue">Edit</a>
                                            <form method="POST" action="{{ route('staff.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="farm-link-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center farm-muted">No products found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $products->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
