<x-guest-layout>
    <x-authentication-card>
        <x-slot name="logo">
            <div class="flex items-center gap-2 rounded-xl bg-[#0b132b] px-4 py-2 border border-amber-400/50 shadow-lg">
                <span class="rounded bg-[#1D3FD1] px-2 py-0.5 text-lg font-black text-white">FESC</span>
            </div>
        </x-slot>

        <div class="mb-4 rounded-lg bg-blue-50 border border-blue-200 p-3 text-xs text-slate-700">
            <strong class="text-[#0b132b]">Acceso Restringido:</strong> Solo alumnos y docentes previamente autorizados en el padrón de FES Cuautitlán pueden activar su cuenta.
        </div>

        <x-validation-errors class="mb-4" />

        <form method="POST" action="{{ route('register') }}">
            @csrf

            <div>
                <x-label for="access_code" value="Clave de Autorización / Nodo Institucional" />
                <x-input id="access_code" class="block mt-1 w-full uppercase font-mono" type="text" name="access_code" :value="old('access_code')" placeholder="Ej. FESC-ALU-2026" required autofocus />
            </div>

            <div class="mt-4">
                <x-label for="name" value="Nombre Completo" />
                <x-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autocomplete="name" />
            </div>

            <div class="mt-4">
                <x-label for="email" value="Correo Institucional" />
                <x-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" placeholder="usuario@cuautitlan.unam.mx" required autocomplete="username" />
            </div>

            <div class="mt-4">
                <x-label for="password" value="Contraseña" />
                <x-input id="password" class="block mt-1 w-full" type="password" name="password" required autocomplete="new-password" />
            </div>

            <div class="mt-4">
                <x-label for="password_confirmation" value="Confirmar Contraseña" />
                <x-input id="password_confirmation" class="block mt-1 w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
            </div>

            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                <div class="mt-4">
                    <x-label for="terms">
                        <div class="flex items-center">
                            <x-checkbox name="terms" id="terms" required />
                            <div class="ms-2 text-xs text-gray-600">
                                {!! __('Acepto los :terms_of_service y la :privacy_policy', [
                                    'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline hover:text-gray-900">Términos de Servicio</a>',
                                    'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline hover:text-gray-900">Política de Privacidad</a>',
                                ]) !!}
                            </div>
                        </div>
                    </x-label>
                </div>
            @endif

            <div class="flex items-center justify-end mt-6">
                <a class="underline text-xs text-gray-600 hover:text-gray-900" href="{{ route('login') }}">
                    ¿Ya tienes cuenta?
                </a>

                <x-button class="ms-4 bg-[#0b132b] hover:bg-[#1D3FD1]">
                    Activar Cuenta
                </x-button>
            </div>
        </form>
    </x-authentication-card>
</x-guest-layout>