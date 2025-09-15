<x-apps :title="$title">
  <div class="px-2 min-h-screen">
    <!-- Bagian Tabs -->
    <!-- Bagian Tabs -->
    <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
      <ul class="flex flex-wrap -mb-px text-sm font-medium text-center dark:text-white" id="tab-container">
        <li class="me-2">
          <button type="button" data-tab-target="#summary" class="inline-block p-4 border-b-2 rounded-t-lg"
            id="summary-tab" onclick="changeTab('summary')">
            Summary
          </button>
        </li>
        <li class="me-2">
          <button type="button" data-tab-target="#database"
            class="inline-block p-4 border-b-2 rounded-t-lg hover:text-gray-600 hover:border-gray-300 dark:hover:text-gray-300 "
            id="database-tab" onclick="changeTab('database')">
            Database
          </button>
        </li>
      </ul>
    </div>

    <!-- Tab Content -->
    <div id="tab-content">
      <!-- Tab Summary -->
      <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="summary">
        <!-- Informasi Desa -->
        <div class="bg-white dark:bg-gray-700 rounded-lg shadow p-6 mb-6">
          <h3 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-200">
            Informasi Desa {{ $villageName }}
          </h3>
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="p-3 bg-blue-50 dark:bg-gray-600 rounded-lg">
              <p class="text-sm text-gray-600 dark:text-gray-300">Total Kelompok</p>
              <p class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $groupCount }}</p>
            </div>
            <div class="p-3 bg-green-50 dark:bg-gray-600 rounded-lg">
              <p class="text-sm text-gray-600 dark:text-gray-300">Total Generus</p>
              <p class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $totalGenerus }}</p>
            </div>
          </div>
        </div>

        <!-- Tabel Summary -->
        <div class="bg-white dark:bg-gray-700 rounded-lg shadow p-6 mb-6">
          <h3 class="text-xl font-bold mb-4 text-gray-800 dark:text-gray-200">
            Distribusi Generus per Jenjang
          </h3>
          <div class="overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
              <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-600 dark:text-gray-400">
                <tr>
                  <th class="px-4 py-3">Jenjang</th>
                  <th class="px-4 py-3">L</th>
                  <th class="px-4 py-3">P</th>
                  <th class="px-4 py-3">Total</th>
                </tr>
              </thead>
              <tbody>
                @foreach($levelTotals as $level)
                <tr class="border-b dark:border-gray-600">
                  <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $level->jenjang }}</td>
                  <td class="px-4 py-3">{{ $level->L }}</td>
                  <td class="px-4 py-3">{{ $level->P }}</td>
                  <td class="px-4 py-3 font-bold">{{ $level->total }}</td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        </div>

        <!-- Grafik -->
        @include('generation.generus-sedesa.partials.charts')
      </div>

      <!-- Tab Database -->
      <div class="hidden p-4 rounded-lg bg-gray-50 dark:bg-gray-800" id="database">
        <div class="flex flex-col md:flex-row items-center justify-between mb-4">
          <h2 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-4 md:mb-0">
            Data Generus Desa {{ $villageName }}
          </h2>
          <x-primary-tag-a href="{{ route('generations.create.pengajuan-desa') }}" class="mb-4 md:mb-0">
            <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"
              aria-hidden="true">
              <path clip-rule="evenodd" fill-rule="evenodd"
                d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
            </svg>
            Ajukan Tambah
          </x-primary-tag-a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-3 mb-4">
          <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari Nama/NIG"
            class="filter-input bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
            id="searchInput">

          <select name="group" id="groupSelect"
            class="filter-select bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
            <option value="">Semua Kelompok</option>
            @foreach($groups as $g)
            <option value="{{ $g->id }}" {{ request('group') == $g->id ? 'selected' : '' }}>
              {{ $g->group }}
            </option>
            @endforeach
          </select>

          <select name="level" id="levelSelect"
            class="filter-select bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
            <option value="">Semua Jenjang</option>
            @foreach($levels as $level)
            <option value="{{ $level->id }}" {{ request('level') == $level->id ? 'selected' : '' }}>
              {{ $level->level }}
            </option>
            @endforeach
          </select>
        </div>
        <div class="bg-white dark:bg-gray-800 mt-1 relative shadow-md sm:rounded-lg overflow-hidden">
          <div class="w-full">
            {{-- Mobile View --}}
            <div class="block lg:hidden">
              @foreach ($generations as $index => $generation)
              <div class="generus-row cursor-pointer p-4 mb-3 rounded-lg 
         @if($index % 2 == 0) bg-gray-50 dark:bg-gray-800 @else bg-white dark:bg-gray-700 @endif"
                data-id="{{ $generation->uuid }}" data-name="{{ $generation->name }}" data-nig="{{ $generation->NIG }}">
                <div class="flex justify-between items-center">
                  <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white">{{ $generation->name }}</h3>
                    <p class="text-sm text-gray-500 dark:text-gray-300">{{ $generation->NIG }}</p>
                  </div>
                  <span class="text-sm text-gray-500 dark:text-gray-400">{{ $generation->group->group }}</span>
                </div>
                <div class="mt-2 text-sm text-gray-500 dark:text-gray-400">
                  Jenjang: {{ $generation->level->level }}
                </div>
              </div>
              @endforeach

              <div class="p-4">
                {{ $generations->appends(request()->except('page'))->links() }}
              </div>
            </div>

            {{-- Desktop View --}}
            <div class="hidden lg:block overflow-x-auto">
              <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                  <tr>
                    <th class="px-4 py-3">No</th>
                    <th class="px-4 py-3">Nama</th>
                    <th class="px-4 py-3">NIG</th>
                    <th class="px-4 py-3">Kelompok</th>
                    <th class="px-4 py-3">Jenjang</th>
                  </tr>
                </thead>
                <tbody>
                  @foreach ($generations as $index => $generation)
                  <tr class="border-b dark:border-gray-700 cursor-pointer generus-row 
                @if($index % 2 == 0) bg-gray-50 dark:bg-gray-800 @else bg-white dark:bg-gray-700 @endif"
                    data-id="{{ $generation->uuid }}" data-name="{{ $generation->name }}"
                    data-nig="{{ $generation->NIG }}">
                    <td class="px-4 py-3">{{ $generations->firstItem() + $index }}</td>
                    <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">{{ $generation->name }}</td>
                    <td class="px-4 py-3">{{ $generation->NIG }}</td>
                    <td class="px-4 py-3">{{ $generation->group->group }}</td>
                    <td class="px-4 py-3">{{ $generation->level->level }}</td>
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
    </div>
  </div>

  <!-- Action Modal - Versi yang Diperbaiki -->
  <div id="actionModal" class="hidden fixed inset-0 bg-black bg-opacity-50 z-50 flex items-center justify-center">
    <div class="relative mx-auto p-5 w-80 bg-white rounded-lg shadow dark:bg-gray-800">
      <div class="mt-3 text-center">
        <h3 class="text-lg font-medium text-gray-900 dark:text-white" id="modalName"></h3>
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1" id="modalNIG"></p>

        <div class="mt-4 flex justify-center space-x-3">
          <a id="detailLink" class="px-4 py-2 rounded-md hover:opacity-90 transition-opacity"
            style="background-color: #2563eb; color: white;">
            Detail
          </a>
          <a id="editLink" class="px-4 py-2 rounded-md hover:opacity-90 transition-opacity"
            style="background-color: #16a34a; color: white;">
            Edit
          </a>
          <button onclick="closeModal()" class="px-4 py-2 rounded-md hover:opacity-90 transition-opacity"
            style="background-color: #4b5563; color: white;">
            Batal
          </button>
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
  // Auto Submit Filter
  document.querySelectorAll('.filter-select, #searchInput').forEach(element => {
    element.addEventListener('change', function() {
      submitFilterForm();
    });
  });

  document.getElementById('searchInput').addEventListener('keyup', function(e) {
    if (e.key === 'Enter') submitFilterForm();
  });

  function submitFilterForm() {
    const params = new URLSearchParams({
      search: document.getElementById('searchInput').value,
      group: document.getElementById('groupSelect').value,
      level: document.getElementById('levelSelect').value
    });
    window.location.href = `{{ route('sedesa.index') }}?${params.toString()}`;
  }

  // Modal Handling
  document.querySelectorAll('.generus-row').forEach(row => {
    row.addEventListener('click', function() {
      const uuid = this.dataset.id;
      const name = this.dataset.name;
      const nig = this.dataset.nig;

      document.getElementById('modalName').textContent = name;
      document.getElementById('modalNIG').textContent = `NIG: ${nig}`;

      // Ambil current query parameters
      const urlParams = new URLSearchParams(window.location.search);
      const queryString = urlParams.toString();

      // Update link dengan query parameters
      document.getElementById('detailLink').href = `/generations/sedesa/${uuid}`;
      document.getElementById('editLink').href =
        `/generations/${uuid}/pengajuan-desa${queryString ? '?' + queryString : ''}`;

      document.getElementById('actionModal').classList.remove('hidden');
    });
  });

  function closeModal() {
    document.getElementById('actionModal').classList.add('hidden');
  }
</script>

<script>
  // Fungsi untuk mengubah tab dan menyimpan ke URL
  function changeTab(tabName) {
    const params = new URLSearchParams(window.location.search);
    params.set('tab', tabName);

    // Simpan parameter lain yang mungkin ada (seperti page, search, dll)
    const page = params.get('page');
    const search = params.get('search');
    const group = params.get('group');
    const level = params.get('level');

    window.history.replaceState({}, '', `${window.location.pathname}?${params.toString()}`);
    activateTab(tabName);

    // Perbaiki link pagination setelah tab diaktifkan
    setTimeout(fixPaginationLinks, 50, tabName);
  }

  // Fungsi untuk mengaktifkan tab berdasarkan parameter URL
  function activateTab(tabName) {
    const tabs = document.querySelectorAll('[data-tab-target]');
    const tabContents = document.querySelectorAll('#tab-content > div');

    // Sembunyikan semua tab content
    tabContents.forEach(content => content.classList.add('hidden'));

    // Hapus style aktif dari semua tab
    tabs.forEach(tab => tab.classList.remove('border-blue-600', 'text-blue-600', 'dark:text-blue-500',
      'dark:border-blue-500'));

    // Tampilkan tab content yang dipilih
    const targetTab = document.querySelector(`[data-tab-target="#${tabName}"]`);
    const targetContent = document.querySelector(`#${tabName}`);

    if (targetTab && targetContent) {
      targetTab.classList.add('border-blue-600', 'text-blue-600', 'dark:text-blue-500', 'dark:border-blue-500');
      targetContent.classList.remove('hidden');
    }
  }

  // Fungsi untuk memperbaiki link pagination
  function fixPaginationLinks(activeTab) {
    // Jika tidak ada parameter activeTab, ambil dari tab yang aktif saat ini
    if (!activeTab) {
      activeTab = document.querySelector('[data-tab-target].border-blue-600')?.getAttribute('data-tab-target')?.substring(
        1) || 'summary';
    }

    // Perbaiki semua link pagination di kedua tab
    document.querySelectorAll('a[href*="page="]').forEach(link => {
      const url = new URL(link.href, window.location.origin);
      const searchParams = new URLSearchParams(url.search);

      // Pastikan tab parameter selalu ada dan sesuai dengan tab aktif
      searchParams.set('tab', activeTab);
      url.search = searchParams.toString();
      link.href = url.toString();
    });
  }

  // Saat halaman dimuat
  document.addEventListener('DOMContentLoaded', function() {
    const urlParams = new URLSearchParams(window.location.search);
    const activeTab = urlParams.get('tab') || 'summary'; // Default ke 'summary' jika tidak ada parameter

    // Aktifkan tab sesuai parameter
    activateTab(activeTab);

    // Perbaiki link pagination
    fixPaginationLinks(activeTab);
  });

  // Auto Submit Filter dengan menyertakan parameter tab
  document.querySelectorAll('.filter-select, #searchInput').forEach(element => {
    element.addEventListener('change', function() {
      submitFilterForm();
    });
  });

  document.getElementById('searchInput').addEventListener('keyup', function(e) {
    if (e.key === 'Enter') submitFilterForm();
  });

  function submitFilterForm() {
    // Ambil tab aktif saat ini
    const activeTab = document.querySelector('[data-tab-target].border-blue-600')?.getAttribute('data-tab-target')
      ?.substring(1) || 'database';

    const params = new URLSearchParams({
      search: document.getElementById('searchInput').value,
      group: document.getElementById('groupSelect').value,
      level: document.getElementById('levelSelect').value,
      tab: activeTab // Gunakan tab yang sedang aktif, atau 'database' jika filtering
    });
    window.location.href = `{{ route('sedesa.index') }}?${params.toString()}`;
  }
</script>