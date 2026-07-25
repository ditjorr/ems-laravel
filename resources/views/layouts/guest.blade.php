<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>EMS - Employee Management System</title>

    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;

            background: linear-gradient(135deg,
                    #0d6efd,
                    #4f8dfd,
                    #8ec5fc);

            display: flex;
            justify-content: center;
            align-items: center;
        }

        .login-wrapper {
            width: 100%;
            max-width: 480px;
        }

        .login-card {

            background: #ffffff;

            border: none;

            border-radius: 20px;

            box-shadow:
                0 20px 40px rgba(0, 0, 0, .15);

            overflow: hidden;

        }

        .login-header {

            padding: 35px 35px 10px;

            text-align: center;

        }

        .login-body {

            padding: 0 35px 35px;

        }

        .brand-icon {

            width: 80px;
            height: 80px;

            border-radius: 50%;

            background: #0d6efd;

            color: #fff;

            display: flex;
            align-items: center;
            justify-content: center;

            font-size: 36px;

            margin: auto;

            box-shadow: 0 10px 25px rgba(13, 110, 253, .35);

        }

        .footer-text {

            color: #ffffff;

            text-align: center;

            margin-top: 25px;

            font-size: .9rem;

        }

        .footer-text p {

            margin-bottom: 2px;

        }

        .btn-login {

            padding: 12px;

            font-weight: 600;

            border-radius: 10px;

        }

        .input-group-text {

            background: #f8f9fa;

        }

        .form-control {

            height: 48px;

        }
    </style>

</head>

<body>

    <div class="login-wrapper">

        @yield('content')

        <div class="footer-text">

            <p><strong>Employee Management System</strong></p>

            <p>Laravel 12 • Bootstrap 5</p>

            <p>© {{ date('Y') }} EMS</p>

        </div>

    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>