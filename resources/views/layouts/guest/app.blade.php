<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>@yield('title', 'Home') - Sadabi Donuts</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- start css -->
    @include('layouts.guest.css')
    <!-- end css -->
</head>

<body>
    <!-- start navbar -->
    @include('layouts.guest.navbar')
    <!-- end navbar -->

    <!-- start main content -->
    @yield('content')
    <!-- end main content -->

    <!-- start footer -->
    @include('layouts.guest.footer')
    <!-- end footer -->

    <!-- start js -->
    @include('layouts.guest.js')
    <!-- end js -->
</body>

</html>
