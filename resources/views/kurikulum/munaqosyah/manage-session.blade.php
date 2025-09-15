<x-apps>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      {{ __('Kelola Session Munaqosyah') }}
    </h2>
  </x-slot>

  <div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      <!-- SECTION 1: CURRENT YEAR (EXPANDED) -->
      @if($currentYearSessions)
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6">
          <div class="flex items-center justify-between mb-6">
            <div>
              <h3 class="text-lg font-bold text-gray-900 dark:text-gray-100 flex items-center">
                🟢 TAHUN AJARAN: {{ $currentYearSessions['tahun_ajaran'] }} (AKTIF)
                <span class="ml-3 px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">Current</span>
              </h3>
              <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                Total Peserta: {{ $currentYearSessions['total_participants'] }} santri
              </p>
            </div>
            <button onclick="openNewSessionModal()"
              class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-md hover:bg-blue-700 transition">
              + Buat Session Baru
            </button>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Semester 1 Current Year -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
              <h4 class="text-md font-semibold text-gray-900 dark:text-gray-100 mb-3">📗 Semester Ganjil</h4>

              @php $semester1 = $currentYearSessions['sessions'][1] ?? null @endphp
              @if($semester1)
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span
                    class="px-2 py-1 text-xs font-medium rounded-full 
                      {{ $semester1->status === 'active' ? 'bg-green-100 text-green-800' : 
                         ($semester1->status === 'ended' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800') }}">
                    {{ strtoupper($semester1->status) }}
                  </span>
                  @php $participantCount = App\Models\MunaqosyahResult::where('munaqosyah_session_id',
                  $semester1->id)->count() @endphp
                  <span class="text-xs text-gray-600">{{ $participantCount }} peserta</span>
                </div>

                <div class="text-sm text-gray-600 dark:text-gray-400">
                  <p><strong>Mulai:</strong> {{ $semester1->start_date->format('d M Y H:i') }}</p>
                  <p><strong>Berakhir:</strong> {{ $semester1->end_date->format('d M Y H:i') }}</p>
                  @if($semester1->description)
                  <p><strong>Deskripsi:</strong> {{ $semester1->description }}</p>
                  @endif
                </div>

                <div class="flex space-x-2">
                  @if($semester1->status === 'active')
                  <button onclick="openEditSessionModal({{ $semester1->id }})"
                    class="px-3 py-1 bg-yellow-600 text-white text-xs rounded hover:bg-yellow-700">
                    Edit
                  </button>
                  <button onclick="endSession({{ $semester1->id }})"
                    class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                    Akhiri
                  </button>
                  @elseif($semester1->status === 'ended')
                  <button onclick="reopenSession({{ $semester1->id }})"
                    class="px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                    Buka Kembali
                  </button>
                  @endif
                  <a href="{{ route('kurikulum.munaqosyah.index', ['semester' => 1]) }}"
                    class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">
                    Lihat Data
                  </a>
                </div>
              </div>
              @else
              <div class="text-center py-4">
                <p class="text-gray-500 text-sm mb-2">Session belum dibuat</p>
                <button onclick="openNewSessionModal('1')"
                  class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                  Mulai Session Semester 1
                </button>
              </div>
              @endif
            </div>

            <!-- Semester 2 Current Year -->
            <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
              <h4 class="text-md font-semibold text-gray-900 dark:text-gray-100 mb-3">📘 Semester Genap</h4>

              @php $semester2 = $currentYearSessions['sessions'][2] ?? null @endphp
              @if($semester2)
              <div class="space-y-3">
                <div class="flex items-center justify-between">
                  <span
                    class="px-2 py-1 text-xs font-medium rounded-full 
                      {{ $semester2->status === 'active' ? 'bg-green-100 text-green-800' : 
                         ($semester2->status === 'ended' ? 'bg-red-100 text-red-800' : 'bg-gray-100 text-gray-800') }}">
                    {{ strtoupper($semester2->status) }}
                  </span>
                  @php $participantCount = App\Models\MunaqosyahResult::where('munaqosyah_session_id',
                  $semester2->id)->count() @endphp
                  <span class="text-xs text-gray-600">{{ $participantCount }} peserta</span>
                </div>

                <div class="text-sm text-gray-600 dark:text-gray-400">
                  <p><strong>Mulai:</strong> {{ $semester2->start_date->format('d M Y H:i') }}</p>
                  <p><strong>Berakhir:</strong> {{ $semester2->end_date->format('d M Y H:i') }}</p>
                  @if($semester2->description)
                  <p><strong>Deskripsi:</strong> {{ $semester2->description }}</p>
                  @endif
                </div>

                <div class="flex space-x-2">
                  @if($semester2->status === 'active')
                  <button onclick="openEditSessionModal({{ $semester2->id }})"
                    class="px-3 py-1 bg-yellow-600 text-white text-xs rounded hover:bg-yellow-700">
                    Edit
                  </button>
                  <button onclick="endSession({{ $semester2->id }})"
                    class="px-3 py-1 bg-red-600 text-white text-xs rounded hover:bg-red-700">
                    Akhiri
                  </button>
                  @elseif($semester2->status === 'ended')
                  <button onclick="reopenSession({{ $semester2->id }})"
                    class="px-3 py-1 bg-green-600 text-white text-xs rounded hover:bg-green-700">
                    Buka Kembali
                  </button>
                  @endif
                  <a href="{{ route('kurikulum.munaqosyah.index', ['semester' => 2]) }}"
                    class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">
                    Lihat Data
                  </a>
                </div>
              </div>
              @else
              <div class="text-center py-4">
                <p class="text-gray-500 text-sm mb-2">Session belum dibuat</p>
                <button onclick="openNewSessionModal('2')"
                  class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                  Mulai Session Semester 2
                </button>
              </div>
              @endif
            </div>
          </div>
        </div>
      </div>
      @endif

      <!-- SECTION 2: PREVIOUS YEAR (EXPANDED READ-ONLY) -->
      @if($previousYearSessions && $previousYearSessions->count() > 0)
      @foreach($previousYearSessions as $yearData)
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6">
          <div class="flex items-center justify-between mb-4">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 flex items-center">
              ⏳ TAHUN AJARAN: {{ $yearData['tahun_ajaran'] }}
              <span class="ml-3 px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded-full">Previous</span>
            </h3>
            <span class="text-sm text-gray-600">{{ $yearData['total_participants'] }} peserta</span>
          </div>

          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            @for($sem = 1; $sem <= 2; $sem++) @php $session=$yearData['sessions'][$sem] ?? null @endphp <div
              class="bg-gray-50 dark:bg-gray-700 rounded-lg p-3">
              <h5 class="font-medium text-gray-900 dark:text-gray-100 mb-2">
                📗 Semester {{ $sem }}
              </h5>
              @if($session)
              <div class="text-sm text-gray-600 space-y-1">
                <p><strong>Status:</strong>
                  <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">ENDED</span>
                </p>
                <p><strong>Periode:</strong> {{ $session->start_date->format('d M Y') }} -
                  {{ $session->end_date->format('d M Y') }}
                </p>
                @php $participantCount = App\Models\MunaqosyahResult::where('munaqosyah_session_id',
                $session->id)->count() @endphp
                <p><strong>Peserta:</strong> {{ $participantCount }} santri</p>
                <div class="mt-2">
                  <a href="{{ route('kurikulum.munaqosyah.index', ['semester' => $sem, 'session_id' => $session->id]) }}"
                    class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700">
                    📊 Lihat Data
                  </a>
                </div>
              </div>
              @else
              <p class="text-xs text-gray-500">Tidak ada session</p>
              @endif
          </div>
          @endfor
        </div>
      </div>
    </div>
    @endforeach
    @endif

    <!-- SECTION 3: HISTORICAL YEARS (COLLAPSED) -->
    @if($historicalYearSessions && $historicalYearSessions->count() > 0)
    <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
      <div class="p-6">
        <button onclick="toggleHistoricalSection()" class="w-full flex items-center justify-between text-left">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 flex items-center">
            📁 TAHUN AJARAN LAMPAU ({{ $historicalYearSessions->count() }} tahun ajaran)
            <span class="ml-3 px-2 py-1 text-xs bg-gray-100 text-gray-800 rounded-full">Historical</span>
          </h3>
          <svg id="historicalIcon" class="w-5 h-5 text-gray-600 transform transition-transform" fill="none"
            stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
          </svg>
        </button>

        <div id="historicalContent" class="hidden mt-4 space-y-3">
          @foreach($historicalYearSessions as $yearData)
          <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
            <div class="flex items-center justify-between">
              <h4 class="font-medium text-gray-900 dark:text-gray-100">
                📊 {{ $yearData['tahun_ajaran'] }}
              </h4>
              <span class="text-sm text-gray-600">{{ $yearData['total_participants'] }} peserta</span>
            </div>

            <div class="mt-2 flex space-x-4 text-sm">
              @for($sem = 1; $sem <= 2; $sem++) @php $session=$yearData['sessions'][$sem] ?? null @endphp <div
                class="flex items-center space-x-2">
                <span class="font-medium">SMT {{ $sem }}:</span>
                @if($session)
                <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">ENDED</span>
                @php $participantCount = App\Models\MunaqosyahResult::where('munaqosyah_session_id',
                $session->id)->count() @endphp
                <span class="text-gray-600">({{ $participantCount }} peserta)</span>
                <a href="{{ route('kurikulum.munaqosyah.index', ['semester' => $sem, 'session_id' => $session->id]) }}"
                  class="text-blue-600 hover:underline text-xs">Lihat</a>
                @else
                <span class="text-gray-500 text-xs">Tidak ada</span>
                @endif
            </div>
            @endfor
          </div>
        </div>
        @endforeach
      </div>
    </div>
    @endif
  </div>

  <!-- New Session Modal -->
  <div id="newSessionModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4">
      <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-600">
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Mulai Session Munaqosyah Baru</h3>
      </div>

      <form id="newSessionForm" class="p-6 space-y-4">
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Semester</label>
          <select id="new_semester" name="semester" required
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
            <option value="">Pilih Semester</option>
            <option value="1">Semester 1 (Ganjil)</option>
            <option value="2">Semester 2 (Genap)</option>
          </select>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Tahun Ajaran</label>
          <input type="text" id="new_tahun_ajaran" name="tahun_ajaran" value="{{ $currentTahunAjaran }}" required
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Batas Akhir Munaqosyah</label>
          <input type="datetime-local" id="new_end_date" name="end_date" required
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi</label>
          <textarea id="new_description" name="description" rows="3"
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100"
            placeholder="Deskripsi session munaqosyah..."></textarea>
        </div>
      </form>

      <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 flex justify-end space-x-2">
        <button onclick="closeNewSessionModal()"
          class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-400 dark:hover:bg-gray-500 transition">
          Batal
        </button>
        <button onclick="createSession()"
          class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
          Mulai Session
        </button>
      </div>
    </div>
  </div>

  <!-- Edit Session Modal -->
  <div id="editSessionModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4">
      <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-600">
        <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100">Edit Session Munaqosyah</h3>
      </div>

      <form id="editSessionForm" class="p-6 space-y-4">
        <input type="hidden" id="edit_session_id" name="session_id">

        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Batas Akhir Munaqosyah</label>
          <input type="datetime-local" id="edit_end_date" name="end_date" required
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Deskripsi</label>
          <textarea id="edit_description" name="description" rows="3"
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100"
            placeholder="Deskripsi session munaqosyah..."></textarea>
        </div>
      </form>

      <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 flex justify-end space-x-2">
        <button onclick="closeEditSessionModal()"
          class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-400 dark:hover:bg-gray-500 transition">
          Batal
        </button>
        <button onclick="updateSession()"
          class="px-4 py-2 bg-yellow-600 text-white rounded-md hover:bg-yellow-700 transition">
          Update Session
        </button>
      </div>
    </div>
  </div>

  <!-- Loading Modal -->
  <div id="loadingModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6">
      <div class="flex items-center space-x-3">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        <span class="text-gray-700 dark:text-gray-300">Memproses...</span>
      </div>
    </div>
  </div>

  {{-- SCRIPT PRODUCTION - BERSIH TANPA BANYAK LOG --}}
  {{-- GANTI SCRIPT SEBELUMNYA DENGAN INI UNTUK VERSI FINAL --}}

  <script>
    // Set minimum date untuk end_date (tomorrow)
    document.addEventListener('DOMContentLoaded', function() {
      try {
        const tomorrow = new Date();
        tomorrow.setDate(tomorrow.getDate() + 1);
        const minDate = tomorrow.toISOString().slice(0, 16);

        const newEndDate = document.getElementById('new_end_date');
        const editEndDate = document.getElementById('edit_end_date');

        if (newEndDate) newEndDate.min = minDate;
        if (editEndDate) editEndDate.min = minDate;

        loadSessionsFromDOM();
      } catch (e) {
        console.error('Error initializing:', e);
      }
    });

    // Load session data dari DOM
    let sessions = [];

    function loadSessionsFromDOM() {
      try {
        sessions = [];

        const editButtons = document.querySelectorAll('button[onclick*="openEditSessionModal"]');

        editButtons.forEach(button => {
          const onclick = button.getAttribute('onclick');
          const match = onclick.match(/openEditSessionModal\((\d+)\)/);
          if (match) {
            const sessionId = parseInt(match[1]);
            const sessionCard = button.closest('.bg-white');
            if (sessionCard) {
              const session = extractSessionFromCard(sessionCard, sessionId);
              if (session) sessions.push(session);
            }
          }
        });
      } catch (e) {
        console.error('Error loading sessions:', e);
      }
    }

    function extractSessionFromCard(card, sessionId) {
      try {
        const session = {
          id: sessionId
        };

        const textElements = card.querySelectorAll('.text-sm');
        textElements.forEach(element => {
          const text = element.textContent;
          if (text.includes('Batas Akhir:')) {
            session.end_date = text.replace('Batas Akhir:', '').trim();
          } else if (text.includes('Deskripsi:')) {
            const descElement = element.querySelector('p');
            session.description = descElement ? descElement.textContent.trim() : '';
          }
        });

        return session;
      } catch (e) {
        return null;
      }
    }

    // NEW: Toggle historical section
    function toggleHistoricalSection() {
      const content = document.getElementById('historicalContent');
      const icon = document.getElementById('historicalIcon');

      if (content.classList.contains('hidden')) {
        content.classList.remove('hidden');
        icon.classList.add('rotate-180');
      } else {
        content.classList.add('hidden');
        icon.classList.remove('rotate-180');
      }
    }

    // NEW: Reopen session function
    function reopenSession(sessionId) {
      if (!confirm(
          'Yakin akan membuka kembali session munaqosyah ini? Session akan diperpanjang 7 hari dari sekarang.')) {
        return;
      }

      showLoading();

      fetch('/kurikulum/munaqosyah/session/' + sessionId + '/reopen', {
          method: 'PATCH',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
          }
        })
        .then(response => response.json())
        .then(data => {
          hideLoading();
          if (data.success) {
            alert('Session berhasil dibuka kembali!');
            location.reload();
          } else {
            alert('Error: ' + (data.message || 'Unknown error'));
          }
        })
        .catch(error => {
          console.error('Reopen error:', error);
          hideLoading();
          alert('Terjadi kesalahan: ' + error.message);
        });
    }

    // Modal functions
    function openNewSessionModal(semester = null) {
      try {
        if (semester) {
          const semesterSelect = document.getElementById('new_semester');
          if (semesterSelect) semesterSelect.value = semester;
        }

        const modal = document.getElementById('newSessionModal');
        if (modal) {
          modal.classList.remove('hidden');
          modal.classList.add('flex');
        } else {
          alert('Modal tidak ditemukan. Silakan refresh halaman.');
        }
      } catch (error) {
        console.error('Error opening modal:', error);
        alert('Terjadi kesalahan saat membuka modal.');
      }
    }

    function closeNewSessionModal() {
      try {
        const modal = document.getElementById('newSessionModal');
        const form = document.getElementById('newSessionForm');

        if (modal) {
          modal.classList.add('hidden');
          modal.classList.remove('flex');
        }
        if (form) form.reset();
      } catch (error) {
        console.error('Error closing modal:', error);
      }
    }

    function openEditSessionModal(sessionId) {
      try {
        loadSessionsFromDOM();

        const session = sessions.find(s => s.id == sessionId);

        const editSessionId = document.getElementById('edit_session_id');
        const editEndDate = document.getElementById('edit_end_date');
        const editDescription = document.getElementById('edit_description');
        const modal = document.getElementById('editSessionModal');

        if (editSessionId) editSessionId.value = sessionId;

        if (editEndDate && session && session.end_date) {
          try {
            const date = new Date(session.end_date);
            if (!isNaN(date.getTime())) {
              editEndDate.value = date.toISOString().slice(0, 16);
            }
          } catch (e) {
            // Ignore date parsing errors
          }
        }

        if (editDescription && session && session.description) {
          editDescription.value = session.description;
        }

        if (modal) {
          modal.classList.remove('hidden');
          modal.classList.add('flex');
        }
      } catch (error) {
        console.error('Error opening edit modal:', error);
        alert('Terjadi kesalahan saat membuka modal edit.');
      }
    }

    function closeEditSessionModal() {
      try {
        const modal = document.getElementById('editSessionModal');
        if (modal) {
          modal.classList.add('hidden');
          modal.classList.remove('flex');
        }
      } catch (error) {
        console.error('Error closing edit modal:', error);
      }
    }

    // AJAX functions
    function createSession() {
      try {
        const form = document.getElementById('newSessionForm');
        if (!form) {
          alert('Form tidak ditemukan');
          return;
        }

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        if (!data.semester || !data.end_date) {
          alert('Mohon lengkapi semua field yang wajib diisi');
          return;
        }

        showLoading();

        fetch('/kurikulum/munaqosyah/start-session', {
            method: 'POST',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
              'Accept': 'application/json'
            },
            body: JSON.stringify(data)
          })
          .then(response => {
            if (!response.ok) {
              throw new Error('HTTP ' + response.status + ': ' + response.statusText);
            }
            return response.json();
          })
          .then(data => {
            hideLoading();
            if (data.success) {
              alert('Session munaqosyah berhasil dimulai!');
              location.reload();
            } else {
              alert('Error: ' + (data.message || 'Unknown error'));
            }
          })
          .catch(error => {
            console.error('AJAX error:', error);
            hideLoading();
            alert('Terjadi kesalahan: ' + error.message);
          });
      } catch (error) {
        console.error('Error in createSession:', error);
        hideLoading();
        alert('Terjadi kesalahan tak terduga.');
      }
    }

    function updateSession() {
      try {
        const sessionIdElement = document.getElementById('edit_session_id');
        if (!sessionIdElement) {
          alert('Session ID tidak ditemukan');
          return;
        }

        const sessionId = sessionIdElement.value;
        const form = document.getElementById('editSessionForm');
        if (!form) {
          alert('Form edit tidak ditemukan');
          return;
        }

        const formData = new FormData(form);
        const data = Object.fromEntries(formData.entries());

        if (!data.end_date) {
          alert('Batas akhir munaqosyah harus diisi');
          return;
        }

        showLoading();

        fetch('/kurikulum/munaqosyah/session/' + sessionId, {
            method: 'PATCH',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
              'Accept': 'application/json'
            },
            body: JSON.stringify(data)
          })
          .then(response => {
            if (!response.ok) {
              throw new Error('HTTP ' + response.status + ': ' + response.statusText);
            }
            return response.json();
          })
          .then(data => {
            hideLoading();
            if (data.success) {
              alert('Session berhasil diperbarui!');
              location.reload();
            } else {
              alert('Error: ' + (data.message || 'Unknown error'));
            }
          })
          .catch(error => {
            console.error('Update error:', error);
            hideLoading();
            alert('Terjadi kesalahan: ' + error.message);
          });
      } catch (error) {
        console.error('Error in updateSession:', error);
        hideLoading();
        alert('Terjadi kesalahan tak terduga.');
      }
    }

    function endSession(sessionId) {
      try {
        if (!confirm(
            'Yakin akan mengakhiri session munaqosyah? Session yang sudah berakhir tidak dapat diaktifkan kembali.')) {
          return;
        }

        showLoading();

        fetch('/kurikulum/munaqosyah/session/' + sessionId + '/end', {
            method: 'PATCH',
            headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
              'Accept': 'application/json'
            }
          })
          .then(response => {
            if (!response.ok) {
              throw new Error('HTTP ' + response.status + ': ' + response.statusText);
            }
            return response.json();
          })
          .then(data => {
            hideLoading();
            if (data.success) {
              alert('Session munaqosyah berhasil diakhiri!');
              location.reload();
            } else {
              alert('Error: ' + (data.message || 'Unknown error'));
            }
          })
          .catch(error => {
            console.error('End session error:', error);
            hideLoading();
            alert('Terjadi kesalahan: ' + error.message);
          });
      } catch (error) {
        console.error('Error in endSession:', error);
        hideLoading();
        alert('Terjadi kesalahan tak terduga.');
      }
    }

    // Loading functions
    function showLoading() {
      try {
        const modal = document.getElementById('loadingModal');
        if (modal) {
          modal.classList.remove('hidden');
          modal.classList.add('flex');
        }
      } catch (error) {
        console.error('Error showing loading:', error);
      }
    }

    function hideLoading() {
      try {
        const modal = document.getElementById('loadingModal');
        if (modal) {
          modal.classList.add('hidden');
          modal.classList.remove('flex');
        }
      } catch (error) {
        console.error('Error hiding loading:', error);
      }
    }

    // Export functions to global scope
    window.openNewSessionModal = openNewSessionModal;
    window.closeNewSessionModal = closeNewSessionModal;
    window.openEditSessionModal = openEditSessionModal;
    window.closeEditSessionModal = closeEditSessionModal;
    window.createSession = createSession;
    window.updateSession = updateSession;
    window.endSession = endSession;
  </script>
</x-apps>