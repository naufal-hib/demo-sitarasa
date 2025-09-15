<x-apps>
  <div class="p-4 sm:p-6 lg:p-8 min-h-screen">
    <div class="sm:flex sm:items-center">
      <div class="sm:flex-auto">
        <h1 class="text-xl font-semibold text-gray-900 dark:text-white">
          Data Pencapaian
        </h1>
      </div>
      <div class="mt-4 sm:mt-0 sm:ml-16 sm:flex-none">
        <x-primary-button x-data="" x-on:click.prevent="$dispatch('open-modal', 'add-chapter')">
          Tambah Data
        </x-primary-button>
      </div>
    </div>

    <div class="mt-8 flow-root">
      <div class="-my-2 -mx-4 overflow-x-auto sm:-mx-6 lg:-mx-8">
        <div class="inline-block min-w-full py-2 align-middle sm:px-6 lg:px-8">
          <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 sm:rounded-lg">
            <table class="min-w-full divide-y divide-gray-300 dark:divide-gray-700">
              <thead class="bg-gray-50 dark:bg-gray-800">
                <tr>
                  <th class="py-3.5 pl-4 pr-3 text-left text-sm font-semibold text-gray-900 dark:text-white sm:pl-6">
                    Tipe</th>
                  <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Nama</th>
                  <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Total Halaman
                  </th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-900">
                @foreach($chapters as $chapter)
                <tr
                  class="hover:bg-gray-100 dark:hover:bg-gray-800 cursor-pointer {{ $loop->even ? 'bg-gray-50 dark:bg-gray-800' : 'bg-white dark:bg-gray-900' }}"
                  x-data="" x-on:click="$dispatch('open-modal', 'edit-chapter-{{$chapter->id}}')">
                  <td
                    class="whitespace-nowrap py-4 pl-4 pr-3 text-sm font-medium text-gray-900 dark:text-white sm:pl-6">
                    {{ ucfirst($chapter->type) }}
                  </td>
                  <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-300">
                    {{ $chapter->name }}
                  </td>
                  <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-300">
                    {{ $chapter->total_pages }}
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Tambah -->
  <x-modal name="add-chapter" :show="false" focusable>
    <form method="POST" action="{{ route('achievement-chapters.store') }}" class="p-6">
      @csrf

      <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
        Tambah Data Pencapaian
      </h2>

      <div class="mt-6">
        <x-input-label for="type" value="Tipe" />
        <select name="type" id="type"
          class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
          <option value="quran">Quran</option>
          <option value="hadith">Hadith</option>
        </select>
        <x-input-error :messages="$errors->get('type')" class="mt-2" />
      </div>

      <div class="mt-6">
        <x-input-label for="name" value="Nama" />
        <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
      </div>

      <div class="mt-6">
        <x-input-label for="total_pages" value="Total Halaman" />
        <x-text-input id="total_pages" name="total_pages" type="number" class="mt-1 block w-full" required min="1" />
        <x-input-error :messages="$errors->get('total_pages')" class="mt-2" />
      </div>

      <div class="mt-6 flex justify-end">
        <x-secondary-button x-on:click="$dispatch('close')">
          Batal
        </x-secondary-button>

        <x-primary-button class="ml-3">
          Simpan
        </x-primary-button>
      </div>
    </form>
  </x-modal>

  <!-- Modal Edit untuk setiap chapter -->
  @foreach($chapters as $chapter)
  <x-modal name="edit-chapter-{{$chapter->id}}" :show="false" focusable>
    <form method="POST" action="{{ route('achievement-chapters.update', $chapter) }}" class="p-6">
      @csrf
      @method('PUT')

      <h2 class="text-lg font-medium text-gray-900 dark:text-gray-100">
        Edit Data Pencapaian
      </h2>

      <div class="mt-6">
        <x-input-label for="type-{{$chapter->id}}" value="Tipe" />
        <select name="type" id="type-{{$chapter->id}}"
          class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">
          <option value="quran" {{ $chapter->type === 'quran' ? 'selected' : '' }}>Quran</option>
          <option value="hadith" {{ $chapter->type === 'hadith' ? 'selected' : '' }}>Hadith</option>
        </select>
        <x-input-error :messages="$errors->get('type')" class="mt-2" />
      </div>

      <div class="mt-6">
        <x-input-label for="name-{{$chapter->id}}" value="Nama" />
        <x-text-input id="name-{{$chapter->id}}" name="name" type="text" class="mt-1 block w-full"
          :value="$chapter->name" required />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
      </div>

      <div class="mt-6">
        <x-input-label for="total_pages-{{$chapter->id}}" value="Total Halaman" />
        <x-text-input id="total_pages-{{$chapter->id}}" name="total_pages" type="number" class="mt-1 block w-full"
          :value="$chapter->total_pages" required min="1" />
        <x-input-error :messages="$errors->get('total_pages')" class="mt-2" />
      </div>

      <div class="mt-6 flex justify-between">
        <x-danger-button type="button" x-data="" x-on:click.prevent="
                        Swal.fire({
                            title: 'Apakah Anda yakin?',
                            text: 'Data yang dihapus tidak dapat dikembalikan!',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#ef4444',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Ya, Hapus!',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                document.getElementById('delete-form-{{ $chapter->id }}').submit();
                            }
                        })
                    ">
          Hapus
        </x-danger-button>

        <div class="flex">
          <x-secondary-button x-on:click="$dispatch('close')">
            Batal
          </x-secondary-button>

          <x-primary-button class="ml-3">
            Simpan Perubahan
          </x-primary-button>
        </div>
      </div>
    </form>

    <form id="delete-form-{{ $chapter->id }}" action="{{ route('achievement-chapters.destroy', $chapter) }}"
      method="POST" class="hidden">
      @csrf
      @method('DELETE')
    </form>
  </x-modal>
  @endforeach
</x-apps>