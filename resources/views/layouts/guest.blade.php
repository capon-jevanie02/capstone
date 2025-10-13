<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet" 
          integrity="sha384-gH2yIJqNm6z6J5r8n1MX5gYv1hFZf7pqP1rZQzE+rjl6poH/e5nC5j0CkpF0rZ0v" crossorigin="anonymous">

</head>
<body class="font-sans text-gray-900 antialiased">

    <div class="min-vh-100 d-flex flex-column justify-content-center align-items-center pt-6 sm:pt-0 bg-light">
        <div>
            <a href="/">
                <x-application-logo class="w-20 h-20 fill-current text-gray-500" />
            </a>
        </div>

        <div class="w-100 sm:w-auto mt-4 px-4 py-4 bg-white shadow rounded">
            {{ $slot }}
        </div>
    </div>

    <!-- Bootstrap JS Bundle (with Popper) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js" 
            integrity="sha384-qj6bLzV9v6FzKz/1m3hODfHj7HsT+O8F3Kck5y7uI0Qk5V2qyzp8HvRH+Sg3zZ7I" crossorigin="anonymous"></script>
</body>
</html>
