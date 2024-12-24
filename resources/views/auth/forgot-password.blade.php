<x-guest-layout>
  <div class="flex-1 flex items-center justify-center p-6 sm:p-12 lg:p-20 bg-white dark:bg-gray-800">
    <div
      class="w-full max-w-md space-y-8 border border-gray-300 dark:border-gray-600 rounded-lg p-6 bg-white dark:bg-gray-900 shadow-lg">
      <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
        {{ __('Forgot your password? No problem. Just let us know your email address and we will email you a password reset link that will allow you to choose a new one.') }}
      </div>

      <!-- Session Status -->
      <x-auth-session-status class="mb-4" :status="session('status')" />

      <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
          <x-input-label for="email" :value="__('Email')" />
          <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
            autofocus />
          <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
          <x-primary-button>
            {{ __('Email Password Reset Link') }}
          </x-primary-button>
        </div>
      </form>
    </div>
  </div>
</x-guest-layout>