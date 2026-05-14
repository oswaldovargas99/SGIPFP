<div class="space-y-8">

    <div>
        <h4 class="text-base font-bold text-[#0f2744] mb-4">
            Datos de la categoría
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- CATEGORÍA --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Nombre de la categoría
                </label>

                <input type="text"
                       name="categoria"
                       value="{{ old('categoria', $categoria->categoria ?? '') }}"
                       placeholder="Ej. Materiales, Servicios, Equipamiento"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]"
                       required>

                @error('categoria')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- ESTATUS --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Estatus
                </label>

                <select name="id_status"
                        class="w-full h-12 rounded-xl border-slate-300 text-sm
                               focus:ring-2 focus:ring-[#1d2b44]
                               focus:border-[#1d2b44]"
                        required>

                    <option value="1" {{ old('id_status', $categoria->id_status ?? 1) == 1 ? 'selected' : '' }}>
                        Activo
                    </option>

                    <option value="0" {{ old('id_status', $categoria->id_status ?? 1) == 0 ? 'selected' : '' }}>
                        Inactivo
                    </option>

                </select>

                @error('id_status')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- DESCRIPCIÓN --}}
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Descripción
                </label>

                <textarea name="descripcion"
                          rows="4"
                          placeholder="Descripción breve de la categoría"
                          class="w-full rounded-xl border-slate-300 text-sm
                                 focus:ring-2 focus:ring-[#1d2b44]
                                 focus:border-[#1d2b44]">{{ old('descripcion', $categoria->descripcion ?? '') }}</textarea>

                @error('descripcion')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

</div>