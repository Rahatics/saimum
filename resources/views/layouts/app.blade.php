<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="base-url" content="{{ url('/') }}">

    <title>{{ config('app.name', 'Academy') }}</title>

    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Hind+Siliguri:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Styles -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-color: #ff751f;
            --primary-hover: #e06418;
            --secondary-color: #2d3748;
            --light-bg: #f8f9fa;
            --dark-bg: #1a202c;
            --text-dark: #2d3748;
            --text-light: #718096;
            --text-muted: #a0aec0;
            --white: #ffffff;
            --border-radius: 16px;
            --box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.15);
            --transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        body {
            font-family: 'Hind Siliguri', sans-serif;
            color: var(--text-dark);
            background-color: var(--white);
            overflow-x: hidden;
        }

        .bg-primary {
            background-color: var(--primary-color) !important;
        }

        .text-primary {
            color: var(--primary-color) !important;
        }

        .btn {
            padding: 14px 28px;
            border-radius: 50px;
            font-weight: 600;
            transition: var(--transition);
            border: none;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, rgba(255,255,255,0.2) 0%, rgba(255,255,255,0) 100%);
            transition: var(--transition);
            z-index: -1;
        }

        .btn:hover:before {
            width: 100%;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
            box-shadow: 0 10px 25px rgba(255, 117, 31, 0.3);
        }

        .btn-primary:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255, 117, 31, 0.4);
        }

        .btn-outline-primary {
            color: var(--primary-color);
            border: 2px solid var(--primary-color);
            background: transparent;
        }

        .btn-outline-primary:hover {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-hover) 100%);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(255, 117, 31, 0.3);
        }

        .card {
            border-radius: var(--border-radius);
            border: none;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            transition: var(--transition);
            overflow: hidden;
            position: relative;
        }

        .card:before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 0;
            background: linear-gradient(135deg, rgba(255,117,31,0.05) 0%, rgba(255,117,31,0) 100%);
            transition: var(--transition);
            z-index: 0;
        }

        .card:hover:before {
            height: 100%;
        }

        .card:hover {
            transform: translateY(-10px);
            box-shadow: var(--box-shadow);
        }

        h1, h2, h3, h4, h5, h6 {
            font-weight: 800;
            color: var(--secondary-color);
            letter-spacing: -0.5px;
        }

        .display-4 {
            font-weight: 800;
            letter-spacing: -1px;
        }

        .lead {
            font-weight: 400;
            color: var(--text-light);
            font-size: 1.1rem;
            line-height: 1.7;
        }

        section {
            padding: 100px 0;
        }

        .section-title {
            position: relative;
            margin-bottom: 70px;
        }

        .section-title:after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 80px;
            height: 5px;
            background: linear-gradient(90deg, var(--primary-color) 0%, var(--primary-hover) 100%);
            border-radius: 5px;
        }

        .text-center .section-title:after {
            left: 50%;
            transform: translateX(-50%);
        }

        .text-start .section-title:after {
            left: 0;
            transform: translateX(0);
        }

        .animate-on-scroll {
            opacity: 0;
            transform: translateY(30px);
            transition: opacity 0.6s ease, transform 0.6s ease;
        }

        .animate-on-scroll.visible {
            opacity: 1;
            transform: translateY(0);
        }

        /* Form element enhancements - more specific selectors */
        input.form-control, textarea.form-control, select.form-select, button.btn {
            pointer-events: auto;
            position: relative;
            z-index: 10;
        }

        /* Labels should not block inputs but maintain accessibility */
        label.form-label {
            pointer-events: none;
        }

        .form-control, .form-select {
            border-radius: 8px;
            padding: 0.75rem;
        }

        /* Professional enhancements */
        .shadow-sm {
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05) !important;
        }

        .shadow {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.08) !important;
        }

        .shadow-lg {
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1) !important;
        }

        .rounded-top-4 {
            border-top-left-radius: var(--border-radius) !important;
            border-top-right-radius: var(--border-radius) !important;
        }

        .transition-opacity {
            transition: opacity 0.3s ease;
        }

        .opacity-0 {
            opacity: 0;
        }

        .bg-light-subtle {
            background-color: #f8f9fa !important;
        }

        .text-muted {
            color: var(--text-light) !important;
        }
    </style>

    @yield('styles')
</head>
<body class="font-sans antialiased">
    <!-- Header -->
    @include('layouts.header')

    <!-- Page Content -->
    <main>
        @yield('content')
    </main>

    <!-- Footer -->
    @include('layouts.footer')

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Simple scroll animation
        document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.1
            });

            document.querySelectorAll('.animate-on-scroll').forEach(el => {
                observer.observe(el);
            });
        });
    </script>
    @yield('scripts')
</body>
</html>
