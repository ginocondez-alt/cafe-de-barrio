<div>
    <label class="mb-1 block text-xs font-semibold">Nombre</label>
    <input type="text" name="nombre" value="{{ old('nombre', $categoria->nombre ?? '') }}"
           class="w-full rounded-lg border border-neutral-300 px-3 py-2 text-sm outline-none focus:ring-2 focus:ring-neutral-900">
</div>

<div class="flex flex-col gap-2 sm:flex-row sm:gap-3">
    <button type="submit" class="w-full rounded-lg bg-black px-5 py-2.5 text-sm font-semibold text-white sm:w-auto">Guardar</button>
    <a href="{{ route('admin.categorias.index') }}" class="w-full rounded-lg border border-neutral-300 px-5 py-2.5 text-center text-sm sm:w-auto">Cancelar</a>
</div>