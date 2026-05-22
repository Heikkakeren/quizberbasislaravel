<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Quiz Game') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600,700,800&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css','resources/js/app.js'])

    <style>
        :root {
            --primary: #A37E84;
            --primary-light: #C9A9A0;
            --primary-lighter: #E8D5CE;
            --primary-lightest: #F5EDE8;
            --secondary: #8B6F6F;
            --bg: #FDF9F7;
            --card: #FFFFFF;
            --text: #3D2E2E;
            --text-muted: #7A6565;
            --text-light: #A89898;
            --success: #7BA38B;
            --success-bg: #D4E8DC;
            --error: #C97B7B;
            --error-bg: #F0DCDC;
            --warning: #D4A574;
            --warning-bg: #F5E6D3;
            --info: #7B9EC9;
            --info-bg: #D4E0F0;
            --border: #E8D5CE;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Figtree', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }
        body::before {
            content: '';
            position: fixed;
            top: -200px; left: -200px;
            width: 600px; height: 600px;
            background: var(--primary-lighter);
            border-radius: 50%;
            filter: blur(120px);
            z-index: -1;
            opacity: 0.5;
        }
        body::after {
            content: '';
            position: fixed;
            bottom: -200px; right: -200px;
            width: 500px; height: 500px;
            background: #F0DCDC;
            border-radius: 50%;
            filter: blur(100px);
            z-index: -1;
            opacity: 0.5;
        }
    </style>
</head>

<body class="bg-[var(--bg)] text-[var(--text)]">

    <div class="auth-card">
        {{ $slot }}
    </div>

</body>
</html>