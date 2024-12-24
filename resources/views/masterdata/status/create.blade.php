<x-apps>
  <div class="px-2 min-h-screen">
    <div class="flex flex-row items-center justify-between">
      <div class="mr-4">
        <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">
          {{ isset($status) ? 'Edit Status' : 'Tambah Status Baru' }}
        </h2>
      </div>
    </div>

    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="p-6">
        <form method="POST" action="{{ isset($status) ? route('status.update', $status) : route('status.store') }}"
          class="space-y-6">
          @csrf
          @if(isset($status))
          @method('PUT')
          @endif

          <div class="grid gap-4 sm:grid-cols-2">
            <div>
              <label for="status" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Status
              </label>
              <input list="statusList" type="text" name="status" id="status"
                value="{{ old('status', $status->status ?? '') }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
              <datalist id="statusList">
                @foreach($uniqueStatuses as $existingStatus)
                <option value="{{ $existingStatus }}">
                  @endforeach
              </datalist>
              @error('status')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label for="ket_status" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Keterangan Status
              </label>
              <input type="text" name="ket_status" id="ket_status"
                value="{{ old('ket_status', $status->ket_status ?? '') }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
              @error('ket_status')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>
          </div>

          @if(isset($status) && ($status->generations()->count() > 0 || $status->pengajuanUpdates()->count() > 0))
          <div class="p-4 mb-4 text-sm text-blue-800 rounded-lg bg-blue-50 dark:bg-gray-800 dark:text-blue-400">
            <div class="flex flex-col">
              <span class="font-medium">Data Terkait:</span>
              <div class="mt-2 flex flex-wrap gap-2">
                @if($status->generations()->count() > 0)
                <span
                  class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">
                  {{ $status->generations()->count() }} Generasi
                </span>
                @endif
                @if($status->pengajuanUpdates()->count() > 0)
                <span
                  class="bg-green-100 text-green-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">
                  {{ $status->pengajuanUpdates()->count() }} Pengajuan
                </span>
                @endif
              </div>
            </div>
          </div>
          @endif

          <div class="flex items-center space-x-4">
            <button type="submit"
              class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
              {{ isset($status) ? 'Update Status' : 'Simpan Status' }}
            </button>
            <a href="{{ route('status.index') }}"
              class="text-gray-900 bg-white border border-gray-300 hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-gray-800 dark:text-gray-400 dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">
              Batal
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>
</x-apps>