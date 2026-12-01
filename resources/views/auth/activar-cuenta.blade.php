<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <x-authentication-card-logo />
        </x-slot>

        <div class="mb-4 text-sm text-gray-600">
            Ingresa tu <strong>Número de Cuenta / Matrícula</strong> y tu <strong>CURP</strong> para validar tu inscripción en el padrón y generar tu contraseña de acceso.
        </div>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('cuenta.activar.store') }}">
            @csrf

            <div>
                <x-label for="matricula" value="Matrícula / Número de Cuenta" />
                <x-input id="matricula" class="block mt-1 w-full" type="text" name="matricula"
                         :value="old('matricula')" required autofocus autocomplete="off"
                         placeholder="Ej. 319000000" />
            </div>

            <div class="mt-4">
                <x-label for="curp" value="CURP (18 caracteres)" />
                <x-input id="curp" class="block mt-1 w-full uppercase" type="text" name="curp"
                         :value="old('curp')" required maxlength="18" autocomplete="off"
                         placeholder="XXXX000000XXXXXX00" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="Nueva Contraseña" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password"
                         required autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation" value="Confirmar Contraseña" />
                <x-input id="password_confirmation" class="block mt-1 w-full" type="password"
                         name="password_confirmation" required autocomplete="new-password" />
            </div>

            <div class="flex items-center justify-between mt-6">
                <a class="underline text-sm text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                    ¿Ya activaste tu cuenta? Inicia sesión
                </a>

                <x-button class="ms-4">
                    Activar Cuenta
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>