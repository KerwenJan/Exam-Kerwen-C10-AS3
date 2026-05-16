<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Yakyn biz</title>
    <link rel="shortcut icon" href="{{ asset('img/download.jpg') }}" type="image/x-icon">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pagination.css') }}">
    <link rel="stylesheet" href="{{ asset('css/bootstrap-icons.min.css') }}">

    <script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
</head>

<body style="background-color: rgb(214, 190, 144);">
    @include('client.partials.navbar')
    
    @yield("main-content")
</body>

</html>
