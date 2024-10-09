<!DOCTYPE html>
<html lang="en">
<head>
    @include('layouts.adminlte')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>
<body class="login-body">
    <div class="align-items-center">
        <div class="container">
    
            <div class="row justify-content-center" >
                <div class="col-md-4" style="background-image: url(images/loginform.png); background-size: 100% 100%; position:absolute;width:100%; height:100%;" >
                    <div class="card-body" >
                        <div class="text-center" style=" width:100%; height:100%; margin-top:20px; padding:40px">
                           <img src="{{ asset('images/logo.jpg') }}" height="120" alt="NSAF LOGO">
                           <div class="title">
                            ស្នងការដ្ឋាននគរបាលខេត្តកំពង់ឆ្នាំង
                        </div>
                        </div>
                       

                            {{-- @if (session()->has('message'))
                                <div class="alert alert-danger">
                                    {{ session()->get('message') }}
                                </div>
                            @endif --}}

                            <form class="form-horizontal" method="POST" action="#">
                                
                                <div class="form-group">
                                    <label for="username">ឈ្មោះអ្នកប្រើប្រាស់</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text"><i class="fa fa-user" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                        <input id="username"
                                            class="form-control"
                                            name="username" value="" autofocus>
                                    </div>
                                    <div class="text-danger mt-2">
                                      
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="password">លេខសម្ងាត់</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <div class="input-group-text"><i class="fa fa-lock" aria-hidden="true"></i>
                                            </div>
                                        </div>
                                        <input id="password" type="password"
                                            class="form-control"
                                            name="password">
                                    </div>
                                    <div class="text-danger mt-2">
                                       
                                    </div>
                                </div>
                                <!-- <div class="custom-control custom-checkbox mt-4">
                                    <input type="checkbox" name="remember" class="custom-control-input" id="remember" {{ old('remember') ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="remember">ចងចាំខ្ញុំ</label>
                                </div> -->
                                <div class="mt-3">
                                    <button type="submit" class="btn btn-dark px-3">
                                        <i class="fa fa-sign-in" aria-hidden="true"></i> ចូលប្រើប្រាស់
                                    </button>
                                </div>
                            </form>
                        </div>
                   
                </div>
            </div>
        </div>
    </div>
</body>
</html>