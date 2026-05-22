<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Log In</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[var(--beige)] text-[var(--negro)] overflow-x-hidden">

    <main class="relative min-h-screen bg-[var(--verde)] border-[5px] border-[var(--negro)] overflow-hidden">

        <!-- Franja superior -->
        <div class="absolute inset-x-0 top-0 h-7 sm:h-8 border-b-[4px] border-[var(--negro)]
                    bg-[repeating-linear-gradient(-45deg,#111_0_14px,#efe6cf_14px_28px)]"></div>

       <!-- CONFETI IZQUIERDO MÁS HACIA EL CENTRO -->
<div class="pointer-events-none absolute inset-y-0 left-4 sm:left-6 lg:left-10 w-24 sm:w-28 lg:w-36 overflow-hidden z-0">
    <span class="confetti-piece confetti-star" style="left:8%; top:4%; --dur:10s; --delay:0s;">★</span>
    <span class="confetti-piece confetti-diamond" style="left:52%; top:10%; --dur:12s; --delay:1s;">◆</span>
    <span class="confetti-piece confetti-dot" style="left:24%; top:18%; --dur:9s; --delay:2s;"></span>
    <span class="confetti-piece confetti-bar" style="left:64%; top:24%; --dur:11s; --delay:0.5s;"></span>
    <span class="confetti-piece confetti-star" style="left:18%; top:32%; --dur:13s; --delay:1.2s;">★</span>
    <span class="confetti-piece confetti-diamond" style="left:48%; top:38%; --dur:10s; --delay:2.5s;">◆</span>
    <span class="confetti-piece confetti-dot" style="left:12%; top:46%; --dur:8s; --delay:0.7s;"></span>
    <span class="confetti-piece confetti-bar" style="left:58%; top:54%; --dur:12s; --delay:1.4s;"></span>
    <span class="confetti-piece confetti-star" style="left:22%; top:63%; --dur:11s; --delay:2.3s;">★</span>
    <span class="confetti-piece confetti-diamond" style="left:62%; top:72%; --dur:9s; --delay:0.9s;">◆</span>
    <span class="confetti-piece confetti-dot" style="left:28%; top:82%; --dur:13s; --delay:1.6s;"></span>
    <span class="confetti-piece confetti-bar" style="left:54%; top:90%; --dur:10s; --delay:2.8s;"></span>
</div>

<!-- CONFETI DERECHO MÁS HACIA EL CENTRO -->
<div class="pointer-events-none absolute inset-y-0 right-4 sm:right-6 lg:right-10 w-24 sm:w-28 lg:w-36 overflow-hidden z-0">
    <span class="confetti-piece confetti-diamond" style="left:18%; top:5%; --dur:11s; --delay:0.7s;">◆</span>
    <span class="confetti-piece confetti-star" style="left:60%; top:11%; --dur:9s; --delay:1.8s;">★</span>
    <span class="confetti-piece confetti-dot" style="left:36%; top:19%; --dur:12s; --delay:0.3s;"></span>
    <span class="confetti-piece confetti-bar" style="left:14%; top:26%; --dur:10s; --delay:2.2s;"></span>
    <span class="confetti-piece confetti-star" style="left:58%; top:34%; --dur:13s; --delay:1.1s;">★</span>
    <span class="confetti-piece confetti-diamond" style="left:30%; top:41%; --dur:10s; --delay:2.8s;">◆</span>
    <span class="confetti-piece confetti-dot" style="left:52%; top:49%; --dur:8.5s; --delay:0.6s;"></span>
    <span class="confetti-piece confetti-bar" style="left:22%; top:57%; --dur:12.5s; --delay:1.7s;"></span>
    <span class="confetti-piece confetti-star" style="left:66%; top:66%; --dur:10.5s; --delay:2.1s;">★</span>
    <span class="confetti-piece confetti-diamond" style="left:34%; top:74%; --dur:9.5s; --delay:0.8s;">◆</span>
    <span class="confetti-piece confetti-dot" style="left:16%; top:84%; --dur:11.5s; --delay:2.6s;"></span>
    <span class="confetti-piece confetti-bar" style="left:56%; top:91%; --dur:10s; --delay:1.3s;"></span>
</div>

        <!-- Decoración suave -->
        <div class="absolute -top-16 -right-16 w-36 h-36 sm:w-44 sm:h-44 lg:w-52 lg:h-52 rounded-full border-[5px] border-[var(--negro)] bg-[var(--beige)] opacity-80"></div>
        <div class="absolute bottom-8 -left-10 w-24 h-24 sm:w-32 sm:h-32 lg:w-40 lg:h-40 rounded-full border-[5px] border-[var(--negro)] bg-transparent"></div>
        <div class="absolute right-10 bottom-10 hidden lg:block w-24 h-24 border-[4px] border-[var(--negro)] bg-[var(--beige)] rotate-[8deg]"></div>

        <div class="relative z-10 min-h-screen flex items-center justify-center px-4 sm:px-6 lg:px-8 py-16 sm:py-20">
            <div class="w-full max-w-6xl">
                <div class="grid grid-cols-1 lg:grid-cols-[0.9fr_1.1fr] gap-8 lg:gap-10 items-center">

                    <!-- Lado decorativo -->
                    <section class="flex flex-col justify-center">
                        <div class="inline-block w-fit border-[3px] border-[var(--negro)] bg-[var(--beige)] px-3 sm:px-4 py-2 text-[10px] sm:text-xs font-black uppercase tracking-[0.22em] rotate-[-2deg]">
                            Bienvenido al show
                        </div>

                        <div class="mt-6 flex items-start gap-4">
                            <div class="w-20 h-20 sm:w-24 sm:h-24 border-[4px] border-[var(--negro)] bg-[var(--beige)] flex items-center justify-center rotate-[-4deg] shrink-0">
                                <img src="{{ asset('images/DB logo.svg') }}" alt="Logo App" class="w-12 h-12 sm:w-14 sm:h-14 object-contain">
                            </div>

                            <div>
                                <p class="text-[10px] sm:text-xs uppercase font-black tracking-[0.28em]">
                                    Diabolo
                                </p>
                                <h1 class="mt-2 text-3xl sm:text-4xl lg:text-5xl xl:text-6xl font-black uppercase leading-[0.95]">
                                    Entra
                                    <br>
                                    a tu cuenta
                                </h1>
                            </div>
                        </div>

                        <p class="mt-6 max-w-xl text-sm sm:text-base lg:text-lg leading-relaxed font-medium">
                            Tu entrada a una comunidad con personalidad propia. Sigue donde lo dejaste,
                            descubre novedades y vuelve a la pista con una estética vintage y diferente.
                        </p>

                        <div class="mt-8 flex flex-wrap gap-3">
                            <div class="border-[3px] border-[var(--negro)] bg-[var(--beige)] px-4 py-2 text-xs sm:text-sm font-black uppercase rotate-[-2deg]">
                                ★ Pase de entrada
                            </div>
                            <div class="border-[3px] border-[var(--negro)] bg-[var(--beige)] px-4 py-2 text-xs sm:text-sm font-black uppercase rotate-[1deg]">
                                ◆ Vintage market
                            </div>
                        </div>

                        <!-- Bloque decorativo suave -->
                        <div class="mt-8 w-full max-w-[440px] border-[5px] border-[var(--negro)] bg-[var(--beige)] shadow-[6px_6px_0_0_var(--negro)] rotate-[-1deg]">
                            <div class="border-b-[5px] border-[var(--negro)] bg-[var(--negro)] text-[var(--beige)] px-4 py-2 text-center">
                                <p class="text-[10px] sm:text-xs font-black uppercase tracking-[0.22em]">
                                    Gran bienvenida
                                </p>
                            </div>

                            <div class="px-4 py-4">
                                <p class="text-[10px] sm:text-xs font-black uppercase tracking-[0.18em]">
                                    Circo social vintage
                                </p>

                                <h2 class="mt-2 text-xl sm:text-2xl lg:text-3xl font-black uppercase leading-tight">
                                    Pasa y descubre
                                    <br>
                                    la función
                                </h2>

                                <p class="mt-2 text-xs sm:text-sm leading-relaxed font-medium">
                                    Noticias, comunidad, compraventa y conexiones en un espacio con identidad propia.
                                </p>

                                <div class="mt-4 grid grid-cols-3 gap-2">
                                    <div class="border-[3px] border-[var(--negro)] bg-white px-2 py-2 text-center text-[10px] sm:text-xs font-black uppercase">
                                        ★ Explora
                                    </div>
                                    <div class="border-[3px] border-[var(--negro)] bg-white px-2 py-2 text-center text-[10px] sm:text-xs font-black uppercase">
                                        ◆ Conecta
                                    </div>
                                    <div class="border-[3px] border-[var(--negro)] bg-white px-2 py-2 text-center text-[10px] sm:text-xs font-black uppercase">
                                        ★ Descubre
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>

                    <!-- Card formulario -->
                    <section class="w-full">
                        <div class="border-[5px] border-[var(--negro)] bg-white shadow-[10px_10px_0_0_var(--negro)]">
                            <div class="border-b-[5px] border-[var(--negro)] bg-[var(--beige)] px-6 sm:px-8 md:px-10 py-6 sm:py-7">
                                <div class="inline-block border-[3px] border-[var(--negro)] bg-[var(--verde)] px-3 py-1 text-[10px] sm:text-xs font-black uppercase tracking-[0.2em]">
                                    Log In
                                </div>

                                <h2 class="mt-4 text-3xl sm:text-4xl md:text-5xl font-black uppercase leading-none">
                                    Entra a la app
                                </h2>

                                <p class="mt-3 text-sm sm:text-base font-medium max-w-2xl">
                                    Introduce tus datos y vuelve a la función.
                                </p>
                            </div>

                            <div class="px-6 sm:px-8 md:px-10 py-7 sm:py-8 md:py-10">
                                <form action="{{ route('login') }}" method="POST" class="space-y-6">
                                    @csrf

                                    <div>
                                        <label for="email" class="block mb-2 text-xs sm:text-sm font-black uppercase tracking-wide">
                                            Email
                                        </label>
                                        <input
                                            type="email"
                                            id="email"
                                            name="email"
                                            value="{{ old('email') }}"
                                            autofocus
                                            placeholder="Ingresa tu correo"
                                            class="w-full border-[4px] border-[var(--negro)] bg-[var(--beige)] px-4 py-4 text-sm md:text-base outline-none placeholder:text-gray-600 focus:bg-white @error('email') border-red-600 @enderror"
                                        >
                                        @error('email')
                                            <div class="mt-2 border-[3px] border-red-700 bg-red-100 px-3 py-2 text-sm font-bold">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div>
                                        <label for="password" class="block mb-2 text-xs sm:text-sm font-black uppercase tracking-wide">
                                            Contraseña
                                        </label>
                                        <input
                                            type="password"
                                            id="password"
                                            name="password"
                                            placeholder="Ingresa tu contraseña"
                                            class="w-full border-[4px] border-[var(--negro)] bg-[var(--beige)] px-4 py-4 text-sm md:text-base outline-none placeholder:text-gray-600 focus:bg-white @error('password') border-red-600 @enderror"
                                        >
                                        @error('password')
                                            <div class="mt-2 border-[3px] border-red-700 bg-red-100 px-3 py-2 text-sm font-bold">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>

                                    <div class="flex flex-col gap-3 md:gap-4 lg:flex-row lg:items-center lg:justify-between">
                                        <label for="remember" class="flex items-center gap-2 text-sm md:text-base font-semibold cursor-pointer">
                                            <input
                                                class="h-4 w-4 border-2 border-[var(--negro)]"
                                                type="checkbox"
                                                name="remember"
                                                id="remember"
                                                {{ old('remember') ? 'checked' : '' }}
                                            >
                                            Recuérdame
                                        </label>

                                        @if(Route::has('password.request'))
                                            <a href="{{ route('password.request') }}"
                                               class="text-sm md:text-base font-black underline underline-offset-4 hover:opacity-70">
                                                ¿Olvidaste tu contraseña?
                                            </a>
                                        @endif
                                    </div>

                                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                                        <button
                                            type="submit"
                                            class="border-[4px] border-[var(--negro)] bg-[var(--verde)] px-5 py-4 text-sm md:text-base font-black uppercase tracking-wide transition hover:bg-[var(--negro)] hover:text-[var(--beige)]"
                                        >
                                            Ingresar
                                        </button>

                                        <a
                                            href="{{ route('register') }}"
                                            class="flex items-center justify-center border-[4px] border-[var(--negro)] bg-transparent px-5 py-4 text-sm md:text-base font-black uppercase tracking-wide transition hover:bg-[var(--negro)] hover:text-[var(--beige)]"
                                        >
                                            Registrarse
                                        </a>
                                    </div>

                                    <div class="pt-2">
                                        <div class="border-[3px] border-[var(--negro)] bg-[var(--verde)] px-4 py-3 text-xs sm:text-sm font-black uppercase tracking-wide text-center">
                                            Tu pase está esperando
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </section>

                </div>
            </div>
        </div>
    </main>

</body>
</html>