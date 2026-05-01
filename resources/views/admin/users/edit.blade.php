<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl leading-tight">
            Edit User
        </h2>
    </x-slot>

    <div class="py-8 farm-page-bg">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="farm-panel p-6">
                <x-alert-messages />

                <form method="POST" action="{{ route('admin.users.update', $user) }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label class="farm-label">Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required class="farm-input">
                    </div>

                    <div>
                        <label class="farm-label">Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="farm-input">
                    </div>

                    <div>
                        <label class="farm-label">Role</label>
                        <select name="role" class="farm-input">
                            <option value="staff" @selected(old('role', $user->role) === 'staff')>Staff</option>
                            <option value="admin" @selected(old('role', $user->role) === 'admin')>Admin</option>
                        </select>
                    </div>

                    <div>
                        <label class="farm-label">New Password (optional)</label>
                        <input type="password" name="password" class="farm-input">
                    </div>

                    <div>
                        <label class="farm-label">Confirm New Password</label>
                        <input type="password" name="password_confirmation" class="farm-input">
                    </div>

                    <div class="flex flex-wrap gap-3">
                        <button type="submit" class="farm-btn-primary">Update User</button>
                        <a href="{{ route('admin.users.index') }}" class="farm-btn-ghost">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
