<x-apps>
  <div class="px-2 min-h-screen">
    <div class="flex flex-row items-center justify-between">
      <div class="mr-4">
        <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">
          Data Desa
        </h2>
      </div>
    </div>

    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">

        <div
          class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
          <x-primary-tag-a href="{{ route('villages.create') }}" class="flex items-center justify-center">
            <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"
              aria-hidden="true">
              <path clip-rule="evenodd" fill-rule="evenodd"
                d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
            </svg>
            Tambah Desa
          </x-primary-tag-a>
        </div>
      </div>

      @if(session('success'))
      <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400"
        role="alert">
        {{ session('success') }}
      </div>
      @endif

      @if(session('error'))
      <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400" role="alert">
        {{ session('error') }}
      </div>
      @endif

      <!-- Mobile View -->
      <div class="block lg:hidden">
        @foreach($villages as $village)
        <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4">
          <div class="flex justify-between items-start mb-2">
            <div>
              <p class="text-sm font-medium text-gray-900 dark:text-white">
                {{ $village->village }}
              </p>
              <p class="text-xs text-gray-500 dark:text-gray-400">
                Kode: {{ $village->village_code }}
              </p>
            </div>
          </div>

          <div class="grid grid-cols-3 gap-2 text-sm mb-4">
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400">Kelompok</p>
              <p class="text-gray-900 dark:text-white">{{ $village->groups_count }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400">User</p>
              <p class="text-gray-900 dark:text-white">{{ $village->users_count }}</p>
            </div>
            <div>
              <p class="text-xs text-gray-500 dark:text-gray-400">Generus</p>
              <p class="text-gray-900 dark:text-white">{{ $village->generations_count }}</p>
            </div>
          </div>

          <div class="flex flex-col-3 space-x-2">
            <x-primary-tag-a href="{{ route('villages.edit', $village) }}"
              class="w-full text-center rounded-lg flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 -ml-0.5" viewBox="0 0 20 20"
                fill="currentColor">
                <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                <path fill-rule="evenodd"
                  d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                  clip-rule="evenodd" />
              </svg>
              Edit
            </x-primary-tag-a>

            <form action="{{ route('villages.destroy', $village) }}" method="POST" class="inline">
              @csrf
              @method('DELETE')
              <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                class="flex items-center text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-2 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900 justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 -ml-0.5" viewBox="0 0 20 20"
                  fill="currentColor">
                  <path fill-rule="evenodd"
                    d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                    clip-rule="evenodd" />
                </svg>
                Hapus
              </button>
            </form>
          </div>
        </div>
        @endforeach
      </div>

      <!-- Desktop View -->
      <div class="hidden lg:block">
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
              <tr>
                <th scope="col" class="px-4 py-3">Nama Desa</th>
                <th scope="col" class="px-4 py-3">Kode</th>
                <th scope="col" class="px-4 py-3">Data Terkait</th>
                <th scope="col" class="px-4 py-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody>
              @foreach($villages as $village)
              <tr class="border-b dark:border-gray-700">
                <td class="px-4 py-3">{{ $village->village }}</td>
                <td class="px-4 py-3">{{ $village->village_code }}</td>
                <td class="px-4 py-3">
                  <span
                    class="bg-blue-100 text-blue-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded dark:bg-blue-900 dark:text-blue-300">
                    {{ $village->groups_count }} Kelompok
                  </span>
                  <span
                    class="bg-green-100 text-green-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded dark:bg-green-900 dark:text-green-300">
                    {{ $village->users_count }} User
                  </span>
                  <span
                    class="bg-yellow-100 text-yellow-800 text-xs font-medium mr-2 px-2.5 py-0.5 rounded dark:bg-yellow-900 dark:text-yellow-300">
                    {{ $village->generations_count }} Generus
                  </span>
                </td>
                <td class="px-4 py-3 flex items-center justify-end">
                  <x-primary-tag-a href="{{ route('villages.edit', $village) }}" class="mr-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                      <path fill-rule="evenodd"
                        d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                        clip-rule="evenodd" />
                    </svg>
                  </x-primary-tag-a>

                  <form action="{{ route('villages.destroy', $village) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                      class="text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm p-2 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                          d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                          clip-rule="evenodd" />
                      </svg>
                    </button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</x-apps>