<x-guest-layout>
    <div class="min-h-screen flex items-center justify-center bg-gray-50 py-12">
        <div class="w-full max-w-md bg-white dark:bg-gray-800 shadow rounded-lg p-8">
            <div class="text-center mb-6">
                <span class="text-sm font-semibold" style="color: var(--primary);">Farm Supply Inventory</span>
                <h2 class="mt-2 text-2xl font-bold text-gray-900 dark:text-gray-100">Sign in to your account</h2>
                <p class="mt-1 text-sm farm-muted">Enter your credentials to continue.</p>
            </div>

            @if (session('status'))
                <div class="mt-4 rounded-lg px-3 py-2 text-sm" style="border: 1px solid rgba(var(--farm-leaf), 0.5); color: rgb(var(--farm-leaf)); background: rgba(var(--farm-leaf), 0.08);">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mt-4 rounded-lg px-3 py-2 text-sm" style="border: 1px solid rgba(var(--farm-ink), 0.12); color: rgb(var(--farm-ink)); background: rgba(var(--farm-ink), 0.03);">
                    <ul class="list-disc ps-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-200">Email</label>
                    <input id="email" class="farm-input w-full" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium mb-1 text-gray-700 dark:text-gray-200">Password</label>
                    <input id="password" class="farm-input w-full" type="password" name="password" required autocomplete="current-password">
                </div>

                <div class="flex items-center justify-between">
                    <label for="remember_me" class="inline-flex items-center gap-2">
                        <input id="remember_me" type="checkbox" name="remember" class="rounded" style="border-color: rgba(var(--farm-ink), 0.4); color: rgb(var(--farm-leaf));">
                        <span class="text-sm farm-muted">Remember me</span>
                    </label>

                    @if (Route::has('password.request'))
                        <a class="text-sm farm-link" href="{{ route('password.request') }}">Forgot?</a>
                    @endif
                </div>

                <button type="submit" class="farm-btn-primary w-full">Log In</button>

                @if (Route::has('register'))
                    <p class="text-center text-sm farm-muted">Need an account? <a href="{{ route('register') }}" class="farm-link">Register</a></p>
                @endif
            </form>
        </div>
    </div>
</x-guest-layout>
