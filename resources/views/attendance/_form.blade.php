<x-apps>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 leading-tight">
      Absensi {{ $session->activityType->name }}
    </h2>
  </x-slot>

  <div class="py-12 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden ">
      <div class="overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6  border-b border-gray-200 ">
          <!-- Tabs untuk switch antara QR dan Manual -->


          <!-- QR Scanner Section -->
          <div id="qr-content" class="space-y-6">
            <!-- Scanner Container -->
            <div class="flex justify-center">
              <div id="reader" class="w-full max-w-md aspect-square border-2 border-gray-300 rounded-lg overflow:auto">
              </div>
            </div>
          </div>

          <!-- Manual Input Section -->
          <div class=" mb-8">
            <form id="attendanceForm" class="space-y-4">
              @csrf
              <div>
                <x-input-label for="nig" value="Nomor Induk Generus (NIG)" />
                <x-text-input id="nig" type="text" name="nig" class="mt-1 block w-full" required autofocus />
                <div id="error-message" class="text-red-500 text-sm mt-1 hidden"></div>
              </div>
              <x-primary-button type="submit">
                Absen
              </x-primary-button>
              <!-- Tombol Search by Name -->
              <x-secondary-button type="button" data-modal-target="searchModal" data-modal-toggle="searchModal"
                class="ml-2">
                Search by Name
              </x-secondary-button>
            </form>
          </div>


          <div class="mt-6">
            <h3 class="text-lg font-medium mb-4 dark:text-gray-200">Daftar Kehadiran</h3>
            <div class="overflow-x-auto">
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
                      Waktu Absen
                    </th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                      Status
                    </th>
                  </tr>
                </thead>
                <tbody class="divide-y divide-gray-200">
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
                      {{ $attendance->status ?? '-' }}
                    </td>
                  </tr>
                  @endforeach
                </tbody>

              </table>
            </div>
            <nav class="md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
              aria-label="Table navigation">
              {{ $attendances->links() }}
            </nav>
          </div>
        </div>
      </div>
    </div>
  </div>


  <!-- Modal Search -->

  <div data-session-id="{{ $session->id }}" id="searchModal" tabindex="-1" aria-hidden="true"
    class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full">

    <div class="relative w-full max-w-4xl max-h-full">
      <!-- Modal content -->
      <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
        <!-- Modal header -->
        <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600">
          <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
            Search by Name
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
              placeholder="Cari nama...">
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
          </div>
        </div>
      </div>
    </div>
  </div>
</x-apps>

<script>
  // Fungsi untuk menangani absensi (digunakan oleh kedua metode)
  function handleAttendance(nig, status = 'hadir') { // Tambahkan parameter status dengan default 'hadir'
    const submitButton = document.querySelector('button[type="submit"]');

    // Disable submit button
    submitButton.disabled = true;

    // Get CSRF token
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
          status: status // Tambahkan status ke body request
        })
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // Clear form dan error message jika ada
          const nigInput = document.getElementById('nig');
          if (nigInput) {
            nigInput.value = '';
          }

          // Add new row to table
          const table = document.querySelector('#attendanceTable tbody');
          const newRow = table.insertRow(0);

          // Update table row to include status
          newRow.innerHTML = `
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    ${table.rows.length}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    ${data.attendance.generation.name}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    ${data.attendance.attendance_time}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm">
                    ${data.attendance.status}
                </td>
            `;

          // Show success message with SweetAlert and reload page
          Swal.fire({
            icon: 'success',
            title: data.message,
            showConfirmButton: false,
            timer: 2000
          }).then(() => {
            window.location.reload();
          });

        } else {
          // Show error message with SweetAlert
          Swal.fire({
            icon: 'error',
            title: data.message,
            showConfirmButton: false,
            timer: 2000
          });
        }
      })
      .catch(error => {
        // Show error message with SweetAlert for general errors
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Terjadi kesalahan. Silakan coba lagi.',
          showConfirmButton: false,
          timer: 3000
        });
        console.error('Error:', error);
      })
      .finally(() => {
        // Re-enable submit button
        submitButton.disabled = false;
      });
  }

  // Event listener untuk form manual
  document.getElementById('attendanceForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const nig = document.getElementById('nig').value;
    handleAttendance(nig, 'hadir'); // Tambahkan status 'hadir'
  });

  // Konfigurasi dan inisialisasi QR Scanner
  const qrConfig = {
    fps: 10,
    qrbox: {
      width: 250,
      height: 250
    },
    rememberLastUsedCamera: true,
    supportedScanTypes: [Html5QrcodeScanType.SCAN_TYPE_CAMERA]
  };

  // Fungsi callback untuk QR scan
  function onScanSuccess(decodedText, decodedResult) {
    // Handle the scanned NIG with status 'hadir'
    handleAttendance(decodedText, 'hadir');

    // Pause scanner sebentar untuk menghindari multiple scans
    html5QrcodeScanner.pause(true);

    // Resume scanner setelah 3 detik
    setTimeout(() => {
      html5QrcodeScanner.resume();
    }, 3000);
  }

  // Inisialisasi QR Scanner
  const html5QrcodeScanner = new Html5QrcodeScanner(
    "reader",
    qrConfig,
    /* verbose= */
    false
  );

  // Render QR Scanner
  html5QrcodeScanner.render(onScanSuccess);
</script>

<script>
  // Fungsi untuk mencari data generasi
  let searchTimeout;
  const searchInput = document.getElementById('searchInput');
  const searchResults = document.getElementById('searchResults');

  // Tambahkan fungsi untuk mendapatkan session ID dari URL atau data attribute
  function getSessionId() {
    // You can store the session ID in a data attribute in your HTML
    return document.querySelector('[data-session-id]').dataset.sessionId;
  }

  function getBaseUrl() {
    return window.location.origin;
  }

  searchInput.addEventListener('input', function(e) {
    clearTimeout(searchTimeout);
    const searchTerm = e.target.value;

    if (!searchTerm) {
      searchResults.innerHTML = '';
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
        fetchGenerations(searchTerm);
      }
    }, 300);
  });

  function fetchGenerations(searchTerm) {
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const baseUrl = getBaseUrl();
    const url = `${baseUrl}/api/generations/search?term=${encodeURIComponent(searchTerm)}`;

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
          return response.text().then(text => {
            throw new Error(`HTTP error! status: ${response.status}`);
          });
        }
        return response.json();
      })
      .then(response => {
        searchResults.innerHTML = '';

        if (!response.success) {
          throw new Error(response.message || 'Terjadi kesalahan');
        }

        const generations = response.data;

        if (generations.length === 0) {
          searchResults.innerHTML = `
                <tr>
                    <td colspan="4" class="px-6 py-4 text-center">
                        Tidak ada data yang ditemukan
                    </td>
                </tr>
            `;
          return;
        }

        generations.forEach(generation => {
          const row = document.createElement('tr');
          row.className = 'bg-white border-b dark:bg-gray-800 dark:border-gray-700';
          row.innerHTML = `
                <td class="px-6 py-4">${generation.name || '-'}</td>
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
      })
      .catch(error => {
        searchResults.innerHTML = `
            <tr>
                <td colspan="4" class="px-6 py-4 text-center text-red-500">
                    Terjadi kesalahan saat mencari data: ${error.message}
                </td>
            </tr>
        `;

        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: `Terjadi kesalahan saat mencari data: ${error.message}`,
          showConfirmButton: false,
          timer: 3000
        });
      });
  }

  function handleAttendanceFromSearch(nig, status) {
    handleAttendance(nig, status);

    const modal = document.getElementById('searchModal');
    const modalInstance = flowbite.Modal.getInstance(modal);
    modalInstance.hide();

    searchInput.value = '';
    searchResults.innerHTML = '';
  }

  function handleAttendance(nig, status) {
    const token = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const baseUrl = getBaseUrl();
    const sessionId = getSessionId(); // Get the session ID

    // Use the correct route structure
    fetch(`${baseUrl}/attendance/sessions/${sessionId}/record`, {
        method: 'POST',
        headers: {
          'Accept': 'application/json',
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': token
        },
        body: JSON.stringify({
          nig: nig,
          status: status
        })
      })
      .then(response => response.json())
      .then(response => {
        if (response.success) {
          Swal.fire({
            icon: 'success',
            title: 'Sukses',
            text: response.message,
            showConfirmButton: false,
            timer: 1500
          });
        } else {
          throw new Error(response.message);
        }
      })
      .catch(error => {
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: error.message,
          showConfirmButton: false,
          timer: 3000
        });
      });
  }
</script>