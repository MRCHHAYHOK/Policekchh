<nav class="main-header navbar navbar-expand app-header">
    <ul class="navbar-nav align-items-center">
        <li class="nav-item">
            <a class="nav-link app-menu-toggle" data-widget="pushmenu" href="#" role="button" aria-label="បើក/បិទម៉ឺនុយ">
                <i class="fas fa-bars"></i>
            </a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="{{ route('home') }}" class="nav-link app-header-title">
                ស្នងការដ្ឋាននគរបាលខេត្តកំពង់ឆ្នាំង
            </a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto align-items-center">
        <li class="nav-item dropdown">
            <a class="nav-link dropdown-toggle app-user-menu" href="#" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                <span class="app-user-avatar"><i class="fas fa-user"></i></span>
                <span class="ml-2 d-none d-md-inline">Admin</span>
            </a>
            <div class="dropdown-menu dropdown-menu-right app-user-dropdown">
                <a href="#" class="dropdown-item">
                    <i class="fas fa-key mr-2"></i> ប្តូរពាក្យសម្ងាត់
                </a>
                <div class="dropdown-divider"></div>
                <a href="#" class="dropdown-item text-danger">
                    <i class="fas fa-sign-out-alt mr-2"></i> ចាកចេញ
                </a>
            </div>
        </li>
    </ul>
</nav>
