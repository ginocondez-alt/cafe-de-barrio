@extends('layouts.admin')

@section('titulo', 'Nuevo producto · Café de Barrio')

@section('panel')
    <h1 class="mb-4 text-xl font-semibold sm:text-2xl">Nuevo producto</h1>

    <form method="POST" action="{{ route('admin.productos.store') }}" enctype="multipart/form-data"
          class="w-full max-w-lg space-y-4 rounded-2xl border border-neutral-200 bg-white p-4 sm:p-6">
        @csrf
        @include('admin.productos._form')
    </form>
@endsection