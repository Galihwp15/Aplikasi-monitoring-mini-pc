<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">

    <title>SB Admin 2 - Dashboard</title>

    @include("apps.layouts.components.css")

</head>

<body id="page-top">

    <div id="wrapper">

        @include("apps.layouts.components.sidebar")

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

</body>

</html>
