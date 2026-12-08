<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titulo', 'Café de Barrio')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@400;500;600;700&family=Pacifico&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-neutral-100 font-sans text-neutral-900">

<header class="relative z-50 flex items-center justify-between gap-2 bg-neutral-900 px-4 py-3 sm:gap-3 sm:px-6 sm:py-3.5 lg:px-12">

    <!-- LOGO -->
    <a href="{{ route('inicio') }}"
       class="font-logo shrink-0 whitespace-nowrap text-lg text-white sm:text-xl lg:text-2xl">
        Cafe de Barrio
    </a>

    <!-- NAVEGACIÓN ESCRITORIO (desde 768px) -->
    <nav class="hidden min-w-0 items-center gap-3 text-xs md:flex lg:gap-5 lg:text-sm xl:gap-7">

        <a href="{{ route('inicio') }}"
           class="whitespace-nowrap {{ request()->routeIs('inicio') ? 'text-blue-400' : 'text-white hover:text-blue-300' }}">
            Inicio
        </a>

        @if (! auth()->user()?->tieneRol('cocina'))
            <a href="{{ route('menu.index') }}"
               class="whitespace-nowrap {{ request()->routeIs('menu.*') ? 'text-blue-400' : 'text-white hover:text-blue-300' }}">
                Menú
            </a>

            <a href="{{ route('nosotros') }}"
               class="whitespace-nowrap {{ request()->routeIs('nosotros') ? 'text-blue-400' : 'text-white hover:text-blue-300' }}">
                Nosotros
            </a>
        @endif

        @auth
            @unless (auth()->user()->tieneRol('cocina'))
                <a href="{{ route('pedidos.index') }}"
                   class="whitespace-nowrap {{ request()->routeIs('pedidos.*') ? 'text-blue-400' : 'text-white hover:text-blue-300' }}">
                    Mis pedidos
                </a>
            @endunless

            @if (auth()->user()->tieneRol('cocina'))
                <a href="{{ route('cocina.pedidos.index') }}"
                   class="whitespace-nowrap {{ request()->routeIs('cocina.*') ? 'text-blue-400' : 'text-white hover:text-blue-300' }}">
                    Cocina
                </a>
            @endif

            @if (auth()->user()->tieneRol('caja'))
                <a href="{{ route('caja.pedidos.index') }}"
                   class="whitespace-nowrap {{ request()->routeIs('caja.*') ? 'text-blue-400' : 'text-white hover:text-blue-300' }}">
                    Caja
                </a>
            @endif

            @if (auth()->user()->tieneRol('administrador'))
                <a href="{{ route('admin.dashboard') }}"
                   class="whitespace-nowrap {{ request()->routeIs('admin.*') ? 'text-blue-400' : 'text-white hover:text-blue-300' }}">
                    Administrar
                </a>
            @endif
        @endauth

    </nav>

    <!-- ACCIONES ESCRITORIO (desde 768px) -->
    <div class="hidden shrink-0 items-center gap-2 text-xs md:flex">

        @guest
            <a href="{{ route('login') }}"
               class="whitespace-nowrap rounded-full border border-blue-400 px-3 py-1.5 text-blue-400 transition hover:bg-blue-400 hover:text-white lg:px-4">
                Acceso
            </a>

            <a href="{{ route('registro') }}"
               class="whitespace-nowrap rounded-full border border-blue-400 px-3 py-1.5 text-blue-400 transition hover:bg-blue-400 hover:text-white lg:px-4">
                Registrarse
            </a>
        @endguest

        @auth
            <span class="hidden max-w-28 truncate text-white lg:inline-block">
                {{ auth()->user()->name }}
            </span>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                        class="whitespace-nowrap rounded-full border border-blue-400 px-3 py-1.5 text-blue-400 transition hover:bg-blue-400 hover:text-white lg:px-4">
                    Salir
                </button>
            </form>
        @endauth

    </div>

    <!-- MENÚ CELULAR (menos de 768px) -->
    <details data-menu class="relative md:hidden">

        <summary class="flex h-10 w-10 cursor-pointer list-none items-center justify-center rounded-lg border border-neutral-600 text-white hover:bg-neutral-800 [&::-webkit-details-marker]:hidden">
            <span class="text-2xl leading-none" aria-hidden="true">☰</span>
            <span class="sr-only">Abrir menú</span>
        </summary>

        <div class="absolute right-0 top-full z-50 mt-3 max-h-[calc(100vh-5rem)] w-72 max-w-[calc(100vw-2rem)] overflow-y-auto rounded-xl border border-neutral-700 bg-neutral-900 p-4 shadow-xl">

            <nav class="flex flex-col gap-1 text-sm">

                <a href="{{ route('inicio') }}"
                   class="rounded-lg px-3 py-2.5 {{ request()->routeIs('inicio') ? 'bg-neutral-800 text-blue-400' : 'text-white hover:bg-neutral-800' }}">
                    Inicio
                </a>

                @if (! auth()->user()?->tieneRol('cocina'))
                    <a href="{{ route('menu.index') }}"
                       class="rounded-lg px-3 py-2.5 {{ request()->routeIs('menu.*') ? 'bg-neutral-800 text-blue-400' : 'text-white hover:bg-neutral-800' }}">
                        Menú
                    </a>

                    <a href="{{ route('nosotros') }}"
                       class="rounded-lg px-3 py-2.5 {{ request()->routeIs('nosotros') ? 'bg-neutral-800 text-blue-400' : 'text-white hover:bg-neutral-800' }}">
                        Nosotros
                    </a>
                @endif

                @auth
                    @unless (auth()->user()->tieneRol('cocina'))
                        <a href="{{ route('pedidos.index') }}"
                           class="rounded-lg px-3 py-2.5 {{ request()->routeIs('pedidos.*') ? 'bg-neutral-800 text-blue-400' : 'text-white hover:bg-neutral-800' }}">
                            Mis pedidos
                        </a>
                    @endunless

                    @if (auth()->user()->tieneRol('cocina'))
                        <a href="{{ route('cocina.pedidos.index') }}"
                           class="rounded-lg px-3 py-2.5 {{ request()->routeIs('cocina.*') ? 'bg-neutral-800 text-blue-400' : 'text-white hover:bg-neutral-800' }}">
                            Cocina
                        </a>
                    @endif

                    @if (auth()->user()->tieneRol('caja'))
                        <a href="{{ route('caja.pedidos.index') }}"
                           class="rounded-lg px-3 py-2.5 {{ request()->routeIs('caja.*') ? 'bg-neutral-800 text-blue-400' : 'text-white hover:bg-neutral-800' }}">
                            Caja
                        </a>
                    @endif

                    @if (auth()->user()->tieneRol('administrador'))
                        <a href="{{ route('admin.dashboard') }}"
                           class="rounded-lg px-3 py-2.5 {{ request()->routeIs('admin.*') ? 'bg-neutral-800 text-blue-400' : 'text-white hover:bg-neutral-800' }}">
                            Administrar
                        </a>
                    @endif
                @endauth

            </nav>

            <div class="my-3 border-t border-neutral-700"></div>

            <div class="flex flex-col gap-2 text-sm">

                @guest
                    <a href="{{ route('login') }}"
                       class="rounded-full border border-blue-400 px-4 py-2 text-center text-blue-400 hover:bg-blue-400 hover:text-white">
                        Acceso
                    </a>

                    <a href="{{ route('registro') }}"
                       class="rounded-full border border-blue-400 px-4 py-2 text-center text-blue-400 hover:bg-blue-400 hover:text-white">
                        Registrarse
                    </a>
                @endguest

                @auth
                    <span class="px-3 py-2 text-white">
                        {{ auth()->user()->name }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-full border border-blue-400 px-4 py-2 text-blue-400 hover:bg-blue-400 hover:text-white">
                            Salir
                        </button>
                    </form>
                @endauth

            </div>

        </div>

    </details>

</header>

@hasSection('pantalla-completa')
    @yield('pantalla-completa')
@else
    <main class="mx-auto w-full @yield('ancho-contenido', 'max-w-4xl') px-4 py-6 sm:px-6 sm:py-8">
        @yield('contenido')
    </main>
@endif

</body>
</html>