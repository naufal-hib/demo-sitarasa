<x-guest-layout>

  <div class="flex-1 flex items-center justify-center p-6 sm:p-12 lg:p-20 bg-white dark:bg-gray-800">
    <div class="w-full max-w-md space-y-8">
      <!-- Session Status -->

      <div class="text-center lg:text-left">
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-2">
          Sign Up
        </h1>
        <p class="text-gray-600 dark:text-gray-400 mb-8">
          Selamat datang di Aplikasi Sitara<br>
          <small>(Sistem Informasi Sukoharjo Utara 1)</small>
        </p>
      </div>
      <form method="POST" action="{{ route('register') }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <!-- Name -->
          <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required
              autofocus autocomplete="name" placeholder="Nama Lengkap" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
          </div>

          <!-- Username -->
          <div>
            <x-input-label for="username" :value="__('Username')" />
            <x-text-input id="username" class="block mt-1 w-full" type="text" name="username" :value="old('username')"
              required autocomplete="username" placeholder="Username" />
            <x-input-error :messages="$errors->get('username')" class="mt-2" />
          </div>
        </div>

        <!-- Email Address -->
        <div class="mt-4">
          <x-input-label for="email" :value="__('Email')" />
          <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required
            autocomplete="username" placeholder="Name@mail.com" />
          <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
          <!-- Password -->
          <div>
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full" type="password" name="password" required
              autocomplete="new-password" placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
          </div>

          <!-- Confirm Password -->
          <div>
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full" type="password"
              name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
          <div>
            <x-input-label for="village_id" :value="__('Asal Desa')" class="mb-1" />
            <select name="village_id" id="village_id"
              class="{{ $errors->has('village_id') ? 'border-red-600' : 'border-gray-300' }}  w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary-500 dark:focus:border-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 rounded-md shadow-sm placeholder:text-xs"
              required>
              <option value="">Pilih Desa</option>
              @foreach($villages as $village)
              <option value="{{ $village->id }}">{{ $village->village }}</option>
              @endforeach
            </select>
            @error('village_id')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>

          <div>
            <x-input-label for="group_id" :value="__('Asal Kelompok')" class="mb-1" />
            <select name="group_id" id="group_id"
              class="{{ $errors->has('group_id') ? 'border-red-600' : 'border-gray-300' }} w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary-500 dark:focus:border-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 rounded-md shadow-sm placeholder:text-xs"
              required>
              <option value="">Pilih Kelompok</option>
            </select>
            @error('group_id')
            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
          </div>
        </div>

        <div class="mt-4">
          <label for="token" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Token <span
              class="inline-block relative group ml-1 cursor-pointer">
              <!-- Ikon informasi lingkaran -->
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0 0V8m0 4h.01" />
              </svg>
              <!-- Tooltip -->
              <span
                class="absolute left-full transform translate-x-2 -bottom-8 mb-1 w-48 text-xs text-white bg-gray-800 rounded-md p-2 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                Hubungi Administrator Jika Anda Tidak mengetahui Token
              </span>
            </span></label>
          <input type="text" name="token" id="token"
            class="{{ $errors->has('token') ? 'border-red-600' : 'border-gray-300' }} w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-primary-500 dark:focus:border-primary-600 focus:ring-primary-500 dark:focus:ring-primary-600 rounded-md shadow-sm placeholder:text-xs"
            placeholder="Token" autocomplete="off">
          <x-input-error :messages="$errors->get('token')" class="mt-2" />
        </div>

        <div class="mt-4">
          <x-primary-button
            class="mt-4 w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-primary-600 hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
            {{ __('Register') }}
          </x-primary-button>
        </div>

        <div class="mt-6">
          <!-- Register Link -->
          <p class="text-center text-sm text-gray-600 dark:text-gray-400 mt-8">
            Sudah Punya Akun?
            <a href="{{ route('login') }}"
              class="font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400">
              {{ __('Log In') }}
            </a>
          </p>
        </div>
      </form>
    </div>
  </div>
</x-guest-layout>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const villageSelect = document.getElementById('village_id');
  const groupSelect = document.getElementById('group_id');

  villageSelect.addEventListener('change', function() {
    const villageId = this.value;

    // Reset grup dropdown
    groupSelect.innerHTML = '<option value="">Pilih Kelompok</option>';

    if (villageId) {
      // Tambahkan loading state
      groupSelect.disabled = true;

      fetch(`/get-groups/${villageId}`)
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.json();
        })
        .then(data => {
          data.forEach(group => {
            const option = document.createElement('option');
            option.value = group.id;
            option.textContent = group.group;
            groupSelect.appendChild(option);
          });
        })
        .catch(error => {
          console.error('Error:', error);
        })
        .finally(() => {
          groupSelect.disabled = false;
        });
    }
  });
});
</script>