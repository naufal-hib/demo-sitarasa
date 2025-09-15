<x-apps title="History Generus Terhapus">
  <div class="px-2 min-h-screen">
    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row items-center justify-between mb-6">
      <div class="w-full sm:mr-4 mb-4 sm:mb-0">
        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100">
          History Generus Terhapus
        </h2>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
          Kelola generus yang telah dihapus (Superadmin Only)
        </p>
      </div>

      <!-- Action Buttons -->
      <div class="flex space-x-2">
        <button id="bulk-restore-btn"
          class="hidden px-4 py-2 bg-green-600 text-white text-sm rounded-lg hover:bg-green-700 disabled:opacity-50">
          Restore Terpilih
        </button>
        <a href="{{ route('generations.ajuan') }}"
          class="px-4 py-2 bg-blue-600 text-white text-sm rounded-lg hover:bg-blue-700">
          Lihat Pengajuan
        </a>
      </div>
    </div>

    <!-- Statistics Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 mb-6">
      <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <div class="flex items-center">
          <div class="p-2 bg-red-100 dark:bg-red-900 rounded-lg">
            <svg class="w-6 h-6 text-red-600 dark:text-red-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                clip-rule="evenodd" />
            </svg>
          </div>
          <div class="ml-4">
            <p class="text-sm text-gray-600 dark:text-gray-400">Total Terhapus</p>
            <p class="text-xl font-semibold text-gray-900 dark:text-white">{{ $stats['total_deleted'] }}</p>
          </div>
        </div>
      </div>

      <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <div class="flex items-center">
          <div class="p-2 bg-yellow-100 dark:bg-yellow-900 rounded-lg">
            <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zm0 5a1 1 0 000 2h8a1 1 0 100-2H6z"
                clip-rule="evenodd" />
            </svg>
          </div>
          <div class="ml-4">
            <p class="text-sm text-gray-600 dark:text-gray-400">Bulan Ini</p>
            <p class="text-xl font-semibold text-gray-900 dark:text-white">{{ $stats['deleted_this_month'] }}</p>
          </div>
        </div>
      </div>

      <div class="bg-white dark:bg-gray-800 p-4 rounded-lg shadow">
        <div class="flex items-center">
          <div class="p-2 bg-blue-100 dark:bg-blue-900 rounded-lg">
            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-12a1 1 0 10-2 0v4a1 1 0 00.293.707l2.828 2.829a1 1 0 101.415-1.415L11 9.586V6z"
                clip-rule="evenodd" />
            </svg>
          </div>
          <div class="ml-4">
            <p class="text-sm text-gray-600 dark:text-gray-400">Hari Ini</p>
            <p class="text-xl font-semibold text-gray-900 dark:text-white">{{ $stats['deleted_today'] }}</p>
          </div>
        </div>
      </div>
    </div>

    <!-- Main Content -->
    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <!-- Filter Section -->
      <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
        <form action="{{ route('generus.deleted-history') }}" method="GET"
          class="flex flex-col sm:flex-row items-center gap-3 w-full">
          <!-- Search -->
          <div class="relative w-full sm:w-64">
            <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
              <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                  clip-rule="evenodd" />
              </svg>
            </div>
            <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIG..."
              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
          </div>

          <!-- Village Filter -->
          <select name="village"
            class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full sm:w-auto p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            <option value="">Semua Desa</option>
            @foreach($villages as $village)
            <option value="{{ $village->id }}" {{ request('village') == $village->id ? 'selected' : '' }}>
              {{ $village->village }}
            </option>
            @endforeach
          </select>

          <button type="submit" class="px-4 py-2 bg-primary-600 text-white text-sm rounded-lg hover:bg-primary-700">
            Filter
          </button>
        </form>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
          <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
              <th scope="col" class="p-4">
                <input id="checkbox-all" type="checkbox"
                  class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 rounded focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
              </th>
              <th scope="col" class="px-4 py-3">Nama</th>
              <th scope="col" class="px-4 py-3">NIG</th>
              <th scope="col" class="px-4 py-3">Kelompok</th>
              <th scope="col" class="px-4 py-3">Jenjang</th>
              <th scope="col" class="px-4 py-3">Dihapus</th>
              <th scope="col" class="px-4 py-3">Alasan</th>
              <th scope="col" class="px-4 py-3">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($deletedGenerus as $generus)
            <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
              <td class="w-4 p-4">
                <input type="checkbox" name="selected_generus[]" value="{{ $generus->id }}"
                  class="generus-checkbox w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 rounded focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
              </td>

              <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                <div>
                  <div class="font-medium">{{ $generus->name }}</div>
                  <div class="text-sm text-gray-500">{{ $generus->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</div>
                </div>
              </td>

              <td class="px-4 py-3">
                <span
                  class="bg-gray-100 text-gray-800 text-xs font-medium px-2.5 py-0.5 rounded dark:bg-gray-700 dark:text-gray-300">
                  {{ $generus->NIG }}
                </span>
              </td>

              <td class="px-4 py-3">
                <div>
                  <div class="font-medium">{{ $generus->group->group ?? '-' }}</div>
                  <div class="text-sm text-gray-500">{{ $generus->village->village ?? '-' }}</div>
                </div>
              </td>

              <td class="px-4 py-3">{{ $generus->level->level ?? '-' }}</td>

              <td class="px-4 py-3">
                <div>
                  <div class="font-medium">{{ $generus->deleted_at->format('d/m/Y') }}</div>
                  <div class="text-sm text-gray-500">{{ $generus->deleted_at->format('H:i') }}</div>
                </div>
              </td>

              <td class="px-4 py-3">
                @if(isset($deletionLogs[$generus->id]))
                <div class="text-xs">
                  <div class="font-medium text-red-800 dark:text-red-300">
                    {{ $deletionLogs[$generus->id]->reason }}
                  </div>
                  @if($deletionLogs[$generus->id]->reason_detail)
                  <div class="text-gray-600 dark:text-gray-400 mt-1">
                    {{ Str::limit($deletionLogs[$generus->id]->reason_detail, 50) }}
                  </div>
                  @endif
                </div>
                @else
                <span class="text-gray-400">-</span>
                @endif
              </td>

              <td class="px-4 py-3">
                <div class="flex items-center space-x-2">
                  <!-- Restore Button -->
                  <form action="{{ route('generus.restore', $generus->id) }}" method="POST"
                    onsubmit="return confirm('Yakin ingin memulihkan generus {{ $generus->name }}?')" class="inline">
                    @csrf
                    <button type="submit" class="text-green-600 hover:text-green-800 dark:text-green-400"
                      title="Restore">
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                          d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z"
                          clip-rule="evenodd" />
                      </svg>
                    </button>
                  </form>

                  <!-- Force Delete Button -->
                  <form action="{{ route('generus.force-delete', $generus->id) }}" method="POST"
                    onsubmit="return confirmForceDelete('{{ $generus->name }}', '{{ $generus->NIG }}')" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 dark:text-red-400"
                      title="Hapus Permanen">
                      <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                          d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                          clip-rule="evenodd" />
                      </svg>
                    </button>
                  </form>
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="8" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                Tidak ada generus yang terhapus
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      @if($deletedGenerus->hasPages())
      <div class="px-4 py-3">
        {{ $deletedGenerus->links() }}
      </div>
      @endif
    </div>
  </div>

  <!-- JavaScript -->
  <script>
    // Checkbox handling
    document.getElementById('checkbox-all').addEventListener('change', function() {
      const checkboxes = document.querySelectorAll('.generus-checkbox');
      checkboxes.forEach(checkbox => {
        checkbox.checked = this.checked;
      });
      updateBulkRestoreButton();
    });

    document.querySelectorAll('.generus-checkbox').forEach(checkbox => {
      checkbox.addEventListener('change', updateBulkRestoreButton);
    });

    function updateBulkRestoreButton() {
      const checkedBoxes = document.querySelectorAll('.generus-checkbox:checked');
      const bulkBtn = document.getElementById('bulk-restore-btn');

      if (checkedBoxes.length > 0) {
        bulkBtn.classList.remove('hidden');
        bulkBtn.textContent = `Restore ${checkedBoxes.length} Terpilih`;
      } else {
        bulkBtn.classList.add('hidden');
      }
    }

    // Bulk restore
    document.getElementById('bulk-restore-btn').addEventListener('click', function() {
      const checkedBoxes = document.querySelectorAll('.generus-checkbox:checked');
      const ids = Array.from(checkedBoxes).map(cb => cb.value);

      if (confirm(`Yakin ingin restore ${ids.length} generus terpilih?`)) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '{{ route("generus.bulk-restore") }}';

        const csrf = document.createElement('input');
        csrf.type = 'hidden';
        csrf.name = '_token';
        csrf.value = '{{ csrf_token() }}';
        form.appendChild(csrf);

        ids.forEach(id => {
          const input = document.createElement('input');
          input.type = 'hidden';
          input.name = 'ids[]';
          input.value = id;
          form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
      }
    });

    function confirmForceDelete(name, nig) {
      return confirm(
        `⚠️ PERINGATAN: HAPUS PERMANEN\n\nAnda akan menghapus secara PERMANEN:\nNama: ${name}\nNIG: ${nig}\n\nData yang dihapus permanen TIDAK DAPAT dikembalikan!\n\nYakin melanjutkan?`
      );
    }
  </script>
</x-apps>