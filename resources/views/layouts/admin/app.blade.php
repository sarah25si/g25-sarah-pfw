<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pelanggan - SaDaBi Donuts Admin</title>

    <link rel="icon" type="image/png" href="{{ asset('assets-admin/images/favicon.ico') }}">

  <!-- Local Third-Party Libraries -->
  <!-- Favicon -->
  <link rel="icon" type="image/png" href="{{ asset('assets-admin/images/favicon.ico') }}">

  <link rel="icon" type="image/png" href="{{ asset('assets/images/favicon.ico') }}">

  <!-- start css -->
@include('layouts.admin.css')
    <!-- end css -->
</head>

<body>
<!-- start sidebar -->
@include('layouts.admin.sidebar')
    <!-- end sidebar -->

    
<!-- start header -->
    @include('layouts.admin.header')
        <!-- end header -->

    <!-- start main content -->
@yield('content')
            <!-- end main content -->

        </div>

  <!-- start footer -->
@include('layouts.admin.footer')
<!-- end footer -->

    <!-- start js -->
    @include('layouts.admin.js')
    <!-- end js -->

</body>
</html>
