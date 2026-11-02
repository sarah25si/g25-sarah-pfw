<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Data') - SaDaBi Donuts Admin</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('assets-admin/images/favicon.ico') }}">

    <!-- start css -->
    @include('layouts.admin.css')
    <!-- end css -->
</head>

<body>
    <!-- start sidebar -->
    @include('layouts.admin.sidebar')
    <!-- end sidebar -->

    <!-- start header (membuka .main-wrapper) -->
    @include('layouts.admin.header')
    <!-- end header -->

    <!-- start main content -->
    @yield('content')
    <!-- end main content -->

    </div> {{-- penutup .main-wrapper --}}

    <!-- start footer -->
    @include('layouts.admin.footer')
    <!-- end footer -->

    <!-- start js -->
    @include('layouts.admin.js')
    <!-- end js -->
</body>

</html>
