@extends('layouts.app')

@section('titulo', 'Cocina · Café de Barrio')

@section('contenido')
    @include('partials.exito')
    @include('partials.errores')

    <h1 class="mb-5 text-center text-xl font-semibold sm:text-2xl">Cocina</h1>
    <p class="mb-6 text-center text-sm text-neutral-500">Pedidos confirmados y en preparación. Al terminar, pasan a caja.</p>

    @forelse ($pedidos as $pedido)
        <section class="mb-4 min-w-0 overflow-hidden rounded-2xl border border-neutral-200 bg-white">
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-neutral-100 px-3 py-3 sm:px-4">
                <div class="min-w-0">
                    <h2 class="font-semibold">Pedido #{{ $pedido->id }}</h2>
                    <p class="break-words text-xs text-neutral-500">
                        {{ $pedido->user->name }} {{ $pedido->user->apellido }} · {{ $pedido->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>
                <span @class([
                    'shrink-0 rounded-full px-2.5 py-1 text-xs',
                    'bg-amber-100 text-amber-800' => $pedido->estado === \App\Models\Pedido::CONFIRMADO,
                    'bg-blue-100 text-blue-800' => $pedido->estado === \App\Models\Pedido::PREPARANDO,
                ])>
                    {{ $pedido->estadoTexto() }}
                </span>
            </header>

            <ul class="divide-y divide-neutral-100">
                @foreach ($pedido->items as $item)
                    <li class="flex min-w-0 items-center gap-2 px-3 py-3 sm:gap-3 sm:px-4">
                        @if ($item->imagen)
                            <img src="{{ Storage::url($item->imagen) }}"
                                 alt="{{ $item->nombre }}" class="h-11 w-11 shrink-0 rounded-lg object-cover sm:h-12 sm:w-12">
                        @else
                            <div class="h-11 w-11 shrink-0 rounded-lg bg-neutral-300 sm:h-12 sm:w-12"></div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium">{{ $item->nombre }}</p>
                            <p class="text-xs text-neutral-500">
                                {{ $item->cantidad }} × ${{ number_format((float) $item->precio_unitario, 0, ',', '.') }}
                            </p>
                        </div>

                        <span class="shrink-0 text-xs font-semibold sm:text-sm">
                            ${{ number_format($item->subtotal(), 0, ',', '.') }}
                        </span>
                    </li>
                @endforeach
            </ul>

            <footer class="flex flex-col gap-3 border-t border-neutral-100 px-3 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-4">
                <div class="flex items-center justify-between sm:block">
                    <span class="text-xs text-neutral-500">Total</span>
                    <p class="font-bold">${{ number_format($pedido->subtotal(), 0, ',', '.') }}</p>
                </div>

                <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:flex-wrap sm:justify-end">
                    @if ($pedido->estado === \App\Models\Pedido::CONFIRMADO)
                        <form method="POST" action="{{ route('cocina.pedidos.estado', $pedido) }}" class="w-full sm:w-auto">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="{{ \App\Models\Pedido::PREPARANDO }}">
                            <button type="submit"
                                    class="w-full rounded-full bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700 sm:w-auto">
                                Preparando
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('cocina.pedidos.estado', $pedido) }}" class="w-full sm:w-auto">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="estado" value="{{ \App\Models\Pedido::EN_CAJA }}">
                        <button type="submit"
                                class="w-full rounded-full bg-green-600 px-4 py-2 text-sm font-semibold text-white hover:bg-green-700 sm:w-auto">
                            Entregar a caja
                        </button>
                    </form>

                    <form method="POST" action="{{ route('cocina.pedidos.estado', $pedido) }}"
                          onsubmit="return confirm('¿Cancelar este pedido?')" class="w-full sm:w-auto">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="estado" value="{{ \App\Models\Pedido::CANCELADO }}">
                        <button type="submit"
                                class="w-full rounded-full border border-red-600 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-50 sm:w-auto">
                            Cancelar
                        </button>
                    </form>
                </div>
            </footer>
        </section>
    @empty
        <div class="rounded-2xl border border-neutral-200 bg-white p-6 text-center sm:p-8">
            <p class="text-sm text-neutral-600 sm:text-base">No hay pedidos para preparar.</p>
        </div>
    @endforelse
@endsection