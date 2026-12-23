<!DOCTYPE html>
<html>

<head>
    <title>@yield('title')</title>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link href="/Social/auth/css/style.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css?family=Poppins:600&display=swap" rel="stylesheet">
    <script src="https://kit.fontawesome.com/a81368914c.js"></script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @include('layouts.partials._theme_styles')
</head>

<body>
    @yield('content')
    <script type="text/javascript" src="/Social/auth/js/main.js"></script>
</body>

</html>