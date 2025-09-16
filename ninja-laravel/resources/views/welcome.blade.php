<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Premium Network</title>

    @vite('resources/css/app.css', 'resources/js/app.js')
</head>
<body class="text-center px-8 py-12">
    
    <h1>Welcome to Premium Group</h1>

    <a href="/premium" class="btn mt-4 inline-block">click here</a>
</body>
</html>