<!DOCTYPE html>
<html lang="km">
<head>
    @include('layouts.adminlte')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ទំព័រដើម</title>
</head>
<body class="sidebar-mini layout-fixed">
    <div class="wrapper">
        @include('layouts.header')
        @include('layouts.sidebar')

        <div class="content-wrapper commissioner-page">
            <div class="content-header">
                <div class="container-fluid">
                    <h1 class="m-0 commissioner-title">ផ្ទាំងព័ត៌មាន</h1>
                    <div class="commissioner-subtitle mt-1">សេចក្តីសង្ខេបការគ្រប់គ្រងបុគ្គលិក</div>
                </div>
            </div>

            <section class="content">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-lg-3 col-md-6 col-12">
                            <a href="{{ route('commissioner.index') }}" class="dashboard-stat-card dashboard-blue">
                                <span class="dashboard-stat-icon"><i class="fas fa-user-tie"></i></span>
                                <div><small>ថ្នាក់ស្នងការ</small><strong>150</strong></div>
                                <i class="fas fa-chevron-right dashboard-stat-arrow"></i>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12">
                            <a href="{{ route('officer.index') }}" class="dashboard-stat-card dashboard-green">
                                <span class="dashboard-stat-icon"><i class="fas fa-users"></i></span>
                                <div><small>ការិយាល័យបុគ្គលិក</small><strong>53</strong></div>
                                <i class="fas fa-chevron-right dashboard-stat-arrow"></i>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12">
                            <a href="{{ route('administration.index') }}" class="dashboard-stat-card dashboard-cyan">
                                <span class="dashboard-stat-icon"><i class="fas fa-sitemap"></i></span>
                                <div><small>រដ្ឋបាលសរុប</small><strong>44</strong></div>
                                <i class="fas fa-chevron-right dashboard-stat-arrow"></i>
                            </a>
                        </div>
                        <div class="col-lg-3 col-md-6 col-12">
                            <a href="#" class="dashboard-stat-card dashboard-red">
                                <span class="dashboard-stat-icon"><i class="fas fa-chart-pie"></i></span>
                                <div><small>សរុបធនធានមនុស្ស</small><strong>65</strong></div>
                                <i class="fas fa-chevron-right dashboard-stat-arrow"></i>
                            </a>
                        </div>
                    </div>

                    <div class="row mt-3">
                        <div class="col-lg-8">
                            <div class="card commissioner-card">
                                <div class="card-header d-flex align-items-center">
                                    <strong>របាយការណ៍ប្រចាំខែ</strong>
                                </div>
                                <div class="card-body">
                                    <div class="dashboard-progress-item">
                                        <div class="d-flex justify-content-between"><span>ថ្នាក់ស្នងការ</span><strong>150</strong></div>
                                        <div class="progress"><div class="progress-bar bg-primary" style="width:78%"></div></div>
                                    </div>
                                    <div class="dashboard-progress-item">
                                        <div class="d-flex justify-content-between"><span>ការិយាល័យបុគ្គលិក</span><strong>53</strong></div>
                                        <div class="progress"><div class="progress-bar bg-success" style="width:55%"></div></div>
                                    </div>
                                    <div class="dashboard-progress-item">
                                        <div class="d-flex justify-content-between"><span>រដ្ឋបាលសរុប</span><strong>44</strong></div>
                                        <div class="progress"><div class="progress-bar bg-info" style="width:46%"></div></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-4">
                            <div class="card commissioner-card">
                                <div class="card-header"><strong>សកម្មភាពរហ័ស</strong></div>
                                <div class="card-body dashboard-actions">
                                    <a href="{{ route('commissioner.create') }}"><i class="fas fa-user-plus"></i><span>បញ្ចូលស្នងការ</span></a>
                                    <a href="{{ route('officer.create') }}"><i class="fas fa-users"></i><span>បញ្ចូលបុគ្គលិក</span></a>
                                    <a href="{{ route('administration.index') }}"><i class="fas fa-qrcode"></i><span>ស្កែន QR</span></a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
</body>
</html>
