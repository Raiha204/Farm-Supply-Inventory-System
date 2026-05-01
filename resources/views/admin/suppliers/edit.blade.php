<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Edit Supplier
        </h2>
    </x-slot>

    <div class="py-8 farm-page-bg">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="farm-panel p-6">
                <x-alert-messages />

                <form method="POST" action="{{ route('admin.suppliers.update', $supplier) }}" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="farm-label">First Name</label>
                            <input type="text" name="first_name" value="{{ old('first_name', $supplier->first_name) }}" required class="farm-input">
                        </div>

                        <div>
                            <label class="farm-label">Middle Name</label>
                            <input type="text" name="middle_name" value="{{ old('middle_name', $supplier->middle_name) }}" class="farm-input">
                        </div>

                        <div>
                            <label class="farm-label">Last Name</label>
                            <input type="text" name="last_name" value="{{ old('last_name', $supplier->last_name) }}" required class="farm-input">
                        </div>
                    </div>

                    <div>
                        <label class="farm-label">Phone Contact Number</label>
                        <input type="text" name="phone_number" value="{{ old('phone_number', $supplier->phone_number) }}" required class="farm-input">
                    </div>

                    <div>
                        <label class="farm-label">Address</label>
                        <input type="text" name="address" value="{{ old('address', $supplier->address) }}" required class="farm-input">
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="farm-btn-primary">Update Supplier</button>
                        <a href="{{ route('admin.suppliers.index') }}" class="farm-btn-ghost">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
