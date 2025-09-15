<x-guest-layout>
  <div class="cosmic-card">
    <div class="flex flex-col items-center mb-6">
      <h2 class="text-2xl font-bold mb-2" style="color: var(--text-color);">
        {{ __('Verifikasi Email Anda') }}
      </h2>

      <p class="text-sm text-center mb-4" style="color: var(--text-secondary);">
        {{ __('Terima kasih telah mendaftar! Sebelum memulai, bisakah Anda memverifikasi alamat email dengan mengklik tautan yang baru saja kami kirimkan kepada Anda? Jika Anda tidak menerima email tersebut, kami akan dengan senang hati mengirimkan email lainnya.') }}
      </p>

      @if (session('status') == 'verification-link-sent')
      <div class="w-full p-4 mb-4 rounded-lg"
        style="background: rgba(var(--accent-color-rgb, 100, 255, 218), 0.1); border: 1px solid rgba(var(--accent-color-rgb, 100, 255, 218), 0.2);">
        <p class="text-sm" style="color: var(--accent-color);">
          {{ __('Tautan verifikasi baru telah dikirim ke alamat email yang Anda berikan saat pendaftaran.') }}
        </p>
      </div>
      @endif
    </div>

    <div class="flex flex-col sm:flex-row gap-4">
      <form method="POST" action="{{ route('verification.send') }}" class="w-full">
        @csrf
        <button type="submit" style="background: var(--accent-gradient); color: white;"
          class="w-full rounded-md py-3 px-4 font-medium transition-transform transform hover:scale-[1.02] relative overflow-hidden">
          <div class="relative z-10">
            {{ __('KIRIM ULANG EMAIL VERIFIKASI') }}
          </div>
          <div class="btn-particles absolute inset-0 pointer-events-none"></div>
        </button>
      </form>

      <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">
        @csrf
        <button type="submit"
          style="background: rgba(255, 255, 255, 0.1); color: var(--text-color); border: 1px solid var(--card-border);"
          class="w-full px-6 py-3 rounded-md font-medium transition-colors duration-200">
          {{ __('KELUAR') }}
        </button>
      </form>
    </div>
  </div>
</x-guest-layout>