<div class="space-y-8">

    <div>
        <h4 class="text-base font-bold text-[#0f2744] mb-4">
            Datos del rubro
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            {{-- RUBRO --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Rubro
                </label>

                <input type="text"
                       name="rubro"
                       value="{{ old('rubro', $rubro->rubro ?? '') }}"
                       placeholder="Ej. 2111"
                       maxlength="50"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]"
                       required>

                @error('rubro')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- CATEGORÍA --}}
            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Categoría
                </label>

                <select name="categoria_id"
                        class="w-full h-12 rounded-xl border-slate-300 text-sm
                               focus:ring-2 focus:ring-[#1d2b44]
                               focus:border-[#1d2b44]">

                    <option value="">-- Seleccionar --</option>

                    @foreach($categorias as $categoria)
                        <option value="{{ $categoria->id }}"
                            {{ old('categoria_id', $rubro->categoria_id ?? '') == $categoria->id ? 'selected' : '' }}>
                            {{ $categoria->categoria }}
                        </option>
                    @endforeach

                </select>

                @error('categoria_id')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- CONCEPTO --}}
            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Concepto
                </label>

                <input type="text"
                       name="concepto"
                       value="{{ old('concepto', $rubro->concepto ?? '') }}"
                       placeholder="Ej. Materiales, útiles y equipos menores de oficina"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]"
                       required>

                @error('concepto')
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

                    <option value="1" {{ old('id_status', $rubro->id_status ?? 1) == 1 ? 'selected' : '' }}>
                        Activo
                    </option>

                    <option value="0" {{ old('id_status', $rubro->id_status ?? 1) == 0 ? 'selected' : '' }}>
                        Inactivo
                    </option>

                </select>

                @error('id_status')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

</div>