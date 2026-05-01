<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Create User
        </h2>
    </x-slot>

    <div class="py-8 farm-page-bg">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="farm-panel p-6">
                <x-alert-messages />

                <form method="POST" action="{{ route('admin.users.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="farm-label">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required class="farm-input">
                    </div>

                    <div>
                        <label class="farm-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required class="farm-input">
                    </div>

                    <div>
                        <label class="farm-label">Role</label>
                        <select name="role" class="farm-input">
                            <option value="staff" @selected(old('role') === 'staff')>Staff</option>
                            <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                        </select>
                    </div>

                    <div>
                        <label class="farm-label">Password</label>
                        <input type="password" name="password" required class="farm-input">
                    </div>

                    <div>
                        <label class="farm-label">Confirm Password</label>
                        <input type="password" name="password_confirmation" required class="farm-input">
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="farm-btn-primary">Save User</button>
                        <a href="{{ route('admin.users.index') }}" class="farm-btn-ghost">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
