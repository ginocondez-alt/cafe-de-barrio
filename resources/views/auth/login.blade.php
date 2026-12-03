@extends('layouts.app')

@section('titulo', 'Ingresar · Café de Barrio')

@section('contenido')

    <div class="mx-auto w-full max-w-md rounded-2xl border border-neutral-200 bg-white p-5 sm:p-8">

        {{-- TÍTULO --}}
        <h1 class="mb-6 text-center text-xl font-semibold sm:text-2xl">
            Ingresar a tu cuenta
        </h1>

        {{-- ERRORES --}}
        @include('partials.errores')

        {{-- FORMULARIO --}}
        <form method="POST" action="{{ route('login') }}" class="space-y-4">

            @csrf

            {{-- EMAIL --}}
            <div>
                <label class="mb-1 block text-xs font-semibold sm:text-sm">
                    Email
                </label>

                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="w-full min-w-0 rounded-lg border border-neutral-300 px-3 py-3 text-sm outline-none focus:ring-2 focus:ring-neutral-900"
                >
            </div>

            {{-- CONTRASEÑA --}}
            <div>
                <label class="mb-1 block text-xs font-semibold sm:text-sm">
                    Contraseña
                </label>

                <input
                    type="password"
                    name="password"
                    class="w-full min-w-0 rounded-lg border border-neutral-300 px-3 py-3 text-sm outline-none focus:ring-2 focus:ring-neutral-900"
                >
            </div>

            {{-- BOTÓN --}}
            <button
                type="submit"
                class="w-full rounded-lg bg-black py-3 text-sm font-semibold text-white transition hover:bg-neutral-800"
            >
                Ingresar
            </button>

            {{-- REGISTRO --}}
            <p class="text-center text-xs leading-relaxed text-neutral-500 sm:text-sm">
                ¿No tenés cuenta?

                <a href="{{ route('registro') }}"
                   class="font-medium text-blue-500 hover:underline">
                    Registrate acá
                </a>
            </p>

        </form>

    </div>

@endsection