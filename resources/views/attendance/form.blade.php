<x-apps>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Absensi {{ $session->activityType->name }}
    </h2>
  </x-slot>

  <!-- Tambahkan data attributes untuk village_id dan level -->
  <div class="py-12 min-h-screen" data-activity-type-id="{{ $session->activityType->id }}"
    data-activity-level="{{ $session->activityType->level }}"
    data-activity-village-id="{{ $session->activityType->village_id ?? '' }}" data-session-id="{{ $session->id }}">

    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6 border-b border-gray-200">

          <!-- Info Kegiatan -->
          @if($session->activityType->level === 'desa')
          <div class="mb-4 p-4 bg-blue-50 dark:bg-blue-900/20 rounded-lg">
            <p class="text-sm text-blue-800 dark:text-blue-200">
              <i class="fas fa-info-circle mr-2"></i>
              Kegiatan Desa: {{ $session->activityType->village->village ?? 'Unknown' }} - Hanya generus dari desa ini
              yang dapat melakukan absensi.
            </p>
          </div>
          @endif

          <!-- QR Scanner Section -->
          <div id="qr-content" class="space-y-6">
            <div class="flex justify-center">
              <div id="reader" class="w-full max-w-md aspect-square border-2 border-gray-300 rounded-lg overflow:auto">
              </div>
            </div>
          </div>

          <!-- Manual Input Section -->
          <div class="mb-8">
            <form id="attendanceForm" class="space-y-4">
              @csrf
              <div>
                <x-input-label for="nig" value="Nomor Induk Generus (NIG)" />
                <x-text-input id="nig" type="text" name="nig" class="mt-1 block w-full" required autofocus />
                <p class="text-xs text-gray-500 mt-1">Scan barcode atau ketik NIG kemudian tekan Enter</p>
                <div id="error-message" class="text-red-500 text-sm mt-1 hidden"></div>
              </div>
              <x-primary-button type="submit">
                Absensi
              </x-primary-button>
              <!-- Tombol Search by Name -->
              <x-secondary-button type="button" data-modal-target="searchModal" data-modal-toggle="searchModal"
                class="ml-2">
                Search by Name
              </x-secondary-button>
            </form>
          </div>

          <!-- Tabel Kehadiran dengan Fullscreen Support -->
          <div class="mt-6" id="attendance-section">
            <div class="flex justify-between items-center mb-4">
              <h3 class="text-lg font-medium dark:text-gray-200">Daftar Kehadiran</h3>
              <div class="flex space-x-2">
                <!-- Tombol Fullscreen -->
                <button id="fullscreen-btn" onclick="toggleFullscreen()"
                  class="flex items-center px-3 py-2 bg-purple-500 text-white rounded-md hover:bg-purple-600 transition-colors">
                  <svg id="fullscreen-icon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />
                  </svg>
                  <span id="fullscreen-text">Fullscreen</span>
                </button>

                <button onclick="location.reload()"
                  class="flex items-center px-3 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                  </svg>
                </button>
              </div>
            </div>

            <!-- Fullscreen Container -->
            <div id="fullscreen-container" class="fullscreen-content">

              <!-- Fullscreen Overlay untuk SweetAlert dan Modal -->
              <div id="fullscreen-overlay" class="fixed inset-0 z-50 hidden pointer-events-none">
                <!-- SweetAlert akan di-append di sini saat fullscreen -->
              </div>

              <!-- Statistics Cards (Hidden di normal mode, visible di fullscreen) -->
              <div id="fullscreen-stats" class="hidden grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
                  <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Total Peserta</p>
                  <p id="stat-total" class="text-2xl font-bold text-gray-900 dark:text-gray-100">0</p>
                </div>
                <div class="bg-green-50 dark:bg-green-900/30 rounded-lg shadow-md p-4">
                  <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Hadir</p>
                  <p id="stat-hadir" class="text-2xl font-bold text-green-700 dark:text-green-300">0</p>
                </div>
                <div class="bg-yellow-50 dark:bg-yellow-900/30 rounded-lg shadow-md p-4">
                  <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Izin</p>
                  <p id="stat-izin" class="text-2xl font-bold text-yellow-700 dark:text-yellow-300">0</p>
                </div>
                <div class="bg-red-50 dark:bg-red-900/30 rounded-lg shadow-md p-4">
                  <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Alfa</p>
                  <p id="stat-alfa" class="text-2xl font-bold text-red-700 dark:text-red-300">0</p>
                </div>
              </div>

              <!-- Quick Input untuk Fullscreen Mode -->
              <div id="fullscreen-input" class="hidden mb-6 bg-gray-50 dark:bg-gray-700 p-4 rounded-lg">
                <div class="flex space-x-4 items-end">
                  <div class="flex-grow">
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-200 mb-2">Quick Input
                      NIG</label>
                    <input type="text" id="fullscreen-nig"
                      class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-600 dark:border-gray-500 dark:text-white"
                      placeholder="Scan atau ketik NIG..." autofocus>
                  </div>
                  <div class="flex space-x-2">
                    <button onclick="submitFullscreenAttendance('hadir')"
                      class="px-4 py-2 bg-green-500 text-white rounded-md hover:bg-green-600">
                      Hadir
                    </button>
                    <button onclick="submitFullscreenAttendance('izin')"
                      class="px-4 py-2 bg-yellow-500 text-white rounded-md hover:bg-yellow-600">
                      Izin
                    </button>
                    <button onclick="openFullscreenDetailModal()"
                      class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
                      Detail Statistik
                    </button>
                  </div>
                </div>
              </div>

              <!-- Table Container -->
              <div class="table-container overflow-x-auto">
                <table id="attendanceTable" class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                  <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                    <tr>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        No
                      </th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Nama
                      </th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Waktu Absensi
                      </th>
                      <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                        Status
                      </th>
                    </tr>
                  </thead>
                  <tbody id="attendance-tbody" class="divide-y divide-gray-200">
                    @foreach($attendances as $index => $attendance)
                    <tr>
                      <td class="px-6 py-4 whitespace-nowrap text-sm">
                        {{ $index + 1 }}
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm">
                        {{ $attendance->generation->name ?? '-' }}
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm">
                        {{ optional($attendance->attendance_time)->format('H:i:s') ?? '-' }}
                      </td>
                      <td class="px-6 py-4 whitespace-nowrap text-sm">
                        <span
                          class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 
                          {{ $attendance->status === 'hadir' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                          {{ ucfirst($attendance->status) ?? '-' }}
                        </span>
                      </td>
                    </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>

              <!-- Pagination (Hide di fullscreen) -->
              <nav id="pagination-nav"
                class="md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
                aria-label="Table navigation">
                {{ $attendances->links() }}
              </nav>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Search (Same as before) -->
  <div data-session-id="{{ $session->id }}" data-activity-level="{{ $session->activityType->level }}"
    data-activity-village-id="{{ $session->activityType->village_id ?? '' }}" id="searchModal" tabindex="-1"
    aria-hidden="true"
    class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">

    <div class="relative w-full max-w-4xl max-h-full">
      <!-- Modal content -->
      <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
        <!-- Modal header -->
        <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600">
          <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
            Search by Name
            @if($session->activityType->level === 'desa')
            <span class="text-sm font-normal text-gray-500"> - Desa
              {{ $session->activityType->village->village ?? '' }}</span>
            @endif
          </h3>
          <button type="button"
            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
            data-modal-hide="searchModal">
            <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
            </svg>
          </button>
        </div>
        <!-- Modal body -->
        <div class="p-6 space-y-6">
          <!-- Search input -->
          <div class="mb-4">
            <input type="text" id="searchInput"
              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
              placeholder="Cari nama atau NIG...">
          </div>
          <!-- Table -->
          <div class="relative overflow-x-auto">
            <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
              <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                <tr>
                  <th scope="col" class="px-6 py-3">Nama</th>
                  <th scope="col" class="px-6 py-3">Kelompok</th>
                  <th scope="col" class="px-6 py-3">Desa</th>
                  <th scope="col" class="px-6 py-3">Action</th>
                </tr>
              </thead>
              <tbody id="searchResults">
                <!-- Results will be populated here -->
              </tbody>
            </table>
            <!-- Pagination container -->
            <div id="paginationContainer"> </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Modal Detail Statistik untuk Fullscreen -->
  <div id="fullscreenDetailModal" tabindex="-1" aria-hidden="true"
    class="fullscreen-modal fixed top-0 left-0 right-0 z-[999999] hidden w-full p-4 overflow-x-hidden overflow-y-auto h-screen flex justify-center items-center">
    <div class="relative w-full max-w-4xl max-h-full">
      <!-- Modal content -->
      <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
        <!-- Modal header -->
        <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600">
          <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
            Detail Statistik Kehadiran
          </h3>
          <button type="button"
            class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
            onclick="closeFullscreenDetailModal()">
            <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
            </svg>
          </button>
        </div>
        <!-- Modal body -->
        <div class="p-6 space-y-6">
          <!-- Loading State -->
          <div id="modal-loading" class="text-center">
            <div class="inline-block animate-spin rounded-full h-8 w-8 border-b-2 border-blue-500"></div>
            <p class="mt-2 text-gray-500 dark:text-gray-400">Memuat data...</p>
          </div>

          <!-- Content -->
          <div id="modal-content" class="hidden">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
              <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4 border">
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Total Peserta</p>
                <p id="modal-stat-total" class="text-2xl font-bold text-gray-900 dark:text-gray-100">0</p>
              </div>
              <div
                class="bg-green-50 dark:bg-green-900/30 rounded-lg shadow-md p-4 border border-green-200 dark:border-green-700">
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Hadir</p>
                <p id="modal-stat-hadir" class="text-2xl font-bold text-green-700 dark:text-green-300">0</p>
              </div>
              <div
                class="bg-yellow-50 dark:bg-yellow-900/30 rounded-lg shadow-md p-4 border border-yellow-200 dark:border-yellow-700">
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Izin</p>
                <p id="modal-stat-izin" class="text-2xl font-bold text-yellow-700 dark:text-yellow-300">0</p>
              </div>
              <div
                class="bg-red-50 dark:bg-red-900/30 rounded-lg shadow-md p-4 border border-red-200 dark:border-red-700">
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Alfa</p>
                <p id="modal-stat-alfa" class="text-2xl font-bold text-red-700 dark:text-red-300">0</p>
              </div>
            </div>

            <!-- Detail per Kelompok -->
            <div class="relative overflow-x-auto">
              <h4 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Detail per Kelompok</h4>
              <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
                <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
                  <tr>
                    <th scope="col" class="px-6 py-3">Kelompok</th>
                    <th scope="col" class="px-6 py-3">Laki-laki (L)</th>
                    <th scope="col" class="px-6 py-3">Perempuan (P)</th>
                    <th scope="col" class="px-6 py-3">Total Hadir</th>
                    <th scope="col" class="px-6 py-3">Izin</th>
                  </tr>
                </thead>
                <tbody id="modal-group-stats">
                  <!-- Data will be inserted here -->
                </tbody>
              </table>
            </div>
          </div>
        </div>
        <!-- Modal footer -->
        <div
          class="flex items-center justify-end p-6 space-x-2 border-t border-gray-200 rounded-b dark:border-gray-600">
          <button type="button"
            class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600"
            onclick="closeFullscreenDetailModal()">Tutup</button>
          <a id="modal-download-pdf" href="#"
            class="text-white bg-green-500 hover:bg-green-600 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center">
            Download PDF
          </a>
        </div>
      </div>
    </div>
  </div>

</x-apps>


<!-- Fullscreen Styles -->
<style>
  /* Fullscreen specific styles */
  .fullscreen-content {
    transition: all 0.3s ease;
  }

  /* Base fullscreen styles - akan detect dark mode dari class di html element */
  .fullscreen-content:fullscreen {
    padding: 20px;
    overflow-y: auto;
    max-height: 100vh;
    width: 100vw;
    height: 100vh;
  }

  /* Light mode fullscreen */
  .fullscreen-content:fullscreen {
    background: #ffffff;
    color: #1f2937;
  }

  /* Dark mode fullscreen - menggunakan class 'dark' dari tailwind */
  html.dark .fullscreen-content:fullscreen {
    background: #1f2937 !important;
    color: #f9fafb !important;
  }

  /* Webkit specific */
  .fullscreen-content:-webkit-full-screen {
    background: #ffffff;
    color: #1f2937;
    padding: 20px;
    overflow-y: auto;
    max-height: 100vh;
    width: 100vw;
    height: 100vh;
  }

  html.dark .fullscreen-content:-webkit-full-screen {
    background: #1f2937 !important;
    color: #f9fafb !important;
  }

  /* Mozilla specific */
  .fullscreen-content:-moz-full-screen {
    background: #ffffff;
    color: #1f2937;
    padding: 20px;
    overflow-y: auto;
    max-height: 100vh;
    width: 100vw;
    height: 100vh;
  }

  html.dark .fullscreen-content:-moz-full-screen {
    background: #1f2937 !important;
    color: #f9fafb !important;
  }

  /* Microsoft specific */
  .fullscreen-content:-ms-fullscreen {
    background: #ffffff;
    color: #1f2937;
    padding: 20px;
    overflow-y: auto;
    max-height: 100vh;
    width: 100vw;
    height: 100vh;
  }

  html.dark .fullscreen-content:-ms-fullscreen {
    background: #1f2937 !important;
    color: #f9fafb !important;
  }

  /* Fullscreen table styling */
  .fullscreen-content:fullscreen table {
    font-size: 14px;
  }

  .fullscreen-content:fullscreen th,
  .fullscreen-content:fullscreen td {
    padding: 12px 16px;
  }

  /* Light mode table styling in fullscreen */
  .fullscreen-content:fullscreen th {
    background-color: #f9fafb;
    color: #374151;
  }

  /* Dark mode table styling in fullscreen */
  html.dark .fullscreen-content:fullscreen th {
    background-color: #374151 !important;
    color: #f9fafb !important;
  }

  html.dark .fullscreen-content:fullscreen td {
    color: #d1d5db !important;
  }

  html.dark .fullscreen-content:fullscreen tr {
    border-color: #4b5563 !important;
  }

  /* Auto-scroll untuk tabel panjang */
  .fullscreen-content:fullscreen .table-container {
    max-height: calc(100vh - 350px);
    overflow-y: auto;
  }

  /* Scrollbar styling untuk fullscreen */
  .fullscreen-content:fullscreen .table-container::-webkit-scrollbar {
    width: 8px;
  }

  .fullscreen-content:fullscreen .table-container::-webkit-scrollbar-track {
    background: #f1f1f1;
  }

  html.dark .fullscreen-content:fullscreen .table-container::-webkit-scrollbar-track {
    background: #374151;
  }

  .fullscreen-content:fullscreen .table-container::-webkit-scrollbar-thumb {
    background: #888;
    border-radius: 4px;
  }

  html.dark .fullscreen-content:fullscreen .table-container::-webkit-scrollbar-thumb {
    background: #6b7280;
  }

  .fullscreen-content:fullscreen .table-container::-webkit-scrollbar-thumb:hover {
    background: #555;
  }

  html.dark .fullscreen-content:fullscreen .table-container::-webkit-scrollbar-thumb:hover {
    background: #9ca3af;
  }

  /* SweetAlert z-index fix untuk fullscreen */
  .swal2-container {
    z-index: 999999 !important;
  }

  .swal2-fullscreen-container {
    z-index: 999999 !important;
  }

  /* Fullscreen SweetAlert positioning */
  .fullscreen-content:fullscreen .swal2-container {
    z-index: 999999 !important;
  }

  .fullscreen-content:-webkit-full-screen .swal2-container {
    z-index: 999999 !important;
  }

  .fullscreen-content:-moz-full-screen .swal2-container {
    z-index: 999999 !important;
  }

  .fullscreen-content:-ms-fullscreen .swal2-container {
    z-index: 999999 !important;
  }

  /* Modal styling untuk fullscreen - IMPORTANT: Ini yang akan fix masalah modal */
  .fullscreen-modal {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    z-index: 999999 !important;
    background: rgba(0, 0, 0, 0.5) !important;
    backdrop-filter: blur(4px) !important;
  }

  /* Saat fullscreen, modal harus di atas */
  .fullscreen-content:fullscreen~.fullscreen-modal,
  .fullscreen-content:-webkit-full-screen~.fullscreen-modal,
  .fullscreen-content:-moz-full-screen~.fullscreen-modal,
  .fullscreen-content:-ms-fullscreen~.fullscreen-modal {
    z-index: 999999 !important;
    position: fixed !important;
  }

  /* Khusus untuk fullscreen element, modal harus bisa muncul di atasnya */
  .fullscreen-content:fullscreen .fullscreen-modal,
  .fullscreen-content:-webkit-full-screen .fullscreen-modal,
  .fullscreen-content:-moz-full-screen .fullscreen-modal,
  .fullscreen-content:-ms-fullscreen .fullscreen-modal {
    position: fixed !important;
    z-index: 999999 !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
  }

  /* Overlay container dalam fullscreen */
  #fullscreen-overlay {
    position: fixed !important;
    top: 0 !important;
    left: 0 !important;
    right: 0 !important;
    bottom: 0 !important;
    z-index: 999999 !important;
    pointer-events: none !important;
  }

  #fullscreen-overlay .swal2-container {
    pointer-events: auto !important;
  }

  #fullscreen-overlay .fullscreen-modal {
    pointer-events: auto !important;
  }

  /* Input styling dalam fullscreen */
  html.dark .fullscreen-content:fullscreen input {
    background-color: #374151 !important;
    border-color: #4b5563 !important;
    color: #f9fafb !important;
  }

  html.dark .fullscreen-content:fullscreen input::placeholder {
    color: #9ca3af !important;
  }

  /* Button styling dalam fullscreen */
  html.dark .fullscreen-content:fullscreen .bg-gray-50 {
    background-color: #374151 !important;
  }

  html.dark .fullscreen-content:fullscreen .text-gray-700 {
    color: #f9fafb !important;
  }

  /* Modal styling untuk fullscreen */
  #fullscreenDetailModal {
    backdrop-filter: blur(8px);
  }

  #fullscreenDetailModal .bg-white {
    background-color: white;
  }

  html.dark #fullscreenDetailModal .bg-white {
    background-color: #374151 !important;
  }

  #fullscreenDetailModal .text-gray-900 {
    color: #1f2937;
  }

  html.dark #fullscreenDetailModal .text-gray-900 {
    color: #f9fafb !important;
  }

  /* Loading animation enhancement */
  @keyframes spin {
    to {
      transform: rotate(360deg);
    }
  }

  .animate-spin {
    animation: spin 1s linear infinite;
  }

  /* Table hover effects untuk fullscreen */
  .fullscreen-content:fullscreen tbody tr:hover {
    background-color: #f9fafb;
  }

  html.dark .fullscreen-content:fullscreen tbody tr:hover {
    background-color: #4b5563 !important;
  }

  /* Custom styling untuk SweetAlert center popup */
  .swal2-center-popup {
    border-radius: 12px !important;
    box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25) !important;
  }

  .swal2-center-popup .swal2-icon {
    margin: 1em auto 0.5em !important;
  }

  .swal2-center-popup .swal2-title {
    font-size: 1.25rem !important;
    font-weight: 600 !important;
    margin: 0.5em 0 1em !important;
  }

  .swal2-center-popup .swal2-timer-progress-bar {
    background: rgba(0, 0, 0, 0.2) !important;
  }

  /* Dark mode support untuk center popup */
  html.dark .swal2-center-popup {
    background: #374151 !important;
    color: #f9fafb !important;
  }

  html.dark .swal2-center-popup .swal2-title {
    color: #f9fafb !important;
  }

  /* Animation untuk center popup */
  .swal2-center-popup.swal2-show {
    animation: swal2-show-center 0.3s ease-out !important;
  }

  .swal2-center-popup.swal2-hide {
    animation: swal2-hide-center 0.15s ease-in !important;
  }

  @keyframes swal2-show-center {
    0% {
      transform: scale(0.7) translateY(-20px);
      opacity: 0;
    }

    45% {
      transform: scale(1.05) translateY(-10px);
      opacity: 0.8;
    }

    80% {
      transform: scale(0.95) translateY(0);
      opacity: 1;
    }

    100% {
      transform: scale(1) translateY(0);
      opacity: 1;
    }
  }

  @keyframes swal2-hide-center {
    0% {
      transform: scale(1) translateY(0);
      opacity: 1;
    }

    100% {
      transform: scale(0.9) translateY(-10px);
      opacity: 0;
    }
  }
</style>

<script>
  // Global variables
  let searchTimeout;
  let isFullscreen = false;
  let fullscreenUpdateInterval;
  const searchInput = document.getElementById('searchInput');
  const searchResults = document.getElementById('searchResults');
  const paginationContainer = document.getElementById('paginationContainer');
  let currentPage = 1;
  let html5QrcodeScanner;

  // Fullscreen functionality
  function toggleFullscreen() {
    const container = document.getElementById('fullscreen-container');
    const btn = document.getElementById('fullscreen-btn');
    const icon = document.getElementById('fullscreen-icon');
    const text = document.getElementById('fullscreen-text');

    if (!isFullscreen) {
      // Enter fullscreen
      if (container.requestFullscreen) {
        container.requestFullscreen();
      } else if (container.webkitRequestFullscreen) {
        container.webkitRequestFullscreen();
      } else if (container.msRequestFullscreen) {
        container.msRequestFullscreen();
      }
    } else {
      // Exit fullscreen
      if (document.exitFullscreen) {
        document.exitFullscreen();
      } else if (document.webkitExitFullscreen) {
        document.webkitExitFullscreen();
      } else if (document.msExitFullscreen) {
        document.msExitFullscreen();
      }
    }
  }

  // Listen for fullscreen changes
  document.addEventListener('fullscreenchange', handleFullscreenChange);
  document.addEventListener('webkitfullscreenchange', handleFullscreenChange);
  document.addEventListener('msfullscreenchange', handleFullscreenChange);

  function handleFullscreenChange() {
    const btn = document.getElementById('fullscreen-btn');
    const icon = document.getElementById('fullscreen-icon');
    const text = document.getElementById('fullscreen-text');
    const stats = document.getElementById('fullscreen-stats');
    const input = document.getElementById('fullscreen-input');
    const pagination = document.getElementById('pagination-nav');

    isFullscreen = !!(document.fullscreenElement || document.webkitFullscreenElement || document.msFullscreenElement);

    if (isFullscreen) {
      // Entering fullscreen
      icon.innerHTML =
        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />';
      text.textContent = 'Exit Fullscreen';
      btn.classList.remove('bg-purple-500', 'hover:bg-purple-600');
      btn.classList.add('bg-red-500', 'hover:bg-red-600');

      // Show fullscreen elements
      stats.classList.remove('hidden');
      input.classList.remove('hidden');
      pagination.classList.add('hidden');

      // Focus on fullscreen input
      document.getElementById('fullscreen-nig').focus();

      // Start auto-update
      updateStatistics();
      startFullscreenUpdates();

      // IMPORTANT: Configure SweetAlert dan Modal untuk fullscreen
      setupFullscreenOverlays();

    } else {
      // Exiting fullscreen
      icon.innerHTML =
        '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4" />';
      text.textContent = 'Fullscreen';
      btn.classList.remove('bg-red-500', 'hover:bg-red-600');
      btn.classList.add('bg-purple-500', 'hover:bg-purple-600');

      // Hide fullscreen elements
      stats.classList.add('hidden');
      input.classList.add('hidden');
      pagination.classList.remove('hidden');

      // Stop auto-update
      stopFullscreenUpdates();

      // IMPORTANT: Reset SweetAlert dan Modal ke normal
      resetFullscreenOverlays();

      // Refocus on main input
      document.getElementById('nig').focus();
    }
  }

  // Setup overlays untuk fullscreen mode
  function setupFullscreenOverlays() {
    // Pindahkan modal ke dalam fullscreen container
    const modal = document.getElementById('fullscreenDetailModal');
    const fullscreenContainer = document.getElementById('fullscreen-container');
    const overlay = document.getElementById('fullscreen-overlay');

    if (modal && fullscreenContainer && overlay) {
      // Clone modal ke dalam fullscreen container
      const modalClone = modal.cloneNode(true);
      modalClone.id = 'fullscreenDetailModal-clone';
      fullscreenContainer.appendChild(modalClone);

      // Hide original modal
      modal.style.display = 'none';

      // Show overlay
      overlay.classList.remove('hidden');
      overlay.style.pointerEvents = 'none';
    }

    // Set SweetAlert target untuk fullscreen
    if (window.Swal) {
      window.Swal.mixin({
        target: fullscreenContainer || document.body,
        heightAuto: false,
        customClass: {
          container: 'swal2-fullscreen-container'
        }
      });
    }
  }

  // Reset overlays ke mode normal
  function resetFullscreenOverlays() {
    // Kembalikan modal ke posisi original
    const modal = document.getElementById('fullscreenDetailModal');
    const modalClone = document.getElementById('fullscreenDetailModal-clone');
    const overlay = document.getElementById('fullscreen-overlay');

    if (modal) {
      modal.style.display = '';
    }

    if (modalClone) {
      modalClone.remove();
    }

    if (overlay) {
      overlay.classList.add('hidden');
    }

    // Reset SweetAlert ke default
    if (window.Swal) {
      window.Swal.mixin({
        target: document.body,
        heightAuto: true,
        customClass: {}
      });
    }
  }

  // Modal Detail Statistik Functions
  function openFullscreenDetailModal() {
    let modal;

    if (isFullscreen) {
      // Gunakan modal clone dalam fullscreen container
      modal = document.getElementById('fullscreenDetailModal-clone');
    } else {
      // Gunakan modal original
      modal = document.getElementById('fullscreenDetailModal');
    }

    if (!modal) {
      console.error('Modal not found');
      return;
    }

    const loading = modal.querySelector('#modal-loading') || modal.querySelector('[id*="modal-loading"]');
    const content = modal.querySelector('#modal-content') || modal.querySelector('[id*="modal-content"]');

    modal.classList.remove('hidden');
    if (loading) loading.classList.remove('hidden');
    if (content) content.classList.add('hidden');

    loadDetailStatistics(modal);
  }

  function closeFullscreenDetailModal() {
    let modal;

    if (isFullscreen) {
      modal = document.getElementById('fullscreenDetailModal-clone');
    } else {
      modal = document.getElementById('fullscreenDetailModal');
    }

    if (modal) {
      modal.classList.add('hidden');
    }
  }

  function loadDetailStatistics(modalElement = null) {
    const sessionId = getSessionId();
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    // Jika tidak ada modalElement yang diberikan, cari yang sesuai
    if (!modalElement) {
      if (isFullscreen) {
        modalElement = document.getElementById('fullscreenDetailModal-clone');
      } else {
        modalElement = document.getElementById('fullscreenDetailModal');
      }
    }

    if (!modalElement) {
      console.error('Modal element not found');
      return;
    }

    // Load statistics
    Promise.all([
        fetch(`/attendance/sessions/${sessionId}/statistics`, {
          method: 'GET',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token
          }
        }),
        fetch(`/attendance/keg-desa/${sessionId}/preview`, {
          method: 'GET',
          headers: {
            'Accept': 'application/json',
            'X-CSRF-TOKEN': token
          }
        })
      ])
      .then(responses => Promise.all(responses.map(r => r.json())))
      .then(([statsData, previewData]) => {
        const loading = modalElement.querySelector('#modal-loading') || modalElement.querySelector(
          '[id*="modal-loading"]');
        const content = modalElement.querySelector('#modal-content') || modalElement.querySelector(
          '[id*="modal-content"]');

        if (statsData.success) {
          // Update basic stats - cari dengan berbagai cara
          const updateStat = (statId, value) => {
            const element = modalElement.querySelector(`#${statId}`) ||
              modalElement.querySelector(`[id*="${statId}"]`) ||
              modalElement.querySelector(`[id$="${statId}"]`);
            if (element) element.textContent = value;
          };

          updateStat('modal-stat-total', statsData.statistics.total);
          updateStat('modal-stat-hadir', statsData.statistics.hadir);
          updateStat('modal-stat-izin', statsData.statistics.izin);
          updateStat('modal-stat-alfa', statsData.statistics.alfa);
        }

        if (previewData.success || previewData.presentGroupData) {
          // Update group statistics table
          const groupStatsBody = modalElement.querySelector('#modal-group-stats') ||
            modalElement.querySelector('[id*="modal-group-stats"]');

          if (groupStatsBody) {
            groupStatsBody.innerHTML = '';

            let totalMale = 0,
              totalFemale = 0,
              grandTotal = 0;

            const groupData = previewData.presentGroupData || [];
            groupData.forEach(item => {
              totalMale += item.male || 0;
              totalFemale += item.female || 0;
              grandTotal += item.total || 0;

              const row = document.createElement('tr');
              row.className = 'bg-white border-b dark:bg-gray-800 dark:border-gray-700';
              row.innerHTML = `
              <td class="px-6 py-4 font-medium text-gray-900 dark:text-white">${item.group || '-'}</td>
              <td class="px-6 py-4">${item.male || 0}</td>
              <td class="px-6 py-4">${item.female || 0}</td>
              <td class="px-6 py-4 font-semibold">${item.total || 0}</td>
              <td class="px-6 py-4 text-yellow-600 dark:text-yellow-400">-</td>
            `;
              groupStatsBody.appendChild(row);
            });

            // Add total row
            const totalRow = document.createElement('tr');
            totalRow.className = 'bg-gray-50 font-semibold dark:bg-gray-700';
            totalRow.innerHTML = `
            <td class="px-6 py-4 font-bold">Total</td>
            <td class="px-6 py-4 font-bold">${totalMale}</td>
            <td class="px-6 py-4 font-bold">${totalFemale}</td>
            <td class="px-6 py-4 font-bold">${grandTotal}</td>
            <td class="px-6 py-4 font-bold">-</td>
          `;
            groupStatsBody.appendChild(totalRow);
          }

          // Update download PDF link
          const downloadBtn = modalElement.querySelector('#modal-download-pdf') ||
            modalElement.querySelector('[id*="modal-download-pdf"]');
          if (downloadBtn) {
            downloadBtn.href = `/attendance/keg-desa/${sessionId}/download-pdf`;
          }
        }

        if (loading) loading.classList.add('hidden');
        if (content) content.classList.remove('hidden');
      })
      .catch(error => {
        console.error('Error loading detail statistics:', error);
        const loading = modalElement.querySelector('#modal-loading') || modalElement.querySelector(
          '[id*="modal-loading"]');
        if (loading) {
          loading.innerHTML = `
          <div class="text-center text-red-500">
            <p>Gagal memuat data statistik</p>
            <button onclick="closeFullscreenDetailModal()" class="mt-2 px-4 py-2 bg-gray-500 text-white rounded">Tutup</button>
          </div>
        `;
        }
      });
  }

  // Fullscreen input handlers
  document.getElementById('fullscreen-nig').addEventListener('keypress', function(e) {
    if (e.key === 'Enter' || e.keyCode === 13) {
      e.preventDefault();
      submitFullscreenAttendance('hadir');
    }
  });

  function submitFullscreenAttendance(status) {
    const nig = document.getElementById('fullscreen-nig').value.trim();
    if (nig) {
      handleAttendance(nig, status);
      document.getElementById('fullscreen-nig').value = '';
      document.getElementById('fullscreen-nig').focus();
    }
  }

  // Real-time updates for fullscreen mode
  function startFullscreenUpdates() {
    fullscreenUpdateInterval = setInterval(() => {
      if (isFullscreen) {
        updateAttendanceData();
        updateStatistics();
      }
    }, 5000); // Update every 5 seconds
  }

  function stopFullscreenUpdates() {
    if (fullscreenUpdateInterval) {
      clearInterval(fullscreenUpdateInterval);
    }
  }

  // Update attendance data via AJAX
  function updateAttendanceData() {
    const sessionId = getSessionId();
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(`/attendance/sessions/${sessionId}/data`, {
        method: 'GET',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': token
        }
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          updateAttendanceTable(data.attendances);
        }
      })
      .catch(error => {
        console.error('Error updating attendance data:', error);
      });
  }

  // Update attendance table
  function updateAttendanceTable(attendances) {
    const tbody = document.getElementById('attendance-tbody');
    tbody.innerHTML = '';

    attendances.forEach((attendance, index) => {
      const row = document.createElement('tr');
      row.innerHTML = `
        <td class="px-6 py-4 whitespace-nowrap text-sm">${index + 1}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm">${attendance.generation_name || '-'}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm">${attendance.attendance_time || '-'}</td>
        <td class="px-6 py-4 whitespace-nowrap text-sm">
          <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full ${
            attendance.status === 'hadir' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'
          }">
            ${attendance.status.charAt(0).toUpperCase() + attendance.status.slice(1)}
          </span>
        </td>
      `;
      tbody.appendChild(row);
    });
  }

  // Update statistics
  function updateStatistics() {
    const sessionId = getSessionId();
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(`/attendance/sessions/${sessionId}/statistics`, {
        method: 'GET',
        headers: {
          'Accept': 'application/json',
          'X-CSRF-TOKEN': token
        }
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          document.getElementById('stat-total').textContent = data.statistics.total;
          document.getElementById('stat-hadir').textContent = data.statistics.hadir;
          document.getElementById('stat-izin').textContent = data.statistics.izin;
          document.getElementById('stat-alfa').textContent = data.statistics.alfa;
        }
      })
      .catch(error => {
        console.error('Error updating statistics:', error);
      });
  }

  // Utility functions
  function getSessionId() {
    return document.querySelector('[data-session-id]').dataset.sessionId;
  }

  function getBaseUrl() {
    return window.location.origin;
  }

  function getActivityVillageId() {
    const element = document.querySelector('[data-activity-village-id]');
    return element ? element.dataset.activityVillageId : null;
  }

  function getActivityLevel() {
    const element = document.querySelector('[data-activity-level]');
    return element ? element.dataset.activityLevel : null;
  }

  // Fungsi untuk menangani absensi (digunakan oleh semua metode input)
  function handleAttendance(nig, status = 'hadir') {
    const submitButton = document.querySelector('button[type="submit"]');
    if (submitButton) submitButton.disabled = true;

    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

    fetch(`{{ route('attendance.sessions.record', $session->id) }}`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'Accept': 'application/json',
          'X-CSRF-TOKEN': token
        },
        body: JSON.stringify({
          nig: nig,
          status: status
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Clear forms
          const nigInput = document.getElementById('nig');
          const fullscreenNigInput = document.getElementById('fullscreen-nig');

          if (nigInput) {
            nigInput.value = '';
            if (!isFullscreen) nigInput.focus();
          }

          if (fullscreenNigInput) {
            fullscreenNigInput.value = '';
            if (isFullscreen) fullscreenNigInput.focus();
          }

          // Success notification - centered auto hide
          showSweetAlert({
            icon: 'success',
            title: data.message,
            position: 'center',
            showConfirmButton: false,
            timer: 2000,
            timerProgressBar: true,
            toast: false, // Gunakan mode normal, bukan toast
            backdrop: true,
            allowOutsideClick: false,
            width: '400px',
            customClass: {
              popup: 'swal2-center-popup'
            }
          });

          // Update data jika fullscreen
          if (isFullscreen) {
            updateAttendanceData();
            updateStatistics();
          } else {
            // Reload page jika tidak fullscreen
            setTimeout(() => {
              window.location.reload();
            }, 2000);
          }

        } else {
          // Error/Warning notification - centered auto hide
          let icon = 'error';

          if (data.type === 'warning' || data.message.toLowerCase().includes('sudah')) {
            icon = 'warning';
          }

          showSweetAlert({
            icon: icon,
            title: data.message,
            position: 'center',
            showConfirmButton: false,
            timer: 3000, // Sedikit lebih lama untuk error/warning
            timerProgressBar: true,
            toast: false, // Mode normal, bukan toast
            backdrop: true,
            allowOutsideClick: false,
            width: '450px',
            customClass: {
              popup: 'swal2-center-popup'
            }
          });

          // Clear input dan refocus
          const nigInput = document.getElementById('nig');
          const fullscreenNigInput = document.getElementById('fullscreen-nig');

          if (nigInput) {
            nigInput.value = '';
            if (!isFullscreen) nigInput.focus();
          }

          if (fullscreenNigInput) {
            fullscreenNigInput.value = '';
            if (isFullscreen) fullscreenNigInput.focus();
          }
        }
      })
      .catch(error => {
        // Network error - centered auto hide
        showSweetAlert({
          icon: 'error',
          title: 'Terjadi Kesalahan Jaringan',
          text: 'Periksa koneksi internet Anda dan coba lagi',
          position: 'center',
          showConfirmButton: false,
          timer: 4000,
          timerProgressBar: true,
          toast: false,
          backdrop: true,
          allowOutsideClick: false,
          width: '450px',
          customClass: {
            popup: 'swal2-center-popup'
          }
        });
        console.error('Error:', error);
      })
      .finally(() => {
        if (submitButton) submitButton.disabled = false;

        // Always refocus untuk continuous scanning
        if (isFullscreen) {
          const fullscreenNigInput = document.getElementById('fullscreen-nig');
          if (fullscreenNigInput) fullscreenNigInput.focus();
        } else {
          const nigInput = document.getElementById('nig');
          if (nigInput) nigInput.focus();
        }
      });
  }

  // Fungsi helper untuk SweetAlert dengan target yang tepat
  function showSweetAlert(options) {
    let targetContainer = document.body;

    if (isFullscreen) {
      // Gunakan fullscreen container sebagai target
      const fullscreenContainer = document.getElementById('fullscreen-container');
      const overlay = document.getElementById('fullscreen-overlay');

      if (fullscreenContainer && overlay) {
        // Tampilkan overlay dan gunakan sebagai target
        overlay.classList.remove('hidden');
        overlay.style.pointerEvents = 'auto';
        targetContainer = overlay;

        // Set z-index yang lebih tinggi
        options.customClass = options.customClass || {};
        options.customClass.container = 'swal2-fullscreen-container';

        // Callback untuk mengembalikan pointer-events setelah selesai
        const originalDidClose = options.didClose;
        options.didClose = function(...args) {
          overlay.style.pointerEvents = 'none';
          if (originalDidClose) originalDidClose.apply(this, args);
        };

        // Auto hide overlay setelah toast selesai
        setTimeout(() => {
          if (overlay.style.pointerEvents !== 'none') {
            overlay.style.pointerEvents = 'none';
          }
        }, (options.timer || 3000) + 500); // Tambah 500ms buffer
      }
    }

    // Set target dan tampilkan SweetAlert
    const swalWithTarget = Swal.mixin({
      target: targetContainer,
      heightAuto: false
    });

    return swalWithTarget.fire(options);
  }

  // Event listener untuk form manual
  document.getElementById('attendanceForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const nig = document.getElementById('nig').value.trim();
    if (nig) {
      handleAttendance(nig, 'hadir');
    }
  });

  // USB Scanner Support
  document.addEventListener('DOMContentLoaded', function() {
    const nigInput = document.getElementById('nig');
    if (nigInput) {
      // Auto focus on load
      nigInput.focus();

      // Handle USB Scanner input (auto submit when Enter is pressed)
      nigInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter' || e.keyCode === 13) {
          e.preventDefault();
          const nig = this.value.trim();
          if (nig) {
            handleAttendance(nig, 'hadir');
          }
        }
      });

      // Prevent focus loss
      nigInput.addEventListener('blur', function() {
        const self = this;
        setTimeout(() => {
          // Cek jika yang mendapat fokus adalah elemen QR scanner
          const activeElement = document.activeElement;
          const isQrElement = activeElement && (
            activeElement.closest('#reader') ||
            activeElement.closest('[id*="html5-qrcode"]') ||
            activeElement.tagName === 'SELECT' ||
            activeElement.tagName === 'OPTION' ||
            activeElement.closest('select')
          );

          // Cek jika modal search terbuka
          const isModalOpen = !document.querySelector('#searchModal:not(.hidden)');

          // Jika bukan dalam fullscreen, bukan elemen QR, dan modal tidak terbuka, maka fokus kembali ke input
          if (!isFullscreen && !isQrElement && isModalOpen) {
            self.focus();
          }
        }, 100);
      });
    }
  });

  // QR Scanner Configuration
  const qrConfig = {
    fps: 10,
    qrbox: {
      width: 250,
      height: 250
    },
    rememberLastUsedCamera: true,
    supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
  };

  // QR Scanner callback
  function onScanSuccess(decodedText, decodedResult) {
    handleAttendance(decodedText, 'hadir');

    // Pause scanner briefly to avoid multiple scans
    html5QrcodeScanner.pause(true);

    // Resume after 3 seconds
    setTimeout(() => {
      html5QrcodeScanner.resume();
    }, 3000);
  }

  // Initialize QR Scanner
  html5QrcodeScanner = new Html5QrcodeScanner(
    "reader",
    qrConfig,
    false
  );

  // Render QR Scanner
  html5QrcodeScanner.render(onScanSuccess);
  // TAMBAHAN: CSS untuk memastikan dropdown QR scanner dapat diklik
  const style = document.createElement('style');
  style.textContent = `
  /* Pastikan dropdown QR scanner memiliki z-index yang tinggi */
  #reader select,
  #reader [id*="html5-qrcode"] select,
  [id*="html5-qrcode-anchor-scan-type-change"] select {
    z-index: 9999 !important;
    pointer-events: auto !important;
    position: relative !important;
  }
  
  /* Pastikan container QR scanner tidak menghalangi interaksi */
  #reader {
    position: relative !important;
    z-index: 1 !important;
  }
  
  /* Untuk dropdown camera selection */
  select[id*="html5-qrcode"] {
    z-index: 9999 !important;
    pointer-events: auto !important;
    background: white !important;
    border: 1px solid #ccc !important;
    padding: 5px !important;
  }
`;
  document.head.appendChild(style);

  // Search Functions (Same as before)
  searchInput.addEventListener('input', function(e) {
    clearTimeout(searchTimeout);
    const searchTerm = e.target.value;
    currentPage = 1;

    if (!searchTerm) {
      searchResults.innerHTML = '';
      paginationContainer.innerHTML = '';
      return;
    }

    searchResults.innerHTML = `
        <tr>
            <td colspan="4" class="px-6 py-4 text-center">
                Mencari data...
            </td>
        </tr>
    `;

    searchTimeout = setTimeout(() => {
      if (searchTerm.length >= 2) {
        fetchGenerations(searchTerm, currentPage);
      }
    }, 300);
  });

  function fetchGenerations(searchTerm, page = 1) {
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const baseUrl = getBaseUrl();
    const villageId = getActivityVillageId();
    const activityLevel = getActivityLevel();

    let url = `${baseUrl}/api/generations/search?term=${encodeURIComponent(searchTerm)}&page=${page}`;

    // Add village filter if this is a village-level activity
    if (activityLevel === 'desa' && villageId) {
      url += `&village_id=${villageId}`;
    }

    fetch(url, {
        method: 'GET',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': token,
          'X-Requested-With': 'XMLHttpRequest'
        },
        credentials: 'same-origin'
      })
      .then(response => {
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
      })
      .then(response => {
        searchResults.innerHTML = '';

        if (!response.success) {
          throw new Error(response.message || 'Terjadi kesalahan');
        }

        const generations = response.data;
        const pagination = response.pagination;

        if (generations.length === 0) {
          searchResults.innerHTML = `
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center">
                        Tidak ada data yang ditemukan
                        ${activityLevel === 'desa' ? ' di desa ini' : ''}
                    </td>
                </tr>
            `;
          paginationContainer.innerHTML = '';
          return;
        }

        generations.forEach(generation => {
          const row = document.createElement('tr');
          row.className =
            'bg-white border-b dark:bg-gray-800 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700';
          row.innerHTML = `
                <td class="px-6 py-4">
                    <div class="text-sm font-medium text-gray-900 dark:text-white">${generation.name || '-'}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">NIG: ${generation.NIG}</div>
                </td>
                <td class="px-6 py-4">${generation.group?.name || '-'}</td>
                <td class="px-6 py-4">${generation.village?.name || '-'}</td>
                <td class="px-6 py-4 space-x-2">
                    <button 
                        onclick="handleAttendanceFromSearch('${generation.NIG}', 'hadir')"
                        class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5"
                    >
                        Hadir
                    </button>
                    <button 
                        onclick="handleAttendanceFromSearch('${generation.NIG}', 'izin')"
                        class="text-white bg-yellow-600 hover:bg-yellow-700 focus:ring-4 focus:ring-yellow-300 font-medium rounded-lg text-sm px-5 py-2.5"
                    >
                        Izin
                    </button>
                </td>
            `;
          searchResults.appendChild(row);
        });

        renderPagination(pagination, searchTerm);
      })
      .catch(error => {
        searchResults.innerHTML = `
            <tr>
                <td colspan="4" class="px-6 py-4 text-center text-red-500">
                    Terjadi kesalahan saat mencari data
                </td>
            </tr>
        `;
        paginationContainer.innerHTML = '';
        console.error('Error:', error);
      });
  }

  function renderPagination(pagination, searchTerm) {
    const totalPages = pagination.last_page;
    const currentPage = pagination.current_page;

    if (totalPages <= 1) {
      paginationContainer.innerHTML = '';
      return;
    }

    let paginationHtml = '<div class="flex items-center justify-center mt-4 space-x-2">';

    // Previous button
    paginationHtml += `
        <button 
            onclick="changePage(${currentPage - 1}, '${searchTerm}')"
            class="px-3 py-1 rounded-md ${currentPage === 1 ? 'bg-gray-200 cursor-not-allowed' : 'bg-blue-500 text-white hover:bg-blue-600'}"
            ${currentPage === 1 ? 'disabled' : ''}
        >
            Previous
        </button>
    `;

    // Page numbers
    const createPageButton = (pageNum) => `
        <button 
            onclick="changePage(${pageNum}, '${searchTerm}')"
            class="px-3 py-1 rounded-md ${pageNum === currentPage ? 'bg-blue-500 text-white' : 'bg-gray-200 hover:bg-gray-300'}"
        >
            ${pageNum}
        </button>
    `;

    const ellipsis = '<span class="px-3 py-1">...</span>';

    if (totalPages <= 7) {
      for (let i = 1; i <= totalPages; i++) {
        paginationHtml += createPageButton(i);
      }
    } else {
      paginationHtml += createPageButton(1);

      if (currentPage > 3) {
        paginationHtml += ellipsis;
      }

      let start = Math.max(2, currentPage - 1);
      let end = Math.min(totalPages - 1, currentPage + 1);

      if (currentPage <= 3) {
        end = 4;
      }

      if (currentPage >= totalPages - 2) {
        start = totalPages - 3;
      }

      for (let i = start; i <= end; i++) {
        paginationHtml += createPageButton(i);
      }

      if (currentPage < totalPages - 2) {
        paginationHtml += ellipsis;
      }

      paginationHtml += createPageButton(totalPages);
    }

    // Next button
    paginationHtml += `
        <button 
            onclick="changePage(${currentPage + 1}, '${searchTerm}')"
            class="px-3 py-1 rounded-md ${currentPage === totalPages ? 'bg-gray-200 cursor-not-allowed' : 'bg-blue-500 text-white hover:bg-blue-600'}"
            ${currentPage === totalPages ? 'disabled' : ''}
        >
            Next
        </button>
    `;

    paginationHtml += '</div>';
    paginationContainer.innerHTML = paginationHtml;
  }

  function changePage(page, searchTerm) {
    if (page < 1) return;
    currentPage = page;
    fetchGenerations(searchTerm, page);
  }

  function handleAttendanceFromSearch(nig, status) {
    handleAttendance(nig, status);

    // Close modal
    const modal = document.getElementById('searchModal');
    const modalInstance = flowbite.Modal.getInstance(modal);
    if (modalInstance) {
      modalInstance.hide();
    }

    // Clear search
    searchInput.value = '';
    searchResults.innerHTML = '';
    paginationContainer.innerHTML = '';
  }

  // Auto-check session status
  const container = document.querySelector('[data-session-id]');
  const sessionId = container ? container.dataset.sessionId : null;

  if (sessionId) {
    setInterval(function() {
      checkSessionStatus(sessionId);
    }, 60000); // Check every minute
  }

  function checkSessionStatus(sessionId) {
    fetch(`/attendance/check-session-status/${sessionId}`)
      .then(response => response.json())
      .then(data => {
        if (!data.is_active) {
          window.location.reload();
        }
      })
      .catch(error => console.error('Error checking session status:', error));
  }

  // Ensure focus stays on appropriate input
  document.addEventListener('click', function(e) {
    const nigInput = document.getElementById('nig');
    const fullscreenNigInput = document.getElementById('fullscreen-nig');
    const isModal = e.target.closest('#searchModal');
    const isButton = e.target.closest('button');

    // TAMBAHAN: Cek apakah klik terjadi pada elemen QR scanner
    const isQrScanner = e.target.closest('#reader') ||
      e.target.closest('[id*="html5-qrcode"]') ||
      e.target.tagName === 'SELECT' ||
      e.target.tagName === 'OPTION' ||
      e.target.closest('select') ||
      e.target.closest('option');

    // PERBAIKAN: Hanya auto-focus jika tidak mengklik modal, button, atau QR scanner
    if (!isModal && !isButton && !isQrScanner) {
      setTimeout(() => {
        if (isFullscreen && fullscreenNigInput) {
          fullscreenNigInput.focus();
        } else if (!isFullscreen && nigInput) {
          nigInput.focus();
        }
      }, 100);
    }
  });

  // Keyboard shortcuts for fullscreen
  document.addEventListener('keydown', function(e) {
    // F11 atau Ctrl+Shift+F untuk toggle fullscreen
    if (e.key === 'F11' || (e.ctrlKey && e.shiftKey && e.key === 'F')) {
      e.preventDefault();
      toggleFullscreen();
    }

    // ESC untuk keluar dari fullscreen
    if (e.key === 'Escape' && isFullscreen) {
      toggleFullscreen();
    }
  });
</script>