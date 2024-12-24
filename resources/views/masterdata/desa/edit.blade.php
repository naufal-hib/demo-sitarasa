<x-apps>
  <div class="min-h-screen p-4 sm:p-6 lg:p-8">
    <div class="md:grid md:grid-cols-3 md:gap-6">
      <!-- Left Column - Title & Description -->
      <div class="md:col-span-1">
        <div class="px-4 sm:px-0">
          <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-white">Edit Data Desa</h3>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
            Ubah informasi desa yang sudah ada.
          </p>
        </div>
      </div>

      <!-- Right Column - Form -->
      <div class="mt-5 md:col-span-2 md:mt-0">
        <form action="{{ route('villages.update', $village) }}" method="POST">
          @csrf
          @method('PUT')
          <div class="overflow-hidden shadow sm:rounded-md">
            <div class="bg-white px-4 py-5 sm:p-6 dark:bg-gray-800">
              <div class="grid grid-cols-1 gap-6">
                <!-- Nama Desa -->
                <div>
                  <label for="village" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Nama Desa
                  </label>
                  <div class="mt-1">
                    <input type="text" name="village" id="village" value="{{ old('village', $village->village) }}"
                      class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                      required>
                    @error('village')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                  </div>
                </div>

                <!-- Kode Desa -->
                <div>
                  <label for="village_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300">
                    Kode Desa
                  </label>
                  <div class="mt-1">
                    <input type="text" name="village_code" id="village_code"
                      value="{{ old('village_code', $village->village_code) }}"
                      class="block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                      required>
                    @error('village_code')
                    <p class="mt-1 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                  </div>
                </div>
              </div>
            </div>

            <!-- Form Actions -->
            <div class="bg-gray-50 px-4 py-3 text-right sm:px-6 dark:bg-gray-700">
              <div class="flex gap-2 justify-end">
                <a href="{{ route('villages.index') }}"
                  class="inline-flex justify-center rounded-md border border-gray-300 bg-white py-2 px-4 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:bg-gray-600 dark:text-gray-200 dark:border-gray-500 dark:hover:bg-gray-500">
                  Batal
                </a>
                <button type="submit"
                  class="inline-flex justify-center rounded-md border border-transparent bg-indigo-600 py-2 px-4 text-sm font-medium text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:hover:bg-indigo-500">
                  Simpan Perubahan
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</x-apps>