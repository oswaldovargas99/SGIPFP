<div class="space-y-6">

    {{-- DATOS DE IDENTIFICACIÓN --}}
    <div>
        <h4 class="text-sm lg:text-base font-bold text-[#0f2744] mb-4">
            Datos de identificación
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-5">

            {{-- CÓDIGO --}}
            <div>
                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Código
                </label>

                <input type="text"
                       name="codigo"
                       value="{{ old('codigo', $usuario->codigo ?? '') }}"
                       placeholder="Ej. 2962944"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]"
                       required>

                @error('codigo')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- NOMBRE --}}
            <div>
                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Nombre completo
                </label>

                <input type="text"
                       name="name"
                       value="{{ old('name', $usuario->name ?? '') }}"
                       placeholder="Nombre completo del usuario"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]"
                       required>

                @error('name')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- EMAIL --}}
            <div class="md:col-span-2">
                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Correo electrónico
                </label>

                <input type="email"
                       name="email"
                       value="{{ old('email', $usuario->email ?? '') }}"
                       placeholder="correo@udg.mx"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]">

                @error('email')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

        </div>
    </div>

    {{-- ACCESO AL SISTEMA --}}
    <div class="border-t border-slate-200 pt-5">
        <h4 class="text-sm lg:text-base font-bold text-[#0f2744] mb-4">
            Acceso al sistema
        </h4>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 lg:gap-5">

            {{-- ROL --}}
            <div>
                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Rol
                </label>

                <select name="rol"
                        class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                               focus:ring-2 focus:ring-[#1d2b44]
                               focus:border-[#1d2b44]"
                        required>

                    <option value="">-- Seleccionar --</option>

                    <option value="1" {{ old('rol', $usuario->rol ?? '') == 1 ? 'selected' : '' }}>
                        Usuario
                    </option>

                    <option value="2" {{ old('rol', $usuario->rol ?? '') == 2 ? 'selected' : '' }}>
                        Coordinador
                    </option>

                    <option value="3" {{ old('rol', $usuario->rol ?? '') == 3 ? 'selected' : '' }}>
                        Administrador
                    </option>

                </select>

                @error('rol')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- ESTATUS --}}
            <div>
                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Estatus
                </label>

                <select name="activo"
                        class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                               focus:ring-2 focus:ring-[#1d2b44]
                               focus:border-[#1d2b44]"
                        required>

                    <option value="1" {{ old('activo', $usuario->activo ?? 1) == 1 ? 'selected' : '' }}>
                        Activo
                    </option>

                    <option value="0" {{ old('activo', $usuario->activo ?? 1) == 0 ? 'selected' : '' }}>
                        Inactivo
                    </option>

                </select>

                @error('activo')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- CONTRASEÑA --}}
            <div>
                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Contraseña
                </label>

                <input type="password"
                       name="password"
                       placeholder="{{ isset($usuario) ? 'Dejar vacío si no desea cambiarla' : 'Contraseña de acceso' }}"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]"
                       {{ isset($usuario) ? '' : 'required' }}>

                @error('password')
                    <p class="text-red-600 text-xs mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- CONFIRMAR CONTRASEÑA --}}
            <div>
                <label class="block text-xs lg:text-sm font-semibold text-slate-700 mb-2">
                    Confirmar contraseña
                </label>

                <input type="password"
                       name="password_confirmation"
                       placeholder="Confirmar contraseña"
                       class="w-full h-10 lg:h-11 rounded-lg border-slate-300 text-sm
                              focus:ring-2 focus:ring-[#1d2b44]
                              focus:border-[#1d2b44]"
                       {{ isset($usuario) ? '' : 'required' }}>
            </div>

        </div>
    </div>

</div>