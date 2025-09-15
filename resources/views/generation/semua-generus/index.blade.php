<x-apps :title="$title">
  <div class="px-2 min-h-screen">
    <div class="flex flex-col sm:flex-row items-center justify-between">
      <div class="w-full sm:mr-4 mb-4 sm:mb-0">
        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100">
          Data Generus
        </h2>
      </div>
      <div class="w-full sm:w-auto flex flex-row space-x-2 sm:justify-end">
        <x-primary-tag-a href="/generations/create" class="px-4 py-2 text-sm">
          <i class="fa fa-plus"></i> Tambah
        </x-primary-tag-a>
      </div>
    </div>

    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <!-- Filter & Search Section -->
      <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
        <div class="w-full">
          <div class="flex flex-col space-y-3">
            <!-- Search Input -->
            <div class="relative w-full">
              <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor"
                  viewBox="0 0 20 20">
                  <path fill-rule="evenodd"
                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                    clip-rule="evenodd" />
                </svg>
              </div>
              <input type="text" id="search-input" name="search" value="{{ $filters['search'] ?? '' }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white text-xs sm:text-sm"
                placeholder="Cari dengan Nama atau NIG">
            </div>

            <!-- Advanced Filters - Mobile 2 per row, Desktop 3 per row -->
            <div class="grid grid-cols-2 lg:grid-cols-3 gap-2 md:gap-3">
              <!-- Village Filter -->
              <div>
                <select id="village-filter" name="village_id"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                  <option value="">Semua Desa</option>
                  @foreach($villages as $village)
                  <option value="{{ $village->id }}"
                    {{ ($filters['village_id'] ?? '') == $village->id ? 'selected' : '' }}>
                    {{ $village->village }}
                  </option>
                  @endforeach
                </select>
              </div>

              <!-- Group Filter -->
              <div>
                <select id="group-filter" name="group_id"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                  <option value="">Semua Kelompok</option>
                  @foreach($groups as $group)
                  <option value="{{ $group->id }}" {{ ($filters['group_id'] ?? '') == $group->id ? 'selected' : '' }}>
                    {{ $group->group }}
                  </option>
                  @endforeach
                </select>
              </div>

              <!-- Level Filter -->
              <div>
                <select id="level-filter" name="level_id"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                  <option value="">Semua Jenjang</option>
                  @foreach($levels as $level)
                  <option value="{{ $level->id }}" {{ ($filters['level_id'] ?? '') == $level->id ? 'selected' : '' }}>
                    {{ $level->level }}
                  </option>
                  @endforeach
                </select>
              </div>

              <!-- Status Filter -->
              <div>
                <select id="status-filter" name="status"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                  <option value="">Semua Status</option>
                  @foreach($statuses as $status)
                  <option value="{{ $status->status }}"
                    {{ ($filters['status'] ?? '') == $status->status ? 'selected' : '' }}>
                    {{ $status->status }}
                  </option>
                  @endforeach
                </select>
              </div>

              <!-- Ket Status Filter -->
              <div class="col-span-2 lg:col-span-1">
                <select id="ket-status-filter" name="ket_status_id"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-xs sm:text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                  <option value="">Semua Keterangan Status</option>
                  @foreach($ketStatuses ?? [] as $ketStatus)
                  <option value="{{ $ketStatus->id }}"
                    {{ ($filters['ket_status_id'] ?? '') == $ketStatus->id ? 'selected' : '' }}>
                    {{ $ketStatus->ket_status }}
                  </option>
                  @endforeach
                </select>
              </div>
            </div>

            <!-- Filter Info and Reset Button -->
            <div class="flex justify-between items-center">
              <div class="text-xs sm:text-sm text-gray-600 dark:text-gray-400">
                <span class="total-count font-medium text-gray-800 dark:text-gray-200">{{ $totalGenerus }}</span> data
                generus ditemukan.
                @if(!empty($filterInfo))
                <p class="mt-1 italic">{{ $filterInfo }}</p>
                @endif
              </div>
              <button id="reset-filter" class="text-xs sm:text-sm text-blue-600 dark:text-blue-400 hover:underline">
                Reset Filter
              </button>
            </div>
          </div>
        </div>
      </div>

      <!-- Mobile Card View (visible only on mobile) -->
      <div class="md:hidden">
        <div class="card-or-row bg-gray-700 dark:bg-gray-700 p-3 rounded-lg">
          <div class="grid grid-cols-1 gap-3 p-3">
            @foreach ($generations as $index => $generation)
            <div class="bg-gray-700 dark:bg-gray-700 p-3 rounded-lg">
              <div class="flex flex-col">
                <div class="flex justify-between items-start">
                  <div>
                    <h3 class="text-base font-semibold text-white dark:text-white">{{ $generation->name }}</h3>
                    <div class="flex items-center mt-0.5">
                      <span
                        class="bg-primary-900 text-primary-300 text-xs font-medium px-1.5 py-0.5 rounded dark:bg-primary-900 dark:text-primary-300 mr-1.5">
                        {{ $generation->level->level }}
                      </span>
                      <span class="text-xs text-gray-400 dark:text-gray-400">
                        {{ $generation->NIG }}
                      </span>
                    </div>
                  </div>
                </div>
                <div class="mt-1 text-xs text-gray-400 dark:text-gray-400">
                  <p>{{ $generation->village->village }} - {{ $generation->group->group }}</p>
                  <p>{{ $generation->status->status }}</p>
                </div>
                <div class="mt-2 flex justify-end space-x-2">
                  <a href="{{ route('generations.show', $generation->uuid) }}"
                    class="text-white bg-blue-600 hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-xs px-2.5 py-1 dark:bg-blue-500 dark:hover:bg-blue-600 focus:outline-none dark:focus:ring-blue-700">
                    Detail
                  </a>
                  <a href="/generations/{{ $generation->uuid }}/edit"
                    class="text-white bg-green-600 hover:bg-green-700 focus:ring-4 focus:ring-green-300 font-medium rounded-lg text-xs px-2.5 py-1 dark:bg-green-500 dark:hover:bg-green-600 focus:outline-none dark:focus:ring-green-700">
                    Edit
                  </a>
                  <form action="/generations/{{ $generation->uuid }}" method="POST" class="inline">
                    @csrf
                    @method('delete')
                    <input type="hidden" name="search" value="{{ $filters['search'] ?? '' }}">
                    <input type="hidden" name="village_id" value="{{ $filters['village_id'] ?? '' }}">
                    <input type="hidden" name="group_id" value="{{ $filters['group_id'] ?? '' }}">
                    <input type="hidden" name="level_id" value="{{ $filters['level_id'] ?? '' }}">
                    <input type="hidden" name="status" value="{{ $filters['status'] ?? '' }}">
                    <input type="hidden" name="ket_status_id" value="{{ $filters['ket_status_id'] ?? '' }}">
                    <button type="button"
                      class="delete-btn text-white bg-red-600 hover:bg-red-700 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-xs px-2.5 py-1 dark:bg-red-500 dark:hover:bg-red-600 focus:outline-none dark:focus:ring-red-700"
                      data-form-id="delete-form-{{ $generation->uuid }}">
                      Hapus
                    </button>
                  </form>
                </div>
              </div>
            </div>
            @endforeach
          </div>
        </div>

      </div>

      <!-- Desktop Table View (hidden on mobile) -->
      <div class="hidden md:block overflow-x-auto">
        <tr class="card-or-row border-b dark:border-gray-700"></tr>
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
          <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
              <th scope="col" class="px-4 py-3 text-center">No</th>
              <th scope="col" class="px-4 py-3">Nama</th>
              <th scope="col" class="px-4 py-3">NIG</th>
              <th scope="col" class="px-4 py-3">Jenjang</th>
              <th scope="col" class="px-4 py-3">Desa</th>
              <th scope="col" class="px-4 py-3">Kelompok</th>
              <th scope="col" class="px-4 py-3">Status</th>
              <th scope="col" class="px-4 py-3 text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($generations as $index => $generation)
            <tr class="border-b dark:border-gray-700">
              <td class="px-4 py-3 text-center">
                {{ $generations->firstItem() + $index }}
              </td>
              <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{ $generation->name }}
              </th>
              <td class="px-4 py-3">{{ $generation->NIG }}</td>
              <td class="px-4 py-3">{{ $generation->level->level }}</td>
              <td class="px-4 py-3">{{ $generation->village->village }}</td>
              <td class="px-4 py-3">{{ $generation->group->group }}</td>
              <td class="px-4 py-3">{{ $generation->status->status }} - {{ $generation->status->ket_status }}</td>
              <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                <div class="flex items-center justify-center space-x-4">
                  <a href="/generations/{{ $generation->uuid }}"
                    class="text-blue-600 dark:text-blue-500 hover:underline">Detail</a>
                  <a href="/generations/{{ $generation->uuid }}/edit"
                    class="text-green-600 dark:text-green-500 hover:underline">Edit</a>
                  <form action="/generations/{{ $generation->uuid }}" method="POST"
                    id="delete-form-{{ $generation->uuid }}" class="inline">
                    @csrf
                    @method('delete')
                    <input type="hidden" name="search" value="{{ $filters['search'] ?? '' }}">
                    <input type="hidden" name="village_id" value="{{ $filters['village_id'] ?? '' }}">
                    <input type="hidden" name="group_id" value="{{ $filters['group_id'] ?? '' }}">
                    <input type="hidden" name="level_id" value="{{ $filters['level_id'] ?? '' }}">
                    <input type="hidden" name="status" value="{{ $filters['status'] ?? '' }}">
                    <input type="hidden" name="ket_status_id" value="{{ $filters['ket_status_id'] ?? '' }}">
                    <button type="button" class="delete-btn text-red-600 dark:text-red-500 hover:underline"
                      data-form-id="delete-form-{{ $generation->uuid }}">
                      Hapus
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        </tr>

      </div>

      <!-- Pagination -->
      <nav class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
        aria-label="Table navigation">
        {{ $generations->appends(request()->query())->links() }}
      </nav>
    </div>

  </div>

  <!-- JavaScript for Dynamic Filters -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Elements
      const searchInput = document.getElementById('search-input');
      const villageFilter = document.getElementById('village-filter');
      const groupFilter = document.getElementById('group-filter');
      const levelFilter = document.getElementById('level-filter');
      const statusFilter = document.getElementById('status-filter');
      const ketStatusFilter = document.getElementById('ket-status-filter');
      const resetFilterBtn = document.getElementById('reset-filter');

      // Apply filter function
      function applyFilters() {
        const searchParams = new URLSearchParams(window.location.search);

        // Update searchParams with current filter values
        if (searchInput.value) {
          searchParams.set('search', searchInput.value);
        } else {
          searchParams.delete('search');
        }

        if (villageFilter.value) {
          searchParams.set('village_id', villageFilter.value);
        } else {
          searchParams.delete('village_id');
        }

        if (groupFilter.value) {
          searchParams.set('group_id', groupFilter.value);
        } else {
          searchParams.delete('group_id');
        }

        if (levelFilter.value) {
          searchParams.set('level_id', levelFilter.value);
        } else {
          searchParams.delete('level_id');
        }

        if (statusFilter.value) {
          searchParams.set('status', statusFilter.value);
        } else {
          searchParams.delete('status');
        }

        if (ketStatusFilter.value) {
          searchParams.set('ket_status_id', ketStatusFilter.value);
        } else {
          searchParams.delete('ket_status_id');
        }

        // Redirect with updated filters
        window.location.href = `${window.location.pathname}?${searchParams.toString()}`;
      }

      // Update groups based on selected village
      function updateGroups() {
        const villageId = villageFilter.value;

        // Reset group filter
        groupFilter.innerHTML = '<option value="">Semua Kelompok</option>';

        if (villageId) {
          fetch(`/get-groups/${villageId}`)
            .then(response => response.json())
            .then(data => {
              data.forEach(group => {
                const option = document.createElement('option');
                option.value = group.id;
                option.textContent = group.group;
                groupFilter.appendChild(option);
              });

              // Set selected group if it exists in the URL params
              const urlParams = new URLSearchParams(window.location.search);
              const groupId = urlParams.get('group_id');
              if (groupId) {
                groupFilter.value = groupId;
              }
            });
        }
      }

      // Update keterangan status based on selected status
      function updateKetStatuses() {
        const status = statusFilter.value;

        // Reset ket status filter
        ketStatusFilter.innerHTML = '<option value="">Semua Keterangan Status</option>';

        if (status) {
          fetch(`/get-ket-statuses/${status}`)
            .then(response => response.json())
            .then(data => {
              Object.entries(data).forEach(([id, ketStatus]) => {
                const option = document.createElement('option');
                option.value = id;
                option.textContent = ketStatus;
                ketStatusFilter.appendChild(option);
              });

              // Set selected ket_status_id if it exists in the URL params
              const urlParams = new URLSearchParams(window.location.search);
              const ketStatusId = urlParams.get('ket_status_id');
              if (ketStatusId) {
                ketStatusFilter.value = ketStatusId;
              }
            });
        }
      }

      // Event listeners for filters
      searchInput.addEventListener('keyup', function(e) {
        // Apply filter on Enter key
        if (e.key === 'Enter') {
          applyFilters();
        }
      });

      // Add delay for search to avoid too many requests
      let searchTimeout;
      searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(() => {
          applyFilters();
        }, 500); // 500ms delay
      });

      villageFilter.addEventListener('change', function() {
        updateGroups();
        applyFilters();
      });

      groupFilter.addEventListener('change', applyFilters);
      levelFilter.addEventListener('change', applyFilters);

      statusFilter.addEventListener('change', function() {
        updateKetStatuses();
        applyFilters();
      });

      ketStatusFilter.addEventListener('change', applyFilters);

      // Reset all filters
      resetFilterBtn.addEventListener('click', function() {
        window.location.href = window.location.pathname;
      });

      // Initialize dependent dropdowns on page load
      updateGroups();
      updateKetStatuses();
    });
  </script>

  <!-- Script untuk dialog konfirmasi hapus yang lebih baik -->
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Ambil semua tombol hapus
      const deleteButtons = document.querySelectorAll('.delete-btn');

      // Tambahkan event listener untuk setiap tombol
      deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
          const id = this.getAttribute('data-id');
          const name = this.getAttribute('data-name');
          const form = this.closest('.delete-form');

          // Tampilkan konfirmasi SweetAlert2
          Swal.fire({
            title: 'Konfirmasi Penghapusan',
            html: `Apakah Anda yakin ingin menghapus data <strong>${name}</strong>?<br><br><span class="text-red-500 dark:text-red-400">Tindakan ini tidak dapat dibatalkan!</span>`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            focusCancel: true, // Fokus pada tombol batal untuk menghindari penghapusan tidak sengaja
            showClass: {
              popup: 'animate__animated animate__fadeIn animate__faster'
            },
            hideClass: {
              popup: 'animate__animated animate__fadeOut animate__faster'
            }
          }).then((result) => {
            if (result.isConfirmed) {
              // Jika pengguna mengkonfirmasi, submit form
              form.submit();
            }
          });
        });
      });
    });
  </script>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      // Ambil semua tombol hapus
      const deleteButtons = document.querySelectorAll('.delete-btn');

      // Tambahkan event listener untuk setiap tombol
      deleteButtons.forEach(button => {
        button.addEventListener('click', function() {
          const formId = this.getAttribute('data-form-id');
          const form = document.getElementById(formId) || this.closest('form');

          Swal.fire({
            title: 'Konfirmasi Penghapusan',
            html: 'Apakah Anda yakin ingin menghapus data ini?<br><br><span class="text-red-500 dark:text-red-400">Tindakan ini tidak dapat dibatalkan!</span>',
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal',
            focusCancel: true,
          }).then((result) => {
            if (result.isConfirmed) {
              form.submit();
            }
          });
        });
      });
    });
  </script>
</x-apps>