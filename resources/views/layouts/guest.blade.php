<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Bootstrap 5 CSS -->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
        
        <style>
            :root {
                --primary-color: #4f46e5;
                --primary-dark: #4338ca;
            }
            
            body {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            }
            
            .auth-container {
                width: 100%;
                max-width: 450px;
                padding: 2rem;
            }
            
            .auth-card {
                background: white;
                border-radius: 12px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                padding: 3rem 2rem;
            }
            
            .auth-header {
                text-align: center;
                margin-bottom: 2rem;
            }
            
            .auth-header h1 {
                color: var(--primary-color);
                font-weight: 700;
                margin-bottom: 0.5rem;
                font-size: 1.8rem;
            }
            
            .auth-header p {
                color: #6b7280;
                font-size: 0.95rem;
            }
            
            .form-control, .form-select {
                border-color: #e5e7eb;
                padding: 0.75rem 1rem;
                font-size: 0.95rem;
            }
            
            .form-control:focus, .form-select:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.1);
            }
            
            .btn-primary {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
                padding: 0.75rem 1.5rem;
                font-weight: 600;
                transition: all 0.3s ease;
            }
            
            .btn-primary:hover {
                background-color: var(--primary-dark);
                border-color: var(--primary-dark);
                transform: translateY(-2px);
                box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
            }
            
            .auth-footer {
                text-align: center;
                margin-top: 1.5rem;
                typography-size: 0.9rem;
            }
            
            .auth-footer a {
                color: var(--primary-color);
                text-decoration: none;
                font-weight: 600;
                transition: color 0.3s ease;
            }
            
            .auth-footer a:hover {
                color: var(--primary-dark);
                text-decoration: underline;
            }
            
            .form-check-input:checked {
                background-color: var(--primary-color);
                border-color: var(--primary-color);
            }
            
            .form-check-input:focus {
                border-color: var(--primary-color);
                box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.1);
            }
            
            .invalid-feedback {
                font-size: 0.875rem;
                margin-top: 0.25rem;
            }
            
            .alert {
                border-radius: 8px;
                border: none;
            }
        </style>
    </head>
    <body>
        <div class="auth-container">
            <div class="auth-card">
                @yield('content')
            </div>
        </div>

        <!-- Bootstrap JS -->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
