<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-[#0A1628] text-white">

    @include('partials.navbar')

    <main class="pt-24">
        @yield('content')
    </main>

    @include('partials.cta')

    @include('partials.footer')

</body>
</html>