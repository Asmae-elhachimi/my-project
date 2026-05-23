<!DOCTYPE html>
<html>
<head>
    <title>Auth</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="d-flex justify-content-center align-items-center vh-100">

    {{ $slot }}
</body>
</html>