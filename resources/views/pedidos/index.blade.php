
@extends('layouts.app')

@section('titulo', 'Mis pedidos · Café de Barrio')

@section('contenido')

    @include('partials.exito')
    @include('partials.errores')

    {{-- TÍTULO --}}
    <h1 class="mb-5 text-center text-xl font-semibold sm:text-2xl">
        Mis pedidos
    </h1>
    {{-- AVISO DE PEDIDOS EN CAJA --}}
    @if ($pedidos->contains('estado', \App\Models\Pedido::EN_CAJA))
        <div class="mb-4 rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm leading-relaxed text-amber-800">
            Tenés pedidos en caja. Te los entregan en el mostrador.
        </div>
    @endif
    {{-- LISTADO DE PEDIDOS --}}
    @forelse ($pedidos as $pedido)
        <section class="mb-4 min-w-0 overflow-hidden rounded-2xl border border-neutral-200 bg-white">

            {{-- ENCABEZADO --}}
            <header class="flex flex-wrap items-center justify-between gap-3 border-b border-neutral-100 px-3 py-3 sm:px-4">
                <div class="min-w-0">
                    <h2 class="font-semibold">
                        Pedido #{{ $pedido->id }}
                    </h2>
                    <span class="text-xs text-neutral-500">
                        {{ $pedido->created_at->format('d/m/Y H:i') }}
                    </span>
                </div>

                <span @class([
                    'shrink-0 rounded-full px-2.5 py-1 text-xs',
                    'bg-neutral-200 text-neutral-600' => $pedido->estado === \App\Models\Pedido::PENDIENTE,
                    'bg-amber-100 text-amber-800' => $pedido->estado === \App\Models\Pedido::CONFIRMADO,
                    'bg-blue-100 text-blue-800' => $pedido->estado === \App\Models\Pedido::PREPARANDO,
                    'bg-indigo-100 text-indigo-800' => $pedido->estado === \App\Models\Pedido::EN_CAJA,
                    'bg-green-100 text-green-800' => $pedido->estado === \App\Models\Pedido::RETIRADO,
                    'bg-red-100 text-red-800' => $pedido->estado === \App\Models\Pedido::CANCELADO,
                ])>
                    {{ $pedido->estadoTexto() }}
                </span>
            </header>
            {{-- PRODUCTOS DEL PEDIDO --}}
            <ul class="divide-y divide-neutral-100">
                @foreach ($pedido->items as $item)
                    <li class="flex min-w-0 items-center gap-2 px-3 py-3 sm:gap-3 sm:px-4">

                        {{-- IMAGEN --}}
                        @if ($item->imagen)
                            <img
                                src="{{ Storage::url($item->imagen) }}"
                                alt="{{ $item->nombre }}"
                                class="h-11 w-11 shrink-0 rounded-lg object-cover sm:h-12 sm:w-12"
                            >

                        @else
                            <div class="h-11 w-11 shrink-0 rounded-lg bg-neutral-300 sm:h-12 sm:w-12"></div>

                        @endif

                        {{-- INFORMACIÓN --}}
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium">
                                {{ $item->nombre }}
                            </p>
                            <p class="text-xs text-neutral-500">
                                {{ $item->cantidad }} × ${{ number_format((float) $item->precio_unitario, 0, ',', '.') }}
                            </p>

                        </div>
                        {{-- SUBTOTAL --}}
                        <span class="shrink-0 text-xs font-semibold sm:text-sm">
                            ${{ number_format($item->subtotal(), 0, ',', '.') }}
                        </span>
                        {{-- QUITAR PRODUCTO --}}
                        @if ($pedido->esPendiente())
                            <form method="POST"
                                  action="{{ route('pedidos.quitar', $item) }}"
                                  onsubmit="return confirm('¿Quitar este producto del pedido?')">
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="whitespace-nowrap rounded-full border border-neutral-300 px-2.5 py-1.5 text-xs text-neutral-600 transition hover:border-red-600 hover:text-red-600 sm:px-3"
                                >
                                    Quitar
                                </button>
                            </form>
                        @endif
                    </li>

                @endforeach

            </ul>
            {{-- PIE DEL PEDIDO --}}
            <footer class="flex flex-col gap-3 border-t border-neutral-100 px-3 py-3 sm:flex-row sm:items-center sm:justify-between sm:px-4">

                {{-- TOTAL --}}
                <div class="flex items-center justify-between sm:block">
                    <span class="text-xs text-neutral-500">
                        Total
                    </span>
                    <p class="font-bold sm:mt-0.5">
                        ${{ number_format($pedido->subtotal(), 0, ',', '.') }}
                    </p>
                </div>

                {{-- ACCIONES --}}
                <div class="flex w-full flex-col gap-2 sm:w-auto sm:flex-row sm:flex-wrap sm:justify-end">

                    @if ($pedido->esPendiente() && $pedido->items->isNotEmpty())

                        <form method="POST"
                              action="{{ route('pedidos.confirmar', $pedido) }}"
                              class="w-full sm:w-auto">

                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="w-full whitespace-nowrap rounded-full bg-black px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-800 sm:w-auto"
                            >
                                Confirmar pedido
                            </button>
                        </form>
                    @endif

                    @if ($pedido->esCerrado())

                        <form method="POST"
                              action="{{ route('pedidos.destroy', $pedido) }}"
                              onsubmit="return confirm('¿Borrar este pedido de tu historial?')"
                              class="w-full sm:w-auto">

                            @csrf
                            @method('DELETE')
                            <button
                                type="submit"
                                class="w-full whitespace-nowrap rounded-full border border-neutral-300 px-5 py-2.5 text-sm font-semibold text-neutral-700 transition hover:border-red-600 hover:text-red-600 sm:w-auto">
                                Borrar pedido
                            </button>
                        </form>
                    @endif
                </div>
            </footer>
        </section>

    @empty

        {{-- SIN PEDIDOS --}}
        <div class="rounded-2xl border border-neutral-200 bg-white p-6 text-center sm:p-8">
            <p class="text-sm text-neutral-600 sm:text-base">
                Todavía no hiciste ningún pedido.
            </p>
            <a
                href="{{ route('menu.index') }}"
                class="mt-4 inline-block rounded-full bg-black px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-neutral-800"
            >
                Ver el menú
            </a>
        </div>
    @endforelse
@endsection

