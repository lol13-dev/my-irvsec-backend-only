<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>IrvAwareness | @yield('title')</title>

    @include('frontend.layouts.partials.style')
</head>
<body>
    @include('frontend.layouts.partials.navbar')

    <main>
        @yield ('content')
    </main>

    @include('frontend.layouts.partials.footer')
</body>
</html>