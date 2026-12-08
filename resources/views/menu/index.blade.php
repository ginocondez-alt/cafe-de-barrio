
@extends('layouts.app')

@section('titulo', 'Menú · Café de Barrio')

@section('contenido')

    @include('partials.exito')

    {{-- TÍTULO --}}
    <h1 class="mb-5 text-center text-xl font-semibold sm:text-2xl">
        Nuestro menú
    </h1>

    {{-- BUSCADOR --}}
    <form method="GET" action="{{ route('menu.index') }}"
          class="mb-4 flex w-full gap-2">

        <input
            type="text"
            name="buscar"
            placeholder="Buscar por nombre..."
            value="{{ request('buscar') }}"
            class="min-w-0 flex-1 rounded-full bg-white px-4 py-2.5 text-sm outline-none focus:ring-2 focus:ring-neutral-900"
        >

        <button
            type="submit"
            class="shrink-0 rounded-full bg-black px-5 py-2.5 text-sm text-white transition hover:bg-neutral-800"
        >
            Buscar
        </button>

    </form>

    {{-- CATEGORÍAS --}}
    <nav class="mb-6 flex flex-wrap gap-2 text-xs sm:gap-3">

        <a href="{{ route('menu.index') }}"
           class="rounded-full px-3.5 py-1.5 {{ request('categoria') ? 'bg-white' : 'bg-black text-white' }}">
            Todas
        </a>

        @foreach ($categorias as $categoria)

            <a href="{{ route('menu.index', ['categoria' => $categoria->id]) }}"
               class="rounded-full px-3.5 py-1.5 {{ request('categoria') == $categoria->id ? 'bg-black text-white' : 'bg-white' }}">
                {{ $categoria->nombre }}
            </a>

        @endforeach

    </nav>

    {{-- PRODUCTOS --}}
    <div class="grid grid-cols-1 gap-4 sm:gap-5 md:grid-cols-2 lg:grid-cols-3">

        @forelse ($productos as $producto)

            <article class="min-w-0 overflow-hidden rounded-2xl border border-neutral-200 bg-white">

                {{-- IMAGEN --}}
                @if ($producto->imagen)

                    <img
                        src="{{ Storage::url($producto->imagen) }}"
                        alt="{{ $producto->nombre }}"
                        class="h-40 w-full object-cover sm:h-48"
                    >

                @else

                    <div class="h-40 bg-neutral-300 sm:h-48"></div>

                @endif

                {{-- INFORMACIÓN --}}
                <div class="min-w-0 p-4 sm:p-5">

                    <h3 class="break-words font-semibold">
                        {{ $producto->nombre }}
                    </h3>

                    <span class="text-xs text-neutral-500">
                        {{ $producto->categoria->nombre }}
                    </span>

                    <p class="my-1.5 break-words text-sm text-neutral-600">
                        {{ $producto->descripcion }}
                    </p>

                    <span class="font-bold">
                        ${{ number_format($producto->precio, 0, ',', '.') }}
                    </span>

                    {{-- AGREGAR AL PEDIDO --}}
                    @auth

                        <form method="POST"
                              action="{{ route('pedidos.agregar', $producto) }}"
                              class="mt-4">

                            @csrf

                            <button
                                type="submit"
                                class="w-full rounded-full bg-black px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-800"
                            >
                                Agregar a mi pedido
                            </button>

                        </form>

                    @endauth

                </div>

            </article>

        @empty

            <p class="col-span-full py-8 text-center text-sm text-neutral-500">
                No hay productos para mostrar.
            </p>

        @endforelse

    </div>

    {{-- PAGINACIÓN --}}
    @if ($productos->hasPages())

        <div class="mt-8">
            {{ $productos->links() }}
        </div>

    @endif

@endsection