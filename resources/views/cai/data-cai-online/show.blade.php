<x-apps>
  <div class="px-4 min-h-screen max-w-7xl mx-auto">
    <div class="py-6">
      <!-- Header -->
      <div class="mb-6">
        <nav class="flex text-sm text-gray-500 dark:text-gray-400 mb-4">
          <a href="{{ route('cai-activities.index') }}" class="hover:text-gray-700 dark:hover:text-gray-300">
            Data CAI Online
          </a>
          <span class="mx-2">/</span>
          <span class="text-gray-900 dark:text-gray-100">{{ $activity->name }}</span>
        </nav>

        <div class="flex justify-between items-center">
          <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
              Detail {{ $activity->name }}
            </h2>
            @if($activity->prefix_code)
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
              Kode Prefix: <span
                class="font-mono bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded">{{ $activity->prefix_code }}</span>
            </p>
            @else
            <p class="text-sm text-red-600 dark:text-red-400 mt-1">
              ⚠️ Kode prefix belum diset. Silakan edit kegiatan untuk menambah prefix.
            </p>
            @endif
          </div>
          @if(auth()->user()->roles->pluck('name')->contains('superadmin'))
          <div class="flex space-x-2">
            <x-secondary-tag-a href="{{ route('cai-activities.edit', $activity) }}">
              <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path
                  d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
              </svg>
              Edit
            </x-secondary-tag-a>
            <form action="{{ route('cai-activities.destroy', $activity) }}" method="POST" class="inline">
              @csrf
              @method('DELETE')
              <x-danger-button type="submit" onclick="return confirm('Yakin ingin menghapus kegiatan ini?')">
                <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd"
                    d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm4 0a1 1 0 012 0v6a1 1 0 11-2 0V8z"
                    clip-rule="evenodd" />
                </svg>
                Hapus
              </x-danger-button>
            </form>
          </div>
          @else
          <span class="text-gray-400 dark:text-gray-500 text-xs">-</span>
          @endif
        </div>
      </div>

      <!-- Section 1: Sistem Absensi -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
        <div class="p-6">
          <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
              Sistem Absensi
            </h3>
            @if($hasConfig)
            <x-primary-tag-a href="{{ route('cai-attendance.dashboard', $activity) }}">
              <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M6 2a1 1 0 00-1 1v1H4a2 2 0 00-2 2v10a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-1V3a1 1 0 10-2 0v1H7V3a1 1 0 00-1-1zM4 8h12v8H4V8z"
                  clip-rule="evenodd" />
              </svg>
              Kelola Absensi
            </x-primary-tag-a>
            @else
            <x-primary-button onclick="window.location.href='{{ route('cai-attendance.dashboard', $activity) }}'">
              <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm1-11a1 1 0 10-2 0v2H7a1 1 0 100 2h2v2a1 1 0 102 0v-2h2a1 1 0 100-2h-2V7z"
                  clip-rule="evenodd" />
              </svg>
              Setup Absensi
            </x-primary-button>
            @endif
          </div>

          @if($hasConfig)
          <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            Absensi sudah dikonfigurasi. Klik tombol di atas untuk mengelola absensi harian.
          </p>
          @else
          <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
            Belum ada konfigurasi absensi. Klik tombol di atas untuk melakukan setup awal.
          </p>
          @endif
        </div>
      </div>

      <!-- Section 2: Manajemen Peserta -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow mb-6">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
          <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
              Data Peserta
            </h3>
            <div class="flex space-x-2">
              <x-primary-button onclick="openAddParticipantModal()">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd"
                    d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z"
                    clip-rule="evenodd" />
                </svg>
                Tambah Peserta
              </x-primary-button>

              <!-- Tombol Import Excel -->
              <x-secondary-button onclick="openImportModal()">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd"
                    d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zM6.293 6.707a1 1 0 010-1.414l3-3a1 1 0 011.414 0l3 3a1 1 0 01-1.414 1.414L11 5.414V13a1 1 0 11-2 0V5.414L7.707 6.707a1 1 0 01-1.414 0z"
                    clip-rule="evenodd" />
                </svg>
                Import Excel
              </x-secondary-button>

              <x-secondary-button
                onclick="window.location.href='{{ route('cai-participants.export', $activity->id) }}'">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd"
                    d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                    clip-rule="evenodd" />
                </svg>
                Export Excel
              </x-secondary-button>
            </div>
          </div>
        </div>

        <!-- Table Peserta -->
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
              <tr>
                <th
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  ID Peserta
                </th>
                <th
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Nama Lengkap
                </th>
                <th
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Kiriman/Dapukan
                </th>
                <th
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Lainnya
                </th>
                <th
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Aksi
                </th>
              </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
              @forelse($participants as $participant)
              <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono font-medium text-gray-900 dark:text-gray-100">
                  {{ $participant->participant_id }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                  {{ $participant->name }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                  {{ $participant->origin }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500 dark:text-gray-400">
                  {{ $participant->other_info ?? '-' }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                  @if(auth()->user()->roles->pluck('name')->contains('superadmin'))
                  <button onclick="editParticipant({{ $participant->id }})"
                    class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300 mr-3">
                    Edit
                  </button>
                  <form action="{{ route('cai-participants.destroy', $participant) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Yakin ingin menghapus peserta ini?')"
                      class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                      Hapus
                    </button>
                  </form>
                  @else
                  <span class="text-gray-400 dark:text-gray-500 text-xs">-</span>
                  @endif
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="5" class="px-6 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                  Belum ada peserta terdaftar
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        @if($participants->hasPages())
        <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-700">
          {{ $participants->links() }}
        </div>
        @endif
      </div>
    </div>
  </div>

  <!-- Modal Add Participant -->
  <div id="addParticipantModal"
    class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
      <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Tambah Peserta Baru</h3>

      <form action="{{ route('cai-participants.store') }}" method="POST">
        @csrf
        <input type="hidden" name="cai_activity_id" value="{{ $activity->id }}">

        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap</label>
            <input type="text" name="name" required
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kiriman/Dapukan</label>
            <input type="text" name="origin" required
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Lainnya</label>
            <input type="text" name="other_info" placeholder="Contoh: Ukuran L, Alergi makanan, dll"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
          </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
          <button type="button" onclick="closeAddParticipantModal()"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
            Batal
          </button>
          <x-primary-button type="submit">
            Simpan
          </x-primary-button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Edit Participant -->
  <div id="editParticipantModal"
    class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
      <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Edit Peserta</h3>

      <form id="editParticipantForm" method="POST">
        @csrf
        @method('PUT')

        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">ID Peserta</label>
            <input type="text" id="edit_participant_id" readonly
              class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm dark:bg-gray-600 dark:border-gray-600 dark:text-white sm:text-sm cursor-not-allowed">
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Nama Lengkap</label>
            <input type="text" name="name" id="edit_name" required
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Kiriman/Dapukan</label>
            <input type="text" name="origin" id="edit_origin" required
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Lainnya</label>
            <input type="text" name="other_info" id="edit_other_info"
              placeholder="Contoh: Ukuran L, Alergi makanan, dll"
              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
          </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
          <button type="button" onclick="closeEditParticipantModal()"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
            Batal
          </button>
          <x-primary-button type="submit">
            Update
          </x-primary-button>
        </div>
      </form>
    </div>
  </div>

  <!-- Modal Import Excel -->
  <div id="importModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
      <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Import Peserta dari Excel</h3>

      <form id="importForm" enctype="multipart/form-data">
        @csrf
        <input type="hidden" name="cai_activity_id" value="{{ $activity->id }}">

        <div class="space-y-4">
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Download Template
            </label>
            <a href="{{ route('cai-participants.template', $activity->id) }}"
              class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500">
              <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M3 17a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1zm3.293-7.707a1 1 0 011.414 0L9 10.586V3a1 1 0 112 0v7.586l1.293-1.293a1 1 0 111.414 1.414l-3 3a1 1 0 01-1.414 0l-3-3a1 1 0 010-1.414z"
                  clip-rule="evenodd" />
              </svg>
              Download Template Excel
            </a>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">File Excel</label>
            <input type="file" name="file" accept=".xlsx,.xls,.csv" required
              class="mt-1 block w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-primary-50 file:text-primary-700 hover:file:bg-primary-100">
            <p class="mt-1 text-xs text-gray-500">Format: xlsx, xls, atau csv (maksimal 2MB)</p>
          </div>
        </div>

        <div class="mt-6 flex justify-end space-x-3">
          <button type="button" onclick="closeImportModal()"
            class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 dark:bg-gray-600 dark:text-gray-200 dark:hover:bg-gray-500">
            Batal
          </button>
          <x-primary-button type="submit">
            Import
          </x-primary-button>
        </div>
      </form>

      <!-- Progress dan hasil import -->
      <div id="importProgress" class="hidden mt-4">
        <div class="bg-blue-50 border border-blue-200 rounded-md p-4">
          <div class="flex">
            <div class="flex-shrink-0">
              <svg class="animate-spin h-5 w-5 text-blue-500" xmlns="http://www.w3.org/2000/svg" fill="none"
                viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                <path class="opacity-75" fill="currentColor"
                  d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z">
                </path>
              </svg>
            </div>
            <div class="ml-3">
              <p class="text-sm text-blue-800">Mengimpor data...</p>
            </div>
          </div>
        </div>
      </div>

      <div id="importResult" class="hidden mt-4"></div>
    </div>
  </div>

  @push('scripts')
  <script>
    // Modal functions
    function openAddParticipantModal() {
      document.getElementById('addParticipantModal').classList.remove('hidden');
    }

    function closeAddParticipantModal() {
      document.getElementById('addParticipantModal').classList.add('hidden');
    }

    function openImportModal() {
      document.getElementById('importModal').classList.remove('hidden');
    }

    function closeImportModal() {
      document.getElementById('importModal').classList.add('hidden');
      document.getElementById('importProgress').classList.add('hidden');
      document.getElementById('importResult').classList.add('hidden');
      document.getElementById('importForm').reset();
    }

    // Edit Participant Functions
    function editParticipant(id) {
      // Fetch participant data
      fetch(`/cai/cai-participants/${id}/edit`)
        .then(response => response.json())
        .then(data => {
          // Populate edit form
          document.getElementById('edit_participant_id').value = data.participant_id;
          document.getElementById('edit_name').value = data.name;
          document.getElementById('edit_origin').value = data.origin;
          document.getElementById('edit_other_info').value = data.other_info || '';

          // Set form action
          document.getElementById('editParticipantForm').action = `/cai/cai-participants/${id}`;

          // Show modal
          document.getElementById('editParticipantModal').classList.remove('hidden');
        })
        .catch(error => {
          console.error('Error:', error);
          alert('Error loading participant data');
        });
    }

    function closeEditParticipantModal() {
      document.getElementById('editParticipantModal').classList.add('hidden');
    }

    // Handle edit form submission
    document.getElementById('editParticipantForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const formData = new FormData(this);
      const actionUrl = this.action;

      fetch(actionUrl, {
          method: 'POST',
          body: formData,
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
        })
        .then(response => {
          if (response.ok) {
            // Tutup modal
            closeEditParticipantModal();

            // Show success notification
            showSuccessNotification('Data peserta berhasil diperbarui!');

            // Reload page after short delay to show notification
            setTimeout(() => {
              location.reload();
            }, 1500);
          } else {
            response.text().then(text => {
              console.error('Error:', text);
              showErrorNotification('Error: Gagal memperbarui data peserta');
            });
          }
        })
        .catch(error => {
          console.error('Error:', error);
          showErrorNotification('Error: Terjadi kesalahan jaringan');
        });
    });

    // Notification functions
    function showSuccessNotification(message) {
      showNotification(message, 'success');
    }

    function showErrorNotification(message) {
      showNotification(message, 'error');
    }

    function showNotification(message, type) {
      // Create notification element di tengah layar
      const notification = document.createElement('div');
      notification.className = `fixed inset-0 z-50 flex items-center justify-center`;

      notification.innerHTML = `
        <div class="fixed inset-0 bg-black bg-opacity-50"></div>
        <div class="relative p-6 rounded-lg shadow-2xl transition-all duration-300 transform scale-95 ${
          type === 'success' 
            ? 'bg-green-500 text-white' 
            : 'bg-red-500 text-white'
        }">
          <div class="flex items-center">
            <svg class="w-6 h-6 mr-3" fill="currentColor" viewBox="0 0 20 20">
              ${type === 'success' 
                ? '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />'
                : '<path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />'
              }
            </svg>
            <div>
              <h3 class="text-lg font-medium">
                ${type === 'success' ? 'Berhasil!' : 'Error!'}
              </h3>
              <p class="text-sm opacity-90">${message}</p>
            </div>
          </div>
        </div>
      `;

      // Add to page
      document.body.appendChild(notification);

      // Animate in
      setTimeout(() => {
        const modalContent = notification.querySelector('div[class*="relative"]');
        modalContent.style.transform = 'scale(1)';
      }, 100);

      // Remove after 3 seconds
      setTimeout(() => {
        const modalContent = notification.querySelector('div[class*="relative"]');
        modalContent.style.transform = 'scale(0.95)';
        modalContent.style.opacity = '0';
        setTimeout(() => {
          if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
          }
        }, 300);
      }, 3000);
    }

    // Import Excel function
    document.getElementById('importForm').addEventListener('submit', function(e) {
      e.preventDefault();

      const formData = new FormData(this);
      const progressDiv = document.getElementById('importProgress');
      const resultDiv = document.getElementById('importResult');

      // Show progress
      progressDiv.classList.remove('hidden');
      resultDiv.classList.add('hidden');

      fetch('{{ route("cai-participants.import") }}', {
          method: 'POST',
          body: formData,
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
          }
        })
        .then(response => response.json())
        .then(data => {
          progressDiv.classList.add('hidden');

          if (data.success) {
            resultDiv.innerHTML = `
            <div class="bg-green-50 border border-green-200 rounded-md p-4">
              <div class="flex">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd" />
                  </svg>
                </div>
                <div class="ml-3">
                  <p class="text-sm text-green-800">${data.message}</p>
                </div>
              </div>
            </div>
          `;

            // Reload page after 2 seconds
            setTimeout(() => {
              location.reload();
            }, 2000);
          } else {
            let errorHtml = `
            <div class="bg-red-50 border border-red-200 rounded-md p-4">
              <div class="flex">
                <div class="flex-shrink-0">
                  <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                  </svg>
                </div>
                <div class="ml-3">
                  <p class="text-sm text-red-800 font-medium">${data.message}</p>
          `;

            if (data.errors && data.errors.length > 0) {
              errorHtml += '<ul class="mt-2 text-sm text-red-700 list-disc list-inside">';
              data.errors.forEach(error => {
                errorHtml += `<li>${error}</li>`;
              });
              errorHtml += '</ul>';
            }

            errorHtml += `
                </div>
              </div>
            </div>
          `;

            resultDiv.innerHTML = errorHtml;
          }

          resultDiv.classList.remove('hidden');
        })
        .catch(error => {
          progressDiv.classList.add('hidden');
          resultDiv.innerHTML = `
          <div class="bg-red-50 border border-red-200 rounded-md p-4">
            <p class="text-sm text-red-800">Error: ${error.message}</p>
          </div>
        `;
          resultDiv.classList.remove('hidden');
        });
    });
  </script>
  @endpush
</x-apps>