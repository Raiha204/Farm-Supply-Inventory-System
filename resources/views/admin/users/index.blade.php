<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl leading-tight">
                Manage Users
            </h2>
            <a href="{{ route('admin.users.create') }}" class="farm-btn-primary">
                Add User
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
                                <th>Email</th>
                                <th>Role</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($users as $user)
                                <tr>
                                    <td>{{ $user->name }}</td>
                                    <td>{{ $user->email }}</td>
                                    <td><span class="farm-badge farm-badge-success">{{ $user->role }}</span></td>
                                    <td>
                                        <div class="flex items-center gap-3">
                                            <a href="{{ route('admin.users.edit', $user) }}" class="farm-link-blue">Edit</a>
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="farm-link-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="py-6 text-center farm-muted">No users found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">
                    {{ $users->links() }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
