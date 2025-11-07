<x-guest-layout>
    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="w-full">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
                autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Senha')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
                autocomplete="current-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded checked:bg-blue-500" name="remember">
                <span class="ms-2 text-sm text-white">{{ __('Lembre-se de mim') }}</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4 space-x-4">
            <div class="flex-row md:flex sm:flex pb-4 items-center gap-4 mr-4">
                @if (Route::has('password.request'))
                    <div class="md:pb-0 sm:pb-0 pb-4">
                        <a href="{{ route('register') }}"
                            class="mr-6 underline text-sm text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Registrar-se') }}
                        </a>
                    </div>
                    <div>
                        <a href="{{ route('password.request') }}"
                            class="mr-6 underline text-sm text-white focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Esqueceu sua senha?') }}
                        </a>
                    </div>
                @endif
            </div>

            <x-primary-button class="ms-3">
                {{ __('LOGIN') }}
            </x-primary-button>
        </div>

    </form>
</x-guest-layout>
