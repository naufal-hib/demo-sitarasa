<x-apps>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      {{ __('Data Munaqosyah Kelompok Contoh') }}
    </h2>
  </x-slot>

  <div class="py-12 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      <!-- Header Section -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6">
          <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">
                Data Munaqosyah
                @if($isHistorical)
                <span class="ml-2 px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded-full">HISTORICAL</span>
                @endif
              </h3>
              <div
                class="flex flex-col sm:flex-row sm:items-center sm:space-x-4 text-sm text-gray-600 dark:text-gray-400">
                <span><strong>Periode:</strong> Semester {{ $selectedSemester == '1' ? 'Ganjil' : 'Genap' }} Tahun
                  Ajaran
                  {{ $selectedTahunAjaran }}</span>
                @if($currentSession)
                <span><strong>Status:</strong>
                  <span
                    class="px-2 py-1 text-xs rounded-full
                {{ $currentSession->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                    {{ strtoupper($currentSession->status) }}
                  </span>
                </span>
                @if($currentSession->end_date)
                <span><strong>Batas Waktu:</strong> {{ $currentSession->end_date->format('d M Y H:i') }}</span>
                @endif
                @endif
              </div>
            </div>

            <!-- Controls -->
            <div class="mt-4 lg:mt-0 flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
              <!-- NEW: Historical Data Dropdown -->
              <div class="relative">
                <select onchange="changeSession(this.value)"
                  class="px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100 text-sm">
                  <option value="">📊 Pilih Periode Data</option>
                  <optgroup label="🟢 AKTIF">
                    @foreach($availableSessions->where('status', 'active') as $session)
                    <option value="{{ route('kurikulum.munaqosyah.index', ['session_id' => $session['id']]) }}"
                      {{ $currentSession && $currentSession->id == $session['id'] ? 'selected' : '' }}>
                      Semester {{ $session['semester'] }} - {{ $session['tahun_ajaran'] }}
                      ({{ $session['participant_count'] }} peserta)
                    </option>
                    @endforeach
                  </optgroup>
                  @if($availableSessions->where('status', 'ended')->count() > 0)
                  <optgroup label="📁 HISTORICAL">
                    @foreach($availableSessions->where('status', 'ended')->take(10) as $session)
                    <option value="{{ route('kurikulum.munaqosyah.index', ['session_id' => $session['id']]) }}"
                      {{ $currentSession && $currentSession->id == $session['id'] ? 'selected' : '' }}>
                      Semester {{ $session['semester'] }} - {{ $session['tahun_ajaran'] }}
                      ({{ $session['participant_count'] }} peserta)
                    </option>
                    @endforeach
                    @if($availableSessions->where('status', 'ended')->count() > 10)
                    <option disabled>... dan {{ $availableSessions->where('status', 'ended')->count() - 10 }} lainnya
                    </option>
                    @endif
                  </optgroup>
                  @endif
                </select>
              </div>

              @if($canManage)
              <a href="{{ route('kurikulum.munaqosyah.manage-session') }}"
                class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z">
                  </path>
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z">
                  </path>
                </svg>
                Kelola Session
              </a>
              @endif

              @if($currentSession)
              <button onclick="openPrintModal()"
                class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z">
                  </path>
                </svg>
                Cetak
              </button>
              @endif
            </div>
          </div>
        </div>
      </div>

      <!-- CONDITIONAL: Semester Tabs (hanya untuk current sessions, historical tidak ada tabs) -->
      @if(!$isHistorical)
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6">
          <div class="flex space-x-1">
            <a href="{{ route('kurikulum.munaqosyah.index', ['semester' => '1']) }}"
              class="px-4 py-2 rounded-lg font-medium text-sm transition {{ $selectedSemester == '1' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600' }}">
              Semester Ganjil
            </a>
            <a href="{{ route('kurikulum.munaqosyah.index', ['semester' => '2']) }}"
              class="px-4 py-2 rounded-lg font-medium text-sm transition {{ $selectedSemester == '2' ? 'bg-blue-600 text-white' : 'bg-gray-200 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-300 dark:hover:bg-gray-600' }}">
              Semester Genap
            </a>
          </div>
        </div>
      </div>
      @endif

      <!-- ENHANCED: Info Alert untuk Historical Data -->
      @if($isHistorical)
      <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4 mb-6">
        <div class="flex">
          <div class="flex-shrink-0">
            <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                clip-rule="evenodd"></path>
            </svg>
          </div>
          <div class="ml-3">
            <h3 class="text-sm font-medium text-yellow-800">
              Data Historical - {{ $selectedTahunAjaran }}
            </h3>
            <div class="mt-2 text-sm text-yellow-700">
              <p>Anda sedang melihat data munaqosyah historical. Data ini bersifat read-only dan tidak dapat diubah.</p>
            </div>
            <div class="mt-3">
              <a href="{{ route('kurikulum.munaqosyah.index') }}"
                class="text-sm font-medium text-yellow-800 hover:text-yellow-700 underline">
                ← Kembali ke data current
              </a>
            </div>
          </div>
        </div>
      </div>
      @endif



      <!-- Search & Filter -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6">
          <form method="GET" id="filterForm">
            <input type="hidden" name="semester" value="{{ $selectedSemester }}">

            <!-- BAGIAN 1: Search dan Tombol Filter (selalu terlihat) -->
            <div class="flex flex-col lg:flex-row lg:items-center lg:space-x-4 space-y-4 lg:space-y-0">
              <!-- Search -->
              <div class="flex-1">
                <input type="text" name="search" value="{{ request('search') }}"
                  placeholder="Cari nama Generus atau NIG..."
                  class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
              </div>

              <!-- Tombol Filter -->
              <button type="button" id="toggleFilter"
                class="px-4 py-2 bg-gray-600 text-white rounded-md hover:bg-gray-700 transition duration-150 ease-in-out flex items-center">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 2v-6.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z">
                  </path>
                </svg>
                <span id="filterText">Tampilkan Filter</span>
              </button>

              <!-- Tombol Apply Filter -->
              <button type="submit"
                class="px-6 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition duration-150 ease-in-out">
                Terapkan
              </button>
            </div>

            <!-- BAGIAN 2: Filter Options (disembunyikan secara default) -->
            <div id="filterOptions" class="hidden mt-4 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                <!-- Filter Desa -->
                @unless($filterLocks['locked_village_id'])
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Desa</label>
                  <select name="village_id" id="villageSelect"
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
                    <option value="">Semua Desa</option>
                    @foreach($villages as $village)
                    <option value="{{ $village->id }}" {{ request('village_id') == $village->id ? 'selected' : '' }}>
                      {{ $village->village }}
                    </option>
                    @endforeach
                  </select>
                </div>
                @endunless

                <!-- Filter Kelompok -->
                @unless($filterLocks['locked_group_id'])
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Kelompok</label>
                  <select name="group_id" id="groupSelect"
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
                    <option value="">Semua Kelompok</option>
                    @foreach($groups as $group)
                    <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                      {{ $group->group }}
                    </option>
                    @endforeach
                  </select>
                </div>
                @endunless

                <!-- Filter Jenjang -->
                <div>
                  <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Jenjang</label>
                  <select name="level_id"
                    class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
                    <option value="">Semua Jenjang</option>
                    @foreach($levels as $level)
                    <option value="{{ $level->id }}" {{ request('level_id') == $level->id ? 'selected' : '' }}>
                      {{ $level->level }}
                    </option>
                    @endforeach
                  </select>
                </div>

              </div>
            </div>

          </form>
        </div>
      </div>

      <!-- Results Table -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">
          @if($results->count() > 0)
          <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
              <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                  <th
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Nama Generus</th>
                  <th
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Jenjang</th>
                  <th
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Kelas Asli</th>
                  <th
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Penyesuaian</th>
                  <th
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Materi Munaqosyah</th>
                  <th
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">
                    Nilai</th>
                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                @foreach($results as $result)
                <tr>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="flex items-center">
                      <div>
                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                          {{ $result->generation->name }}
                        </div>
                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $result->generation->NIG }}</div>
                        <div class="text-xs text-gray-400">{{ $result->generation->village->village ?? '-' }} -
                          {{ $result->generation->group->group ?? '-' }}
                        </div>
                      </div>
                    </div>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ $result->generation->level->level ?? '-' }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ $result->generation->getActualClassDisplay() }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <span class="px-2 py-1 text-xs font-medium rounded-full {{ $result->adjustment_badge_color }}">
                      {{ $result->adjustment_status }}
                    </span>
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ $result->class_level_display }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap">
                    <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                      {{ number_format($result->average_score, 1) }}%
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2 dark:bg-gray-700">
                      <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $result->average_score }}%"></div>
                    </div>
                  </td>
                </tr>
                @endforeach
              </tbody>
            </table>
          </div>
          @else
          <!-- Empty State -->
          <div class="text-center py-12">
            <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
              </path>
            </svg>
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">Belum Ada Data Munaqosyah</h3>
            <p class="text-gray-600 dark:text-gray-400">
              @if($currentSession)
              Belum ada generus yang di-munaqosyah untuk semester ini.
              @else
              Session munaqosyah untuk semester ini belum dimulai.
              @endif
            </p>
          </div>
          @endif
        </div>
      </div>

    </div>
  </div>

  <!-- Print Modal -->
  <div id="printModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4">
      <div class="px-6 py-4">
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Cetak Hasil Munaqosyah</h3>
        <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
          Yakin ingin mencetak hasil munaqosyah untuk semester {{ $selectedSemester == '1' ? 'ganjil' : 'genap' }}?
        </p>
      </div>
      <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 flex justify-end space-x-2">
        <button onclick="closePrintModal()"
          class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-400 dark:hover:bg-gray-500 transition">
          Batal
        </button>
        <button onclick="confirmPrint()"
          class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 transition">
          Cetak
        </button>
      </div>
    </div>
  </div>

  <script>
    function openPrintModal() {
      document.getElementById('printModal').classList.remove('hidden');
      document.getElementById('printModal').classList.add('flex');
    }

    function closePrintModal() {
      document.getElementById('printModal').classList.add('hidden');
      document.getElementById('printModal').classList.remove('flex');
    }

    function confirmPrint() {
      const params = new URLSearchParams(window.location.search);
      params.set('semester', '{{ $selectedSemester }}');
      window.open('{{ route("kurikulum.munaqosyah.print") }}?' + params.toString(), '_blank');
      closePrintModal();
    }

    function changeSession(url) {
      if (url) {
        window.location.href = url;
      }
    }

    // JavaScript untuk Toggle Filter dan Cascade Dropdown
    document.addEventListener('DOMContentLoaded', function() {
      const toggleButton = document.getElementById('toggleFilter');
      const filterOptions = document.getElementById('filterOptions');
      const filterText = document.getElementById('filterText');
      const villageSelect = document.getElementById('villageSelect');
      const groupSelect = document.getElementById('groupSelect');

      // Cek apakah ada filter yang aktif saat load halaman
      const hasActiveFilters = checkActiveFilters();
      if (hasActiveFilters) {
        // Jika ada filter aktif, tampilkan filter options
        filterOptions.classList.remove('hidden');
        filterText.textContent = 'Sembunyikan Filter';
      }

      // Toggle Filter Options
      if (toggleButton && filterOptions) {
        toggleButton.addEventListener('click', function() {
          const isHidden = filterOptions.classList.contains('hidden');

          if (isHidden) {
            filterOptions.classList.remove('hidden');
            filterText.textContent = 'Sembunyikan Filter';
          } else {
            filterOptions.classList.add('hidden');
            filterText.textContent = 'Tampilkan Filter';
          }
        });
      }

      // Cascade Dropdown: Desa -> Kelompok
      if (villageSelect && groupSelect) {
        villageSelect.addEventListener('change', function() {
          const villageId = this.value;

          // Reset kelompok dropdown
          groupSelect.innerHTML = '<option value="">Semua Kelompok</option>';

          if (villageId) {
            // Show loading state
            groupSelect.innerHTML = '<option value="">Loading...</option>';

            // Fetch groups berdasarkan village_id
            fetch(`/get-groups/${villageId}`)
              .then(response => response.json())
              .then(data => {
                groupSelect.innerHTML = '<option value="">Semua Kelompok</option>';

                data.forEach(group => {
                  const option = document.createElement('option');
                  option.value = group.id;
                  option.textContent = group.group;
                  groupSelect.appendChild(option);
                });
              })
              .catch(error => {
                console.error('Error fetching groups:', error);
                groupSelect.innerHTML = '<option value="">Error loading kelompok</option>';
              });
          }
        });
      }

      // Helper function: Check apakah ada filter yang aktif
      function checkActiveFilters() {
        const urlParams = new URLSearchParams(window.location.search);
        return urlParams.has('village_id') ||
          urlParams.has('group_id') ||
          urlParams.has('level_id') ||
          urlParams.has('search');
      }
    });
  </script>

</x-apps>