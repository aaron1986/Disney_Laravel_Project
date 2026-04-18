<!DOCTYPE html>
<html>
<head>
    <title>Example API Website</title>
        @vite('resources/css/app.css')
        @vite('resources/js/app.js')
</head>
<body>

    @include('partials.header')

    <main>
      @yield('content')
    </main>

</body>
</html>