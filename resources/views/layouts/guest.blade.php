<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        
        <style>
            :root {
                --color-purple: #58355E;
                --color-green: #C4D6B0;
                --color-dark: #2D1B33;
                --color-white: #FFFFFF;
            }
            
            .auth-container {
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                background: linear-gradient(135deg, #E8F0DC 0%, var(--color-white) 50%, #E8F0DC 100%);
                padding: 20px;
            }
            
            .auth-card {
                background: white;
                border-radius: 24px;
                box-shadow: 0 20px 60px rgba(88, 53, 94, 0.15);
                overflow: hidden;
                max-width: 440px;
                width: 100%;
            }
            
            .auth-header {
                background: #58355E;
                padding: 40px 30px;
                text-align: center;
                position: relative;
            }
            
            .auth-header::before {
                content: '';
                position: absolute;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: radial-gradient(circle at top right, rgba(255, 255, 255, 0.2), transparent);
                pointer-events: none;
            }
            
            .auth-logo {
                font-size: 36px;
                font-weight: 700;
                color: white;
                letter-spacing: 1px;
                margin-bottom: 8px;
                position: relative;
                z-index: 1;
            }
            
            .auth-logo span {
                font-weight: 300;
            }
            
            .auth-subtitle {
                color: rgba(255, 255, 255, 0.95);
                font-size: 14px;
                text-transform: uppercase;
                letter-spacing: 1px;
                position: relative;
                z-index: 1;
            }
            
            .auth-body {
                padding: 40px 30px;
            }
            
            .form-group {
                margin-bottom: 24px;
            }
            
            .form-label {
                display: block;
                font-size: 13px;
                font-weight: 600;
                color: var(--color-thamar-black);
                margin-bottom: 8px;
                text-transform: uppercase;
                letter-spacing: 0.5px;
            }
            
            .form-input {
                width: 100%;
                padding: 12px 16px;
                border: 2px solid #E5E5E5;
                border-radius: 12px;
                font-size: 15px;
                transition: all 0.3s ease;
                background: #FAFAFA;
            }
            
            .form-input:focus {
                outline: none;
                border-color: #58355E;
                background: white;
                box-shadow: 0 0 0 4px rgba(254, 183, 201, 0.1);
            }
            
            .form-input::placeholder {
                color: #999;
            }
            
            .input-icon {
                position: relative;
            }
            
            .input-icon i {
                position: absolute;
                left: 16px;
                top: 50%;
                transform: translateY(-50%);
                color: #999;
                font-size: 14px;
            }
            
            .input-icon input {
                padding-left: 45px;
            }
            
            .checkbox-container {
                display: flex;
                align-items: center;
                gap: 8px;
            }
            
            .checkbox-custom {
                width: 18px;
                height: 18px;
                border: 2px solid #E5E5E5;
                border-radius: 4px;
                cursor: pointer;
                accent-color: #58355E;
            }
            
            .checkbox-label {
                font-size: 14px;
                color: #666;
                cursor: pointer;
                user-select: none;
            }
            
            .btn-login {
                width: 100%;
                padding: 14px;
                background: #58355E;
                color: white;
                border: none;
                border-radius: 12px;
                font-size: 15px;
                font-weight: 700;
                text-transform: uppercase;
                letter-spacing: 1px;
                cursor: pointer;
                transition: all 0.3s ease;
                box-shadow: 0 4px 15px rgba(254, 183, 201, 0.4);
            }
            
            .btn-login:hover {
                background: #191919;
                transform: translateY(-2px);
                box-shadow: 0 6px 20px rgba(0, 0, 0, 0.3);
            }
            
            .forgot-password {
                display: inline-block;
                color: #58355E;
                font-size: 13px;
                font-weight: 600;
                text-decoration: none;
                transition: all 0.3s ease;
            }
            
            .forgot-password:hover {
                color: var(--color-thamar-black);
            }
            
            .error-message {
                color: #DC2626;
                font-size: 12px;
                margin-top: 6px;
                display: block;
            }
            
            .success-message {
                background: #D1FAE5;
                border-left: 4px solid #10B981;
                padding: 12px 16px;
                border-radius: 8px;
                margin-bottom: 20px;
                color: #065F46;
                font-size: 14px;
            }
            
            .auth-footer {
                text-align: center;
                padding: 20px 30px 30px;
                border-top: 1px solid #F0F0F0;
            }
            
            .auth-footer a {
                color: #58355E;
                text-decoration: none;
                font-weight: 600;
                transition: color 0.3s ease;
            }
            
            .auth-footer a:hover {
                color: var(--color-thamar-black);
            }
            
            @media (max-width: 640px) {
                .auth-card {
                    border-radius: 16px;
                }
                
                .auth-header {
                    padding: 30px 20px;
                }
                
                .auth-logo {
                    font-size: 28px;
                }
                
                .auth-body {
                    padding: 30px 20px;
                }
                
                .auth-footer {
                    padding: 20px;
                }
            }
        </style>
    </head>
    <body class="font-sans antialiased">
        <div class="auth-container">
            <div class="auth-card">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
