<x-apps :title="$title">
  <div class="px-2 min-h-screen">
    <div class="flex flex-row items-center justify-between">
      <!-- Bagian Judul -->
      <div class="mr-4">
        <!-- Menambahkan margin-right agar ada jarak antara judul dan card -->
        <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">
          Data Generus Sukoharjo Utara 1
        </h2>

      </div>
    </div>

    <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
      <div class="w-full flex flex-col space-y-3">
        <form id="filterForm" action="{{ route('sedaerah.index') }}" method="GET"
          class="flex flex-col md:flex-row items-center gap-3 w-full">
          <div class="w-full md:w-1/4">
            <div class="relative w-full">
              <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor"
                  viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
                  <path fill-rule="evenodd"
                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                    clip-rule="evenodd" />
                </svg>
              </div>
              <input type="text" id="simple-search" name="search" value="{{ request('search') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500
            focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600
            dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                placeholder="Cari dengan Nama atau NIG">
            </div>
          </div>

          <div class="w-full md:w-1/4">
            <select id="village_id" name="village" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
          focus:ring-primary-500 focus:border-primary-500 block w-full p-2 
          dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 
          dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
              <option value="">Pilih Desa</option>
              @foreach($villages as $v)
              <option value="{{ $v->id }}" {{ request('village') == $v->id ? 'selected' : '' }}>
                {{ $v->village }}
              </option>
              @endforeach
            </select>
          </div>

          <div class="w-full md:w-1/4">
            <select id="group_id" name="group" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
          focus:ring-primary-500 focus:border-primary-500 block w-full p-2 
          dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 
          dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
              <option value="">Pilih Kelompok</option>
              @foreach($groups as $g)
              <option value="{{ $g->id }}" {{ request('group') == $g->id ? 'selected' : '' }}>
                {{ $g->group }}
              </option>
              @endforeach
            </select>
          </div>

          <div class="flex items-center space-x-2 w-full md:1/4">
            <x-primary-button type="submit" class="flex-1 md:flex-none items-center justify-center px-5 py-2">
              {{ __('Search') }}
            </x-primary-button>

            <x-secondary-tag-a href="{{ route('sedaerah.index') }}"
              class="flex-1 md:flex-none items-center justify-center px-5 py-2">
              {{ __('Reset') }}
            </x-secondary-tag-a>

            <x-primary-tag-a type="button" href="{{  route('generations.create.pengajuan-daerah') }}"
              class="bg-primary-900">
              <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"
                aria-hidden="true">
                <path clip-rule="evenodd" fill-rule="evenodd"
                  d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
              </svg>
              Ajukan Tambah
            </x-primary-tag-a>
          </div>
        </form>
      </div>
    </div>
    <div class="bg-white dark:bg-gray-800 mt-1 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="w-full">
        {{-- Mobile View --}}
        <div class="block lg:hidden">
          @foreach ($generations as $index => $generation)
          <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg mb-4 overflow-hidden">
            <div class="p-4 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
              <div class="flex justify-between items-center">
                <div>
                  <h3 class="text-base font-semibold text-gray-900 dark:text-white">
                    {{ $generation->name }}
                  </h3>
                  <p class="text-sm text-gray-500 dark:text-gray-300">
                    NIG: {{ $generation->NIG }}
                  </p>
                </div>
                <span class="text-xs text-gray-400 dark:text-gray-500">
                  No. {{ $generations->currentPage() * $generations->perPage() - $generations->perPage() + $index + 1 }}
                </span>
              </div>
            </div>

            <div class="p-4">
              <div class="space-y-3">
                <div class="flex justify-between items-center">
                  <span class="text-sm text-gray-500 dark:text-gray-400">Kelompok</span>
                  <span class="text-sm font-medium text-gray-900 dark:text-white">
                    {{ $generation->group->group }}
                  </span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-sm text-gray-500 dark:text-gray-400">Desa</span>
                  <span class="text-sm font-medium text-gray-900 dark:text-white">
                    {{ $generation->village->village }}
                  </span>
                </div>
                <div class="flex justify-between items-center">
                  <span class="text-sm text-gray-500 dark:text-gray-400">Jenjang</span>
                  <span class="text-sm font-medium text-gray-900 dark:text-white">
                    {{ $generation->level->level }}
                  </span>
                </div>
              </div>

              <div class="mt-6 grid grid-cols-2 gap-3">
                <x-primary-tag-a href="/generations/{{ $generation->uuid }}/pengajuan-daerah"
                  class="flex items-center justify-center py-2 rounded-lg space-x-2">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                    <path fill-rule="evenodd"
                      d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                      clip-rule="evenodd" />
                  </svg>
                  <span>Aju Update</span>
                </x-primary-tag-a>

                <x-secondary-tag-a href="/generations/sedaerah/{{ $generation->uuid }}"
                  class="flex items-center justify-center py-2 rounded-lg space-x-2">
                  <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
                    <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                    <path fill-rule="evenodd" clip-rule="evenodd"
                      d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 010-1.113zM17.25 12a5.25 5.25 0 11-10.5 0 5.25 5.25 0 0110.5 0z" />
                  </svg>
                  <span>Detail</span>
                </x-secondary-tag-a>
              </div>
            </div>
          </div>
          @endforeach

          <div class="p-4">
            {{ $generations->appends(request()->except('page'))->links() }}
          </div>
        </div>

        {{-- Desktop View --}}
        <div class="hidden lg:block overflow-x-auto">
          <table id="generation-table" class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
              <tr>
                <th scope="col" class="px-4 py-3 text-center">No</th>
                <th scope="col" class="px-4 py-4">Nama</th>
                <th scope="col" class="px-4 py-3">NIG</th>
                <th scope="col" class="px-4 py-3">Umur</th>
                <th scope="col" class="px-4 py-3">Gender</th>
                <th scope="col" class="px-4 py-3">Kelompok</th>
                <th scope="col" class="px-4 py-3">Desa</th>
                <th scope="col" class="px-4 py-3">Jenjang</th>
                <th scope="col" class="px-4 py-3">Status</th>
                <th scope="col" class="px-4 py-3 text-center">Action</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($generations as $index => $generation)
              <tr class="border-b dark:border-gray-700">
                <td class="px-4 py-3 text-center">
                  {{ $generations->currentPage() * $generations->perPage() - $generations->perPage() + $index + 1 }}
                </td>
                <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                  {{ $generation->name }}
                </th>
                <td class="px-4 py-3">{{ $generation->NIG }}</td>
                <td class="px-4 py-3">{{ $generation->age }}</td>
                <td class="px-4 py-3">{{ $generation->gender }}</td>
                <td class="px-4 py-3">{{ $generation->group->group }}</td>
                <td class="px-4 py-3">{{ $generation->village->village }}</td>
                <td class="px-4 py-3">{{ $generation->level->level }}</td>
                <td class="px-4 py-3">{{ $generation->status->status }}</td>
                <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                  <div class="flex justify-center items-center space-x-4">
                    <x-primary-tag-a href="/generations/{{ $generation->uuid }}/pengajuan-daerah">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 -ml-0.5" viewBox="0 0 20 20"
                        fill="currentColor" aria-hidden="true">
                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                        <path fill-rule="evenodd"
                          d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                          clip-rule="evenodd" />
                      </svg>
                      Ajukan Update
                    </x-primary-tag-a>

                    <x-secondary-tag-a type="button" href="/generations/sedaerah/{{$generation->uuid}}">
                      <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 24 24" fill="currentColor"
                        class="w-4 h-4 mr-2 -ml-0.5">
                        <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 010-1.113zM17.25 12a5.25 5.25 0 11-10.5 0 5.25 5.25 0 0110.5 0z" />
                      </svg>
                      Detail
                    </x-secondary-tag-a>
                  </div>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>

          <nav class="md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
            aria-label="Table navigation">
            {{ $generations->appends(request()->except('page'))->links() }}
          </nav>
        </div>
      </div>
    </div>
  </div>

</x-apps>

<script>
  function confirmDelete(id) {
    Swal.fire({
      title: 'Apakah kamu yakin?',
      text: 'Data ini akan dihapus secara permanen!',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, hapus!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('deleteForm' + id).submit();
      }
    });
  }
</script>
<!-- SweetAlert untuk notifikasi setelah data berhasil dihapus -->
@if(session('success'))
<script>
  Swal.fire({
    icon: 'success',
    title: 'Berhasil',
    text: "{{ session('success') }}",
    confirmButtonText: 'OK'
  });
</script>
@endif

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const villageSelect = document.getElementById('village_id');
    const groupSelect = document.getElementById('group_id');
    const filterForm = document.getElementById('filterForm');

    villageSelect.addEventListener('change', function() {
      const villageId = this.value;

      // Reset group dropdown
      groupSelect.innerHTML = '<option value="">Pilih Kelompok</option>';

      if (villageId) {
        // Disable group dropdown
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

    // Optional: If you want to automatically submit form on group selection
    // Uncomment the following block if desired

    groupSelect.addEventListener('change', function() {
      filterForm.submit();
    });

  });
</script>