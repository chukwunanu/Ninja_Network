<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Network|Home</title>

    @vite('resources/css/app.css', 'resources/js/app.js')
</head>
<body>

    <x-header>
        
        <x-nav>
            <x-anchor href="{{ route('show.login') }}" class="btn bg-gray-600">
                Login
            </x-anchor>
        
            <x-anchor href="{{route('show.register')}}" class="btn bg-gray-600">
                Register
            </x-anchor>
        </x-nav>
    </x-header>
    
    <main class="container mx-auto mt-24">
        <h1>Welcome to Premium Group</h1>
        <div class="text-center p-4">
            <p>For all your quality products and services.</p>

        <a href="/premium" class="btn mt-4 inline-block">click here</a>
        </div>
    </main>
</body>
</html>