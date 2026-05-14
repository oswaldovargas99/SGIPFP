<div class="space-y-6">

    {{-- DATOS PRINCIPALES --}}
    <div>

        <h4 class="text-sm lg:text-base font-bold text-[#0f2744] mb-4">
            Datos principales
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-5">

            {{-- NOMBRE CONVOCATORIA --}}
            <div class="md:col-span-2">

                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Nombre de la convocatoria
                </label>

                <input type="text"
                       name="nombre_convocatoria"
                       value="{{ old('nombre_convocatoria', $convocatoria->nombre_convocatoria ?? '') }}"
                       placeholder="Ej. Convocatoria PFP 2026"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]"
                       required>

                @error('nombre_convocatoria')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror

            </div>

            {{-- LEMA --}}
            <div class="md:col-span-2">

                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Lema
                </label>

                <input type="text"
                       name="lema"
                       value="{{ old('lema', $convocatoria->lema ?? '') }}"
                       placeholder="Lema institucional de la convocatoria"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]">

                @error('lema')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror

            </div>

            {{-- AÑO --}}
            <div>

                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Año
                </label>

                <input type="text"
                       name="anio"
                       value="{{ old('anio', $convocatoria->anio ?? date('Y')) }}"
                       placeholder="Ej. 2026"
                       maxlength="4"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]"
                       required>

                @error('anio')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror

            </div>

            {{-- MONTO ASIGNADO --}}
            <div>

                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Monto asignado
                </label>

                <input type="number"
                       name="monto_asignado"
                       value="{{ old('monto_asignado', $convocatoria->monto_asignado ?? '') }}"
                       placeholder="0.00"
                       min="0"
                       step="0.01"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]">

                @error('monto_asignado')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror

            </div>

        </div>

    </div>

    {{-- DATOS INSTITUCIONALES --}}
    <div class="border-t border-slate-200 pt-5">

        <h4 class="text-sm lg:text-base font-bold text-[#0f2744] mb-4">
            Datos institucionales
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-5">

            {{-- RESPONSABLE --}}
            <div>

                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Responsable
                </label>

                <input type="text"
                       name="responsable"
                       value="{{ old('responsable', $convocatoria->responsable ?? '') }}"
                       placeholder="Nombre del responsable"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]">

                @error('responsable')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror

            </div>

            {{-- CARGO --}}
            <div>

                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Cargo
                </label>

                <input type="text"
                       name="cargo"
                       value="{{ old('cargo', $convocatoria->cargo ?? '') }}"
                       placeholder="Cargo institucional"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]">

                @error('cargo')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror

            </div>

            {{-- COORDINADOR POSGRADO --}}
            <div class="md:col-span-2">

                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Coordinador de Posgrado
                </label>

                <input type="text"
                       name="coordinador_posgrado"
                       value="{{ old('coordinador_posgrado', $convocatoria->coordinador_posgrado ?? '') }}"
                       placeholder="Nombre del coordinador responsable del posgrado"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]">

                @error('coordinador_posgrado')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror

            </div>

        </div>

    </div>

    {{-- VIGENCIA Y ESTATUS --}}
    <div class="border-t border-slate-200 pt-5">

        <h4 class="text-sm lg:text-base font-bold text-[#0f2744] mb-4">
            Vigencia y estatus
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 lg:gap-5">

            {{-- FECHA INICIO --}}
            <div>

                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Fecha de inicio
                </label>

                <input type="date"
                       name="fecha_inicio"
                       value="{{ old('fecha_inicio', isset($convocatoria->fecha_inicio) && $convocatoria->fecha_inicio ? $convocatoria->fecha_inicio->format('Y-m-d') : '') }}"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]">

                @error('fecha_inicio')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror

            </div>

            {{-- FECHA FIN --}}
            <div>

                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Fecha de cierre
                </label>

                <input type="date"
                       name="fecha_fin"
                       value="{{ old('fecha_fin', isset($convocatoria->fecha_fin) && $convocatoria->fecha_fin ? $convocatoria->fecha_fin->format('Y-m-d') : '') }}"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]">

                @error('fecha_fin')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror

            </div>

            {{-- ESTATUS --}}
            <div>

                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Estatus
                </label>

                <select name="id_status"
                        class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                               focus:ring-2 focus:ring-[#1d2b44]
                               focus:border-[#1d2b44]"
                        required>

                    <option value="1" @selected(old('id_status', isset($convocatoria) ? (int) $convocatoria->id_status : 1) == 1)>
                        Activa
                    </option>

                    <option value="0" @selected(old('id_status', isset($convocatoria) ? (int) $convocatoria->id_status : 1) == 0)>
                        Inactiva
                    </option>

                </select>

                @error('id_status')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror

            </div>

        </div>

    </div>

</div>