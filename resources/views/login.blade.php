<!DOCTYPE html>
<html lang="km">
<head>
    @include('layouts.adminlte')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ចូលប្រើប្រាស់</title>
</head>
<body class="login-page">
    <div class="login-shell">
        <div class="login-card">
            <div class="login-brand">
                <img src="{{ asset('images/logo.jpg') }}" alt="Logo">
                <h1>ស្នងការដ្ឋាននគរបាលខេត្តកំពង់ឆ្នាំង</h1>
            </div>
            @if ($errors->any())
                <div class="alert alert-danger">
                    {{ $errors->first() }}
                </div>
            @endif
            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="form-group">
                    <label for="username">ឈ្មោះអ្នកប្រើប្រាស់</label>
                    <div class="login-input">
                        <i class="fas fa-user"></i>
                        <input id="username" type="text" name="username" placeholder="បញ្ចូលឈ្មោះអ្នកប្រើប្រាស់" autocomplete="username" autofocus>
                    </div>
                </div>
                <div class="form-group">
                    <label for="password">លេខសម្ងាត់</label>
                    <div class="login-input">
                        <i class="fas fa-lock"></i>
                        <input id="password" type="password" name="password" placeholder="បញ្ចូលលេខសម្ងាត់" autocomplete="current-password">
                    </div>
                </div>
                <button type="submit" class="btn login-submit">
                    <i class="fas fa-sign-in-alt mr-2"></i> ចូលប្រើប្រាស់
                </button>
            </form>
        </div>
    </div>
</body>
</html>
