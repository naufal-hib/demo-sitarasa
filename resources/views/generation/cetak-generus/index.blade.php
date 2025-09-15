<x-apps :title="$title">
  <div class="p-2 md:p-4 min-h-screen">
    <!-- Header Section -->
    <div class="flex flex-col md:flex-row items-start md:items-center justify-between mb-4">
      <div class="w-full md:w-auto mb-4 md:mb-0">
        <h2 class="text-xl md:text-2xl font-bold dark:text-gray-100">Cetak Data Generus</h2>

        <!-- Tampilkan pesan jika role admin desa -->
        @if($isAdminDesa)
        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
          Anda hanya dapat mencetak data dari desa: {{ Auth::user()->village->village ?? 'Tidak ada desa terkait' }}
        </p>
        @endif
      </div>

      <!-- Generus Count Card -->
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

    <!-- Error Messages -->
    @if(session('error'))
    <div class="bg-red-100 border-l-4 border-red-500 text-red-700 p-4 mb-4 rounded-md" role="alert">
      <p>{{ session('error') }}</p>
    </div>
    @endif

    <div class="bg-white p-3 md:p-4 rounded-lg dark:bg-gray-800 relative shadow-md overflow-hidden">
      <form id="filterForm" class="space-y-4">
        <!-- Filter Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3 md:gap-4 mb-4">
          <!-- Desa Filter -->
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-100 mb-1">Desa</label>

            @if($isAdminDesa)
            <!-- Admin Desa: Locked to their village -->
            <div class="bg-gray-100 dark:bg-gray-700 p-2 rounded border border-gray-300 dark:border-gray-600">
              {{ Auth::user()->village->village ?? 'Tidak ada desa terkait' }}
            </div>
            <input type="hidden" id="village_id" name="village_id" value="{{ $userVillageId }}">
            @else
            <!-- Admin Daerah & Superadmin: Can select village -->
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
            @endif
          </div>

          <!-- Kelompok Filter -->
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-100 mb-1">Kelompok</label>
            <select name="group_id" id="group_id"
              class="w-full rounded-md border-gray-300 text-sm focus:ring-primary-500 focus:border-primary-500"
              {{ !request('village_id') && !$isAdminDesa ? 'disabled' : '' }}>
              <option value="">Pilih Kelompok</option>
              @foreach($groups as $group)
              <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                {{ $group->group }}
              </option>
              @endforeach
            </select>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-3">
          <button type="button" onclick="resetFilter()"
            class="w-full sm:w-auto justify-center flex items-center text-gray-700 hover:text-white border border-gray-700 hover:bg-gray-800 focus:ring-4 focus:outline-none focus:ring-gray-300 font-medium rounded-lg text-sm px-4 py-2 text-center dark:border-gray-500 dark:text-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-800">
            <i class="fa-solid fa-rotate-right mr-2"></i>
            Reset
          </button>

          <button type="button" onclick="generatePDF()"
            class="w-full sm:w-auto justify-center flex items-center text-amber-700 hover:text-white border border-amber-700 hover:bg-amber-800 focus:ring-4 focus:outline-none focus:ring-amber-300 font-medium rounded-lg text-sm px-4 py-2 text-center dark:border-amber-500 dark:text-amber-500 dark:hover:text-white dark:hover:bg-amber-600 dark:focus:ring-amber-900">
            <i class="fas fa-file-pdf mr-2"></i>
            PDF
          </button>
          <button type="button" onclick="generateExcel()"
            class="w-full sm:w-auto justify-center flex items-center text-green-700 hover:text-white border border-green-700 hover:bg-green-800 focus:ring-4 focus:outline-none focus:ring-green-300 font-medium rounded-lg text-sm px-4 py-2 text-center dark:border-green-500 dark:text-green-500 dark:hover:text-white dark:hover:bg-green-600 dark:focus:ring-green-900">
            <i class="fas fa-file-excel mr-2"></i>
            Excel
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

      <!-- Pagination -->
      <nav class="flex flex-col md:flex-row justify-between items-center space-y-3 md:space-y-0 mt-4 p-4"
        aria-label="Table navigation">
        {{ $generations->links() }}
      </nav>
    </div>
  </div>
</x-apps>

<script>
  // Variabel dari Blade dimasukkan ke dalam script dengan cara yang lebih aman
  var appData = {
    isAdminDesa: "{{ $isAdminDesa ? 'true' : 'false' }}",
    userVillage: "{{ Auth::user()->village->village ?? 'desa Anda' }}"
  };

  // Konversi string ke boolean
  var isAdminDesa = appData.isAdminDesa === "true";

  document.addEventListener('DOMContentLoaded', function() {
    // Auto-load groups when village changes
    const villageSelect = document.getElementById('village_id');
    if (villageSelect && !isAdminDesa) {
      villageSelect.addEventListener('change', function() {
        // Reset group selection and disable it first
        const groupSelect = document.getElementById('group_id');
        groupSelect.value = '';
        groupSelect.disabled = true;

        // Load new groups and filter data
        loadGroups();

        // Filter data dengan village_id saja, tanpa group_id
        const villageId = this.value;
        if (villageId) {
          window.location.href = "/generations/cetak-generus?village_id=" + villageId;
        } else {
          window.location.href = '/generations/cetak-generus';
        }
      });
    }

    // Auto-filter when group changes
    const groupSelect = document.getElementById('group_id');
    if (groupSelect) {
      groupSelect.addEventListener('change', function() {
        filterData();
      });
    }

    // Untuk admin desa, pastikan dropdown kelompok tidak disabled
    if (isAdminDesa && groupSelect) {
      groupSelect.disabled = false;
    }
  });

  function loadGroups() {
    const villageId = document.getElementById('village_id').value;
    const groupSelect = document.getElementById('group_id');

    if (!villageId) {
      groupSelect.disabled = true;
      groupSelect.innerHTML = '<option value="">Pilih Kelompok</option>';
      return;
    }

    fetch("/get-groups/" + villageId)
      .then(response => response.json())
      .then(data => {
        groupSelect.disabled = false;
        groupSelect.innerHTML = '<option value="">Semua Kelompok</option>';
        data.forEach(function(group) {
          groupSelect.innerHTML += '<option value="' + group.id + '">' + group.group + '</option>';
        });
      });
  }

  function filterData() {
    const villageId = document.getElementById('village_id').value;
    const groupId = document.getElementById('group_id').value;

    if (!villageId && !isAdminDesa) {
      return;
    }

    let url = "/generations/cetak-generus?village_id=" + villageId;
    if (groupId) {
      url += "&group_id=" + groupId;
    }
    window.location.href = url;
  }

  function resetFilter() {
    if (isAdminDesa) {
      // Admin desa - reset hanya group, village_id tetap
      const villageId = document.getElementById('village_id').value;
      window.location.href = "/generations/cetak-generus?village_id=" + villageId;
    } else {
      // Admin daerah & superadmin - reset semua
      window.location.href = '/generations/cetak-generus';
    }
  }

  function generatePDF() {
    const villageId = document.getElementById('village_id').value;
    const groupId = document.getElementById('group_id').value;
    const generusCount = document.getElementById('generusCount').innerText;

    let confirmMessage = 'Apakah Anda yakin ingin mendownload';
    if (villageId) {
      // Untuk admin desa, tidak ada selectedOptions
      let villageName = '';

      if (isAdminDesa) {
        villageName = appData.userVillage;
      } else {
        villageName = document.getElementById('village_id').selectedOptions[0].text;
      }

      confirmMessage += ' data Generus dari ' + villageName;
      if (groupId) {
        const groupName = document.getElementById('group_id').selectedOptions[0].text;
        confirmMessage += ' - ' + groupName;
      }
    } else {
      confirmMessage += ' semua data Generus';
    }
    confirmMessage += ' sejumlah ' + generusCount + ' Generus?';

    Swal.fire({
      title: 'Konfirmasi Download',
      html: confirmMessage,
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Download',
      cancelButtonText: 'Batal',
    }).then(function(result) {
      if (result.isConfirmed) {
        let url = '/generations/generate-pdf';
        const params = [];
        if (villageId) params.push('village_id=' + villageId);
        if (groupId) params.push('group_id=' + groupId);
        if (params.length) url += '?' + params.join('&');

        window.open(url, '_blank');
      }
    });
  }

  function generateExcel() {
    const villageId = document.getElementById('village_id').value;
    const groupId = document.getElementById('group_id').value;
    const generusCount = document.getElementById('generusCount').innerText;

    let confirmMessage = 'Apakah Anda yakin ingin mendownload';
    if (villageId) {
      // Untuk admin desa, tidak ada selectedOptions
      let villageName = '';

      if (isAdminDesa) {
        villageName = appData.userVillage;
      } else {
        villageName = document.getElementById('village_id').selectedOptions[0].text;
      }

      confirmMessage += ' data Generus dari ' + villageName;
      if (groupId) {
        const groupName = document.getElementById('group_id').selectedOptions[0].text;
        confirmMessage += ' - ' + groupName;
      }
    } else {
      confirmMessage += ' semua data Generus';
    }
    confirmMessage += ' sejumlah ' + generusCount + ' Generus?';

    Swal.fire({
      title: 'Konfirmasi Download',
      html: confirmMessage,
      icon: 'question',
      showCancelButton: true,
      confirmButtonText: 'Download',
      cancelButtonText: 'Batal',
    }).then(function(result) {
      if (result.isConfirmed) {
        let url = '/generations/generate-excel';
        const params = [];
        if (villageId) params.push('village_id=' + villageId);
        if (groupId) params.push('group_id=' + groupId);
        if (params.length) url += '?' + params.join('&');

        window.open(url, '_blank');
      }
    });
  }
</script>