<x-apps>
  <div class="px-4 min-h-screen max-w-3xl mx-auto">
    <div class="py-6">
      <div class="mb-6">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
          Edit Kegiatan CAI
        </h2>
      </div>

      <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
        <form action="{{ route('cai-activities.update', $activity) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="space-y-6">
            <div>
              <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Nama Kegiatan
              </label>
              <input type="text" name="name" id="name"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm"
                value="{{ old('name', $activity->name) }}" required>
              @error('name')
              <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label for="year" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Tahun Kegiatan
              </label>
              <select name="year" id="year"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm"
                required>
                @for($year = date('Y') - 5; $year <= date('Y') + 5; $year++) <option value="{{ $year }}"
                  {{ old('year', $activity->year) == $year ? 'selected' : '' }}>
                  {{ $year }}
                  </option>
                  @endfor
              </select>
              @error('year')
              <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
            </div>

            <!-- Field baru: Kode Prefix -->
            <div>
              <label for="prefix_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                Kode Prefix (3 Huruf)
              </label>
              <input type="text" name="prefix_code" id="prefix_code" maxlength="3"
                class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm"
                value="{{ old('prefix_code', $activity->prefix_code) }}" required style="text-transform: uppercase;">
              <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                Kode prefix akan digunakan untuk membuat ID peserta. Contoh: jika prefix "CAI" dan tahun 2025, maka ID
                peserta akan berformat CAI25001, CAI25002, dst.
              </p>
              @if($activity->participants()->count() > 0)
              <p class="mt-1 text-xs text-yellow-600 dark:text-yellow-400">
                <strong>Perhatian:</strong> Kegiatan ini sudah memiliki {{ $activity->participants()->count() }}
                peserta. Mengubah kode prefix dapat mempengaruhi sistem ID peserta.
              </p>
              @endif
              @error('prefix_code')
              <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
            </div>
          </div>

          <div class="mt-6 flex justify-end space-x-3">
            <x-secondary-tag-a href="{{ route('cai-activities.show', $activity) }}">
              Batal
            </x-secondary-tag-a>
            <x-primary-button type="submit">
              Update Kegiatan
            </x-primary-button>
          </div>
        </form>
      </div>
    </div>
  </div>

  @push('scripts')
  <script>
  // Auto uppercase untuk prefix code
  document.getElementById('prefix_code').addEventListener('input', function(e) {
    e.target.value = e.target.value.toUpperCase();
  });
  </script>
  @endpush
</x-apps>