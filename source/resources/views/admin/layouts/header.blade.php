<!-- start: header -->
<header class="header">
    <div class="logo-container">
        <a href=" {{ url('admin/dashboard') }}" class="logo">
            {{-- <img src="{{ asset('public/admin/img/logo.png') }}" height="35" alt="Porto Admin" /> --}}
            <h2 class="logo1_text"><b>Admin</b></h2>
        </a>
        <div class="visible-xs toggle-sidebar-left" data-toggle-class="sidebar-left-opened" data-target="html" data-fire-event="sidebar-left-opened">
            <i class="fa fa-bars" aria-label="Toggle sidebar"></i>
        </div>
    </div>

    <!-- start: search & user box -->
    <div class="header-right">

        <ul class="notifications">
            <li class="hidden">
                <a href="#" class="dropdown-toggle notification-icon" data-toggle="dropdown">
                    <i class="fa fa-envelope"></i>
                    <span class="badge">4</span>
                </a>

                <div class="dropdown-menu notification-menu">
                    <div class="notification-title">
                        <span class="pull-right label label-default">230</span>
                        Messages
                    </div>

                    <div class="content">
                        <ul>
                            <li>
                                <a href="#" class="clearfix">
                                    <figure class="image">
                                        <img src="{{ asset('public/admin/img/!sample-user.png') }}" alt="Joseph Doe Junior" class="img-circle" />
                                    </figure>
                                    <span class="title">Joseph Doe</span>
                                    <span class="message">Lorem ipsum dolor sit.</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="clearfix">
                                    <figure class="image">
                                        <img src="{{ asset('public/admin/img/!sample-user.png') }}" alt="Joseph Junior" class="img-circle" />
                                    </figure>
                                    <span class="title">Joseph Junior</span>
                                    <span class="message truncate">Truncated message. Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec sit amet lacinia orci. Proin vestibulum eget risus non luctus. Nunc cursus lacinia lacinia. Nulla molestie malesuada est ac tincidunt. Quisque eget convallis diam, nec venenatis risus. Vestibulum blandit faucibus est et malesuada. Sed interdum cursus dui nec venenatis. Pellentesque non nisi lobortis, rutrum eros ut, convallis nisi. Sed tellus turpis, dignissim sit amet tristique quis, pretium id est. Sed aliquam diam diam, sit amet faucibus tellus ultricies eu. Aliquam lacinia nibh a metus bibendum, eu commodo eros commodo. Sed commodo molestie elit, a molestie lacus porttitor id. Donec facilisis varius sapien, ac fringilla velit porttitor et. Nam tincidunt gravida dui, sed pharetra odio pharetra nec. Duis consectetur venenatis pharetra. Vestibulum egestas nisi quis elementum elementum.</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="clearfix">
                                    <figure class="image">
                                        <img src="{{ asset('public/admin/img/!sample-user.png') }}" alt="Joe Junior" class="img-circle" />
                                    </figure>
                                    <span class="title">Joe Junior</span>
                                    <span class="message">Lorem ipsum dolor sit.</span>
                                </a>
                            </li>
                            <li>
                                <a href="#" class="clearfix">
                                    <figure class="image">
                                        <img src="{{ asset('public/admin/img/!sample-user.png') }}" alt="Joseph Junior" class="img-circle" />
                                    </figure>
                                    <span class="title">Joseph Junior</span>
                                    <span class="message">Lorem ipsum dolor sit amet, consectetur adipiscing elit. Donec sit amet lacinia orci. Proin vestibulum eget risus non luctus. Nunc cursus lacinia lacinia. Nulla molestie malesuada est ac tincidunt. Quisque eget convallis diam.</span>
                                </a>
                            </li>
                        </ul>

                        <hr />

                        <div class="text-right">
                            <a href="#" class="view-more">View All</a>
                        </div>
                    </div>
                </div>
            </li>

            <li>
                <!-- <a href="#" class="dropdown-toggle notification-icon" data-toggle="dropdown">
                    <i class="fa fa-shopping-cart"></i>
                    <span class="badge badge_count"></span>
                </a> -->

                <div class="dropdown-menu notification-menu">
                    <div class="notification-title">
                        <span class="pull-right label label-default badge_count"></span>Bookings
                    </div>

                    <div class="content">
                        <ul>
                            <li>
                                <a href="{{ url('admin/bookings') }}" class="clearfix">
                                    <div class="image"><i class="fa fa-send bg-primary"></i></div>
                                    <span class="pull-right label label-default" style="margin-top: 10px;" id="active_count"></span>
                                    <span class="title">Active</span>
                                    <span class="message">Booking is pending now</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/bookings') }}" class="clearfix">
                                    <div class="image"><i class="fa fa-times bg-danger"></i></div>
                                    <span class="pull-right label label-default" style="margin-top: 10px;" id="cancel_count"></span>
                                    <span class="title">Cancel</span>
                                    <span class="message">Booking already cancelled</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/bookings') }}" class="clearfix">
                                    <div class="image"><i class="fa fa-shopping-cart bg-success"></i></div>
                                    <span class="pull-right label label-default" style="margin-top: 10px;" id="all_count"></span>
                                    <span class="title">All</span>
                                    <span class="message">Bookings</span>
                                </a>
                            </li>
                        </ul>

                    </div>
                </div>
            </li>
        </ul>

        <span class="separator"></span>

        <div id="userbox" class="userbox">
            <a href="#" data-toggle="dropdown">
                <figure class="profile-picture">
                    <img src="{{ asset('public/admin/img/admin.png') }}" alt="Joseph Doe" class="img-circle" data-lock-picture="{{ asset('public/admin/img/!logged-user.jpg') }}" />
                </figure>
                <div class="profile-info" data-lock-name="John Doe" data-lock-email="johndoe@okler.com">
                    <span class="name">Admin</span>
                    <span class="role">administrator</span>
                </div>

                <i class="fa custom-caret"></i>
            </a>

            <div class="dropdown-menu">
                <ul class="list-unstyled">
                    <li class="divider"></li>
                    <li>
                        <a role="menuitem" tabindex="-1" href="{{  url('admin/logout') }}"><i class="fa fa-power-off"></i> Logout</a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <!-- end: search & user box -->
</header>
<!-- end: header -->