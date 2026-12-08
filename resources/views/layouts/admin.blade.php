@extends('layouts.app')

@section('ancho-contenido', 'max-w-6xl')

@section('contenido')
    <div class="flex min-w-0 flex-col gap-4 lg:flex-row lg:gap-6">
        <aside class="grid w-full grid-cols-2 gap-1 text-sm sm:grid-cols-3 lg:w-48 lg:shrink-0 lg:grid-cols-1 lg:space-y-1">
            @php
                $enlaces = [
                    ['admin.dashboard',        'Dashboard'],
                    ['admin.categorias.index', 'Categorías'],
                    ['admin.productos.index',  'Menú'],
                    ['admin.usuarios.index', 'Usuarios'],
                    ['admin.horarios.index', 'Horarios'],
                    ['admin.solicitudes.index', 'Solicitudes'],
                ];
            @endphp

            @foreach ($enlaces as [$ruta, $texto])
                <a href="{{ route($ruta) }}"
                   class="block rounded-lg px-3 py-2 {{ request()->routeIs($ruta) ? 'bg-neutral-900 text-white' : 'text-neutral-600 hover:bg-neutral-200' }}">
                    {{ $texto }}
                </a>
            @endforeach
        </aside>

        <section class="min-w-0 w-full flex-1">
            @if (session('exito'))
                <div class="mb-4 rounded-lg bg-green-50 p-4 text-sm text-green-800">
                    {{ session('exito') }}
                </div>
            @endif

            @include('partials.errores')

            @yield('panel')
        </section>
    </div>
@endsection
