<div class="space-y-8">

    <div>
        <h4 class="text-base font-bold text-[#0f2744] mb-4">
            Datos del tema
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Nombre del tema
                </label>

                <input type="text"
                       name="nombre"
                       value="{{ old('nombre', $tema->nombre ?? '') }}"
                       placeholder="Ej. Fortalecimiento académico"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]"
                       required>

                @error('nombre')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Estatus
                </label>

                <select name="vigente"
                        class="w-full h-12 rounded-xl border-slate-300 text-sm
                               focus:ring-2 focus:ring-[#1d2b44]
                               focus:border-[#1d2b44]"
                        required>
                    <option value="1" {{ old('vigente', $tema->vigente ?? 1) == 1 ? 'selected' : '' }}>
                        Vigente
                    </option>

                    <option value="0" {{ old('vigente', $tema->vigente ?? 1) == 0 ? 'selected' : '' }}>
                        No vigente
                    </option>
                </select>

                @error('vigente')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Descripción
                </label>

                <textarea name="descripcion"
                          rows="4"
                          placeholder="Descripción breve del tema"
                          class="w-full rounded-xl border-slate-300 text-sm
                                 focus:ring-2 focus:ring-[#1d2b44]
                                 focus:border-[#1d2b44]">{{ old('descripcion', $tema->descripcion ?? '') }}</textarea>

                @error('descripcion')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

</div>