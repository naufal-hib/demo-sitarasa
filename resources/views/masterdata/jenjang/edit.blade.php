<x-apps>
  <div class="px-2 min-h-screen">
    <div class="flex flex-row items-center justify-between">
      <div class="mr-4">
        <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">
          Edit Level
        </h2>
      </div>
    </div>

    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="p-6">
        <form action="{{ route('levels.update', $level) }}" method="POST">
          @csrf
          @method('PUT')

          <div class="grid gap-4 mb-4 sm:grid-cols-1">
            <div>
              <label for="level" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama Level</label>
              <input type="text" name="level" id="level"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500 @error('level') border-red-500 @enderror"
                value="{{ old('level', $level->level) }}" placeholder="Masukkan nama level" required>
              @error('level')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>
          </div>

          <div class="flex items-center space-x-4">
            <a href="{{ route('levels.index') }}"
              class="text-gray-800 bg-gray-200 hover:bg-gray-300 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-4 py-2.5 text-center dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-700">
              Batal
            </a>
            <button type="submit"
              class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-4 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
              Simpan Perubahan
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>
</x-apps>