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
          <a href="{{ route('cai-activities.show', $activity) }}" class="hover:text-gray-700 dark:hover:text-gray-300">
            {{ $activity->name }}
          </a>
          <span class="mx-2">/</span>
          <a href="{{ route('cai-attendance.dashboard', $activity) }}"
            class="hover:text-gray-700 dark:hover:text-gray-300">
            Dashboard Absensi
          </a>
          <span class="mx-2">/</span>
          <span class="text-gray-900 dark:text-gray-100">Hari {{ $day }}</span>
        </nav>

        <div class="flex justify-between items-center">
          <div>
            <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
              Absensi {{ $activity->name }}
            </h2>
            <p class="text-gray-600 dark:text-gray-400 mt-1">
              {{ $date->format('l, d F Y') }}
            </p>
          </div>
          <x-secondary-button onclick="showDailyExportOptions()">
            <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z"
                clip-rule="evenodd" />
            </svg>
            Export Hari Ini
          </x-secondary-button>
        </div>
      </div>

      <!-- Session Controls -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
          Kontrol Sesi
        </h3>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4">
          @foreach($sessions as $session)
          <div
            class="border {{ $session->status === 'open' ? 'border-green-500' : 'border-gray-300' }} dark:border-gray-600 rounded-lg p-4">
            <div class="flex justify-between items-center mb-3">
              <h4 class="font-medium text-gray-900 dark:text-gray-100 flex items-center">
                <span class="session-name" data-session-id="{{ $session->id }}">{{ $session->getDisplayName() }}</span>
                <button onclick="editSessionName({{ $session->id }}, '{{ $session->getDisplayName() }}')"
                  class="ml-2 text-gray-500 hover:text-gray-700 dark:hover:text-gray-300 transition-colors">
                  <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20">
                    <path
                      d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                  </svg>
                </button>
              </h4>
              @if($session->status === 'open')
              <span
                class="px-2 py-1 text-xs bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300 rounded-full">
                Aktif
              </span>
              @elseif($session->status === 'closed')
              <span
                class="px-2 py-1 text-xs bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300 rounded-full">
                Selesai
              </span>
              @endif
            </div>

            <div class="space-y-2">
              @if($session->status === 'locked')
              <form action="{{ route('cai-attendance.toggle-session', $session) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="open">
                <x-primary-button type="submit" class="w-full justify-center text-xs">
                  Mulai Absen
                </x-primary-button>
              </form>
              @elseif($session->status === 'open')
              <x-secondary-tag-a href="{{ route('cai-attendance.input', [$activity, $session]) }}"
                class="w-full justify-center text-xs">
                Input Absen
              </x-secondary-tag-a>
              <form action="{{ route('cai-attendance.toggle-session', $session) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="close">
                <x-danger-button type="submit" class="w-full justify-center text-xs">
                  Stop Sesi
                </x-danger-button>
              </form>
              @else
              <form action="{{ route('cai-attendance.toggle-session', $session) }}" method="POST">
                @csrf
                <input type="hidden" name="action" value="open">
                <x-secondary-button type="submit" class="w-full justify-center text-xs">
                  Buka Lagi
                </x-secondary-button>
              </form>
              @endif
            </div>
          </div>
          @endforeach
        </div>
      </div>

      <!-- Attendance Monitor -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow overflow-hidden">
        <div class="p-6 border-b border-gray-200 dark:border-gray-700">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
            Monitor Absensi
          </h3>
        </div>

        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-50 dark:bg-gray-700">
              <tr>
                <th
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Nama
                </th>
                <th
                  class="px-6 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Kiriman/Dapukan
                </th>
                @foreach($sessions as $session)
                <th
                  class="px-6 py-3 text-center text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  <span class="session-header-{{ $session->id }}">{{ $session->getDisplayName() }}</span>
                </th>
                @endforeach
              </tr>
            </thead>
            <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
              @foreach($attendanceData as $data)
              <tr>
                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900 dark:text-gray-100">
                  {{ $data['participant']->name }}
                </td>
                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900 dark:text-gray-100">
                  {{ $data['participant']->origin }}
                </td>
                @foreach($sessions as $session)
                <td class="px-6 py-4 whitespace-nowrap text-center">
                  @php
                  $attendance = $data['sessions'][$session->id] ?? null;
                  @endphp

                  @if($attendance)
                  @if($attendance->status === 'hadir')
                  <span class="text-2xl">✅</span>
                  @else
                  <span class="text-2xl">ℹ️</span>
                  @endif
                  @elseif($session->status === 'closed')
                  <span class="text-2xl">❌</span>
                  @else
                  <span class="text-gray-400">-</span>
                  @endif
                </td>
                @endforeach
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>

        <!-- Legend -->
        <div class="p-4 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600">
          <div class="flex flex-wrap gap-4 text-sm">
            <div class="flex items-center">
              <span class="text-2xl mr-2">✅</span>
              <span class="text-gray-600 dark:text-gray-400">Hadir</span>
            </div>
            <div class="flex items-center">
              <span class="text-2xl mr-2">ℹ️</span>
              <span class="text-gray-600 dark:text-gray-400">Izin</span>
            </div>
            <div class="flex items-center">
              <span class="text-2xl mr-2">❌</span>
              <span class="text-gray-600 dark:text-gray-400">Tidak Hadir</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Export Options Modal -->
  <div id="dailyExportModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
        Pilih Format Export
      </h3>
      <div class="space-y-3">
        <a href="{{ route('cai-attendance.export-daily', [$activity, $day]) }}?format=pdf"
          class="block w-full px-4 py-2 bg-red-600 text-white text-center rounded hover:bg-red-700 transition">
          <svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-5L9 2H4z"
              clip-rule="evenodd" />
          </svg>
          Export PDF
        </a>
        <a href="{{ route('cai-attendance.export-daily', [$activity, $day]) }}?format=excel"
          class="block w-full px-4 py-2 bg-green-600 text-white text-center rounded hover:bg-green-700 transition">
          <svg class="w-5 h-5 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
              d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm2 10a1 1 0 10-2 0v3a1 1 0 102 0v-3zm2-3a1 1 0 011 1v5a1 1 0 11-2 0v-5a1 1 0 011-1zm4-1a1 1 0 10-2 0v7a1 1 0 102 0V8z"
              clip-rule="evenodd" />
          </svg>
          Export Excel
        </a>
      </div>
      <button onclick="closeDailyExportModal()"
        class="mt-4 w-full px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-500 transition">
        Batal
      </button>
    </div>
  </div>

  <!-- Modal Edit Session Name -->
  <div id="editSessionModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
        Edit Nama Sesi
      </h3>
      <form id="editSessionForm" onsubmit="saveSessionName(event)">
        <input type="hidden" id="edit-session-id">
        <div class="mb-4">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
            Nama Sesi
          </label>
          <input type="text" id="edit-session-name" required
            class="w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
        </div>
        <div class="flex space-x-2">
          <button type="submit"
            class="flex-1 px-4 py-2 bg-primary-600 text-white rounded hover:bg-primary-700 transition">
            Simpan
          </button>
          <button type="button" onclick="closeEditModal()"
            class="flex-1 px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-500 transition">
            Batal
          </button>
        </div>
      </form>
    </div>
  </div>

  @push('scripts')
  <script>
    function showDailyExportOptions() {
      document.getElementById('dailyExportModal').classList.remove('hidden');
    }

    function closeDailyExportModal() {
      document.getElementById('dailyExportModal').classList.add('hidden');
    }

    function editSessionName(sessionId, currentName) {
      document.getElementById('edit-session-id').value = sessionId;
      document.getElementById('edit-session-name').value = currentName.replace('Sesi ', '');
      document.getElementById('editSessionModal').classList.remove('hidden');
    }

    function closeEditModal() {
      document.getElementById('editSessionModal').classList.add('hidden');
    }

    function saveSessionName(e) {
      e.preventDefault();

      const sessionId = document.getElementById('edit-session-id').value;
      const sessionName = document.getElementById('edit-session-name').value;

      console.log('Saving session name:', sessionName, 'for session:', sessionId);

      // Gunakan URL manual instead of route helper untuk menghindari error
      const url = `/cai/cai-attendance/sessions/${sessionId}/rename`;

      console.log('Request URL:', url);

      fetch(url, {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({
            session_name: sessionName
          })
        })
        .then(response => {
          console.log('Response status:', response.status);

          if (!response.ok) {
            return response.text().then(text => {
              console.error('Error response:', text);
              throw new Error(`HTTP error! status: ${response.status}`);
            });
          }
          return response.json();
        })
        .then(data => {
          console.log('Response data:', data);

          if (data.success) {
            // Update nama sesi di UI
            document.querySelector(`.session-name[data-session-id="${sessionId}"]`).textContent = data.new_name;

            // Update header tabel jika ada
            const headerElement = document.querySelector(`.session-header-${sessionId}`);
            if (headerElement) {
              headerElement.textContent = data.new_name;
            }

            closeEditModal();

            // Show success message
            if (typeof Swal !== 'undefined') {
              Swal.fire({
                icon: 'success',
                title: 'Berhasil',
                text: data.message,
                confirmButtonText: 'OK'
              });
            } else {
              alert(data.message);
            }
          } else {
            alert(data.message || 'Gagal mengubah nama sesi');
          }
        })
        .catch(error => {
          console.error('Fetch error:', error);
          alert('Terjadi kesalahan saat mengubah nama sesi. Silakan cek console untuk detail.');
        });
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
      if (event.target.id === 'dailyExportModal') {
        closeDailyExportModal();
      }
      if (event.target.id === 'editSessionModal') {
        closeEditModal();
      }
    }
  </script>
  @endpush
</x-apps>