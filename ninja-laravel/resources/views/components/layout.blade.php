<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Premium Group</title>
        @vite('resources/css/app.css', 'resources/js/app.js')
    </head>
    <body>
       
        <x-header>
            <x-nav>
                @guest
                    <x-anchor href="{{route('show.login')}}">
                        Login
                    </x-anchor>

                    <x-anchor href="{{route('show.register')}}">
                        Register
                    </x-anchor>
                @endguest

                @auth
                    <x-anchor href="{{ route('premium.index') }}">
                        Ninja Network
                    </x-anchor>

                    <x-anchor href="{{route('premium.create')}}">
                        Add New Ninja
                    </x-anchor>

                    <form action="{{ route('logout') }}" method="POST" class="m-0">
                        @csrf
                        <button class="btn">
                            Logout
                        </button>
                    </form>
                @endauth
            </x-nav>
        </x-header>

         @if(Session('success'))
            <div id="flash" class="p-4 text-center bg-green-100 text-green-500 font-bold">
                {{ Session('success') }}
            </div>
        @endif
    
        <main class="container">
            {{ $slot }}
        </main>
    </body>
</html>