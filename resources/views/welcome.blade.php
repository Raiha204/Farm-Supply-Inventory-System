<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Farm Supply Inventory</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen farm-page-bg">
        <div class="max-w-6xl mx-auto px-4 py-12">
            <div class="farm-panel p-8">
                <p class="text-sm font-semibold uppercase" style="color: var(--primary);">Farm Supply Inventory System</p>
                <h1 class="mt-3 text-3xl font-bold">Inventory, Sales, Suppliers, and Reports in one Laravel app</h1>
                

                <div class="mt-6 flex flex-wrap gap-3">
                    @auth
                        <a href="{{ route('dashboard') }}" class="farm-btn-primary">
                            Go to Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="farm-btn-primary">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="farm-btn-ghost">
                            Register
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </body>
</html>
