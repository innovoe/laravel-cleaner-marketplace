<!DOCTYPE html>

<html lang="{{ app()->getLocale() }}">

    <head>

        <meta charset="UTF-8">



        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <link rel="shortcut icon" type="image/x-icon" href="{{ asset('public/customer/img/favicon.ico') }}"/>



        <!-- Favicon -->

        <link rel="shortcut icon" href="{{asset('public/customer/img/favicon.ico')}}" type="image/x-icon" />

        <link rel="apple-touch-icon" href="{{asset('public/customer/img/apple-touch-icon.png')}}">



        <!-- CSRF Token -->

        <title>@yield('title', config('app.name', 'Laravel'))</title>

        <meta name="csrf-token" content="{{ csrf_token() }}">



        <!-- Plugins CSS -->

        <link rel="stylesheet" href="{{ asset('public/admin/vendor/bootstrap/css/bootstrap.css') }}">

        <link rel="stylesheet" href="{{ asset('public/admin/vendor/font-awesome/css/font-awesome.css') }}">

        <link rel="stylesheet" href="{{ asset('public/admin/vendor/simple-line-icons/css/simple-line-icons.css') }}">

        <link rel="stylesheet" href="{{ asset('public/admin/vendor/owl.carousel/assets/owl.carousel.css') }}">

        <link rel="stylesheet" href="{{ asset('public/admin/vendor/owl.carousel/assets/owl.theme.default.css') }}">

        <link rel="stylesheet" href="{{ asset('public/admin/vendor/magnific-popup/magnific-popup.css') }}">

        <link rel="stylesheet" href="{{ asset('public/admin/vendor/pnotify/pnotify.custom.css') }}">



        <!-- Theme CSS -->

        <link rel="stylesheet" href="{{ asset('public/admin/css/theme.css') }}">

        <link rel="stylesheet" href="{{ asset('public/admin/css/theme-custom.css') }}">



        <!-- Skin CSS -->

        <link rel="stylesheet" href="{{ asset('public/admin/css/skins/default.css') }}">



        <!-- Custom CSS -->

        @yield('page_css')



        <!-- Head Libs -->

        <script src="{{ asset('public/admin/vendor/modernizr/modernizr.js') }}"></script>



    </head>



    <body>

        @if(Auth::guard('admin')->check())



            <section class="body">



                @include('admin.layouts.header')



                <div class="inner-wrapper">



                    @include('admin.layouts.sidebar-left')



                    @yield('content')



                </div>



                @include('admin.layouts.sidebar-right')



            </section>



        @else



            @yield('content')



        @endif



        <!-- Vendor -->

        <script src="{{ asset('public/admin/vendor/jquery/jquery-1.12.4.min.js') }}"></script>

        {{-- <script src="{{ asset('public/admin/vendor/jquery/jquery.js') }}"></script> --}}

        <script src="{{ asset('public/admin/vendor/jquery-browser-mobile/jquery.browser.mobile.js') }}"></script>

        <script src="{{ asset('public/admin/vendor/bootstrap/js/bootstrap.js') }}"></script>

        <script src="{{ asset('public/admin/vendor/nanoscroller/nanoscroller.js') }}"></script>

        <script src="{{ asset('public/admin/vendor/bootstrap-datepicker/js/bootstrap-datepicker.js') }}"></script>

        <script src="{{ asset('public/admin/vendor/magnific-popup/jquery.magnific-popup.js') }}"></script>

        <script src="{{ asset('public/admin/vendor/jquery-placeholder/jquery-placeholder.js') }}"></script>

        <script src="{{ asset('public/admin/vendor/pnotify/pnotify.custom.js')}}"></script>



        <!-- Custom vendor js -->

        @yield('page_js_vendor')



        <!-- Theme Base, Components and Settings -->

        <script src="{{ asset('public/admin/js/theme.js') }}"></script>



        <!-- Theme Initialization Files -->

        <script src="{{ asset('public/admin/js/theme.init.js') }}"></script>



        <script type="text/javascript">



            // get new applications

            function getApplications()

            {

                var application_url = "{{ url('admin/staffs/applicationCount') }}";

                $.ajax({

                    url: application_url,

                    type: 'get',

                    dataType: 'json',

                    success: function(data) {

                        if(data.success){

                            if(data.count > 0){

                                $('.application-count').removeClass('hidden');

                                $('.application-count').html(data.count);

                            } else {

                                $('.application-count').addClass('hidden');

                            }

                        }

                    },

                    error : function(data){}

                });

            }



            // get active orders

            function getActiveOrders()

            {

                // get booking count

                var count_url = "{{ url('admin/bookings/count') }}";

                $.ajax({

                    url: count_url,

                    type: 'get',

                    dataType: 'json',

                    success: function(data) {



                        if(data.success){

                            $('.active_count').html('');

                            $('.cancel_count').html('');

                            $('.all_count').html('');

                            $('.badge_count').html('');



                            if(data.active > 0)

                                $('#active_count').html(data.active);

                            if(data.cancels > 0)

                                $('#cancel_count').html(data.cancels);

                            if(data.all > 0){

                                $('#all_count').html(data.all);

                                $('.badge_count').html(data.all);

                            }

                        }

                    },

                    error : function(data){}

                });

            }



            getApplications();

            getActiveOrders();



        </script>



        <!-- Custom page js -->

        @yield('page_js_page')

    </body>

</html>



