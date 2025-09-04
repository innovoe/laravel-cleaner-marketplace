<!-- start: sidebar -->
<aside id="sidebar-left" class="sidebar-left">

    <div class="sidebar-header">
        <div class="sidebar-title">
            Menu
        </div>
        <div class="sidebar-toggle hidden-xs" data-toggle-class="sidebar-left-collapsed" data-target="html" data-fire-event="sidebar-left-toggle">
            <i class="fa fa-bars" aria-label="Toggle sidebar"></i>
        </div>
    </div>

    <div class="nano">
        <div class="nano-content">
            <nav id="menu" class="nav-main" role="navigation">
                <ul class="nav nav-main">

                    <li class=" {{ Session::get('menu') =='dashboard' ? 'nav-active' :'' }} ">
                        <a href="{{ url('admin/dashboard') }}">
                            <i class="fa fa-home" aria-hidden="true"></i>
                            <span>Dashboard</span>
                        </a>
                    </li>

                    <li class="nav-parent {{Session::get('menu') =='bookings' ? 'nav-active nav-expanded' :'' }}">
                        <a>
                            <i class="fa fa-shopping-cart" aria-hidden="true"></i>
                            <span>Bookings</span>
                        </a>
                        <ul class="nav nav-children">
                            <li>
                                <a href="{{ url('admin/bookings/calendar') }}">
                                    <span>Calendar</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/bookings') }}">
                                    <span>Booking List</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-parent {{Session::get('menu') =='staffs' ? 'nav-active nav-expanded' :'' }}">
                        <a>
                            <i class="fa fa-user" aria-hidden="true"></i>
                            <span>Cleaners</span>
                        </a>
                        <ul class="nav nav-children">
                            <li>
                                <a href="{{ url('admin/staffs/create') }}">
                                    <span>Add New Cleaner</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/staffs') }}">
                                    <span>Employee List</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/staffs/applications') }}">
                                    <span>New applications</span>
                                    <span class="pull-right label label-primary application-count"></span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-parent {{Session::get('menu') =='customer' ? 'nav-active nav-expanded' :'' }}">
                        <a>
                            <i class="fa fa-users" aria-hidden="true"></i>
                            <span>Customers</span>
                        </a>
                        <ul class="nav nav-children">
                            <!--<li>
                                <a href="{{ url('admin/customer/invoices/-1') }}">
                                    <span>Invoices</span>
                                </a>
                            </li>-->
                            <li>
                                <a href="{{ url('admin/customer/receipts/-1') }}">
                                    <span>Receipts</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/customer/credits/-1') }}">
                                    <span>Credit Notes</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/customer') }}">
                                    <span>Customer List</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/customer/potential') }}">
                                    <span>Potential Customers</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/customer/tickets') }}">
                                    <span>Customer Tickets</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-parent {{ Session::get('menu') =='reports' ? 'nav-active nav-expanded' :'' }} ">
                        <a>
                            <i class="fa fa-external-link" aria-hidden="true"></i>
                            <span>Reports</span>
                        </a>
                        <ul class="nav nav-children">
                            <li><a href="{{ url('admin/reports/booking/reports') }}" ><span>Bookings Count Report</span></a></li>
                            <li><a href="{{ url('admin/reports/hours/reports') }}" ><span>Hours Count Report</span></a></li>
                            <li><a href="{{ url('admin/reports/sales') }}"><span>Sales</span></a></li>
                            <li><a href="{{ url('admin/reports/commission') }}"><span>Employee Commission</span></a></li>
                            <li><a href="{{ url('admin/reports/status') }}"><span>Employee Status</span></a></li>
                            <li><a href="{{ url('admin/reports/check') }}"><span>Check In / Out</span></a></li>
                            <li><a href="{{ url('admin/reports/cancel') }}"><span>Emergency Cancel</span></a></li>
                            <li><a href="{{ route('admin.duplicate.reports') }}"><span>Duplicate Count</span></a></li>
                        </ul>
                    </li>

                    <li class="nav-parent {{Session::get('menu') =='setting' ? 'nav-active nav-expanded' :'' }}">
                        <a>
                            <i class="fa fa-gear" aria-hidden="true"></i>
                            <span>Settings</span>
                        </a>
                        <ul class="nav nav-children">
                            <li>
                                <a href="{{ url('admin/setting') }}">
                                    <span>Gerenal</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/services') }}">
                                    <span>Services</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.allocation.index') }}">
                                    <span>Area Allocation</span>
                                </a>
                            </li>
			                <li>
                                <a href="{{ url('admin/area') }}">
                                    <span>Operating Area</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('admin.postcode.index') }}">
                                    <span>Manage Postcodes</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ url('admin/voucher') }}">
                                    <span>Voucher Code Creation</span>
                                </a>
                            </li>
                            <li>
                                <a href="{{ route('password.management') }}">
                                    <span>Password Management</span>
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>
            </nav>

        </div>

        <script>
            // Maintain Scroll Position
            if (typeof localStorage !== 'undefined') {
                if (localStorage.getItem('sidebar-left-position') !== null) {
                    var initialPosition = localStorage.getItem('sidebar-left-position'),
                        sidebarLeft = document.querySelector('#sidebar-left .nano-content');
                        sidebarLeft.scrollTop = initialPosition;
                }
            }
        </script>

    </div>

</aside>
<!-- end: sidebar -->