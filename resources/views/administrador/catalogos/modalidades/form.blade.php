<div class="space-y-8">

    <div>
        <h4 class="text-base font-bold text-[#0f2744] mb-4">
            Datos de la modalidad
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- NOMBRE --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Nombre de la modalidad
                </label>

                <input type="text"
                       name="nombre"
                       value="{{ old('nombre', $modalidad->nombre ?? '') }}"
                       placeholder="Ej. Presencial, Virtual, Mixta"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]"
                       required>

                @error('nombre')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- VIGENTE --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Estatus
                </label>

                <select name="vigente"
                        class="w-full h-12 rounded-xl border-slate-300 text-sm
                               focus:ring-2 focus:ring-[#1d2b44]
                               focus:border-[#1d2b44]"
                        required>

                    <option value="1" {{ old('vigente', $modalidad->vigente ?? 1) == 1 ? 'selected' : '' }}>
                        Vigente
                    </option>

                    <option value="0" {{ old('vigente', $modalidad->vigente ?? 1) == 0 ? 'selected' : '' }}>
                        No vigente
                    </option>

                </select>

                @error('vigente')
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
                          placeholder="Descripción breve de la modalidad"
                          class="w-full rounded-xl border-slate-300 text-sm
                                 focus:ring-2 focus:ring-[#1d2b44]
                                 focus:border-[#1d2b44]">{{ old('descripcion', $modalidad->descripcion ?? '') }}</textarea>

                @error('descripcion')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

</div>