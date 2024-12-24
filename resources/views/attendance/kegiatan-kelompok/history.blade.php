<x-apps>

  <div class="px-4 sm:px-6 min-h-screen max-w-7xl mx-auto">
    <div class="flex flex-col sm:flex-row items-center justify-between mb-6">
      <div class="mb-4 sm:mb-0">
        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
          History Kegiatan Kelompok {{ $groupName }}
        </h2>
      </div>
      <x-secondary-tag-a href="/attendance/kegiatan-kelompok" class="inline-flex items-center">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2" viewBox="0 0 20 20" fill="currentColor">
          <path fill-rule="evenodd"
            d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
            clip-rule="evenodd" />
        </svg>
        Kembali
      </x-secondary-tag-a>
    </div>

    <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg overflow-hidden">
      <div class="divide-y dark:divide-gray-700">
        @foreach($sessions as $index => $session)
        <div class="p-4 space-y-2 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
          <div class="flex justify-between items-center">
            <div class="text-sm text-gray-500 dark:text-gray-300">
              No. {{ $index + 1 }}
            </div>
            <span
              class="px-2 py-1 rounded-full text-xs font-medium 
                        {{ $session->is_active ? 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300' : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300' }}">
              {{ $session->is_active ? 'Sedang Berlangsung' : 'Selesai' }}
            </span>
          </div>

          <div class="text-sm text-gray-900 dark:text-white font-medium">
            {{ $session->activityType->name }}
          </div>

          <div class="text-sm text-gray-500 dark:text-gray-300">
            {{ $session->start_time->format('d F Y') }}
          </div>

          <div class="flex justify-between items-center pt-2 border-t dark:border-gray-700">
            <div class="flex space-x-2">
              <x-secondary-tag-a href="{{ route('attendance.keg-daerah.show', $session->id) }}"
                class="inline-flex items-center px-3 py-1 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                  <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                  <path fill-rule="evenodd"
                    d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
                    clip-rule="evenodd" />
                </svg>
                Detail
              </x-secondary-tag-a>
              <x-secondary-tag-a href="{{ route('attendance.keg-daerah.pdf', $session->id) }}"
                class="inline-flex items-center px-3 py-1 text-sm">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd"
                    d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z"
                    clip-rule="evenodd" />
                </svg>
                PDF
              </x-secondary-tag-a>
              <button data-session-id="{{ $session->id }}"
                class="delete-session-btn text-gray-500 hover:text-red-600 transition-colors p-2"
                title="Hapus Kegiatan">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                  stroke="currentColor">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
              </button>
            </div>
          </div>
        </div>
        @endforeach
      </div>

      @if($sessions->hasPages())
      <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700">
        {{ $sessions->links() }}
      </div>
      @endif
    </div>
  </div>

  <!-- Delete Confirmation Modal -->
  <div id="deleteConfirmModal"
    class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden flex items-center justify-center">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 w-96">
      <h2 class="text-lg font-semibold mb-4 text-red-600">Konfirmasi Penghapusan</h2>
      <p class="text-sm text-gray-600 dark:text-gray-300 mb-4">
        Apakah Anda yakin ingin menghapus kegiatan ini? Semua absensi yang terkait akan dihapus
        <strong>PERMANEN</strong>.
      </p>
      <div class="mb-4">
        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">
          Ketik "YAKIN HAPUS" untuk mengonfirmasi:
        </label>
        <input type="text" id="confirmText"
          class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">
      </div>
      <div class="flex justify-end space-x-2">
        <button id="cancelDelete" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-md">Batal</button>
        <button id="confirmDelete" disabled
          class="px-4 py-2 text-sm bg-red-500 text-white rounded-md opacity-50 cursor-not-allowed">
          Hapus
        </button>
      </div>
    </div>
  </div>
</x-apps>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const deleteButtons = document.querySelectorAll('.delete-session-btn');
    const modal = document.getElementById('deleteConfirmModal');
    const confirmText = document.getElementById('confirmText');
    const confirmDeleteBtn = document.getElementById('confirmDelete');
    const cancelDeleteBtn = document.getElementById('cancelDelete');
    let currentSessionId = null;

    deleteButtons.forEach(btn => {
      btn.addEventListener('click', function() {
        currentSessionId = this.getAttribute('data-session-id');
        modal.classList.remove('hidden');
        confirmText.value = '';
        confirmDeleteBtn.disabled = true;
        confirmDeleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
      });
    });

    confirmText.addEventListener('input', function() {
      if (this.value.trim() === 'YAKIN HAPUS') {
        confirmDeleteBtn.disabled = false;
        confirmDeleteBtn.classList.remove('opacity-50', 'cursor-not-allowed');
      } else {
        confirmDeleteBtn.disabled = true;
        confirmDeleteBtn.classList.add('opacity-50', 'cursor-not-allowed');
      }
    });

    confirmDeleteBtn.addEventListener('click', function() {
      if (currentSessionId) {
        fetch(`/attendance/kegiatan-kelompok/destroy/${currentSessionId}`, {
            method: 'DELETE',
            headers: {
              'X-CSRF-TOKEN': '{{ csrf_token() }}',
              'Accept': 'application/json'
            }
          })
          .then(response => response.json())
          .then(data => {
            if (data.success) {
              window.location.reload();
            } else {
              alert(data.message || 'Gagal menghapus kegiatan');
            }
          })
          .catch(error => {
            console.error('Error:', error);
            alert('Terjadi kesalahan saat menghapus kegiatan');
          });
      }
    });

    cancelDeleteBtn.addEventListener('click', function() {
      modal.classList.add('hidden');
    });
  });
</script>