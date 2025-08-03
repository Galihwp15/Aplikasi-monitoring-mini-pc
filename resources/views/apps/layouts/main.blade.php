<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">


    <title>
        {{ config('app.name') }} - @stack("judul")
    </title>

    <!-- Tambahkan di <head> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <script src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    @include("apps.layouts.components.css")

    @stack("apps_css")

</head>

<body id="page-top">

    <div id="wrapper">

        @if (Auth::user()->role == "admin")
            @include("apps.layouts.components.sidebar.sidebar-admin-utama")
        @elseif(Auth::user()->role == "admincabang")
            @include("apps.layouts.components.sidebar.sidebar-admin-cabang")
        @endif

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                @include("apps.layouts.components.navbar")

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <div class="d-sm-flex align-items-center justify-content-between mb-4">
                        <h1 class="h3 mb-0 text-gray-800">
                            @stack("judul")
                        </h1>
                    </div>

                    @stack("apps")
                </div>
            </div>
            <!-- End of Main Content -->

            @include("apps.layouts.components.footer")

        </div>
    </div>

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    @include("apps.layouts.components.modal")

    @include("apps.layouts.components.js")

    @stack("apps_js")
</body>

</html>
