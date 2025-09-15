<x-guest-layout>
  <div class="cosmic-card">
    <div class="flex flex-col items-center mb-6">
      <h2 class="text-2xl font-bold mb-2" style="color: var(--text-color);">
        {{ __('Lupa Password?') }}
      </h2>

      <p class="text-sm text-center mb-6" style="color: var(--text-secondary);">
        {{ __('Tidak masalah. Beri tahu kami alamat email Anda dan kami akan mengirimkan tautan reset password yang memungkinkan Anda memilih yang baru.') }}
      </p>

      <!-- Session Status -->
      <x-auth-session-status class="mb-4" :status="session('status')" />
    </div>

    <form method="POST" action="{{ route('password.email') }}" class="space-y-4">
      @csrf

      <!-- Email Address -->
      <div class="mb-4">
        <label for="email" class="block text-sm font-medium mb-1" style="color: var(--text-color)">
          {{ __('Email') }}
        </label>

        <input id="email" type="email" name="email" value="{{ old('email') }}"
          style="background: rgba(255, 255, 255, 0.1); border: 1px solid rgba(0, 0, 0, 0.15); color: var(--text-color);"
          class="cosmic-theme day-mode:border-gray-300 w-full rounded-md px-4 py-2 focus:ring-2 focus:ring-opacity-50 focus:border-primary-500 focus:ring-primary-500"
          required autofocus />

        <x-input-error :messages="$errors->get('email')" class="mt-2" />
      </div>

      <div class="pt-2">
        <button type="submit" style="background: var(--accent-gradient); color: white;"
          class="w-full rounded-md py-3 px-4 font-medium transition-transform transform hover:scale-[1.02] relative overflow-hidden">
          <div class="relative z-10">
            {{ __('KIRIM TAUTAN RESET PASSWORD') }}
          </div>
          <div class="btn-particles absolute inset-0 pointer-events-none"></div>
        </button>
      </div>

      <div class="text-center mt-6">
        <a href="{{ route('login') }}" style="color: var(--accent-color);"
          class="text-sm hover:underline transition-colors duration-200">
          {{ __('Kembali ke halaman login') }}
        </a>
      </div>
    </form>
  </div>
</x-guest-layout>