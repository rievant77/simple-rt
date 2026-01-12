<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'SI-RT') }} - Login</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

        <!-- Favicon -->
        @if(!empty($app_settings['app_favicon']))
            <link rel="icon" type="image/png" href="{{ asset('uploads/' . $app_settings['app_favicon']) }}">
        @endif

        <!-- PWA -->
        @include('layouts.partials.pwa-meta')

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            * {
                font-family: 'Inter', sans-serif;
            }

            .login-bg {
                background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 50%, #f1f5f9 100%);
                min-height: 100vh;
            }

            .login-card {
                background: #ffffff;
                border-radius: 24px;
                box-shadow: 0 4px 40px rgba(0, 0, 0, 0.06);
            }

            .icon-box {
                background: linear-gradient(135deg, #6366f1, #4f46e5);
                width: 56px;
                height: 56px;
                border-radius: 16px;
                display: flex;
                align-items: center;
                justify-content: center;
                box-shadow: 0 8px 24px rgba(99, 102, 241, 0.35);
            }

            .form-input {
                background: #ffffff;
                border: 1px solid #e2e8f0;
                border-radius: 12px;
                padding: 14px 16px;
                font-size: 15px;
                transition: all 0.2s ease;
                width: 100%;
            }

            .form-input:focus {
                outline: none;
                border-color: #6366f1;
                box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            }

            .form-input::placeholder {
                color: #94a3b8;
            }

            .btn-signin {
                background: linear-gradient(135deg, #22c55e, #16a34a);
                color: white;
                font-weight: 600;
                padding: 14px 24px;
                border-radius: 12px;
                width: 100%;
                border: none;
                cursor: pointer;
                transition: all 0.2s ease;
                font-size: 15px;
            }

            .btn-signin:hover {
                transform: translateY(-1px);
                box-shadow: 0 8px 24px rgba(34, 197, 94, 0.35);
            }

            .btn-signin:active {
                transform: translateY(0);
            }

            .security-badge {
                background: linear-gradient(135deg, #f0fdf4, #dcfce7);
                border: 1px solid #bbf7d0;
                border-radius: 12px;
                padding: 12px 16px;
            }

            .password-toggle {
                position: absolute;
                right: 14px;
                top: 50%;
                transform: translateY(-50%);
                color: #94a3b8;
                cursor: pointer;
                transition: color 0.2s ease;
            }

            .password-toggle:hover {
                color: #64748b;
            }

            .fade-in {
                animation: fadeIn 0.5s ease-out forwards;
            }

            @keyframes fadeIn {
                from { opacity: 0; transform: translateY(10px); }
                to { opacity: 1; transform: translateY(0); }
            }
        </style>
    </head>
    <body class="antialiased">
        <div class="login-bg flex items-center justify-center px-4 py-8">
            <div class="w-full max-w-md">
                <div class="login-card px-8 py-10 fade-in">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </body>
</html>
