@extends('layouts.app')

@section('titulo', 'Inicio · Café de Barrio')

@section('pantalla-completa')
    <section class="relative flex min-h-[calc(100vh-56px)] items-center bg-cover bg-center sm:min-h-[calc(100vh-64px)]"
             style="background-image: url('{{ asset('img/hero-cafe.jpg') }}')">

        {{-- capa oscura para que el texto se lea bien --}}
        <div class="absolute inset-0 bg-black/40"></div>

        <div class="relative mx-auto w-full max-w-6xl px-5 sm:px-8 md:px-10 lg:px-12">
            <div class="max-w-2xl">
                <h1 class="text-3xl font-bold leading-tight text-white sm:text-4xl md:text-5xl lg:text-6xl">
                    Disfruta el arte de un buen café
                </h1>

                <p class="mt-5 text-base font-semibold leading-relaxed text-white sm:mt-7 sm:text-lg md:text-xl lg:mt-10 lg:text-2xl">
                    Seleccionamos granos de especialidad tostados a la perfección para
                    transformar tus mañanas. Ven a descubrir el verdadero sabor del café
                    artesanal en un ambiente diseñado para inspirarte.
                </p>

                <a href="{{ route('menu.index') }}"
                   class="mt-7 inline-block rounded-full bg-black px-6 py-3 text-base font-semibold text-white hover:bg-neutral-800 sm:mt-8 sm:text-lg lg:mt-10 lg:text-xl">
                    Ver menú
                </a>
            </div>
        </div>
    </section>
@endsection