<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl leading-tight">
                Manage Suppliers
            </h2>
            <a href="{{ route('admin.suppliers.create') }}" class="farm-btn-primary">
                Add Supplier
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
                                <th>Supplier Name</th>
                                <th>Phone Contact</th>
                                <th>Address</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($suppliers as $supplier)
                                <tr>
                                    <td>{{ $supplier->full_name }}</td>
                                    <td>{{ $supplier->phone_number }}</td>
                                    <td>{{ $supplier->address }}</td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('admin.suppliers.edit', $supplier) }}" class="farm-link-blue">Edit</a>
                                            <form method="POST" action="{{ route('admin.suppliers.destroy', $supplier) }}" onsubmit="return confirm('Delete this supplier?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="farm-link-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center farm-muted">No suppliers found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $suppliers->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
