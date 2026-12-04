<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <link rel="preconnect" href="https://fonts.bunny.net">

    <link
        href="https://fonts.bunny.net/css?family=lora:500,600,700|plus-jakarta-sans:400,500,600,700&display=swap"
        rel="stylesheet"
    >

    <title>@yield('title', 'Charity Hub - BINUS University')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>

    <div class="page-container">

        {{-- HEADER --}}
        @include('components.header', [
            'breadcrumbs' => $breadcrumbs ?? []
        ])

        {{-- MAIN CONTENT --}}
        <main class="main-content">
            @yield('content')
        </main>

        {{-- FOOTER --}}
        @include('components.footer')

    </div>

</body>

</html>