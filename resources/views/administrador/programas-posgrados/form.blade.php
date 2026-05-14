<div class="space-y-8">

    {{-- DATOS GENERALES --}}
    <div>
        <h4 class="text-base font-bold text-[#0f2744] mb-4">
            Datos generales
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Nombre del Rector
                </label>

                <input type="text"
                       name="nombre_rector"
                       value="{{ old('nombre_rector', $centroUniversitario->nombre_rector ?? '') }}"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]"
                       required>

                @error('nombre_rector')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Tipo de Centro Universitario
                </label>

                <select name="tipo_centro_universitario"
                        class="w-full h-12 rounded-xl border-slate-300 text-sm focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]"
                        required>
                    <option value="">-- Seleccionar --</option>
                    <option value="Metropolitano" {{ old('tipo_centro_universitario', $centroUniversitario->tipo_centro_universitario ?? '') == 'Metropolitano' ? 'selected' : '' }}>
                        Metropolitano
                    </option>
                    <option value="Regional" {{ old('tipo_centro_universitario', $centroUniversitario->tipo_centro_universitario ?? '') == 'Regional' ? 'selected' : '' }}>
                        Regional
                    </option>
                </select>

                @error('tipo_centro_universitario')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Centro Universitario
                </label>

                <input type="text"
                       name="centro_universitario"
                       value="{{ old('centro_universitario', $centroUniversitario->centro_universitario ?? '') }}"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]"
                       required>

                @error('centro_universitario')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Siglas
                </label>

                <input type="text"
                       name="siglas"
                       value="{{ old('siglas', $centroUniversitario->siglas ?? '') }}"
                       placeholder="Ej. CUCEA"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm uppercase focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]"
                       required>

                @error('siglas')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Vigente
                </label>

                <select name="vigente"
                        class="w-full h-12 rounded-xl border-slate-300 text-sm focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]"
                        required>
                    <option value="1" {{ old('vigente', $centroUniversitario->vigente ?? 1) == 1 ? 'selected' : '' }}>
                        Vigente
                    </option>
                    <option value="0" {{ old('vigente', $centroUniversitario->vigente ?? 1) == 0 ? 'selected' : '' }}>
                        No vigente
                    </option>
                </select>

                @error('vigente')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

    {{-- DATOS DE CONTACTO --}}
    <div class="border-t border-slate-200 pt-6">
        <h4 class="text-base font-bold text-[#0f2744] mb-4">
            Datos de contacto y ubicación
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <div class="md:col-span-2">
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Dirección
                </label>

                <input type="text"
                       name="direccion"
                       value="{{ old('direccion', $centroUniversitario->direccion ?? '') }}"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]"
                       required>

                @error('direccion')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Teléfonos
                </label>

                <input type="text"
                       name="telefonos"
                       value="{{ old('telefonos', $centroUniversitario->telefonos ?? '') }}"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]"
                       required>

                @error('telefonos')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Sitio web
                </label>

                <input type="text"
                       name="sitio_web"
                       value="{{ old('sitio_web', $centroUniversitario->sitio_web ?? '') }}"
                       placeholder="https://www.ejemplo.udg.mx"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]">

                @error('sitio_web')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Colonia
                </label>

                <input type="text"
                       name="colonia"
                       value="{{ old('colonia', $centroUniversitario->colonia ?? '') }}"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]"
                       required>

                @error('colonia')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Código Postal
                </label>

                <input type="text"
                       name="codigo_postal"
                       value="{{ old('codigo_postal', $centroUniversitario->codigo_postal ?? '') }}"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]"
                       required>

                @error('codigo_postal')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Municipio
                </label>

                <input type="text"
                       name="municipio"
                       value="{{ old('municipio', $centroUniversitario->municipio ?? '') }}"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]"
                       required>

                @error('municipio')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    Estado
                </label>

                <input type="text"
                       name="estado"
                       value="{{ old('estado', $centroUniversitario->estado ?? 'Jalisco') }}"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]"
                       required>

                @error('estado')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-slate-700 mb-2">
                    País
                </label>

                <input type="text"
                       name="pais"
                       value="{{ old('pais', $centroUniversitario->pais ?? 'México') }}"
                       class="w-full h-12 rounded-xl border-slate-300 text-sm focus:ring-2 focus:ring-[#1d2b44] focus:border-[#1d2b44]"
                       required>

                @error('pais')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

</div>