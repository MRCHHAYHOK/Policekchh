<aside class="main-sidebar sidebar-dark-primary elevation-4 app-sidebar">
    @if (request()->routeIs('home'))
        <span class="brand-link app-brand app-brand-static" aria-label="ទំព័រដើម">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="brand-image img-circle elevation-2">
            <span class="brand-text">Admin</span>
        </span>
    @else
        <a href="{{ route('home') }}" class="brand-link app-brand" aria-label="ទៅទំព័រដើម" onclick="document.body.classList.add('app-page-loading')">
            <img src="{{ asset('images/logo.jpg') }}" alt="Logo" class="brand-image img-circle elevation-2">
            <span class="brand-text">Admin</span>
        </a>
    @endif

    <div class="sidebar app-sidebar-content">
        <nav class="mt-3">
            <ul class="nav nav-pills nav-sidebar flex-column app-nav" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-header">គ្រប់គ្រងបុគ្គលិក</li>

                <li class="nav-item {{ request()->routeIs('commissioner.*', 'officer.*', 'administration.*') ? 'menu-open' : '' }}">
                    <a href="#" class="nav-link {{ request()->routeIs('commissioner.*', 'officer.*', 'administration.*') ? 'active' : '' }}">
                        <i class="nav-icon fas fa-building"></i>
                        <p>
                            ថ្នាក់ស្នងការ
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="{{ route('commissioner.index') }}" class="nav-link {{ request()->routeIs('commissioner.*') ? 'active' : '' }}">
                                <i class="fas fa-user-tie nav-icon"></i>
                                <p>ថ្នាក់ស្នងការ</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('officer.index') }}" class="nav-link {{ request()->routeIs('officer.*') ? 'active' : '' }}">
                                <i class="fas fa-users nav-icon"></i>
                                <p>ការិយាល័យបុគ្គលិក</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="{{ route('administration.index') }}" class="nav-link {{ request()->routeIs('administration.*') ? 'active' : '' }}">
                                <i class="fas fa-sitemap nav-icon"></i>
                                <p>ផ្នែករដ្ឋបាលសរុប</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fas fa-file-alt nav-icon"></i>
                                <p>សំណុំលិខិតបុគ្គលិក</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-user-clock"></i>
                        <p>
                            មន្រ្តីឈប់បម្រើការងារ
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fas fa-folder-open nav-icon"></i>
                                <p>ប្រអប់មុខតំណែងសរុប</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-layer-group"></i>
                        <p>
                            ឋានន្តរសក្តិមន្រ្តី
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fas fa-circle nav-icon"></i>
                                <p>ស្នងការដ្ឋាន</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fas fa-circle nav-icon"></i>
                                <p>អធិការដ្ឋាន</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fas fa-circle nav-icon"></i>
                                <p>ប៉ុស្តិ៍នគរបាលរដ្ឋបាល</p>
                            </a>
                        </li>
                    </ul>
                </li>

                <li class="nav-header">ស្ថិតិ និងបច្ចេកទេស</li>

                <li class="nav-item">
                    <a href="#" class="nav-link">
                        <i class="nav-icon fas fa-chart-pie"></i>
                        <p>
                            ស្ថិតិក្របខ័ណ្ឌតាមផ្នែក
                            <i class="fas fa-angle-left right"></i>
                        </p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fas fa-bullhorn nav-icon"></i>
                                <p>ការិយាល័យផ្សព្វផ្សាយអប់រំ</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fas fa-user-friends nav-icon"></i>
                                <p>ការិយាល័យបុគ្គលិក</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="#" class="nav-link">
                                <i class="fas fa-graduation-cap nav-icon"></i>
                                <p>ការិយាល័យបណ្តុះបណ្តាល</p>
                            </a>
                        </li>
                    </ul>
                </li>
            </ul>
        </nav>
    </div>
</aside>
