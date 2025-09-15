<x-apps>
  <div class="px-4 min-h-screen max-w-4xl mx-auto">
    <div class="py-6">
      <!-- Header -->
      <div class="mb-6">
        <nav class="flex text-sm text-gray-500 dark:text-gray-400 mb-4">
          <a href="{{ route('cai-attendance.daily', [$activity, $session->day_number]) }}"
            class="hover:text-gray-700 dark:hover:text-gray-300">
            ← Kembali ke Monitor Absensi
          </a>
        </nav>

        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
          Input Absensi - {{ $activity->name }}
        </h2>
        <p class="text-gray-600 dark:text-gray-400 mt-1">
          Hari {{ $session->day_number }} - Sesi {{ $session->session_number }}
        </p>
      </div>

      <!-- Scanner Status -->
      <div id="scannerStatus"
        class="bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-700 rounded-lg p-4 mb-6">
        <div class="flex items-center">
          <svg class="w-5 h-5 text-blue-600 dark:text-blue-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
              clip-rule="evenodd" />
          </svg>
          <span class="text-blue-800 dark:text-blue-200 font-medium">Scanner USB: </span>
          <span id="usbScannerStatus" class="text-blue-600 dark:text-blue-400 ml-1">Siap menerima input</span>
        </div>
      </div>

      <!-- Scanner Section -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
          Scan Barcode/QR Code
        </h3>

        <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
          <p>• Gunakan Scanner USB: Arahkan scanner ke barcode dan tekan tombol scan</p>
          <p>• Gunakan Kamera: Arahkan barcode ke dalam kotak di bawah</p>
        </div>

        <div id="scanner-container" class="mb-4">
          <div id="reader"
            class="w-full max-w-md mx-auto aspect-square border-2 border-gray-300 rounded-lg overflow-hidden"></div>
        </div>
      </div>

      <!-- Manual Search Section -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
          Pencarian Manual
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
              Cari berdasarkan ID
            </label>
            <input type="text" id="searchById" placeholder="Contoh: CAI25001"
              class="manual-input w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
              Cari berdasarkan Nama
            </label>
            <input type="text" id="searchByName" placeholder="Ketik nama peserta"
              class="manual-input w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
              Filter Kiriman
            </label>
            <select id="filterOrigin"
              class="manual-input w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
              <option value="">Semua Kiriman</option>
              @foreach($activity->participants->pluck('origin')->unique()->sort() as $origin)
              <option value="{{ $origin }}">{{ $origin }}</option>
              @endforeach
            </select>
          </div>
        </div>

        <x-primary-button type="button" onclick="searchParticipants()">
          <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
              d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
              clip-rule="evenodd" />
          </svg>
          Cari Peserta
        </x-primary-button>
      </div>

      <!-- Search Results -->
      <div id="searchResults" class="hidden mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
            Hasil Pencarian
          </h3>
          <div id="searchResultsList" class="space-y-2">
            <!-- Results will be populated here -->
          </div>
        </div>
      </div>

      <!-- Recent Attendance -->
      <div id="attendanceSection" class="bg-white dark:bg-gray-800 rounded-lg shadow">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
            Absensi Terkini
          </h3>
          <button onclick="toggleFullscreen()"
            class="p-2 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100 hover:bg-gray-100 dark:hover:bg-gray-700 rounded-lg transition-colors">
            <svg id="fullscreenIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M4 8V4m0 0h4M4 4l5 5m11-1V4m0 0h-4m4 0l-5 5M4 16v4m0 0h4m-4 0l5-5m11 5l-5-5m5 5v-4m0 4h-4"></path>
            </svg>
            <svg id="exitFullscreenIcon" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M9 9V4m0 5H4m5 0L3 3m6 13v5m0-5h5m-5 0l6 6M15 9h5m-5 0V4m0 5l6-6m-6 11v5m0-5h5m-5 0l6 6"></path>
            </svg>
          </button>
        </div>
        <div class="table-container">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700 sticky-header">
              <tr>
                <th
                  class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Nama
                </th>
                <th
                  class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Kiriman/Dapukan
                </th>
                <th
                  class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Status
                </th>
                <th
                  class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Waktu
                </th>
                @if(auth()->user()->hasRole('superadmin'))
                <th class="px-6 py-3 text-xs font-medium text-gray-500 uppercase tracking-wider">
                  Aksi
                </th>
                @endif
              </tr>
            </thead>
            <tbody id="recentAttendanceList"
              class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-600">
              @foreach($session->attendances()->with('participant')->latest()->get() as $attendance)
              <tr data-participant-id="{{ $attendance->participant->participant_id }}">
                <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                  {{ $attendance->participant->name }}
                </td>
                <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                  {{ $attendance->participant->origin }}
                </td>
                <td class="px-4 py-3">
                  @if($attendance->status === 'hadir')
                  <span
                    class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">
                    Hadir
                  </span>
                  @else
                  <span
                    class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100">
                    Izin
                  </span>
                  @endif
                </td>
                <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                  {{ $attendance->created_at->format('H:i:s') }}
                </td>
                @if(auth()->user()->hasRole('superadmin'))
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                  <button onclick="editAttendance({{ $attendance->id }}, '{{ $attendance->status }}')"
                    class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300">
                    <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                      <path
                        d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                    </svg>
                  </button>
                </td>
                @endif
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  <!-- Toast Container -->
  <div id="toastContainer" class="fixed bottom-4 right-4 z-50"></div>

  <!-- Fullscreen Notification -->
  <div id="fullscreenNotification" class="hidden fixed inset-0 z-[100] flex items-center justify-center">
    <div id="notificationContent" class="transform scale-0 transition-transform duration-300">
      <!-- Content will be injected here -->
    </div>
  </div>



  <!-- Include Html5QrcodeScanner -->
  <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

  <style>
    /* Table scrollable styles */
    .table-container {
      max-height: 400px;
      overflow-y: auto;
      position: relative;
      scroll-behavior: smooth;
    }

    /* Custom scrollbar */
    .table-container::-webkit-scrollbar {
      width: 8px;
    }

    .table-container::-webkit-scrollbar-track {
      background: #f1f1f1;
      border-radius: 4px;
    }

    .dark .table-container::-webkit-scrollbar-track {
      background: #374151;
    }

    .table-container::-webkit-scrollbar-thumb {
      background: #888;
      border-radius: 4px;
    }

    .table-container::-webkit-scrollbar-thumb:hover {
      background: #555;
    }

    .sticky-header {
      position: sticky;
      top: 0;
      z-index: 10;
      background: rgb(249 250 251);
    }

    .dark .sticky-header {
      background: rgb(55 65 81);
    }

    /* Fullscreen specific table styles */
    #attendanceSection.fullscreen .table-container {
      max-height: calc(100vh - 120px);
    }

    /* Fullscreen styles */
    #attendanceSection.fullscreen {
      position: fixed;
      top: 0;
      left: 0;
      right: 0;
      bottom: 0;
      z-index: 50;
      max-width: 100%;
      margin: 0;
      border-radius: 0;
    }

    #attendanceSection.fullscreen table {
      font-size: 1.25rem;
    }

    #attendanceSection.fullscreen th,
    #attendanceSection.fullscreen td {
      padding: 1rem;
    }

    /* Big notification animation */
    @keyframes bounceIn {
      0% {
        opacity: 0;
        transform: scale(0.3);
      }

      50% {
        opacity: 1;
        transform: scale(1.05);
      }

      70% {
        transform: scale(0.9);
      }

      100% {
        opacity: 1;
        transform: scale(1);
      }
    }

    .animate-bounce-in {
      animation: bounceIn 0.6s ease-out;
    }

    /* OPTIMASI: Row highlight animations - durasi dikurangi dari 3s ke 1.5s */
    @keyframes highlightYellow {
      0% {
        background-color: rgb(254 240 138 / var(--tw-bg-opacity));
      }

      100% {
        background-color: transparent;
      }
    }

    .highlight-duplicate {
      animation: highlightYellow 1.5s ease-out;
      /* OPTIMASI: 3s → 1.5s */
      --tw-bg-opacity: 1;
    }

    .highlight-duplicate-dark {
      animation: highlightYellowDark 1.5s ease-out;
      /* OPTIMASI: 3s → 1.5s */
    }

    @keyframes highlightYellowDark {
      0% {
        background-color: rgb(133 77 14 / 0.3);
      }

      100% {
        background-color: transparent;
      }
    }

    /* OPTIMASI: Success highlight animations - durasi dikurangi */
    @keyframes highlightGreen {
      0% {
        background-color: rgb(34 197 94 / 0.3);
      }

      100% {
        background-color: transparent;
      }
    }

    .highlight-success {
      animation: highlightGreen 1.5s ease-out;
      /* OPTIMASI: untuk konsistensi */
      --tw-bg-opacity: 1;
    }

    .highlight-success-dark {
      animation: highlightGreenDark 1.5s ease-out;
      /* OPTIMASI: untuk konsistensi */
    }

    @keyframes highlightGreenDark {
      0% {
        background-color: rgb(34 197 94 / 0.2);
      }

      100% {
        background-color: transparent;
      }
    }

    /* Toast container */
    #toastContainer {
      position: fixed;
      top: 1rem;
      right: 1rem;
      z-index: 1000;
    }

    /* Mobile responsiveness */
    @media (max-width: 768px) {
      #attendanceSection.fullscreen table {
        font-size: 1rem;
      }

      #attendanceSection.fullscreen th,
      #attendanceSection.fullscreen td {
        padding: 0.75rem;
      }

      .animate-bounce-in div {
        padding: 1.5rem !important;
      }

      .animate-bounce-in h2 {
        font-size: 2rem !important;
      }

      .animate-bounce-in p {
        font-size: 1.25rem !important;
      }
    }
  </style>

  <script>
    // Variables
    const sessionId = <?= $session->id ?>;
    const activityId = <?= $activity->id ?>;
    let html5QrcodeScanner = null;
    let lastScanTime = 0;
    const SCAN_COOLDOWN = 500; // 0.5 seconds cooldown between scans
    let isFullscreen = false;

    // USB Scanner Support
    let scannerBuffer = '';
    let scannerTimeout = null;
    let isTypingInInput = false;

    // Initialize on page load
    document.addEventListener('DOMContentLoaded', function() {
      initializeScanner();
      initializeUSBScanner();

      // Event listeners for manual search
      document.getElementById('searchById').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          searchParticipants();
        }
      });

      document.getElementById('searchByName').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
          e.preventDefault();
          searchParticipants();
        }
      });

      // Track when user is typing in manual inputs
      document.querySelectorAll('.manual-input').forEach(input => {
        input.addEventListener('focus', () => {
          isTypingInInput = true;
        });

        input.addEventListener('blur', () => {
          isTypingInInput = false;
        });
      });

      // ESC key to exit fullscreen
      document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isFullscreen) {
          exitFullscreen();
        }
      });
    });
    // Tambahkan fungsi-fungsi ini di bagian script




    // Fullscreen functions
    function toggleFullscreen() {
      if (isFullscreen) {
        exitFullscreen();
      } else {
        enterFullscreen();
      }
    }

    function enterFullscreen() {
      const section = document.getElementById('attendanceSection');
      section.classList.add('fullscreen');
      document.getElementById('fullscreenIcon').classList.add('hidden');
      document.getElementById('exitFullscreenIcon').classList.remove('hidden');
      isFullscreen = true;

      // Hide other sections
      document.body.style.overflow = 'hidden';
    }

    function exitFullscreen() {
      const section = document.getElementById('attendanceSection');
      section.classList.remove('fullscreen');
      document.getElementById('fullscreenIcon').classList.remove('hidden');
      document.getElementById('exitFullscreenIcon').classList.add('hidden');
      isFullscreen = false;

      // Show other sections
      document.body.style.overflow = 'auto';
    }

    // Initialize USB Scanner listener
    function initializeUSBScanner() {
      // Listen for keypress globally
      document.addEventListener('keypress', function(e) {
        // Skip if user is typing in any input field (except in fullscreen mode)
        if (!isFullscreen && (isTypingInInput || document.activeElement.tagName === 'INPUT' ||
            document.activeElement.tagName === 'SELECT' ||
            document.activeElement.tagName === 'TEXTAREA')) {
          return;
        }

        // Prevent default action for non-input elements
        e.preventDefault();

        // Clear previous timeout
        if (scannerTimeout) {
          clearTimeout(scannerTimeout);
        }

        // Handle Enter key
        if (e.key === 'Enter') {
          if (scannerBuffer.trim()) {
            processScannerInput(scannerBuffer.trim());
            scannerBuffer = '';
          }
        } else {
          // Add character to buffer
          scannerBuffer += e.key;
          updateUSBScannerStatus('Menerima data: ' + scannerBuffer);

          // Set timeout to clear buffer if no Enter is pressed
          scannerTimeout = setTimeout(() => {
            scannerBuffer = '';
            updateUSBScannerStatus('Siap menerima input');
          }, 1000);
        }
      });
    }

    function updateUSBScannerStatus(message) {
      document.getElementById('usbScannerStatus').textContent = message;
    }

    function processScannerInput(scannedId) {
      const currentTime = Date.now();

      // Check cooldown
      if (currentTime - lastScanTime < SCAN_COOLDOWN) {
        showBigNotification('warning', 'Tunggu sebentar sebelum scan berikutnya', 'COOLDOWN');
        updateUSBScannerStatus('Cooldown... tunggu sebentar');
        setTimeout(() => {
          updateUSBScannerStatus('Siap menerima input');
        }, SCAN_COOLDOWN);
        return;
      }

      lastScanTime = currentTime;

      console.log('USB Scanner detected:', scannedId);
      updateUSBScannerStatus('Memproses ID: ' + scannedId);

      // Search and record attendance
      searchParticipantById(scannedId);
    }

    // Initialize Camera Scanner
    function initializeScanner() {
      const config = {
        fps: 10,
        qrbox: {
          width: 250,
          height: 250
        },
        rememberLastUsedCamera: true,
        supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
      };

      html5QrcodeScanner = new Html5QrcodeScanner("reader", config, false);

      html5QrcodeScanner.render(
        // Success callback
        function(decodedText, decodedResult) {
          const currentTime = Date.now();

          // Check cooldown
          if (currentTime - lastScanTime < SCAN_COOLDOWN) {
            return;
          }

          lastScanTime = currentTime;

          console.log('Camera scan:', decodedText);
          searchParticipantById(decodedText);

          // Pause scanner
          html5QrcodeScanner.pause(true);

          // Resume after cooldown
          setTimeout(() => {
            html5QrcodeScanner.resume();
          }, SCAN_COOLDOWN);
        },
        // Error callback
        function(error) {
          // Ignore error logs
        }
      );
    }

    function searchParticipantById(participantId) {
      // Clean the ID (remove any whitespace)
      participantId = participantId.trim();

      fetch(`/cai/cai-participants/search?term=${participantId}&activity_id=${activityId}`)
        .then(response => response.json())
        .then(data => {
          if (data.length > 0) {
            // Auto record attendance dengan status 'hadir' untuk scan barcode
            recordAttendance(data[0].id, 'hadir', data[0]);
            updateUSBScannerStatus('Memproses: ' + data[0].name);
          } else {
            showBigNotification('error', `ID ${participantId} tidak ditemukan`, 'TIDAK DITEMUKAN');
            updateUSBScannerStatus('ID tidak ditemukan: ' + participantId);
          }

          // Reset status after 3 seconds
          setTimeout(() => {
            updateUSBScannerStatus('Siap menerima input');
          }, 3000);
        })
        .catch(error => {
          console.error('Error:', error);
          showBigNotification('error', 'Terjadi kesalahan saat mencari peserta', 'ERROR');
          updateUSBScannerStatus('Error! Coba lagi');

          setTimeout(() => {
            updateUSBScannerStatus('Siap menerima input');
          }, 3000);
        });
    }

    function searchParticipants() {
      const searchId = document.getElementById('searchById').value;
      const searchName = document.getElementById('searchByName').value;
      const filterOrigin = document.getElementById('filterOrigin').value;

      if (!searchId && !searchName && !filterOrigin) {
        showToast('warning', 'Masukkan kriteria pencarian');
        return;
      }

      let url = `/cai/cai-participants/search?activity_id=${activityId}`;

      if (searchId) {
        url += `&term=${encodeURIComponent(searchId)}`;
      } else if (searchName) {
        url += `&term=${encodeURIComponent(searchName)}`;
      }

      if (filterOrigin) {
        url += `&origin=${encodeURIComponent(filterOrigin)}`;
      }

      fetch(url)
        .then(response => response.json())
        .then(data => {
          displaySearchResults(data);
        })
        .catch(error => {
          console.error('Error:', error);
          showToast('error', 'Terjadi kesalahan saat mencari peserta');
        });
    }

    function displaySearchResults(participants) {
      const resultsDiv = document.getElementById('searchResults');
      const resultsList = document.getElementById('searchResultsList');

      if (participants.length === 0) {
        resultsList.innerHTML = '<p class="text-gray-500 dark:text-gray-400">Tidak ada peserta ditemukan</p>';
      } else {
        resultsList.innerHTML = participants.map(participant => `
          <div class="flex items-center justify-between p-3 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700">
            <div>
              <p class="font-medium text-gray-900 dark:text-gray-100">
                ${participant.name}
              </p>
              <p class="text-sm text-gray-500 dark:text-gray-400">
                ID: ${participant.participant_id} | ${participant.origin}
              </p>
            </div>
            <div class="flex space-x-2">
              <button onclick="recordAttendance('${participant.id}', 'hadir')" 
                class="px-3 py-1 bg-green-600 text-white rounded-md hover:bg-green-700 text-sm">
                Hadir
              </button>
              <button onclick="recordAttendance('${participant.id}', 'izin')" 
                class="px-3 py-1 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 text-sm">
                Izin
              </button>
            </div>
          </div>
        `).join('');
      }

      resultsDiv.classList.remove('hidden');
    }

    function recordAttendance(participantId, status, participantData = null) {
      const data = {
        participant_id: participantId,
        status: status
      };

      fetch(`/cai/cai-attendance/sessions/${sessionId}/record`, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          },
          body: JSON.stringify(data)
        })
        .then(response => response.json())
        .then(result => {
          if (result.success) {
            // Show big notification if in fullscreen or from scanner
            if (isFullscreen || participantData) {
              const participant = participantData || result.data.participant;
              showBigNotification('success', participant.name, 'BERHASIL ABSEN', participant.participant_id);
            } else {
              showToast('success', 'Berhasil melakukan absensi');
            }

            updateRecentAttendance(result.data);

            // Clear search results
            document.getElementById('searchResults').classList.add('hidden');
            document.getElementById('searchById').value = '';
            document.getElementById('searchByName').value = '';
          } else {
            // Check if it's a duplicate attendance
            if (result.message && result.message.toLowerCase().includes('sudah')) {
              // Handle duplicate attendance
              if (isFullscreen || participantData) {
                const participant = participantData || {
                  name: 'Peserta'
                };
                showBigNotification('warning', participant.name, 'SUDAH ABSEN', participant.participant_id || '');

                // Highlight existing row in table
                if (participant.participant_id) {
                  highlightExistingAttendance(participant.participant_id);
                }
              } else {
                showToast('warning', 'Anda sudah melakukan absensi sebelumnya');
              }
            } else {
              // Other errors
              if (isFullscreen || participantData) {
                showBigNotification('error', result.message || 'Gagal mencatat absensi', 'GAGAL');
              } else {
                showToast('error', result.message || 'Gagal mencatat absensi');
              }
            }
          }
        })
        .catch(error => {
          console.error('Error:', error);
          const errorMsg = 'Terjadi kesalahan saat mencatat absensi';
          if (isFullscreen) {
            showBigNotification('error', errorMsg, 'ERROR');
          } else {
            showToast('error', errorMsg);
          }
        });
    }

    function updateRecentAttendance(attendance) {
      const tbody = document.getElementById('recentAttendanceList');
      const newRow = tbody.insertRow(0);

      // Add data attribute for participant ID
      newRow.setAttribute('data-participant-id', attendance.participant.participant_id);

      const statusBadge = attendance.status === 'hadir' ?
        '<span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800 dark:bg-green-800 dark:text-green-100">Hadir</span>' :
        '<span class="px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800 dark:bg-yellow-800 dark:text-yellow-100">Izin</span>';

      newRow.innerHTML = `
        <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
          ${attendance.participant.name}
        </td>
        <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
          ${attendance.participant.origin}
        </td>
        <td class="px-4 py-3">
          ${statusBadge}
        </td>
        <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
          ${new Date().toLocaleTimeString('id-ID')}
        </td>
      `;

      // Add success highlight animation
      if (isFullscreen) {
        newRow.classList.add('bg-green-100', 'dark:bg-green-900/30', 'border-l-4', 'border-green-500');
        setTimeout(() => {
          newRow.classList.remove('bg-green-100', 'dark:bg-green-900/30', 'border-l-4', 'border-green-500');
        }, 3000);
      } else {
        newRow.classList.add('bg-green-50', 'dark:bg-green-900/20', 'transition-colors', 'duration-1000');
        setTimeout(() => {
          newRow.classList.remove('bg-green-50', 'dark:bg-green-900/20');
        }, 2000);
      }

      // Scroll to the new row
      const container = newRow.closest('.table-container');
      if (container) {
        // Small delay to ensure DOM is updated
        setTimeout(() => {
          const rowTop = newRow.offsetTop;
          const rowHeight = newRow.offsetHeight;
          const containerHeight = container.clientHeight;

          // Scroll to show the new row at the top with some padding
          container.scrollTop = rowTop - 50;
        }, 100);
      }
    }

    function showToast(type, message) {
      const toast = document.createElement('div');
      const bgColor = type === 'success' ? 'bg-green-500' : type === 'error' ? 'bg-red-500' : 'bg-yellow-500';

      toast.className =
        `${bgColor} text-white px-6 py-3 rounded-lg shadow-lg mb-4 transform transition-all duration-300 translate-x-full`;
      toast.textContent = message;

      document.getElementById('toastContainer').appendChild(toast);

      // Animate in
      setTimeout(() => {
        toast.classList.remove('translate-x-full');
      }, 100);

      // Remove after 3 seconds
      setTimeout(() => {
        toast.classList.add('translate-x-full');
        setTimeout(() => toast.remove(), 300);
      }, 3000);
    }

    function showBigNotification(type, mainText, statusText, subText = '') {
      const notification = document.getElementById('fullscreenNotification');
      const content = document.getElementById('notificationContent');

      // Colors based on type
      const colors = {
        success: {
          bg: 'bg-green-500',
          text: 'text-white',
          icon: `<svg class="w-32 h-32 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                   <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                 </svg>`
        },
        error: {
          bg: 'bg-red-500',
          text: 'text-white',
          icon: `<svg class="w-32 h-32 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                   <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                 </svg>`
        },
        warning: {
          bg: 'bg-yellow-500',
          text: 'text-white',
          icon: `<svg class="w-32 h-32 mx-auto mb-4" fill="currentColor" viewBox="0 0 20 20">
                   <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                 </svg>`
        }
      };

      const color = colors[type] || colors.error;

      content.innerHTML = `
        <div class="${color.bg} ${color.text} p-8 md:p-12 rounded-2xl shadow-2xl text-center max-w-2xl animate-bounce-in">
          ${color.icon}
          <h2 class="text-4xl md:text-6xl font-bold mb-4">${statusText}</h2>
          <p class="text-2xl md:text-3xl mb-2">${mainText}</p>
          ${subText ? `<p class="text-xl md:text-2xl opacity-80">${subText}</p>` : ''}
        </div>
      `;

      // Show notification
      notification.classList.remove('hidden');
      content.firstElementChild.classList.add('animate-bounce-in');

      // Auto hide after 2.5 seconds
      setTimeout(() => {
        content.firstElementChild.style.transform = 'scale(0)';
        setTimeout(() => {
          notification.classList.add('hidden');
        }, 300);
      }, 2500);
    }

    function highlightExistingAttendance(participantId) {
      const tbody = document.getElementById('recentAttendanceList');
      const rows = tbody.getElementsByTagName('tr');

      // Find the row with matching participant ID
      for (let row of rows) {
        if (row.getAttribute('data-participant-id') === participantId) {
          // Remove any existing highlight classes
          row.classList.remove('highlight-duplicate', 'highlight-duplicate-dark', 'bg-yellow-100',
            'dark:bg-yellow-900/30', 'border-l-4', 'border-yellow-500');

          // Force reflow to restart animation
          void row.offsetWidth;

          // Add highlight classes
          row.classList.add('border-l-4', 'border-yellow-500');
          if (document.documentElement.classList.contains('dark')) {
            row.classList.add('highlight-duplicate-dark');
          } else {
            row.classList.add('highlight-duplicate');
          }

          // Scroll to the highlighted row
          const container = row.closest('.table-container');
          if (container) {
            const rowTop = row.offsetTop;
            const rowHeight = row.offsetHeight;
            const containerHeight = container.clientHeight;
            const scrollTop = container.scrollTop;

            // Calculate if we need to scroll
            if (rowTop < scrollTop || rowTop + rowHeight > scrollTop + containerHeight) {
              container.scrollTop = rowTop - (containerHeight / 2) + (rowHeight / 2);
            }
          }

          // Remove border after animation completes
          setTimeout(() => {
            row.classList.remove('border-l-4', 'border-yellow-500');
          }, 3000);

          return true;
        }
      }

      return false;
    }

    // Cleanup on page unload
    window.addEventListener('beforeunload', function() {
      if (html5QrcodeScanner) {
        html5QrcodeScanner.clear();
      }
    });
  </script>

  @if(auth()->user()->hasRole('superadmin'))
  <!-- Modal Edit Attendance -->
  <div id="editAttendanceModal"
    class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
        Edit Status Absensi
      </h3>
      <form id="editAttendanceForm" onsubmit="saveAttendanceEdit(event)">
        <input type="hidden" id="edit-attendance-id">

        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Status Absensi
          </label>
          <select id="edit-attendance-status" required
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
            <option value="hadir">Hadir</option>
            <option value="izin">Izin</option>
            <option value="tidak_hadir">Tidak Hadir</option>
          </select>
        </div>

        <div class="flex space-x-2">
          <button type="submit"
            class="flex-1 px-4 py-2 bg-primary-600 text-white rounded hover:bg-primary-700 transition">
            Simpan
          </button>
          <button type="button" onclick="closeEditAttendanceModal()"
            class="flex-1 px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-500 transition">
            Batal
          </button>
        </div>
      </form>
    </div>
  </div>
  @endif
</x-apps>