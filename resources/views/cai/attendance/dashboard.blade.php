<x-apps>
  <div class="px-4 min-h-screen max-w-6xl mx-auto">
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
          <span class="text-gray-900 dark:text-gray-100">Dashboard Absensi</span>
        </nav>

        <div class="flex justify-between items-center">
          <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
            Dashboard Absensi {{ $activity->name }}
          </h2>
          <div class="flex space-x-2">
            <x-secondary-button onclick="showExportOptions()">
              <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm5 6a1 1 0 10-2 0v3.586l-1.293-1.293a1 1 0 10-1.414 1.414l3 3a1 1 0 001.414 0l3-3a1 1 0 00-1.414-1.414L11 11.586V8z"
                  clip-rule="evenodd" />
              </svg>
              Export Semua
            </x-secondary-button>
            @if(auth()->user()->roles->pluck('name')->contains('superadmin'))
            <x-secondary-button
              onclick="if(confirm('Yakin ingin mengubah konfigurasi? Data absensi yang sudah ada akan dihapus!')) window.location.href='{{ route('cai-attendance.dashboard', $activity) }}?reconfigure=1'">
              <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M11.49 3.17c-.38-1.56-2.6-1.56-2.98 0a1.532 1.532 0 01-2.286.948c-1.372-.836-2.942.734-2.106 2.106.54.886.061 2.042-.947 2.287-1.561.379-1.561 2.6 0 2.978a1.532 1.532 0 01.947 2.287c-.836 1.372.734 2.942 2.106 2.106a1.532 1.532 0 012.287.947c.379 1.561 2.6 1.561 2.978 0a1.533 1.533 0 012.287-.947c1.372.836 2.942-.734 2.106-2.106a1.533 1.533 0 01.947-2.287c1.561-.379 1.561-2.6 0-2.978a1.532 1.532 0 01-.947-2.287c.836-1.372-.734-2.942-2.106-2.106a1.532 1.532 0 01-2.287-.947zM10 13a3 3 0 100-6 3 3 0 000 6z"
                  clip-rule="evenodd" />
              </svg>
              Ubah Konfigurasi
            </x-secondary-button>
            @else
            <span class="text-gray-400 dark:text-gray-500 text-xs">-</span>
            @endif
          </div>
        </div>
      </div>

      <!-- Konfigurasi Info -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
          Informasi Konfigurasi
        </h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
          <div>
            <span class="text-gray-500 dark:text-gray-400">Total Hari:</span>
            <span class="ml-2 font-medium text-gray-900 dark:text-gray-100">{{ $config->total_days }} hari</span>
          </div>
          <div>
            <span class="text-gray-500 dark:text-gray-400">Status Kegiatan:</span>
            <span
              class="ml-2 px-2 py-1 text-xs rounded-full {{ $activity->status === 'aktif' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
              {{ ucfirst($activity->status) }}
            </span>
          </div>
        </div>

        <!-- Detail Sesi Per Hari -->
        <div class="mt-4 pt-4 border-t border-gray-200 dark:border-gray-700">
          <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Detail Sesi Per Hari:</h4>
          <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-2 text-sm">
            @foreach($sessionsByDay as $day => $sessions)
            <div class="bg-gray-50 dark:bg-gray-700 rounded px-3 py-2">
              <span class="text-gray-600 dark:text-gray-400">Hari {{ $day }}:</span>
              <span class="font-medium text-gray-900 dark:text-gray-100 ml-1">{{ count($sessions) }} sesi</span>
            </div>
            @endforeach
          </div>
        </div>
      </div>

      <!-- Menu Harian -->
      <div class="space-y-4">
        @foreach($sessionsByDay as $day => $sessions)
        @php
        $date = $sessions->first()->date;
        $today = \Carbon\Carbon::today();
        $isLocked = $date->gt($today);
        $isPast = $date->lt($today);
        $isToday = $date->eq($today);

        $statusClass = $isLocked ? 'bg-gray-100 dark:bg-gray-700' : ($isToday ? 'bg-blue-50 dark:bg-blue-900/20' :
        'bg-white dark:bg-gray-800');
        $borderClass = $isLocked ? 'border-gray-300' : ($isToday ? 'border-blue-500' : 'border-gray-200');

        // Get session names for display
        $sessionNames = $sessions->map(function($s) {
        return $s->getDisplayName();
        })->implode(', ');

        // Count open sessions
        $openSessions = $sessions->where('status', 'open')->count();
        $totalSessions = count($sessions);
        @endphp

        <div
          class="{{ $statusClass }} border {{ $borderClass }} dark:border-gray-700 rounded-lg shadow-sm hover:shadow-md transition-shadow">
          <div class="p-6">
            <div class="flex justify-between items-start">
              <div>
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                  Hari {{ $day }} - {{ $date->format('l, d F Y') }}
                </h3>

                <div class="mt-2 space-y-1">
                  <p class="text-sm text-gray-600 dark:text-gray-400">
                    <span class="font-medium">{{ $totalSessions }} Sesi:</span> {{ $sessionNames }}
                  </p>

                  <div class="flex items-center text-sm">
                    @if($isLocked)
                    <span class="flex items-center text-gray-500">
                      <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                          d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                          clip-rule="evenodd" />
                      </svg>
                      Terkunci (Belum waktunya)
                    </span>
                    @elseif($openSessions > 0)
                    <span class="flex items-center text-green-600">
                      <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd"
                          d="M10 18a8 8 0 100-16 8 8 0 0016 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                          clip-rule="evenodd" />
                      </svg>
                      {{ $openSessions }} sesi sedang berlangsung
                    </span>
                    @else
                    <span class="text-gray-500">Belum ada sesi yang dibuka</span>
                    @endif
                  </div>
                </div>

                <div class="mt-3 text-sm text-gray-500 dark:text-gray-400">
                  Progress Sesi:
                  <div class="mt-1 w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                    <div class="bg-primary-600 h-2 rounded-full transition-all"
                      style="width: {{ $totalSessions > 0 ? ($sessions->where('status', 'closed')->count() / $totalSessions * 100) : 0 }}%">
                    </div>
                  </div>
                  <span class="text-xs">
                    {{ $sessions->where('status', 'closed')->count() }}/{{ $totalSessions }} selesai
                  </span>
                </div>
              </div>

              <div>
                @if(!$isLocked)
                <x-primary-tag-a href="{{ route('cai-attendance.daily', [$activity, $day]) }}"
                  class="inline-flex items-center">
                  <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path
                      d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z M4 5a2 2 0 012-2 1 1 0 000 2H6a2 2 0 00-2 2v6a2 2 0 002 2h2a1 1 0 100 2H6a4 4 0 01-4-4V7a4 4 0 014-4z M16 5a2 2 0 00-2-2 1 1 0 100 2h0a2 2 0 012 2v6a2 2 0 01-2 2h-2a1 1 0 100 2h2a4 4 0 004-4V7a4 4 0 00-4-4z" />
                  </svg>
                  Kelola Absensi
                </x-primary-tag-a>
                @else
                <button disabled
                  class="inline-flex items-center px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-500 dark:text-gray-400 rounded-md cursor-not-allowed">
                  <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd"
                      d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z"
                      clip-rule="evenodd" />
                  </svg>
                  Terkunci
                </button>
                @endif
              </div>
            </div>
          </div>
        </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- Export Options Modal -->
  <div id="exportModal" class="hidden fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full z-50">
    <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
      <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
        Export Absensi
      </h3>

      <!-- Day Selection -->
      <div class="mb-4">
        <h4 class="text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
          Pilih Hari yang akan di-export:
        </h4>
        <div class="space-y-2 max-h-48 overflow-y-auto border border-gray-200 dark:border-gray-700 rounded p-3">
          @foreach($sessionsByDay as $dayNumber => $daySessions)
          @php
          $date = $daySessions->first()->date;
          $dayName = $date->locale('id')->isoFormat('dddd');
          $dateFormatted = $date->format('d/m/Y');
          @endphp
          <label class="flex items-center space-x-2 hover:bg-gray-50 dark:hover:bg-gray-700 p-1 rounded">
            <input type="checkbox"
              class="day-checkbox rounded border-gray-300 text-primary-600 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700"
              value="{{ $dayNumber }}" data-day-number="{{ $dayNumber }}" checked>
            <span class="text-sm text-gray-700 dark:text-gray-300">
              Hari {{ $dayNumber }} - {{ $dayName }} ({{ $dateFormatted }})
            </span>
          </label>
          @endforeach
        </div>

        <div class="mt-2 flex space-x-2">
          <button type="button" onclick="selectAllDays()"
            class="text-xs text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300">
            Pilih Semua
          </button>
          <button type="button" onclick="deselectAllDays()"
            class="text-xs text-red-600 hover:text-red-800 dark:text-red-400 dark:hover:text-red-300">
            Batal Pilih Semua
          </button>
        </div>
      </div>

      <!-- Format Selection -->
      <div class="space-y-3">
        <button onclick="exportWithSelectedDays('pdf')"
          class="w-full px-4 py-2 bg-red-600 text-white text-center rounded hover:bg-red-700 transition flex items-center justify-center">
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M4 4a2 2 0 00-2 2v8a2 2 0 002 2h12a2 2 0 002-2V6a2 2 0 00-2-2h-5L9 2H4z"
              clip-rule="evenodd" />
          </svg>
          Export PDF
        </button>
        <button onclick="exportWithSelectedDays('excel')"
          class="w-full px-4 py-2 bg-green-600 text-white text-center rounded hover:bg-green-700 transition flex items-center justify-center">
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd"
              d="M6 2a2 2 0 00-2 2v12a2 2 0 002 2h8a2 2 0 002-2V7.414A2 2 0 0015.414 6L12 2.586A2 2 0 0010.586 2H6zm2 10a1 1 0 10-2 0v3a1 1 0 102 0v-3zm2-3a1 1 0 011 1v5a1 1 0 11-2 0v-5a1 1 0 011-1zm4-1a1 1 0 10-2 0v7a1 1 0 102 0V8z"
              clip-rule="evenodd" />
          </svg>
          Export Excel
        </button>
      </div>

      <button onclick="closeExportModal()"
        class="mt-4 w-full px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-200 rounded hover:bg-gray-400 dark:hover:bg-gray-500 transition">
        Batal
      </button>
    </div>
  </div>

  @push('scripts')
  <script>
    function showExportOptions() {
      document.getElementById('exportModal').classList.remove('hidden');
    }

    function closeExportModal() {
      document.getElementById('exportModal').classList.add('hidden');
    }

    function selectAllDays() {
      document.querySelectorAll('.day-checkbox').forEach(checkbox => {
        checkbox.checked = true;
      });
    }

    function deselectAllDays() {
      document.querySelectorAll('.day-checkbox').forEach(checkbox => {
        checkbox.checked = false;
      });
    }

    function exportWithSelectedDays(format) {
      // Get selected days
      const selectedDays = [];
      document.querySelectorAll('.day-checkbox:checked').forEach(checkbox => {
        selectedDays.push(checkbox.value);
      });

      if (selectedDays.length === 0) {
        alert('Pilih minimal satu hari untuk di-export');
        return;
      }

      // Create form and submit
      const form = document.createElement('form');
      form.method = 'GET';
      form.action = '{{ route("cai-attendance.export-all", $activity) }}';

      // Add format parameter
      const formatInput = document.createElement('input');
      formatInput.type = 'hidden';
      formatInput.name = 'format';
      formatInput.value = format;
      form.appendChild(formatInput);

      // Add selected days parameter
      const daysInput = document.createElement('input');
      daysInput.type = 'hidden';
      daysInput.name = 'days';
      daysInput.value = selectedDays.join(',');
      form.appendChild(daysInput);

      document.body.appendChild(form);
      form.submit();
      document.body.removeChild(form);

      // Close modal after submitting
      closeExportModal();
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
      if (event.target.id === 'exportModal') {
        closeExportModal();
      }
    }
  </script>
  @endpush
</x-apps>