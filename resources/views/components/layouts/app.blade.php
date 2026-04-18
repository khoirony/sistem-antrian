<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="antialiased">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HypeDrop | Exclusive Access</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;800;900&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-50 text-zinc-900 selection:bg-zinc-900 selection:text-white flex flex-col min-h-screen">
    
    <nav class="fixed top-0 w-full z-50 bg-white/80 backdrop-blur-md border-b border-zinc-200/50">
        <div class="max-w-5xl mx-auto px-6 h-16 flex items-center justify-between">
            <a href="/" class="text-xl font-black tracking-tighter uppercase">Hype<span class="text-zinc-400">Drop.</span></a>
            <div class="text-xs font-semibold tracking-widest uppercase text-zinc-500">Live Release</div>
        </div>
    </nav>

    <main class="flex-grow pt-16 flex items-center justify-center">
        {{ $slot }}
    </main>

</body>
</html>