<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Group</title>
    @vite('resources/css/app.css', 'resources/js/app.js')
</head>
<body class="container">
    <header>

        <nav>
            <h1>PREMIUM GROUP</h1>
            <a href="/premium">
                Products & Services
            </a>

            <a href="/premium/create">
                Add a New product
            </a>
        </nav>
    </header>

    <main class="container">
        {{ $slot }}
    </main>
</body>
</html>