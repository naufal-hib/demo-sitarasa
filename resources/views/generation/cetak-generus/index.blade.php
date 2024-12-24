<x-apps :title="$title">
  <div class="p-2 md:p-4 min-h-screen">
    <!-- Header Section - Made responsive -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-4">
      <div class="w-full md:w-auto mb-4 md:mb-0">
        <h2 class="text-xl md:text-2xl font-bold dark:text-gray-100">Cetak Data Generus Sukoharjo Utara 1</h2>
      </div>

      <!-- Generus Count Card - Repositioned for mobile -->
      <div class="w-full md:w-auto bg-white dark:bg-gray-800 p-3 rounded-lg shadow-sm">
        <div class="text-center">
          <p id="generusCount" class="text-2xl md:text-3xl font-bold text-gray-900 dark:text-white">
            @if(request('village_id') || request('group_id'))
            {{ number_format($filteredGenerusCount) }}
            @else
            {{ number_format($totalGenerus) }}
            @endif
          </p>
          <p id="generusCountLabel" class="text-sm text-gray-500 dark:text-gray-400">
            @if(request('village_id') || request('group_id'))
            {{ request('group_id') ? ' Generus ' . $groups->where('id', request('group_id'))->first()->group : '' }}
            @else
            Total Semua Generus
            @endif
          </p>
        </div>
      </div>
    </div>

    <div class="bg-white p-3 md:p-4 rounded-lg dark:bg-gray-800 relative shadow-md overflow-hidden">
      <form id="filterForm" class="space-y-4">
        <!-- Filter Grid - Made responsive -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4 mb-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-100 mb-1">Desa</label>
            <select name="village_id" id="village_id"
              class="w-full rounded-md border-gray-300 text-sm focus:ring-primary-500 focus:border-primary-500"
              onchange="loadGroups()">
              <option value="">Pilih Desa</option>
              @foreach($villages as $village)
              <option value="{{ $village->id }}" {{ request('village_id') == $village->id ? 'selected' : '' }}>
                {{ $village->village }}
              </option>
              @endforeach
            </select>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-100 mb-1">Kelompok</label>
            <select name="group_id" id="group_id"
              class="w-full rounded-md border-gray-300 text-sm focus:ring-primary-500 focus:border-primary-500"
              {{ !request('village_id') ? 'disabled' : '' }}>
              <option value="">Pilih Kelompok</option>
              @if(request('village_id'))
              @foreach($groups as $group)
              <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                {{ $group->group }}
              </option>
              @endforeach
              @endif
            </select>
          </div>
        </div>

        <!-- Action Buttons - Made responsive -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
          <x-primary-button type="button" onclick="filterData()" class="w-full sm:w-auto justify-center">
            <i class="fas fa-filter mr-2"></i>
            Filter
          </x-primary-button>

          <x-secondary-button type="button" onclick="resetFilter()" class="w-full sm:w-auto justify-center">
            <i class="fa-solid fa-rotate-right mr-2"></i>
            Reset
          </x-secondary-button>

          <button type="button" onclick="generatePDF()"
            class="w-full sm:w-auto justify-center flex items-center text-amber-700 hover:text-white border border-amber-700 hover:bg-amber-800 focus:ring-4 focus:outline-none focus:ring-amber-300 font-medium rounded-lg text-sm px-4 py-2 text-center dark:border-amber-500 dark:text-amber-500 dark:hover:text-white dark:hover:bg-amber-600 dark:focus:ring-amber-900">
            <i class="fas fa-file-pdf mr-2"></i>
            PDF
          </button>
        </div>

        <!-- Responsive Table -->
        <div class="overflow-x-auto">
          <table id="generation-table" class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
              <tr>
                <th scope="col" class="px-3 py-2 text-center">#</th>
                <th scope="col" class="px-3 py-2">Nama</th>
                <th scope="col" class="px-3 py-2">NIG</th>
                <th scope="col" class="px-3 py-2">Umur</th>
                <th scope="col" class="px-3 py-2">Gender</th>
                <th scope="col" class="px-3 py-2">Kelompok</th>
                <th scope="col" class="px-3 py-2">Desa</th>
                <th scope="col" class="px-3 py-2">Jenjang</th>
                <th scope="col" class="px-3 py-2">Status</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($generations as $index => $generation)
              <tr class="border-b dark:border-gray-700">
                <td class="px-3 py-2 text-center">
                  {{ $generations->currentPage() * $generations->perPage() - $generations->perPage() + $index + 1 }}
                </td>
                <th scope="row" class="px-3 py-2 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                  {{ $generation->name }}
                </th>
                <td class="px-3 py-2">{{ $generation->NIG }}</td>
                <td class="px-3 py-2">{{ $generation->age }}</td>
                <td class="px-3 py-2">{{ $generation->gender }}</td>
                <td class="px-3 py-2">{{ $generation->group->group }}</td>
                <td class="px-3 py-2">{{ $generation->village->village }}</td>
                <td class="px-3 py-2">{{ $generation->level->level }}</td>
                <td class="px-3 py-2">{{ $generation->status->status }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </form>

      <!-- Pagination - Made responsive -->
      <nav class="flex flex-col md:flex-row justify-between items-center space-y-3 md:space-y-0 mt-4 p-4"
        aria-label="Table navigation">
        {{ $generations->links() }}
      </nav>
    </div>
  </div>
</x-apps>

<script>
  // Load groups when page loads if village is selected
  document.addEventListener('DOMContentLoaded', function() {
    const villageId = document.getElementById('village_id').value;
    if (villageId) {
      loadGroups(true);
    }
  });

  function loadGroups(keepSelected = false) {
    const villageId = document.getElementById('village_id').value;
    const groupSelect = document.getElementById('group_id');
    const selectedGroupId = keepSelected ? '{{ request("group_id") }}' : '';

    if (!villageId) {
      groupSelect.disabled = true;
      groupSelect.innerHTML = '<option value="">Pilih Kelompok</option>';
      return;
    }

    fetch(`/get-groups/${villageId}`)
      .then(response => response.json())
      .then(data => {
        groupSelect.disabled = false;
        groupSelect.innerHTML = '<option value="">Pilih Kelompok</option>';
        data.forEach(group => {
          const selected = group.id == selectedGroupId ? 'selected' : '';
          groupSelect.innerHTML += `<option value="${group.id}" ${selected}>${group.group}</option>`;
        });
      });
  }

  function filterData() {
    const villageId = document.getElementById('village_id').value;
    const groupId = document.getElementById('group_id').value;

    if (!villageId) {
      Swal.fire({
        icon: 'warning',
        title: 'Oops...',
        text: 'Silakan pilih Desa terlebih dahulu'
      });
      return;
    }

    window.location.href = `/generations/cetak-generus?village_id=${villageId}&group_id=${groupId}`;
  }

  function resetFilter() {
    window.location.href = '/generations/cetak-generus';
  }

  function generatePDF() {
    const villageId = document.getElementById('village_id').value;
    const groupId = document.getElementById('group_id').value;
    const generusCount = document.getElementById('generusCount').innerText;
    const villageName = document.getElementById('village_id').selectedOptions[0].text;
    const groupName = document.getElementById('group_id').selectedOptions[0].text;

    if (!villageId || !groupId) {
      Swal.fire({
        icon: 'warning',
        title: 'Peringatan',
        text: 'Silakan pilih Desa dan Kelompok terlebih dahulu',
      });
      return;
    }

    Swal.fire({
      title: 'Konfirmasi Download',
      html: `Apakah Anda yakin ingin mendownload data Generus <b>${groupName}</b> dari <b>${villageName}</b> sejumlah <b>${generusCount}</b> Generus?`,
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Download',
      cancelButtonText: 'Batal',
    }).then((result) => {
      if (result.isConfirmed) {
        // Buka PDF di tab baru jika pengguna menekan "Download"
        window.open(`/generations/generate-pdf?village_id=${villageId}&group_id=${groupId}`, '_blank');
      }
    });
  }

  // Modify the filterData function to update the generus count
  function filterData() {
    const villageId = document.getElementById('village_id').value;
    const groupId = document.getElementById('group_id').value;

    if (!villageId) {
      Swal.fire({
        icon: 'warning',
        title: 'Oops...',
        text: 'Silakan pilih Desa terlebih dahulu',
      });
      return;
    }

    // Update the generus count label
    document.getElementById('generusCountLabel').innerText = 'Jumlah Generus Terfilter';

    // Submit the form to apply filters and refresh the page
    document.getElementById('filterForm').submit();
  }

  // Modify the resetFilter function to reset the generus count
  function resetFilter() {
    // Reset the generus count label
    document.getElementById('generusCountLabel').innerText = 'Total Semua Generus';
    document.getElementById('generusCount').innerText = '{{ number_format($totalGenerus) }}';

    // Reset the form and refresh the page
    window.location.href = '/generations/cetak-generus';
  }
</script>