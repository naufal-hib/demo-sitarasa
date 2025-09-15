<x-apps>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      {{ __('Mulai Munaqosyah - ') }} {{ $generation->name }}
    </h2>
  </x-slot>

  <div class="py-6 min-h-screen">
    <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">

      <!-- Generation Information Card - LAYOUT COMPACT -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6">
          <!-- Header -->
          <div class="text-center mb-6">
            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100 mb-2">Data Saat ini</h3>
            <p class="text-lg text-blue-600 dark:text-blue-400 font-medium">{{ $generation->name }}</p>
          </div>

          <!-- Data Information - COMPACT STYLE -->
          <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-6">
            <div class="grid grid-cols-2 gap-4 text-sm">
              <div>
                <span class="font-medium text-gray-600 dark:text-gray-400">Jenjang:</span>
                <span class="text-gray-900 dark:text-gray-100">{{ $generation->level->level ?? '-' }}</span>
              </div>
              <div>
                <span class="font-medium text-gray-600 dark:text-gray-400">Status:</span>
                <span class="text-gray-900 dark:text-gray-100">{{ $generation->status->status ?? '-' }}</span>
              </div>
              <div>
                <span class="font-medium text-gray-600 dark:text-gray-400">Kelas:</span>
                <span class="text-gray-900 dark:text-gray-100">
                  @if($generation->status && $generation->status->ket_status)
                  {{ $generation->status->ket_status }}
                  @if($generation->current_class)
                  Kelas {{ $generation->current_class }}
                  @else
                  <span class="text-red-600">(belum ada kelas)</span>
                  @endif
                  @else
                  Belum Ditentukan
                  @endif
                </span>
              </div>
              <div>
                <span class="font-medium text-gray-600 dark:text-gray-400">Materi Seharusnya:</span>
                <span class="text-blue-600 dark:text-blue-400 font-medium">
                  @php
                  $expectedClass = $generation->getExpectedClass();
                  @endphp
                  @if($expectedClass)
                  @switch($expectedClass)
                  @case('PRAREMAJA_3') Pranikah 1 (19-20 thn) @break
                  @case('PRAREMAJA_2') Pra Remaja 2 (2 SMP) @break
                  @case('PRAREMAJA_1') Pra Remaja 1 (1 SMP) @break
                  @case('REMAJA_3') Remaja 3 (3 SMA) @break
                  @case('REMAJA_2') Remaja 2 (2 SMA) @break
                  @case('REMAJA_1') Remaja 1 (1 SMA) @break
                  @case('CABERAWIT_D') Caberawit D (5-6 SD) @break
                  @case('CABERAWIT_C') Caberawit C (3-4 SD) @break
                  @case('CABERAWIT_B') Caberawit B (1-2 SD) @break
                  @case('CABERAWIT_A') Caberawit A (TK-PAUD) @break
                  @case('PRANIKAH1') Pranikah 1 (19-20 thn) @break
                  @case('PRANIKAH2') Pranikah 2 (21-24 thn) @break
                  @case('PRANIKAH3') Pranikah 3 (25-27 thn) @break
                  @case('PRANIKAH4') Pranikah 4 (28-30 thn) @break
                  @default {{ $expectedClass }}
                  @endswitch
                  @else
                  Belum dapat ditentukan
                  @endif
                </span>
              </div>
            </div>
          </div>

          <!-- Action Section -->
          <div class="text-center">
            {{-- PERBAIKAN: Validasi untuk include SMA/SMK --}}
            @if($generation->current_class || !in_array($generation->status->ket_status ?? '', ['SD', 'SMP',
            'SMA/SMK']))
            <!-- MULAI Button -->
            <button onclick="startMunaqosyah()"
              class="inline-flex items-center px-8 py-3 bg-green-600 border border-transparent rounded-lg font-semibold text-white uppercase tracking-widest hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition">
              <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path
                  d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z" />
              </svg>
              MULAI
            </button>
            @else
            <!-- Warning dan Edit Button -->
            <div class="bg-orange-100 border border-orange-300 text-orange-800 px-4 py-3 rounded-lg mb-4">
              <p class="font-medium">Data kelas current generus belum lengkap.</p>
              <p class="text-sm">Silahkan edit terlebih dahulu.</p>
            </div>

            <button onclick="openEditModal()"
              class="inline-flex items-center px-8 py-3 bg-orange-600 border border-transparent rounded-lg font-semibold text-white uppercase tracking-widest hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 transition">
              <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                </path>
              </svg>
              EDIT DATA GENERUS
            </button>
            @endif

            <!-- Kembali Button -->
            <div class="mt-4">
              <a href="{{ route('kurikulum.pencapaian-generus.index') }}"
                class="inline-flex items-center px-6 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-150 ease-in-out">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                  </path>
                </svg>
                KEMBALI
              </a>
            </div>
          </div>

        </div>
      </div>

    </div>
  </div>

  <!-- Edit Data Modal - PERBAIKAN POSISI -->
  <div id="editModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden z-50 flex items-center justify-center">
    <div class="relative mx-auto p-5 border w-96 shadow-lg rounded-md bg-white dark:bg-gray-800">
      <!-- Modal Header -->
      <div class="flex items-center justify-between pb-3 border-b border-gray-200 dark:border-gray-600">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Edit Data Generus</h3>
        <button type="button" onclick="closeEditModal()"
          class="text-gray-400 hover:text-gray-600 dark:hover:text-gray-300">
          <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
          </svg>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="py-4">
        <form id="editForm" class="space-y-4">
          <!-- Status -->
          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Status</label>
            <select id="status_id" name="status_id" required onchange="updateCurrentClassOptions()"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
              <option value="">Pilih Status</option>
              @foreach(\App\Models\Status::select('id', 'status', 'ket_status')->get() as $status)
              <option value="{{ $status->id }}" data-ket-status="{{ $status->ket_status }}"
                {{ $generation->status_id == $status->id ? 'selected' : '' }}>
                {{ $status->status }} - {{ $status->ket_status }}
              </option>
              @endforeach
            </select>
          </div>

          <!-- Current Class - DROPDOWN DINAMIS -->
          <div id="current-class-container">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Current Class</label>
            <select id="current_class" name="current_class"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
              <option value="">Pilih Kelas</option>
              <!-- Options will be populated dynamically -->
            </select>
            <p id="current-class-help" class="text-xs text-gray-500 mt-1 hidden">
              <!-- Help text will be shown dynamically -->
            </p>
          </div>
        </form>
      </div>

      <!-- Modal Footer -->
      <div class="flex items-center justify-end pt-3 border-t border-gray-200 dark:border-gray-600 space-x-2">
        <button type="button" onclick="closeEditModal()"
          class="px-4 py-2 bg-gray-300 text-gray-700 rounded-md hover:bg-gray-400 focus:outline-none focus:ring-2 focus:ring-gray-300">
          Batal
        </button>
        <button type="button" onclick="saveGenerationData()"
          class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
          Simpan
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

  <script>
    function updateCurrentClassOptions() {
      const statusSelect = document.getElementById('status_id');
      const currentClassSelect = document.getElementById('current_class');
      const helpText = document.getElementById('current-class-help');
      const container = document.getElementById('current-class-container');

      const selectedOption = statusSelect.options[statusSelect.selectedIndex];
      const ketStatus = selectedOption ? selectedOption.getAttribute('data-ket-status') : '';

      // Clear existing options
      currentClassSelect.innerHTML = '<option value="">Pilih Kelas</option>';

      if (ketStatus === 'SD') {
        // SD: Kelas 1-6
        for (let i = 1; i <= 6; i++) {
          const option = document.createElement('option');
          option.value = i;
          option.textContent = 'Kelas ' + i;
          if ('{{ $generation->current_class }}' === i.toString()) {
            option.selected = true;
          }
          currentClassSelect.appendChild(option);
        }
        helpText.textContent = 'Pilih kelas 1-6 untuk jenjang SD';
        helpText.classList.remove('hidden');
        container.classList.remove('hidden');

      } else if (ketStatus === 'SMP') {
        // SMP: Kelas 1-3
        for (let i = 1; i <= 3; i++) {
          const option = document.createElement('option');
          option.value = i;
          option.textContent = 'Kelas ' + i;
          if ('{{ $generation->current_class }}' === i.toString()) {
            option.selected = true;
          }
          currentClassSelect.appendChild(option);
        }
        helpText.textContent = 'Pilih kelas 1-3 untuk jenjang SMP';
        helpText.classList.remove('hidden');
        container.classList.remove('hidden');

      } else if (ketStatus === 'SMA/SMK') {
        // SMA/SMK: Kelas 1-3
        for (let i = 1; i <= 3; i++) {
          const option = document.createElement('option');
          option.value = i;
          option.textContent = 'Kelas ' + i;
          if ('{{ $generation->current_class }}' === i.toString()) {
            option.selected = true;
          }
          currentClassSelect.appendChild(option);
        }
        helpText.textContent = 'Pilih kelas 1-3 untuk jenjang SMA/SMK';
        helpText.classList.remove('hidden');
        container.classList.remove('hidden');

      } else {
        // Untuk jenjang lain (TK, PAUD, Kuliah, Kerja, dll) tidak perlu current class
        helpText.textContent = 'Jenjang ini tidak memerlukan current class';
        helpText.classList.remove('hidden');
        container.classList.add('hidden');
      }
    }

    function openEditModal() {
      document.getElementById('editModal').classList.remove('hidden');
      document.body.style.overflow = 'hidden';

      // Set initial dropdown options
      updateCurrentClassOptions();
    }

    function closeEditModal() {
      document.getElementById('editModal').classList.add('hidden');
      document.body.style.overflow = 'auto';
    }

    function showLoading() {
      document.getElementById('loadingModal').classList.remove('hidden');
      document.getElementById('loadingModal').classList.add('flex');
    }

    function hideLoading() {
      document.getElementById('loadingModal').classList.add('hidden');
      document.getElementById('loadingModal').classList.remove('flex');
    }

    function saveGenerationData() {
      const form = document.getElementById('editForm');
      const formData = new FormData(form);

      if (!formData.get('status_id')) {
        alert('Mohon pilih status');
        return;
      }

      showLoading();

      // PERBAIKAN: Pastikan request format JSON yang benar
      const requestData = {
        status_id: formData.get('status_id'),
        current_class: formData.get('current_class') || null
      };

      fetch('{{ route("kurikulum.munaqosyah.update-data", $generation) }}', {
          method: 'PATCH',
          headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}',
            'Content-Type': 'application/json',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest'
          },
          body: JSON.stringify(requestData)
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.json();
        })
        .then(data => {
          hideLoading();
          if (data.success) {
            alert('Data berhasil diperbarui');
            location.reload();
          } else {
            alert('Error: ' + data.message);
          }
        })
        .catch(error => {
          hideLoading();
          console.error('Error:', error);
          alert('Terjadi kesalahan: ' + error.message);
        });
    }


    function startMunaqosyah() {
      const url = '{{ route("kurikulum.munaqosyah.confirm-material", $generation) }}?session_id={{ $activeSession->id }}';
      window.location.href = url;
    }

    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeEditModal();
      }
    });
  </script>

</x-apps>