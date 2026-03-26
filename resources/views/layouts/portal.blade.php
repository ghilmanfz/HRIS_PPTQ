<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'HRIS PPTQ Nurul Iman - Portal SDM')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800;900&family=Open+Sans:wght@300;400;500;600;700;800&family=Inter:wght@300;400;500;600;700;800&family=Jost:wght@300;400;500;600;700&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/iconify-icon@3.0.2/dist/iconify-icon.min.js"></script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: "Inter", ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; color: #1e293b; -webkit-font-smoothing: antialiased; background-color: #ffffff; }
        h1, h2, h3, h4, h5, h6 { font-family: "Poppins", ui-sans-serif, system-ui, sans-serif; font-weight: 700; letter-spacing: -0.02em; color: #0f172a; }
        .soft-shadow { box-shadow: 0 10px 24px 0 rgba(0,0,0,0.12); }
        .card-shadow { box-shadow: 0px 2px 4px 0px rgba(0,0,0,0.07); }
        .card-hover-effect { transition: transform 0.2s cubic-bezier(0.4,0,0.2,1), box-shadow 0.2s cubic-bezier(0.4,0,0.2,1); }
        .card-hover-effect:hover { transform: translateY(-2px); box-shadow: 0 20px 25px -5px rgba(0,0,0,0.05), 0 8px 10px -6px rgba(0,0,0,0.05); }
        .section-indicator { position: relative; padding-left: 1.25rem; }
        .section-indicator::before { content: ""; position: absolute; left: 0; top: 0.25rem; bottom: 0.25rem; width: 6px; background-color: #1AB366; border-radius: 9999px; }
        .glass-blur { backdrop-filter: blur(12px); -webkit-backdrop-filter: blur(12px); background: rgba(255,255,255,0.95); }
        ::selection { background-color: rgba(16, 185, 129, 0.2); color: #065f46; }
        html { scroll-behavior: smooth; }
        input:focus { outline: none; border-color: #17823B; box-shadow: 0 0 0 2px rgba(23,130,59,0.1); }
    </style>
    @stack('styles')
</head>
<body class="overflow-x-hidden">
    @yield('content')
    @stack('scripts')
</body>
</html>
