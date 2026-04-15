<!DOCTYPE html>
<html lang="pt-br" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($title) ? $title . ' - Spectre' : 'Spectre' }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5/themes.css" rel="stylesheet" type="text/css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col bg-black text-white font-sans">
    
    <nav class="navbar bg-black px-8 py-4 min-h-24 border-none relative">
        <div class="navbar-start">
            <a href="/" class="flex items-center gap-3 font-black text-2xl tracking-tighter">
                <span class="text-3xl drop-shadow-[0_0_8px_rgba(37,99,235,0.6)]">👻</span> Spectre
            </a>
        </div>
        
        <div class="navbar-end gap-6">
            @auth
                <div class="flex flex-col items-end mr-2">
                    <span class="text-[10px] text-blue-500 uppercase font-black tracking-widest">Usuário</span>
                    <span class="text-sm font-bold text-white">{{ auth()->user()->name }}</span>
                </div>
                <form method="POST" action="/logout" class="inline">
                    @csrf
                    <button type="submit" class="btn btn-ghost btn-sm hover:bg-white/10 rounded-none uppercase text-xs font-bold text-white">Sair</button>
                </form>
            @else
                <a href="/login" class="btn btn-ghost btn-md font-bold uppercase text-xs tracking-widest text-white hover:bg-white/5">Entrar</a>
                <a href="{{ route('register') }}" class="btn bg-blue-600 hover:bg-blue-700 text-white btn-md border-none rounded-none px-8 uppercase text-xs font-black tracking-widest shadow-lg">
                    Cadastrar
                </a>
            @endauth
        </div>
    </nav>

    <div class="h-[1px] w-full bg-gradient-to-r from-transparent via-blue-600 to-transparent opacity-50"></div>

    @if (session('success'))
        <div class="toast toast-top toast-center pt-28">
            <div class="alert bg-blue-600 text-white shadow-2xl border-none rounded-none min-w-80">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 shrink-0 stroke-current" fill="none" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <span class="text-sm font-bold uppercase tracking-tight">{{ session('success') }}</span>
            </div>
        </div>
    @endif

    <main class="flex-1 container mx-auto px-4 py-16">
        {{ $slot }}
    </main>

    <footer class="footer footer-center p-12 bg-black text-white/40 border-t border-white/10">
        <div>
            <p class="font-black text-sm tracking-tight text-white/80 uppercase">Gustavo Batista Alves de Souza — 3ºDSA</p>
            <p class="text-[10px] uppercase tracking-[0.3em] mt-2 font-medium">© {{ date('Y') }} SPECTRE — LARAVEL</p>
        </div>
    </footer>
</body>
</html>