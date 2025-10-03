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
        
        <!-- Font Awesome -->
        <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])

        <style>
            :root {
                --primary: #2563eb; /* blue-600 */
                --primary-light: #3b82f6; /* blue-500 */
                --accent: #d1d5db; /* gray-300 */
                --dark: #1f2937; /* gray-800 */
                --shadow: rgba(37, 99, 235, 0.2);
                --bg-gradient: linear-gradient(to right top, #eff6ff, #dbeafe, #bfdbfe);
            }
            body {
                background-color: #f3f4f6; /* gray-100 */
            }
            .auth-card {
                background: white;
                border-radius: 1rem; /* 16px */
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
                border-top: 4px solid var(--primary);
            }
            .auth-button {
                background: var(--primary);
                color: white;
                transition: all 0.3s ease;
                font-weight: 600;
                text-transform: uppercase;
                letter-spacing: 0.5px;
                border-radius: 0.5rem; /* 8px */
            }
            .auth-button:hover {
                background: var(--primary-light);
                transform: translateY(-2px);
                box-shadow: 0 4px 12px var(--shadow);
            }
            .auth-input {
                border: 2px solid var(--accent);
                border-radius: 0.5rem; /* 8px */
                padding: 0.75rem 1rem;
                transition: all 0.3s ease;
                background: #f9fafb; /* gray-50 */
            }
            .auth-input:focus {
                border-color: var(--primary);
                box-shadow: 0 0 0 3px var(--shadow);
                outline: none;
            }
            .auth-label {
                color: var(--dark);
                font-weight: 500;
            }
            .auth-link {
                color: var(--primary);
                transition: all 0.2s ease;
                font-weight: 500;
            }
            .auth-link:hover {
                color: var(--primary-light);
                text-decoration: underline;
            }
        </style>
    </head>
    <body class="font-sans text-gray-900 antialiased">
        <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
            <div class="flex items-center gap-4 mb-6">
                <div class="text-center">
                    <h1 class="text-3xl font-bold text-primary">Perpustakaan</h1>
                    <p class="text-base text-gray-600 mt-1"></p>
                </div>
            </div>

            <div class="w-full sm:max-w-md mt-6 px-8 py-8 auth-card overflow-hidden">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
