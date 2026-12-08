@extends('layouts.admin')

@section('titulo', 'Nuevo horario · Café de Barrio')

@section('panel')
    <h1 class="mb-4 text-xl font-semibold">Nuevo horario</h1>

    <form method="POST" action="{{ route('admin.horarios.store') }}"
          class="w-full max-w-lg space-y-4 rounded-2xl border border-neutral-200 bg-white p-4 sm:p-6">
        @csrf
        @include('admin.horarios._form')
    </form>
@endsection