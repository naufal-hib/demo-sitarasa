<x-apps>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      {{ __('Pencapaian Generus - Kurikulum') }}
    </h2>
  </x-slot>

  <div class="py-12 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 text-gray-900 dark:text-gray-100">

          <!-- Search & Filter -->
          <div class="mb-6">
            <div class="flex flex-col lg:flex-row gap-4 items-start lg:items-center justify-between">

              <!-- Search Section -->
              <div class="flex-1 max-w-md">
                <form method="GET" action="{{ route('kurikulum.pencapaian-generus.index') }}" id="searchForm">
                  <div class="relative">
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau NIG..."
                      class="w-full pl-10 pr-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                      <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                      </svg>
                    </div>
                  </div>

                  <!-- Hidden inputs untuk mempertahankan filter saat search -->
                  <input type="hidden" name="village_id" value="{{ request('village_id') }}">
                  <input type="hidden" name="group_id" value="{{ request('group_id') }}">
                  <input type="hidden" name="level_id" value="{{ request('level_id') }}">
                  <!-- TAMBAHAN: Hidden input untuk per_page -->
                  <input type="hidden" name="per_page" value="{{ request('per_page', 10) }}">
                </form>
              </div>

              <!-- Filter Toggle -->
              <div class="flex gap-2">
                <button type="button" onclick="toggleFilters()"
                  class="inline-flex items-center px-3 py-1.5 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 focus:bg-gray-700 active:bg-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 dark:focus:ring-offset-gray-800 transition ease-in-out duration-150">
                  <svg class="w-3 h-3 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z">
                    </path>
                  </svg>
                  Filter
                </button>
              </div>
            </div>

            <!-- Filter Section (Hidden by default) -->
            <!-- Filter Section (Hidden by default) - UKURAN LEBIH KOMPAK -->
            <div id="filterSection" class="hidden mt-3 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
              <form method="GET" action="{{ route('kurikulum.pencapaian-generus.index') }}" id="filter-form">
                <!-- PERTAHANKAN SEARCH DALAM FILTER -->
                <input type="hidden" name="search" value="{{ request('search') }}">
                <!-- PERTAHANKAN PER_PAGE DALAM FILTER -->
                <input type="hidden" name="per_page" value="{{ request('per_page', 10) }}">

                <div class="grid grid-cols-1 md:grid-cols-4 gap-3 items-end">
                  <!-- Filter Desa -->
                  <div>
                    <label for="village_id" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">
                      Desa
                    </label>
                    <select name="village_id" id="village_id"
                      class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white"
                      {{ $filterLocks['village_locked'] ? 'disabled' : '' }}>
                      <option value="">Semua Desa</option>
                      @foreach($villages as $village)
                      <option value="{{ $village->id }}" {{ request('village_id') == $village->id ? 'selected' : '' }}>
                        {{ $village->village }}
                      </option>
                      @endforeach
                    </select>
                  </div>

                  <!-- Filter Kelompok - DINAMIS BERDASARKAN DESA -->
                  <div>
                    <label for="group_id" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">
                      Kelompok
                    </label>
                    <select name="group_id" id="group_id"
                      class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white"
                      {{ $filterLocks['group_locked'] ? 'disabled' : '' }}>
                      <option value="">Semua Kelompok</option>
                      @foreach($groups as $group)
                      <option value="{{ $group->id }}" {{ request('group_id') == $group->id ? 'selected' : '' }}>
                        {{ $group->group }}
                      </option>
                      @endforeach
                    </select>
                  </div>

                  <!-- Filter Jenjang -->
                  <div>
                    <label for="level_id" class="block text-xs font-medium text-gray-700 dark:text-gray-300 mb-1">
                      Jenjang
                    </label>
                    <select name="level_id" id="level_id"
                      class="w-full px-2 py-1.5 text-sm border border-gray-300 rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                      <option value="">Semua Jenjang</option>
                      @foreach($levels as $level)
                      <option value="{{ $level->id }}" {{ request('level_id') == $level->id ? 'selected' : '' }}>
                        {{ $level->level }}
                      </option>
                      @endforeach
                    </select>
                  </div>

                  <!-- Button Terapkan Filter -->
                  <div class="flex items-end">
                    <button type="submit"
                      class="w-full px-3 py-1.5 text-sm bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:ring-2 focus:ring-blue-500">
                      Terapkan Filter
                    </button>
                  </div>
                </div>
              </form>
            </div>
          </div>

          <!-- Results Info & Per Page Selection -->
          <div class="mb-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div class="text-xs text-gray-600 dark:text-gray-400">
              Menampilkan {{ $generations->count() }} dari {{ $generations->total() }} generus
              @if(request('search'))
              untuk pencarian "{{ request('search') }}"
              @endif
            </div>

            <!-- TAMBAHAN: Per Page Selection - UKURAN KOMPAK -->
            <div class="flex items-center space-x-2">
              <label for="per_page" class="text-xs text-gray-600 dark:text-gray-400">Tampilkan:</label>
              <select name="per_page" id="per_page" onchange="changePerPage()"
                class="px-2 py-1 text-xs border border-gray-300 rounded focus:ring-2 focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white">
                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                <option value="75" {{ request('per_page') == 75 ? 'selected' : '' }}>75</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
              </select>
              <span class="text-xs text-gray-600 dark:text-gray-400">per halaman</span>
            </div>
          </div>

          <!-- PERBAIKAN TAMPILAN MOBILE: Table Generus -->
          <div class="overflow-x-auto">
            <!-- Desktop Table -->
            <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700 hidden md:table">
              <thead class="bg-gray-50 dark:bg-gray-700">
                <tr>
                  <th
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    No
                  </th>
                  <th
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    NIG
                  </th>
                  <th
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    Nama
                  </th>
                  <th
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    Jenjang
                  </th>
                  <th
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    Desa
                  </th>
                  <th
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    Kelompok
                  </th>
                  <th
                    class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    Status
                  </th>

                  {{-- TAMBAHAN: Kolom Munaqosyah jika ada session aktif --}}
                  @if($activeMunaqosyahSessions->isNotEmpty())
                  <th
                    class="px-3 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                    <div class="text-center">
                      <div class="text-xs font-semibold">{{ $currentTahunAjaran }}</div>
                      <div class="flex text-xs border-t border-gray-300 dark:border-gray-600 mt-1 pt-1">
                        @if($activeMunaqosyahSessions->where('semester', '1')->isNotEmpty())
                        <div class="flex-1 text-center border-r border-gray-300 dark:border-gray-600">SMT 1</div>
                        @endif
                        @if($activeMunaqosyahSessions->where('semester', '2')->isNotEmpty())
                        <div class="flex-1 text-center">SMT 2</div>
                        @endif
                      </div>
                    </div>
                  </th>
                  @endif

                </tr>
              </thead>
              <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
                @forelse($generations as $index => $generation)
                <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer"
                  onclick="openModal('{{ $generation->uuid }}')">

                  {{-- EXISTING COLUMNS - TIDAK BERUBAH --}}
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ $generations->firstItem() + $index }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-blue-600 dark:text-blue-400">
                    {{ $generation->NIG }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ $generation->name }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ $generation->level->level ?? '-' }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ $generation->village->village ?? '-' }}
                  </td>
                  <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                    {{ $generation->group->group ?? '-' }}
                  </td>

                  {{-- EXISTING STATUS COLUMN - TIDAK BERUBAH --}}
                  <td class="px-6 py-4 whitespace-nowrap">
                    @php
                    $statusClass = 'bg-gray-100 text-gray-800 dark:bg-gray-800 dark:text-gray-100';

                    if ($generation->status && $generation->status->status && $generation->status->ket_status) {
                    if (strpos($generation->status->ket_status, 'Sekolah') !== false) {
                    $statusClass = 'bg-blue-100 text-blue-800 dark:bg-blue-800 dark:text-blue-100';
                    } elseif (strpos($generation->status->ket_status, 'Kerja') !== false) {
                    $statusClass = 'bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100';
                    }
                    }
                    @endphp

                    <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full {{ $statusClass }}">
                      {{ $generation->status->status ?? 'Tidak Ada' }}
                      @if($generation->status && $generation->status->ket_status)
                      <br><span class="text-xs">({{ $generation->status->ket_status }})</span>
                      @endif
                    </span>
                  </td>

                  {{-- TAMBAHAN: Kolom Status Munaqosyah --}}
                  @if($activeMunaqosyahSessions->isNotEmpty())
                  <td class="px-3 py-4 whitespace-nowrap text-center text-sm">
                    <div class="flex">
                      @if($activeMunaqosyahSessions->where('semester', '1')->isNotEmpty())
                      <div class="flex-1 text-center border-r border-gray-200 dark:border-gray-600">
                        @if(isset($munaqosyahResults[$generation->id][1]))
                        <span class="text-green-600 text-lg">✅</span>
                        @else
                        <span class="text-gray-400">-</span>
                        @endif
                      </div>
                      @endif
                      @if($activeMunaqosyahSessions->where('semester', '2')->isNotEmpty())
                      <div class="flex-1 text-center">
                        @if(isset($munaqosyahResults[$generation->id][2]))
                        <span class="text-green-600 text-lg">✅</span>
                        @else
                        <span class="text-gray-400">-</span>
                        @endif
                      </div>
                      @endif
                    </div>
                  </td>
                  @endif

                </tr>
                @empty
                <tr>
                  <td colspan="{{ $activeMunaqosyahSessions->isNotEmpty() ? '8' : '7' }}"
                    class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400 text-center">
                    @if(request('search') || request('village_id') || request('group_id') || request('level_id'))
                    Tidak ada generus yang sesuai dengan filter.
                    @else
                    Belum ada data generus.
                    @endif
                  </td>
                </tr>
                @endforelse
              </tbody>
            </table>

            <!-- MOBILE RESPONSIVE: Card Layout untuk Mobile -->
            <div class="md:hidden space-y-4">
              @forelse($generations as $index => $generation)
              <div
                class="bg-white dark:bg-gray-700 rounded-lg shadow-sm border border-gray-200 dark:border-gray-600 p-4 cursor-pointer hover:shadow-md transition-shadow"
                onclick="openModal('{{ $generation->uuid }}')">
                <div class="flex justify-between items-start mb-2">
                  <div class="flex-1">
                    <h3 class="text-sm font-semibold text-gray-900 dark:text-gray-100 truncate">{{ $generation->name }}
                    </h3>
                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ $generation->NIG }}</p>
                  </div>
                  <span class="text-xs bg-gray-100 dark:bg-gray-600 text-gray-800 dark:text-gray-200 px-2 py-1 rounded">
                    #{{ $generations->firstItem() + $index }}
                  </span>
                </div>

                <div class="grid grid-cols-2 gap-2 text-xs">
                  <div>
                    <span class="text-gray-500 dark:text-gray-400">Jenjang:</span>
                    <span class="text-gray-900 dark:text-gray-100">{{ $generation->level->level ?? '-' }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500 dark:text-gray-400">Desa:</span>
                    <span class="text-gray-900 dark:text-gray-100">{{ $generation->village->village ?? '-' }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500 dark:text-gray-400">Kelompok:</span>
                    <span class="text-gray-900 dark:text-gray-100">{{ $generation->group->group ?? '-' }}</span>
                  </div>
                  <div>
                    <span class="text-gray-500 dark:text-gray-400">Status:</span>
                    <span class="text-gray-900 dark:text-gray-100">{{ $generation->status->status ?? '-' }}</span>
                  </div>
                </div>

                @if($generation->status && $generation->status->ket_status)
                <div class="mt-2 pt-2 border-t border-gray-200 dark:border-gray-600">
                  <span class="text-xs text-gray-500 dark:text-gray-400">Keterangan:</span>
                  <span class="text-xs text-gray-900 dark:text-gray-100">{{ $generation->status->ket_status }}</span>
                </div>
                @endif

                {{-- TAMBAHAN: Status Munaqosyah untuk Mobile --}}
                @if($activeMunaqosyahSessions->isNotEmpty())
                <div class="mt-2 pt-2 border-t border-gray-200 dark:border-gray-600">
                  <div class="flex items-center justify-between">
                    <span class="text-xs text-gray-500 dark:text-gray-400">Munaqosyah {{ $currentTahunAjaran }}:</span>
                    <div class="flex items-center space-x-3">
                      @if($activeMunaqosyahSessions->where('semester', '1')->isNotEmpty())
                      <div class="flex items-center space-x-1">
                        <span class="text-xs text-gray-600 dark:text-gray-400">SMT1:</span>
                        @if(isset($munaqosyahResults[$generation->id][1]))
                        <span class="text-green-600 text-sm">✅</span>
                        @else
                        <span class="text-gray-400 text-sm">-</span>
                        @endif
                      </div>
                      @endif
                      @if($activeMunaqosyahSessions->where('semester', '2')->isNotEmpty())
                      <div class="flex items-center space-x-1">
                        <span class="text-xs text-gray-600 dark:text-gray-400">SMT2:</span>
                        @if(isset($munaqosyahResults[$generation->id][2]))
                        <span class="text-green-600 text-sm">✅</span>
                        @else
                        <span class="text-gray-400 text-sm">-</span>
                        @endif
                      </div>
                      @endif
                    </div>
                  </div>
                </div>
                @endif

              </div>
              @empty
              <div class="text-center py-8">
                <svg class="mx-auto h-12 w-12 text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p class="text-gray-500 dark:text-gray-400">
                  @if(request('search') || request('village_id') || request('group_id') || request('level_id'))
                  Tidak ada generus yang sesuai dengan filter.
                  @else
                  Belum ada data generus.
                  @endif
                </p>
              </div>
              @endforelse
            </div>
          </div>

          <!-- PERBAIKAN PAGINATION: Dengan appends untuk mempertahankan filter -->
          @if($generations->hasPages())
          <div class="mt-6">
            {{ $generations->appends([
                'search' => request('search'),
                'village_id' => request('village_id'), 
                'group_id' => request('group_id'),
                'level_id' => request('level_id'),
                'per_page' => request('per_page', 10)
            ])->links() }}
          </div>
          @endif

        </div>
      </div>
    </div>
  </div>

  <!-- Modal Pilihan - FIXED POSITIONING -->
  <div id="optionModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50">
    <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
      <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" onclick="closeModal()"></div>

      <!-- This element is to trick the browser into centering the modal contents. -->
      <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

      <!-- Modal Content -->
      <div
        class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-md sm:w-full">
        <div class="px-6 py-4">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">
              Pilih Menu
            </h3>
            <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600 focus:outline-none">
              <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
              </svg>
            </button>
          </div>

          <div class="mb-4">
            <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">
              Pilih menu yang ingin diakses untuk generus ini.
            </p>

            <!-- Pencapaian Generus Button -->
            <div class="mb-3">
              <button onclick="goToPencapaian()"
                class="w-full flex items-center justify-center px-4 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition duration-200">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                Pencapaian Generus
              </button>
            </div>

            <!-- Munaqosyah Buttons -->
            <div class="space-y-2">
              <button id="smt1-btn" onclick="goToMunaqosyah(1)"
                class="w-full flex items-center justify-center px-4 py-3 bg-gray-400 text-white rounded-lg cursor-not-allowed transition duration-200"
                disabled>
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                  </path>
                </svg>
                <span id="smt1-icon" class="mr-2">🔒</span> Munaqosyah SMT 1 (Terkunci)
              </button>

              <button id="smt2-btn" onclick="goToMunaqosyah(2)"
                class="w-full flex items-center justify-center px-4 py-3 bg-gray-400 text-white rounded-lg cursor-not-allowed transition duration-200"
                disabled>
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                  </path>
                </svg>
                <span id="smt2-icon" class="mr-2">🔒</span> Munaqosyah SMT 2 (Terkunci)
              </button>
            </div>
          </div>

          <!-- Cancel Button -->
          <div class="mt-6 flex justify-end">
            <button onclick="closeModal()"
              class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gray-400 dark:hover:bg-gray-500 transition duration-200">
              Batal
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // Modal variables
    let selectedGenerationId = null;

    // PERBAIKAN: Filter Functions dengan dynamic group loading
    document.addEventListener('DOMContentLoaded', function() {
      // PERBAIKAN: Dynamic Group Filter berdasarkan Desa
      const villageSelect = document.querySelector('select[name="village_id"]');
      const groupSelect = document.querySelector('select[name="group_id"]');

      if (villageSelect && groupSelect) {
        villageSelect.addEventListener('change', function() {
          const villageId = this.value;

          // Clear current group options
          groupSelect.innerHTML = '<option value="">Semua Kelompok</option>';

          if (villageId) {
            // Fetch groups for selected village
            fetch(`/get-groups/${villageId}`)
              .then(response => response.json())
              .then(data => {
                data.forEach(group => {
                  const option = document.createElement('option');
                  option.value = group.id;
                  option.textContent = group.group;
                  groupSelect.appendChild(option);
                });
              })
              .catch(error => console.error('Error loading groups:', error));
          }
        });
      }
    });

    // PERBAIKAN: Function untuk toggle filter
    function toggleFilters() {
      const filterSection = document.getElementById('filterSection');
      if (filterSection.classList.contains('hidden')) {
        filterSection.classList.remove('hidden');
      } else {
        filterSection.classList.add('hidden');
      }
    }

    // TAMBAHAN: Function untuk change per page
    function changePerPage() {
      const perPage = document.getElementById('per_page').value;
      const currentUrl = new URL(window.location.href);
      currentUrl.searchParams.set('per_page', perPage);
      currentUrl.searchParams.delete('page'); // Reset ke halaman 1
      window.location.href = currentUrl.toString();
    }

    // Modal functions (PERTAHANKAN YANG EXISTING)
    function openModal(generationId) {
      selectedGenerationId = generationId;
      document.getElementById('optionModal').classList.remove('hidden');

      // Check munaqosyah status for this generation
      checkMunaqosyahStatus();
    }

    function closeModal() {
      document.getElementById('optionModal').classList.add('hidden');
      selectedGenerationId = null;
    }

    function goToPencapaian() {
      if (selectedGenerationId) {
        window.location.href = `/kurikulum/pencapaian-generus/${selectedGenerationId}`;
      }
    }

    function goToMunaqosyah(semester) {
      if (selectedGenerationId) {
        window.location.href = `/kurikulum/munaqosyah/${selectedGenerationId}/start?semester=${semester}`;
      }
    }

    function checkMunaqosyahStatus() {
      // Fetch munaqosyah status dan update buttons accordingly
      fetch('/kurikulum/munaqosyah/check-status')
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            updateMunaqosyahButtons(data.sessions);
          }
        })
        .catch(error => {
          console.error('Error checking munaqosyah status:', error);
        });
    }

    function updateMunaqosyahButtons(sessions) {
      const smt1Btn = document.getElementById('smt1-btn');
      const smt2Btn = document.getElementById('smt2-btn');
      const smt1Icon = document.getElementById('smt1-icon');
      const smt2Icon = document.getElementById('smt2-icon');

      // Update SMT 1 button
      if (sessions.semester_1.active) {
        smt1Btn.disabled = false;
        smt1Btn.classList.remove('bg-gray-400', 'cursor-not-allowed');
        smt1Btn.classList.add('bg-green-600', 'hover:bg-green-700');
        smt1Icon.textContent = '✓';
        smt1Btn.innerHTML = smt1Btn.innerHTML.replace('(Terkunci)', '(Tersedia)');
      } else {
        // Pastikan button tetap disabled jika tidak aktif
        smt1Btn.disabled = true;
        smt1Btn.classList.remove('bg-green-600', 'hover:bg-green-700');
        smt1Btn.classList.add('bg-gray-400', 'cursor-not-allowed');
        smt1Icon.textContent = '🔒';
        smt1Btn.innerHTML = smt1Btn.innerHTML.replace('(Tersedia)', '(Terkunci)');
      }

      // Update SMT 2 button
      if (sessions.semester_2.active) {
        smt2Btn.disabled = false;
        smt2Btn.classList.remove('bg-gray-400', 'cursor-not-allowed');
        smt2Btn.classList.add('bg-green-600', 'hover:bg-green-700');
        smt2Icon.textContent = '✓';
        smt2Btn.innerHTML = smt2Btn.innerHTML.replace('(Terkunci)', '(Tersedia)');
      } else {
        // Pastikan button tetap disabled jika tidak aktif
        smt2Btn.disabled = true;
        smt2Btn.classList.remove('bg-green-600', 'hover:bg-green-700');
        smt2Btn.classList.add('bg-gray-400', 'cursor-not-allowed');
        smt2Icon.textContent = '🔒';
        smt2Btn.innerHTML = smt2Btn.innerHTML.replace('(Tersedia)', '(Terkunci)');
      }
    }
  </script>
</x-apps>