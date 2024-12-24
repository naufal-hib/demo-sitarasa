<x-apps :title="$title">
  <div class="px-2 min-h-screen">
    <div class="flex flex-row items-center justify-between">
      <!-- Bagian Judul -->
      <div class="mr-4">
        <!-- Menambahkan margin-right agar ada jarak antara judul dan card -->
        <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">
          List Kegiatan {{ $groupName }}
        </h2>
      </div>
    </div>
    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
        <div
          class="w-full md:w-auto flex flex-col md:flex-row space-y-2 md:space-y-0 items-stretch md:items-center justify-end md:space-x-3 flex-shrink-0">
          <x-primary-tag-a type="button" href="/attendance/kegiatan-kelompok/create">
            <svg class="h-3.5 w-3.5 mr-2" fill="currentColor" viewbox="0 0 20 20" xmlns="http://www.w3.org/2000/svg"
              aria-hidden="true">
              <path clip-rule="evenodd" fill-rule="evenodd"
                d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
            </svg>
            Tambah Kegiatan
          </x-primary-tag-a>

        </div>
      </div>
      <div class="grid grid-cols-1 gap-4">
        @foreach ($kegiatanKelompok as $index => $kegiatan)
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md border border-gray-200 dark:border-gray-700 p-4">
          <div class="flex justify-between items-center mb-2">
            <div class="text-sm font-medium text-gray-900 dark:text-white">
              <span class="mr-2 text-gray-600 dark:text-gray-400">#{{ $index + 1 }}</span>
              {{ $kegiatan->name }} {{ $groupName }}
            </div>
            <!-- Tombol Hapus untuk Mobile -->
            <div>
              <button onclick="openDeleteModal('{{ $kegiatan->id }}')"
                class="inline-flex items-center px-2 py-1 text-gray-500 hover:text-red-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
              </button>
            </div>
          </div>

          <div class="flex flex-wrap gap-2 mt-3">
            @if(!$kegiatan->currentSession)
            <x-primary-button onclick="openSessionModal('{{ $kegiatan->id }}')"
              class="inline-flex items-center px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                <path fill-rule="evenodd"
                  d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                  clip-rule="evenodd" />
              </svg>
              Buka Absen
            </x-primary-button>
            @else
            <x-secondary-tag-a href="{{ route('attendance.sessions.form', $kegiatan->currentSession->id) }}"
              class="inline-flex items-center px-4 py-2">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm0-2a6 6 0 100-12 6 6 0 000 12z"
                  clip-rule="evenodd" />
              </svg>
              Masuk Sesi Absen
            </x-secondary-tag-a>

            <form action="{{ route('attendance.sessions.end', $kegiatan->currentSession->id) }}" method="POST"
              class="inline" onsubmit="return confirm('Yakin ingin menutup sesi absen ini?')">
              @csrf
              @method('PUT')
              <x-danger-button type="submit"
                class="inline-flex items-center px-4 py-2 bg-red-500 text-white rounded-md hover:bg-red-600">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd"
                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                    clip-rule="evenodd" />
                </svg>
                Tutup Absen
              </x-danger-button>
            </form>
            @endif
          </div>
        </div>
        @endforeach
      </div>
      <nav class="md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
        aria-label="Table navigation">
      </nav>
    </div>

    {{-- Divider --}}
    <div class="border-t border-gray-200 dark:border-gray-700 my-4"></div>

    {{-- History Section --}}
    <div class="p-4">
      <div class="flex justify-between items-center mb-4">
        <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">
          History Kegiatan
        </h3>
        <x-secondary-tag-a href="{{ route('attendance.keg-kelompok.history') }}" class="inline-flex items-center">
          <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd"
              d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v3.586L7.707 9.293a1 1 0 00-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 10.586V7z"
              clip-rule="evenodd" />
          </svg>
          Lihat History Lengkap
        </x-secondary-tag-a>
      </div>

    </div>
  </div>

  <!-- Modal untuk membuka sesi -->
  <div id="sessionModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full">
    <div
      class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800 transition-colors duration-300">
      <div class="mt-3">
        <h3 class="text-lg font-medium leading-6 text-gray-900 dark:text-gray-100 mb-4">Buka Sesi Absensi</h3>
        <form id="sessionForm" class="space-y-4">
          @csrf
          <input type="hidden" id="activityTypeId" name="activity_type_id">
          <div>
            <label for="start_time" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Waktu
              Mulai</label>
            <input type="datetime-local" id="start_time" name="start_time"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600">
          </div>
          <div>
            <label for="end_time" class="block text-sm font-medium text-gray-700 dark:text-gray-200">Waktu
              Selesai</label>
            <input type="datetime-local" id="end_time" name="end_time"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 dark:bg-gray-700 dark:text-gray-100 dark:border-gray-600">
          </div>
          <div class="flex justify-end space-x-3">
            <button type="button" onclick="closeSessionModal()"
              class="px-4 py-2 bg-gray-200 text-gray-800 dark:bg-gray-700 dark:text-gray-200 rounded-md hover:bg-gray-300 dark:hover:bg-gray-600">
              Batal
            </button>
            <button type="submit"
              class="px-4 py-2 bg-blue-500 text-white rounded-md hover:bg-blue-600 dark:bg-blue-600 dark:hover:bg-blue-700">
              Buka Sesi
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>


  <div id="attendance-container" data-session-id="{{ $kegiatan->currentSession->id ?? '' }}"
    data-has-active-session="{{ isset($kegiatan->currentSession) ? 'true' : 'false' }}">
    <!-- konten yang sudah ada -->
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="deleteConfirmModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="modal-title"
    role="dialog" aria-modal="true">
    <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
      <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
      <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>
      <div
        class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
          <div class="sm:flex sm:items-start">
            <div
              class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-red-100 sm:mx-0 sm:h-10 sm:w-10">
              <svg class="h-6 w-6 text-red-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                stroke="currentColor" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
              </svg>
            </div>
            <div class="mt-3 text-center sm:mt-0 sm:ml-4 sm:text-left">
              <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                Hapus Kegiatan
              </h3>
              <div class="mt-2">
                <p class="text-sm text-gray-500">
                  Apakah Anda yakin ingin menghapus kegiatan ini? <strong>SEMUA RIWAYAT ABSENSI YANG TERKAIT AKAN
                    HILANG PERMANEN</strong>.
                  Untuk mengonfirmasi, ketik <span class="font-bold">"YAKIN HAPUS"</span> di bawah ini:
                </p>
                <input type="text" id="deleteConfirmInput"
                  class="mt-2 w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500">
              </div>
            </div>
          </div>
        </div>
        <div class="bg-gray-50 px-4 py-3 sm:flex sm:flex-row-reverse sm:px-6">
          <form id="deleteForm" method="POST" class="inline">
            @csrf
            @method('DELETE')
            <button type="submit" id="confirmDeleteBtn" disabled
              class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-red-600 text-base font-medium text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 sm:ml-3 sm:w-auto sm:text-sm opacity-50 cursor-not-allowed">
              Hapus
            </button>
          </form>
          <button type="button" onclick="closeDeleteModal()"
            class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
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
  function openSessionModal(activityTypeId) {
    const modal = document.getElementById('sessionModal');
    const form = document.getElementById('sessionForm');
    const activityTypeInput = document.getElementById('activityTypeId');

    // Buat fungsi untuk mendapatkan waktu dalam format yang benar
    function getJakartaTime(addHours = 0) {
      const now = new Date();
      // Tambahkan offset untuk Asia/Jakarta (UTC+7)
      now.setHours(now.getHours() + 7);
      if (addHours) {
        now.setHours(now.getHours() + addHours);
      }
      // Format: YYYY-MM-DDTHH:mm
      return now.getUTCFullYear() + '-' +
        String(now.getUTCMonth() + 1).padStart(2, '0') + '-' +
        String(now.getUTCDate()).padStart(2, '0') + 'T' +
        String(now.getUTCHours()).padStart(2, '0') + ':' +
        String(now.getUTCMinutes()).padStart(2, '0');
    }

    // Set nilai default
    document.getElementById('start_time').value = getJakartaTime();
    document.getElementById('end_time').value = getJakartaTime(2); // 2 jam kemudian

    activityTypeInput.value = activityTypeId;
    modal.classList.remove('hidden');
  }

  function closeSessionModal() {
    const modal = document.getElementById('sessionModal');
    modal.classList.add('hidden');
  }

  // Auto-check session status every minute
  function checkSessionStatus(sessionId) {
    fetch(`/attendance/check-session-status/${sessionId}`)
      .then(response => response.json())
      .then(data => {
        if (!data.is_active) {
          window.location.reload();
        }
      });
  }

  document.getElementById('sessionForm').addEventListener('submit', function(e) {
    e.preventDefault();

    const activityTypeId = document.getElementById('activityTypeId').value;
    const formData = new FormData(this);

    fetch(`/attendance/sessions/${activityTypeId}/start`, {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
        }
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          // SweetAlert untuk notifikasi sukses
          Swal.fire({
            icon: 'success',
            title: 'Sukses!',
            text: data.message,
          }).then(() => {
            window.location.reload(); // Refresh halaman saat ini
          });
        } else {
          // SweetAlert untuk notifikasi error
          Swal.fire({
            icon: 'error',
            title: 'Error',
            text: data.message,
          });
        }
      })
      .catch(error => {
        console.error('Error:', error);
        // SweetAlert untuk menangani kesalahan
        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Terjadi kesalahan saat membuka sesi',
        });
      });
  });

  // Inisialisasi pengecekan status
  const container = document.getElementById('attendance-container');
  const hasActiveSession = container.dataset.hasActiveSession === 'true';
  const sessionId = container.dataset.sessionId;

  if (hasActiveSession && sessionId) {
    setInterval(function() {
      checkSessionStatus(sessionId);
    }, 60000); // Cek setiap 1 menit
  }
</script>

<script>
  function openDeleteModal(kegiatanId) {
    const modal = document.getElementById('deleteConfirmModal');
    const deleteForm = document.getElementById('deleteForm');
    const confirmInput = document.getElementById('deleteConfirmInput');
    const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

    // Reset input and button
    confirmInput.value = '';
    confirmDeleteBtn.disabled = true;
    confirmDeleteBtn.classList.add('opacity-50', 'cursor-not-allowed');

    // Set form action
    deleteForm.action = `/attendance/kegiatan-kelompok/${kegiatanId}`;

    modal.classList.remove('hidden');

    confirmInput.addEventListener('input', function() {
      if (this.value === 'YAKIN HAPUS') {
        confirmDeleteBtn.disabled = false;
        confirmDeleteBtn.classList.remove('opacity-50', 'cursor-not-allowed');
      } else {
        confirmDeleteBtn.disabled = true;
        confirmDeleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
      }
    });
  }

  function closeDeleteModal() {
    const modal = document.getElementById('deleteConfirmModal');
    modal.classList.add('hidden');
  }
</script>