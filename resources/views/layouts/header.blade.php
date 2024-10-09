<nav class="main-header navbar navbar-expand navbar-dark navbar-light">
    <ul class="navbar-nav ">
    <li class="nav-item">
    <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fa fa-bars" aria-hidden="true"></i>
    </a>
    </li>
    <li class="nav-item d-none d-sm-inline-block">
    <a href="/" class="nav-link"><h4>ស្នងការដ្ឋាននគរបាលខេត្តកំពង់ឆ្នាំង</h4></a>
    </li>
    {{-- <li class="nav-item d-none d-sm-inline-block">
    <a href="#" class="nav-link">Contact</a>
    </li> --}}

        
    </ul>
    <ul class="navbar-nav ml-auto">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <!-- User icon for small screens -->
                <i class="fa fa-user-circle d-sm-down-none" aria-hidden="true"></i>
                <!-- User icon for medium screens -->
                <i class="fa fa-user-circle fa-2x d-md-none" aria-hidden="true"></i>
                <!-- User's full name -->
                <span class="ml-1 d-sm-down-none">Admin</span>
            </a>
            <!-- Dropdown menu content -->
            <div class="dropdown-menu dropdown-menu-right">
                <!-- Logout link -->
                <a href="#" class="dropdown-item">
                    <i class="fa fa-key"></i> ប្តូរពាក្យសម្ងាត់
                </a>
                <a href="#" class="dropdown-item"
                    {{-- onclick="event.preventDefault(); document.getElementById('logout-form').submit();" --}}
                >
                    <i class="fa fa-sign-out"></i> ចាកចេញ
                </a>
                <!-- Logout form -->
                <form id="logout-form" action="#" method="POST" style="display: none;">
                    {{-- {{ csrf_field() }} --}}
                </form>
            </div>
        </li>
    </ul>
    </nav>