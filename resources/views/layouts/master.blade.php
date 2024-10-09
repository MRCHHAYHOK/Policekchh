<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.adminlte')
    <title>@yield('title')</title>
</head>
<body class="sidebar-mini layout-fixed" style="height: auto;">
    <div class="page-wrapper">
        <div class="page-header">
            @include('layouts.header')
        </div>
        <div class="main-container">
                @include('layouts.sidebar')
            {{-- <div class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="card">
                                <div class="card-header bg-primary text-white">
                                    <h1 class="page-headline">@yield('title')</h1>
                                </div>
                                <div class="card-body">
                                    @yield('content')
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div> --}}
            {{-- @include('layouts.footer') --}}

        </div>

    </div>

    {{-- @include('partials.includeJs')
    @yield('footerJs') --}}
    {{-- @stack('scripts')
    @inertia  --}}
</body>

</html>
