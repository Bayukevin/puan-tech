<!doctype html>
<html lang="en" data-layout="vertical" data-topbar="light" data-sidebar="dark" data-sidebar-size="lg" data-sidebar-image="none" data-preloader="disable">

<head>
    @include('includes.head')
</head>

<body>
    <!-- Begin page -->
    <div id="layout-wrapper">

        @include('includes.header')
        @include('includes.remove-notification')
        @include('includes.sidebar')
        <div class="main-content">
            <div class="page-content">
                <div class="container-fluid">
                    @yield('content')
                </div>
                <!-- container-fluid -->
            </div>
            <!-- End Page-content -->
            @include('includes.footer')
        </div>
        <!-- end main content-->
    </div>
    @include('includes.back-to-top')
    @include('includes.preloader')
    @include('includes.theme-setting')
    @include('includes.script')
</body>

</html>
