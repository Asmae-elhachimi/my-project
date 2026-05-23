
<!DOCTYPE html>
<html>
    <head>
        <title>Location Voitures</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">   
        <link rel="stylesheet" href="{{ asset('css/style.css') }}">
       {{-- Dans <head> --}}
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@tabler/icons-webfont@latest/dist/tabler-icons.min.css">
        @vite(['resources/js/app.js'])
    </head>
    <body class="d-flex flex-column min-vh-100 m-0 p-0">
        @include('Layouts.navbar')
        <div class="flex-fill p-0">
            @yield('main')
        </div>
        @include('Layouts.footer')
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
        <!-- <script src="{{ asset('js/app.js') }}" defer></script> -->
        <!-- JS -->
     
             
</body>
</html>