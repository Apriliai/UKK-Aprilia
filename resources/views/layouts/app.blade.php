<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>@yield('title', 'Pengaduan Sekolah')</title>

    <style>
        :root {
            color-scheme: light;
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
            background: #f8fafc;
            color: #111827;
        }
        * {
            box-sizing: border-box;
        }
        body {
            margin: 0;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
            background: linear-gradient(180deg, #f8fafc 0%, #eef2ff 100%);
        }
        body.main {
            display: block;
            padding: 0;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }
        body.main .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem;
            background: #ffffff;
            border-radius: 1rem;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
            margin-bottom: 2rem;
            border: 1px solid rgba(148, 163, 184, 0.1);
        }
        .card {
            width: min(100%, 420px);
            background: #ffffff;
            border: 1px solid rgba(148, 163, 184, 0.25);
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 20px 50px rgba(15, 23, 42, 0.08);
        }
        .brand {
            margin: 0 0 1.5rem;
            font-size: 1.75rem;
            font-weight: 700;
            letter-spacing: -0.03em;
            color: #111827;
        }
        .subtitle {
            margin: 0.25rem 0 1.75rem;
            color: #475569;
            line-height: 1.65;
        }
        .form-group {
            margin-bottom: 1.25rem;
        }
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 600;
            color: #0f172a;
        }
        .form-input {
            width: 100%;
            padding: 0.85rem 1rem;
            border: 1px solid #cbd5e1;
            border-radius: 0.75rem;
            background: #f8fafc;
            color: #0f172a;
            font-size: 0.95rem;
        }
        .form-input:focus {
            outline: none;
            border-color: #6366f1;
            box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.12);
        }
        .button {
            width: 100%;
            border: none;
            border-radius: 0.75rem;
            padding: 0.95rem 1rem;
            font-size: 1rem;
            font-weight: 700;
            color: white;
            background: #6366f1;
            cursor: pointer;
        }
        .button:hover {
            background: #4f46e5;
        }
        .button.secondary {
            background: #e2e8f0;
            color: #111827;
        }
        .button.secondary:hover {
            background: #cbd5e1;
        }
        .helper {
            margin-top: 1rem;
            color: #475569;
            font-size: 0.95rem;
            text-align: center;
        }
        .link {
            color: #4f46e5;
            text-decoration: none;
            font-weight: 600;
        }
        .link:hover {
            text-decoration: underline;
        }
        .errors {
            margin-bottom: 1rem;
            padding: 0.9rem 1rem;
            border-radius: 0.75rem;
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #fca5a5;
        }
        .notice {
            margin-bottom: 1rem;
            padding: 0.9rem 1rem;
            border-radius: 0.75rem;
            background: #ecfdf5;
            color: #065f46;
            border: 1px solid #6ee7b7;
        }
    </style>
</head>

<body class="@yield('body-class')">
    <div class="@yield('container-class', 'card')">

        {{-- FIX ERROR DI SINI --}}
        @if(trim(View::yieldContent('show-brand', '1')) == '1')
            <h1 class="brand">Pengaduan Sekolah</h1>
        @endif

        @yield('content')

    </div>
</body>
</html>