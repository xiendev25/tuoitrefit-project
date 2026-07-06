<!DOCTYPE html>
<html lang="vi" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? '' }} | {{ $setting->title ?? 'Tuổi Trẻ FIT' }}</title>
    
    {{-- Favicon & Meta Tags --}}
    <link rel="icon" type="image/x-icon" href="{{ isset($setting) && $setting->favicon ? asset($setting->favicon) : '' }}">
    <meta name="description" content="{{ $setting->metaDescription ?? '' }}">
    <meta name="keywords" content="{{ $setting->metaKeywords ?? '' }}">
    <meta name="robots" content="index,follow,max-image-preview:large">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Open Graph --}}
    <meta property="og:title" content="{{ $title ?? ($setting->title ?? 'Tuổi Trẻ FIT') }}">
    <meta property="og:description" content="{{ $setting->metaDescription ?? '' }}">
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ isset($setting) && $setting->metaImage ? asset($setting->metaImage) : '' }}">

    {{-- Twitter Card --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? ($setting->title ?? 'Tuổi Trẻ FIT') }}">
    <meta name="twitter:description" content="{{ $setting->metaDescription ?? '' }}">
    <meta name="twitter:image" content="{{ isset($setting) && $setting->metaImage ? asset($setting->metaImage) : '' }}">

    {{-- Fonts & Icons --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">

    {{-- Vite Assets & Tailwind Config --}}
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        brand: { 50: '#eff6ff', 100: '#dbeafe', 500: '#3b82f6', 600: '#2563eb', 700: '#1d4ed8' }
                    }
                }
            }
        }
    </script>

    <style>
        body { font-family: 'Inter', sans-serif; }

        /* THANH CUỘN (Scrollbar) - Trẻ trung, bo tròn */
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { 
            background: #cbd5e1; 
            border-radius: 10px; 
            border: 2px solid transparent; 
            background-clip: content-box; 
        }
        ::-webkit-scrollbar-thumb:hover { background: #3b82f6; }
        .dark ::-webkit-scrollbar-thumb { background: #475569; }
        .dark ::-webkit-scrollbar-thumb:hover { background: #3b82f6; }

        /* HỌA TIẾT NỀN (Background Pattern) - Mesh Gradient & Dot Grid */
        .bg-youth-pattern {
            background-image: 
                radial-gradient(at 0% 0%, rgba(59, 130, 246, 0.1) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(99, 102, 241, 0.1) 0px, transparent 50%),
                radial-gradient(circle at 1px 1px, rgba(148, 163, 184, 0.15) 1px, transparent 0);
            background-size: 100% 100%, 100% 100%, 24px 24px;
            background-attachment: fixed;
        }
        .dark .bg-youth-pattern {
            background-image: 
                radial-gradient(at 0% 0%, rgba(37, 99, 235, 0.15) 0px, transparent 50%),
                radial-gradient(at 100% 0%, rgba(79, 70, 229, 0.15) 0px, transparent 50%),
                radial-gradient(circle at 1px 1px, rgba(148, 163, 184, 0.08) 1px, transparent 0);
        }
    </style>

    {{ $head ?? '' }}
</head>

<body class="bg-slate-50 dark:bg-slate-950 text-slate-800 dark:text-slate-200 antialiased transition-colors duration-300 relative min-h-screen flex flex-col">

    <div class="fixed inset-0 pointer-events-none z-[-1] bg-youth-pattern"></div>

    <div class="relative z-10 flex flex-col flex-grow">
        <x-navbar />

        {{-- Main content wrapper with padding for fixed navbar --}}
        <main class="flex-grow pt-20">
            {{ $slot }}
        </main>

        <x-footer />
    </div>

    
    {{ $footer ?? '' }}

    <script>
        // Logic Dark Mode tự động
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>
</body>
</html>