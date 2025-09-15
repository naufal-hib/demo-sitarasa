<section>
  <form id="send-verification" method="post" action="{{ route('verification.send') }}">
    @csrf
  </form>
  <!-- Tambahkan ini setelah pesan "Tersimpan" atau di tempat yang sesuai -->
  @if (session('email-changed'))
  <div class="mt-3 p-4 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg border border-yellow-200 dark:border-yellow-700">
    <div class="flex">
      <div class="flex-shrink-0">
        <svg class="h-5 w-5 text-yellow-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
          aria-hidden="true">
          <path fill-rule="evenodd"
            d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
            clip-rule="evenodd" />
        </svg>
      </div>
      <div class="ml-3">
        <h3 class="text-sm font-medium text-yellow-800 dark:text-yellow-200">Verifikasi email diperlukan</h3>
        <div class="mt-2 text-sm text-yellow-700 dark:text-yellow-300">
          <p>
            @if (session('verification-sent'))
            Alamat email Anda telah diubah dan email verifikasi telah dikirim ke alamat baru Anda.
            Silakan periksa kotak masuk email untuk link verifikasi.
            @elseif (session('verification-error'))
            Alamat email Anda telah diubah, tetapi gagal mengirim email verifikasi.
            Silakan klik "Kirim ulang email verifikasi" di bawah.
            @else
            Alamat email Anda telah diubah. Silakan periksa kotak masuk email untuk link verifikasi,
            atau klik "Kirim ulang email verifikasi" di bawah.
            @endif
          </p>
        </div>
      </div>
    </div>
  </div>
  @endif
  <form method="post" action="{{ route('profile.update') }}" class="space-y-6">
    @csrf
    @method('patch')

    <div>
      <x-input-label for="name" :value="__('Nama')" />
      <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)"
        required autofocus autocomplete="name" />
      <x-input-error class="mt-2" :messages="$errors->get('name')" />
    </div>

    <div>
      <x-input-label for="username" :value="__('Username')" />
      <x-text-input id="username" name="username" type="text" class="mt-1 block w-full"
        :value="old('username', $user->username)" required readonly disabled />
      <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Username tidak dapat diubah.</p>
    </div>

    <div>
      <x-input-label for="email" :value="__('Email')" />
      <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)"
        required autocomplete="username" />
      <x-input-error class="mt-2" :messages="$errors->get('email')" />

      @if ($user instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && !$user->hasVerifiedEmail())
      <div>
        <p class="text-sm mt-2 text-gray-800 dark:text-gray-200">
          {{ __('Email Anda belum diverifikasi.') }}

          <button form="send-verification" type="submit"
            class="underline text-sm text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 dark:focus:ring-offset-gray-800"
            id="resend-verification-button">
            {{ __('Klik di sini untuk mengirim ulang email verifikasi.') }}
          </button>
        </p>

        @if (session('status') === 'verification-link-sent')
        <p class="mt-2 font-medium text-sm text-green-600 dark:text-green-400">
          {{ __('Link verifikasi baru telah dikirim ke alamat email Anda.') }}
        </p>
        @endif
      </div>
      @endif
    </div>

    <!-- Organizational Information (Read Only) -->
    @if($user instanceof \App\Models\User && ($user->village || $user->group))
    <div class="mt-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
      <h4 class="text-md font-medium text-gray-900 dark:text-white mb-3">Informasi Organisasi</h4>

      @if($user->village)
      <div class="mb-2">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Desa</label>
        <div class="mt-1 py-2 px-3 bg-gray-100 dark:bg-gray-600 rounded-md text-gray-900 dark:text-white">
          {{ $user->village->village }}
        </div>
      </div>
      @endif

      @if($user->group)
      <div>
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kelompok</label>
        <div class="mt-1 py-2 px-3 bg-gray-100 dark:bg-gray-600 rounded-md text-gray-900 dark:text-white">
          {{ $user->group->group }}
        </div>
      </div>
      @endif

      <p class="mt-3 text-xs text-gray-500 dark:text-gray-400">
        Informasi organisasi hanya dapat diubah oleh administrator sistem.
      </p>
    </div>
    @endif

    <div class="flex items-center gap-4">
      <x-primary-button>{{ __('Simpan') }}</x-primary-button>

      @if (session('status') === 'profile-updated')
      <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)"
        class="text-sm text-gray-600 dark:text-gray-400">{{ __('Tersimpan.') }}</p>
      @endif
    </div>
  </form>

  <script>
    // Tambahkan script untuk menangani pengiriman
    document.getElementById('send-verification').addEventListener('submit', function() {
      const button = document.getElementById('resend-verification-button');
      const originalText = button.innerHTML;

      button.disabled = true;
      button.innerHTML = 'Mengirim...';

      // Aktifkan kembali tombol setelah 5 detik
      setTimeout(function() {
        button.disabled = false;
        button.innerHTML = originalText;
      }, 5000);
    });
  </script>
</section>