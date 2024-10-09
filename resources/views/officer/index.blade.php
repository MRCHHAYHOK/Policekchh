@include('layouts.master')
{{-- @section('title')
ព័ត៌មានមន្រ្តី
@endsection --}}

<div class="content-wrapper" style="min-height: 185px;">
    <div class="content-header">
        <div class="container-fluid">
            <div class="row mb-2">
                <div class="col-sm-6">
                    <h1 class="m-0">ថ្នាក់ការិយាល័យ</h1>
                </div>
                <div class="col-sm-6">
                    <ol class="breadcrumb float-sm-right">
                        <li class="btn btn-dark">
                            <a href="{{route('officer.create')}}" style="color: #fff">បញ្ចូលទិន្នន័យ</a>
                        </li>
                    </ol>
                </div>
            </div>
        </div>
    </div><br>
    <section class="content">
        <div class="container-fluid">
            @include('layouts.search')
            <div class="row">
                <div class="table-responsive">
                    <form method='post' action='#'>
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <!-- <th class="text-center">ល.រ</th> -->
                                    <th class="text-center">ល.រ</th>
                                    <th class="text-center">គោត្តនាម.នាម</th>
                                    <th class="text-center">លេខទូរស័ព្ទ</th>
                                    <th class="text-center">ភេទ</th>
                                    <th class="text-center">ឆ្នាំកំណើត</th>
                                    <th class="text-center">ឆ្នាំចូលបម្រើការងារ</th>
                                    <th class="text-center">ឋានន្តរសក្តិ</th>
                                    <th class="text-center">មុខដំណែង</th>
                                    <th class="text-center">សកម្មភាព</th>
                                </tr>
                            </thead>
                            <tbody>
                            <tbody class="text-center">
                                <tr>
                                    <td>01</td>
                                    <td>កេត សាវឿន</td>
                                    <td>097 922 93 94</td>
                                    <td>ប្រុស</td>
                                    <td>1992</td>
                                    <td>2004</td>
                                    <td>កេត</td>
                                    <td>រួចរាល</td>

                                    <td>
                                        <a href="{{route('officer.edit',1)}}">
                                            <button type="button" class="btn btn-info"><i class="fa fa-pencil icon"
                                                    aria-hidden="true"></i>
                                            </button>
                                        </a>
                                        <button type="button" class="btn btn-success"><i class="fa fa-eye"
                                                aria-hidden="true"></i>
                                        </button>
                                </tr>
                                <tr>
                                    <td>02</td>
                                    <td>កេត សាវឿន</td>
                                    <td>097 922 93 94</td>
                                    <td>ប្រុស</td>
                                    <td>1992</td>
                                    <td>2004</td>
                                    <td>កេត</td>
                                    <td>រួចរាល</td>
                                    <td>
                                        <a href="{{route('officer.edit',1)}}">
                                            <button type="button" class="btn btn-info"><i class="fa fa-pencil icon"
                                                    aria-hidden="true"></i>
                                            </button>
                                        </a>

                                        <button type="button" class="btn btn-success"><i class="fa fa-eye"
                                                aria-hidden="true"></i>
                                        </button>
                                </tr>

                            </tbody>
                            </tbody>
                        </table>
                    </form>
                </div>

            </div>
    </section>

</div>

</div>