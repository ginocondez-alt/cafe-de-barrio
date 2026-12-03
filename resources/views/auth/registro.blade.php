@extends('layouts.app')

@section('titulo', 'Crear una cuenta · Café de Barrio')

@section('contenido')
    <div class="mx-auto w-full max-w-lg rounded-2xl border border-neutral-200 bg-white p-5 sm:p-8">
        {{-- TÍTULO --}}
        <h1 class="mb-6 text-center text-xl font-semibold sm:text-2xl">
            Crear una cuenta
        </h1>
        {{-- ERRORES --}}
        @include('partials.errores')
        {{-- FORMULARIO --}}
        <form method="POST" action="{{ route('registro') }}" class="space-y-4">
            @csrf
            {{-- NOMBRE Y APELLIDO --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                <div>
                    <label class="mb-1 block text-xs font-semibold sm:text-sm">
                        Nombre
                    </label>
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        class="w-full min-w-0 rounded-lg border border-neutral-300 px-3 py-3 text-sm outline-none focus:ring-2 focus:ring-neutral-900">
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold sm:text-sm">
                        Apellido
                    </label>
                    <input
                        type="text"
                        name="apellido"
                        value="{{ old('apellido') }}"
                        class="w-full min-w-0 rounded-lg border border-neutral-300 px-3 py-3 text-sm outline-none focus:ring-2 focus:ring-neutral-900"
                    >
                </div>
            </div>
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
            {{-- DIRECCIÓN Y TELÉFONO --}}
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                <div>
                    <label class="mb-1 block text-xs font-semibold sm:text-sm">
                        Dirección
                    </label>
                    <input
                        type="text"
                        name="direccion"
                        value="{{ old('direccion') }}"
                        class="w-full min-w-0 rounded-lg border border-neutral-300 px-3 py-3 text-sm outline-none focus:ring-2 focus:ring-neutral-900"
                    >
                </div>
                <div>
                    <label class="mb-1 block text-xs font-semibold sm:text-sm">
                        Teléfono de contacto
                    </label>

                    <input
                        type="text"
                        name="telefono"
                        value="{{ old('telefono') }}"
                        class="w-full min-w-0 rounded-lg border border-neutral-300 px-3 py-3 text-sm outline-none focus:ring-2 focus:ring-neutral-900"
                    >
                </div>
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
            {{-- REPETIR CONTRASEÑA --}}
            <div>
                <label class="mb-1 block text-xs font-semibold sm:text-sm">
                    Repetir contraseña
                </label>
                <input
                    type="password"
                    name="password_confirmation"
                    class="w-full min-w-0 rounded-lg border border-neutral-300 px-3 py-3 text-sm outline-none focus:ring-2 focus:ring-neutral-900"
                >
            </div>
            {{-- BOTÓN --}}
            <button
                type="submit"
                class="w-full rounded-lg bg-black py-3 text-sm font-semibold text-white transition hover:bg-neutral-800"
            >
                Registrarse
            </button>
            {{-- ENLACE A LOGIN --}}
            <p class="text-center text-xs text-neutral-500 sm:text-sm">
                ¿Ya tienes cuenta?

                <a href="{{ route('login') }}"
                   class="font-medium text-blue-500 hover:underline">
                    Ingresa acá
                </a>
            </p>
        </form>
    </div>
@endsection