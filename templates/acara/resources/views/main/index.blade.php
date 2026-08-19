<!DOCTYPE html>
<html lang="en">
<head>
    @include("includes.head")
</head>
<body>
    @include("includes.preloader")
    <!--**********************************
        Main wrapper start
    ***********************************-->
    <div id="main-wrapper">
        @include("includes.nav-header")
        @include("includes.chat-box")
        @include("includes.header")
        @include("includes.sidebar")
		<!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <div class="container-fluid">
                @include('includes.add-event')
                <!-- row -->
                @yield("content")
            </div>
        </div>
            
        <!--**********************************
            Content body end
        ***********************************-->
        @include("includes.footer")
    </div>
    <!--**********************************
        Main wrapper end
    ***********************************-->
    @include("includes.scripts")
    
</body>
</html>
