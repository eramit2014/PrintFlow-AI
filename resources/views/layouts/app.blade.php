<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title')</title>

    @vite(['resources/css/app.css','resources/js/app.js'])
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

</head>

<body>

@include('components.navbar')

@include('components.sidebar')

<main style="margin-left:250px;padding:20px;">
    @include('components.alert')

    @yield('content')

</main>

@include('components.footer')

</body>

</html>