<x-guest-layout>
    <div class="cosmic-card">
        <div class="flex flex-col items-center mb-6">
            <h2 class="text-2xl font-bold mb-2" style="color: var(--text-color);">
                {{ __('Konfirmasi Password') }}
            </h2>

            <p class="text-sm text-center mb-6" style="color: var(--text-secondary);">
                {{ __('Ini adalah area aman aplikasi. Harap konfirmasi password Anda sebelum melanjutkan.') }}
            </p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-4">
            @csrf

            <!-- Password -->
            <div class="mb-4">
                <label for="password" class="block text-sm font-medium mb-1" style="color: var(--text-color)">
                    {{ __('Password') }}
                </label>

                <input id="password" type="password" name="password"
                    style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(0, 0, 0, 0.15); color: var(--text-color);"
                    class="w-full rounded-md px-4 py-2 focus:ring-2 focus:ring-opacity-50" required
                    autocomplete="current-password" />

                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <div class="pt-2">
                <button type="submit" style="background: var(--accent-gradient); color: white;"
                    class="w-full rounded-md py-3 px-4 font-medium transition-transform transform hover:scale-[1.02] relative overflow-hidden">
                    <div class="relative z-10">
                        {{ __('KONFIRMASI') }}
                    </div>
                    <div class="btn-particles absolute inset-0 pointer-events-none"></div>
                </button>
            </div>
        </form>
    </div>
</x-guest-layout>