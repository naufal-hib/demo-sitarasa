<x-guest-layout>
  <!-- Session Status -->
  <div class="flex-1 flex items-center justify-center p-6 sm:p-12 lg:p-20 bg-white dark:bg-gray-800">
    <div class="w-full max-w-md space-y-8">
      <!-- Session Status -->
      <x-auth-session-status class="mb-4" :status="session('status')" />

      <div class="text-center lg:text-left">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
          Log in
        </h1>
        <p class="text-gray-600 dark:text-gray-400 mb-8">
          Selamat datang di Aplikasi Sitara <br>
          <small>(Sistem Informasi Sukoharjo Utara 1)</small>
        </p>
      </div>

      <form method="POST" action="{{ route('login') }}">
        @csrf

        <!-- Email Address -->
        <div>
          <x-input-label for="id_user" :value="__('Email or Username')" />
          <x-text-input id="id_user" class="block mt-1 w-full" type="text" name="id_user" :value="old('id_user')"
            required autofocus autocomplete="username" placeholder="Email or Username" />
          <x-input-error :messages="$errors->get('id_user')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
          <x-input-label for="password" :value="__('Password')" />

          <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
            autocomplete="current-password" placeholder="••••••••" />

          <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Remember Me -->
        <div class=" flex items-center justify-between mt-4">
          <label for="remember_me" class="inline-flex items-center">
            <input id="remember_me" type="checkbox"
              class="rounded dark:bg-gray-900 border-gray-300 dark:border-gray-700 text-indigo-600 shadow-sm focus:ring-indigo-500 dark:focus:ring-indigo-600 dark:focus:ring-offset-gray-800"
              name="remember">
            <span class="ms-2 text-sm text-gray-600 dark:text-gray-400">{{ __('Remember me') }}</span>
          </label>
          @if (Route::has('password.request'))
          <a class="underline text-sm text-primary-600 hover:text-primary-500 dark:text-primary-300 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
            href="{{ route('password.request') }}">
            {{ __('Forgot your password?') }}
          </a>
          @endif
        </div>

        <div class="flex items-center justify-end mt-4">


          <x-primary-button
            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
            {{ __('Log in') }}
          </x-primary-button>
        </div>

        <div class="mt-6">
          <!-- Register Link -->
          <p class="text-center text-sm text-gray-600 dark:text-gray-400 mt-8">
            Tidak Punya Akun?
            <a href="/register" class="font-medium text-primary-600 hover:text-primary-500 dark:text-primary-300">
              Daftar
            </a>
          </p>
        </div>
      </form>
    </div>
  </div>
</x-guest-layout>