<!DOCTYPE html>
<html data-bs-theme="light" lang="en-US" dir="ltr">


<!-- Added by HTTrack --><meta http-equiv="content-type" content="text/html;charset=utf-8" /><!-- /Added by HTTrack -->
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- ===============================================--><!--    Document Title--><!-- ===============================================-->
    <title>{{$setting->website_name ?? ''}} | Login</title>

    <!-- ===============================================--><!--    Favicons--><!-- ===============================================-->
    <link rel="apple-touch-icon" sizes="180x180" href="{{asset($setting->icon)}}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{asset($setting->icon)}}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{asset($setting->icon)}}">
    <link rel="shortcut icon" type="image/x-icon" href="{{asset($setting->icon)}}">
    <link rel="manifest" href="{{asset('/')}}admin/assets/img/favicons/manifest.json">
    <meta name="msapplication-TileImage" content="{{asset('/')}}admin/assets/img/favicons/mstile-150x150.png">
    <meta name="theme-color" content="#ffffff">
    <script src="{{asset('/')}}admin/assets/js/config.js"></script>
    <script src="{{asset('/')}}admin/vendors/simplebar/simplebar.min.js"></script>

    <!-- ===============================================--><!--    Stylesheets--><!-- ===============================================-->
    <link rel="preconnect" href="https://fonts.gstatic.com/">
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,500,600,700%7cPoppins:300,400,500,600,700,800,900&amp;display=swap" rel="stylesheet">
    <link href="{{asset('/')}}admin/vendors/simplebar/simplebar.min.css" rel="stylesheet">
    <link href="{{asset('/')}}admin/assets/css/theme-rtl.min.css" rel="stylesheet" id="style-rtl">
    <link href="{{asset('/')}}admin/assets/css/theme.min.css" rel="stylesheet" id="style-default">
    <link href="{{asset('/')}}admin/assets/css/user-rtl.min.css" rel="stylesheet" id="user-style-rtl">
    <link href="{{asset('/')}}admin/assets/css/user.min.css" rel="stylesheet" id="user-style-default">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet" />
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script>
        var isRTL = JSON.parse(localStorage.getItem('isRTL'));
        if (isRTL) {
            var linkDefault = document.getElementById('style-default');
            var userLinkDefault = document.getElementById('user-style-default');
            linkDefault.setAttribute('disabled', true);
            userLinkDefault.setAttribute('disabled', true);
            document.querySelector('html').setAttribute('dir', 'rtl');
        } else {
            var linkRTL = document.getElementById('style-rtl');
            var userLinkRTL = document.getElementById('user-style-rtl');
            linkRTL.setAttribute('disabled', true);
            userLinkRTL.setAttribute('disabled', true);
        }
    </script>

</head>

<body>
<!-- ===============================================--><!--    Main Content--><!-- ===============================================-->
<main class="main" id="top">
    <div class="container-fluid">
        <div class="row min-vh-100 flex-center g-0">
            <div class="col-lg-8 col-xxl-5 py-3 position-relative">
                <img class="bg-auth-circle-shape" src="{{asset('/')}}admin/assets/img/icons/spot-illustrations/bg-shape.png" alt="" width="250">
                <img class="bg-auth-circle-shape-2" src="{{asset('/')}}admin/assets/img/icons/spot-illustrations/shape-1.png" alt="" width="150">
                <div class="card overflow-hidden z-1">
                    <div class="card-body p-0">
                        <div class="row g-0 h-100">
                            <div class="col-md-5 text-center bg-card-gradient">
                                <div class="position-relative p-4 pt-md-5 pb-md-7" data-bs-theme="light">
                                    <div class="bg-holder bg-auth-card-shape" style="background-image:url({{asset('/')}}admin/assets/img/icons/spot-illustrations/half-circle.png);"></div><!--/.bg-holder-->
                                    <div class="z-1 position-relative">
                                        <a class="link-light nav-link mb-4 font-sans-serif fs-5 d-inline-block fw-bolder">{{$setting->website_name ?? ''}}</a>
                                        <p class="text-white">{{$setting->website_title ?? ''}}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-7 d-flex flex-center">
                                <div class="p-4 p-md-5 flex-grow-1">
                                    <div class="row flex-between-center">
                                        <div class="col-auto">
                                            <h3>Admin Login</h3>
                                        </div>
                                    </div>
                                    <form action="{{route('admin.login')}}" method="post">
                                        @csrf
                                        <div class="mb-3">
                                            <label class="form-label" for="card-email">Email address</label>
                                            <input name="email" class="form-control" id="card-email" type="email" />
                                        </div>
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between">
                                                <label class="form-label" for="card-password">Password</label>
                                            </div>
                                            <input name="password" class="form-control" id="card-password" type="password" />
                                        </div>
                                        <div class="mb-3"><button class="btn btn-primary d-block w-100 mt-3" type="submit" name="submit">Log in</button></div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main><!-- ===============================================--><!--    End of Main Content--><!-- ===============================================-->

<!-- ===============================================--><!--    JavaScripts--><!-- ===============================================-->
<script src="{{asset('/')}}admin/vendors/popper/popper.min.js"></script>
<script src="{{asset('/')}}admin/vendors/bootstrap/bootstrap.min.js"></script>
<script src="{{asset('/')}}admin/vendors/anchorjs/anchor.min.js"></script>
<script src="{{asset('/')}}admin/vendors/is/is.min.js"></script>
<script src="{{asset('/')}}admin/vendors/fontawesome/all.min.js"></script>
<script src="{{asset('/')}}admin/vendors/lodash/lodash.min.js"></script>
<script src="{{asset('/')}}admin/vendors/list.js/list.min.js"></script>
<script src="{{asset('/')}}admin/assets/js/theme.js"></script>

<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<script>
    // Check if there is a success message
    @if(session('success'))
    toastr.success("{{ session('success') }}", "Success");
    @endif

    // Check if there is an error message
    @if(session('error'))
    toastr.error("{{ session('error') }}", "Error");
    @endif
</script>

</body>

</html>
