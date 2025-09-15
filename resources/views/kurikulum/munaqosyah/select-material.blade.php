<x-apps>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      {{ __('Munaqosyah ') }} {{ $generation->name }}
    </h2>
  </x-slot>

  <div class="py-6 min-h-screen">
    <div class="max-w-6xl mx-auto sm:px-6 lg:px-8">

      <!-- Main Card -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-8">

          <!-- Header -->
          <div class="text-center mb-6">
            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">Data Saat ini</h3>
          </div>

          <!-- Data Information - COMPACT STYLE SEPERTI GAMBAR 6 -->
          <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-8">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
              <div class="text-center">
                <span class="block font-medium text-gray-600 dark:text-gray-400">Jenjang:</span>
                <span class="text-gray-900 dark:text-gray-100">{{ $generation->level->level ?? 'Caberawit' }}</span>
              </div>
              <div class="text-center">
                <span class="block font-medium text-gray-600 dark:text-gray-400">Status:</span>
                <span class="text-gray-900 dark:text-gray-100">{{ $generation->status->status ?? 'Sekolah' }}</span>
              </div>
              <div class="text-center">
                <span class="block font-medium text-gray-600 dark:text-gray-400">Kelas:</span>
                <span class="text-gray-900 dark:text-gray-100">
                  {{ $generation->status->ket_status ?? 'TK' }}
                  @if($generation->current_class)
                  Kelas {{ $generation->current_class }}
                  @else
                  ? (belum ada kelas)
                  @endif
                </span>
              </div>
              <div class="text-center">
                <span class="block font-medium text-gray-600 dark:text-gray-400">Materi Seharusnya:</span>
                <span class="text-blue-600 dark:text-blue-400 font-medium">
                  @switch($expectedClass)
                  @case('PRAREMAJA_3') Pra Remaja Kelas 3 @break
                  @case('PRAREMAJA_2') Pra Remaja Kelas 2 @break
                  @case('PRAREMAJA_1') Pra Remaja Kelas 1 @break
                  @case('REMAJA_3') Remaja Kelas 3 @break
                  @case('REMAJA_2') Remaja Kelas 2 @break
                  @case('REMAJA_1') Remaja Kelas 1 @break
                  @case('CABERAWIT_D') Caberawit D @break
                  @case('CABERAWIT_C') Caberawit C @break
                  @case('CABERAWIT_B') Caberawit B @break
                  @case('CABERAWIT_A') Caberawit A @break
                  @case('PRANIKAH1') Pranikah 1 @break
                  @case('PRANIKAH2') Pranikah 2 @break
                  @case('PRANIKAH3') Pranikah 3 @break
                  @case('PRANIKAH4') Pranikah 4 @break
                  @default Caberawit A
                  @endswitch
                </span>
              </div>
            </div>
          </div>

          <!-- Main Question -->
          <div class="text-center mb-8">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
              Materi Kelas Mana yang di ajarkan {{ $generation->name }} pada semester ini?
            </h2>
          </div>

          <!-- Class Selection Grid -->
          <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">

            <!-- Caberawit Classes -->
            <div class="bg-blue-50 dark:bg-blue-900/20 rounded-lg p-4 border border-blue-200 dark:border-blue-800">
              <h4 class="font-semibold text-blue-800 dark:text-blue-200 mb-3 text-center">Caberawit</h4>
              <div class="space-y-2">
                <button onclick="selectMaterial('CABERAWIT_A')"
                  class="w-full px-3 py-2 text-sm bg-blue-100 hover:bg-blue-200 dark:bg-blue-800 dark:hover:bg-blue-700 text-blue-800 dark:text-blue-200 rounded transition">
                  CABERAWIT A (PAUD & TK)
                </button>
                <button onclick="selectMaterial('CABERAWIT_B')"
                  class="w-full px-3 py-2 text-sm bg-blue-100 hover:bg-blue-200 dark:bg-blue-800 dark:hover:bg-blue-700 text-blue-800 dark:text-blue-200 rounded transition">
                  CABERAWIT B (1 SD - 2 SD)
                </button>
                <button onclick="selectMaterial('CABERAWIT_C')"
                  class="w-full px-3 py-2 text-sm bg-blue-100 hover:bg-blue-200 dark:bg-blue-800 dark:hover:bg-blue-700 text-blue-800 dark:text-blue-200 rounded transition">
                  CABERAWIT C (3 SD - 4 SD)
                </button>
                <button onclick="selectMaterial('CABERAWIT_D')"
                  class="w-full px-3 py-2 text-sm bg-blue-100 hover:bg-blue-200 dark:bg-blue-800 dark:hover:bg-blue-700 text-blue-800 dark:text-blue-200 rounded transition">
                  CABERAWIT D (5 SD - 6 SD)
                </button>
              </div>
            </div>

            <!-- Pra Remaja Classes -->
            <div class="bg-green-50 dark:bg-green-900/20 rounded-lg p-4 border border-green-200 dark:border-green-800">
              <h4 class="font-semibold text-green-800 dark:text-green-200 mb-3 text-center">Pra Remaja</h4>
              <div class="space-y-2">
                <button onclick="selectMaterial('PRAREMAJA_1')"
                  class="w-full px-3 py-2 text-sm bg-green-100 hover:bg-green-200 dark:bg-green-800 dark:hover:bg-green-700 text-green-800 dark:text-green-200 rounded transition">
                  PRA REMAJA KELAS 1 SMP
                </button>
                <button onclick="selectMaterial('PRAREMAJA_2')"
                  class="w-full px-3 py-2 text-sm bg-green-100 hover:bg-green-200 dark:bg-green-800 dark:hover:bg-green-700 text-green-800 dark:text-green-200 rounded transition">
                  PRA REMAJA KELAS 2 SMP
                </button>
                <button onclick="selectMaterial('PRAREMAJA_3')"
                  class="w-full px-3 py-2 text-sm bg-green-100 hover:bg-green-200 dark:bg-green-800 dark:hover:bg-green-700 text-green-800 dark:text-green-200 rounded transition">
                  PRA REMAJA KELAS 3 SMP
                </button>
              </div>
            </div>

            <!-- Remaja Classes -->
            <div
              class="bg-purple-50 dark:bg-purple-900/20 rounded-lg p-4 border border-purple-200 dark:border-purple-800">
              <h4 class="font-semibold text-purple-800 dark:text-purple-200 mb-3 text-center">Remaja</h4>
              <div class="space-y-2">
                <button onclick="selectMaterial('REMAJA_1')"
                  class="w-full px-3 py-2 text-sm bg-purple-100 hover:bg-purple-200 dark:bg-purple-800 dark:hover:bg-purple-700 text-purple-800 dark:text-purple-200 rounded transition">
                  REMAJA KELAS 1 SMA
                </button>
                <button onclick="selectMaterial('REMAJA_2')"
                  class="w-full px-3 py-2 text-sm bg-purple-100 hover:bg-purple-200 dark:bg-purple-800 dark:hover:bg-purple-700 text-purple-800 dark:text-purple-200 rounded transition">
                  REMAJA KELAS 2 SMA
                </button>
                <button onclick="selectMaterial('REMAJA_3')"
                  class="w-full px-3 py-2 text-sm bg-purple-100 hover:bg-purple-200 dark:bg-purple-800 dark:hover:bg-purple-700 text-purple-800 dark:text-purple-200 rounded transition">
                  REMAJA KELAS 3 SMA
                </button>
              </div>
            </div>

            <!-- Pra Nikah Classes -->
            <div
              class="bg-orange-50 dark:bg-orange-900/20 rounded-lg p-4 border border-orange-200 dark:border-orange-800">
              <h4 class="font-semibold text-orange-800 dark:text-orange-200 mb-3 text-center">Pra Nikah</h4>
              <div class="space-y-2">
                <button onclick="selectMaterial('PRANIKAH1')"
                  class="w-full px-3 py-2 text-sm bg-orange-100 hover:bg-orange-200 dark:bg-orange-800 dark:hover:bg-orange-700 text-orange-800 dark:text-orange-200 rounded transition">
                  PRA NIKAH 1 (UMUR 19-20)
                </button>
                <button onclick="selectMaterial('PRANIKAH2')"
                  class="w-full px-3 py-2 text-sm bg-orange-100 hover:bg-orange-200 dark:bg-orange-800 dark:hover:bg-orange-700 text-orange-800 dark:text-orange-200 rounded transition">
                  PRA NIKAH 2 (UMUR 21-24)
                </button>
                <button onclick="selectMaterial('PRANIKAH3')"
                  class="w-full px-3 py-2 text-sm bg-orange-100 hover:bg-orange-200 dark:bg-orange-800 dark:hover:bg-orange-700 text-orange-800 dark:text-orange-200 rounded transition">
                  PRA NIKAH 3 (UMUR 25-27)
                </button>
                <button onclick="selectMaterial('PRANIKAH4')"
                  class="w-full px-3 py-2 text-sm bg-orange-100 hover:bg-orange-200 dark:bg-orange-800 dark:hover:bg-orange-700 text-orange-800 dark:text-orange-200 rounded transition">
                  PRA NIKAH 4 (UMUR 28-30)
                </button>
              </div>
            </div>

          </div>

          <!-- Back Button -->
          <div class="text-center">
            <a href="{{ route('kurikulum.munaqosyah.confirm-material', $generation) }}?session_id={{ $session->id }}"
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

  <!-- Confirmation Modal -->
  <div id="confirmModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4">
      <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-600">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Konfirmasi Pemilihan Materi</h3>
      </div>

      <div class="px-6 py-4">
        <div class="text-center">
          <div class="mb-4">
            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium" id="statusBadge">
              <!-- Status badge will be updated via JavaScript -->
            </span>
          </div>

          <p class="text-gray-600 dark:text-gray-400 mb-2">
            Anda memilih materi: <strong id="selectedMaterialName">-</strong>
          </p>

          <p class="text-gray-600 dark:text-gray-400 mb-4" id="statusDescription">
            <!-- Status description will be updated via JavaScript -->
          </p>

          <p class="text-sm text-gray-500 dark:text-gray-400">
            Apakah Anda yakin dengan pilihan ini?
          </p>
        </div>
      </div>

      <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
        <button type="button" onclick="proceedWithSelection()"
          class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-orange-600 text-base font-medium text-white hover:bg-orange-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500 sm:ml-3 sm:w-auto sm:text-sm">
          Ya, Lanjutkan
        </button>
        <button type="button" onclick="closeConfirmModal()"
          class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm dark:bg-gray-600 dark:text-gray-200 dark:border-gray-500 dark:hover:bg-gray-500">
          Batal
        </button>
      </div>
    </div>
  </div>

  <script>
    let selectedMaterial = null;
    const expectedClass = '{{ $expectedClass }}';

    // Material display names
    const materialNames = {
      'CABERAWIT_A': 'Caberawit A (PAUD & TK)',
      'CABERAWIT_B': 'Caberawit B (1 SD - 2 SD)',
      'CABERAWIT_C': 'Caberawit C (3 SD - 4 SD)',
      'CABERAWIT_D': 'Caberawit D (5 SD - 6 SD)',
      'PRAREMAJA_1': 'Pra Remaja Kelas 1 SMP',
      'PRAREMAJA_2': 'Pra Remaja Kelas 2 SMP',
      'PRAREMAJA_3': 'Pra Remaja Kelas 3 SMP',
      'REMAJA_1': 'Remaja Kelas 1 SMA',
      'REMAJA_2': 'Remaja Kelas 2 SMA',
      'REMAJA_3': 'Remaja Kelas 3 SMA',
      'PRANIKAH1': 'Pra Nikah 1 (Umur 19-20)', // Tanpa underscore
      'PRANIKAH2': 'Pra Nikah 2 (Umur 21-24)', // Tanpa underscore
      'PRANIKAH3': 'Pra Nikah 3 (Umur 25-27)', // Tanpa underscore
      'PRANIKAH4': 'Pra Nikah 4 (Umur 28-30)' // Tanpa underscore
    };

    // Class order for comparison
    const classOrder = {
      'CABERAWIT_A': 1,
      'CABERAWIT_B': 2,
      'CABERAWIT_C': 3,
      'CABERAWIT_D': 4,
      'PRAREMAJA_1': 5,
      'PRAREMAJA_2': 6,
      'PRAREMAJA_3': 7,
      'REMAJA_1': 8,
      'REMAJA_2': 9,
      'REMAJA_3': 10,
      'PRANIKAH1': 11,
      'PRANIKAH2': 12,
      'PRANIKAH3': 13,
      'PRANIKAH4': 14
    };

    function selectMaterial(materialCode) {
      selectedMaterial = materialCode;

      // Update material name
      document.getElementById('selectedMaterialName').textContent = materialNames[materialCode] || materialCode;

      // Determine status (sesuai/diturunkan/dinaikkan)
      const expectedOrder = classOrder[expectedClass] || 0;
      const selectedOrder = classOrder[materialCode] || 0;

      let status = 'sesuai';
      let statusClass = 'bg-green-100 text-green-800';
      let statusDescription = `Materi sesuai dengan yang seharusnya (${materialNames[expectedClass]}).`;

      if (selectedOrder < expectedOrder) {
        status = 'diturunkan';
        statusClass = 'bg-red-100 text-red-800';
        statusDescription = `Materi diturunkan dari ${materialNames[expectedClass]} ke ${materialNames[materialCode]}.`;
      } else if (selectedOrder > expectedOrder) {
        status = 'dinaikkan';
        statusClass = 'bg-blue-100 text-blue-800';
        statusDescription = `Materi dinaikkan dari ${materialNames[expectedClass]} ke ${materialNames[materialCode]}.`;
      }

      // Update status badge
      const statusBadge = document.getElementById('statusBadge');
      statusBadge.textContent = `STATUS: ${status.toUpperCase()}`;
      statusBadge.className = `inline-flex items-center px-3 py-1 rounded-full text-sm font-medium ${statusClass}`;

      // Update status description
      document.getElementById('statusDescription').textContent = statusDescription;

      // Show modal
      document.getElementById('confirmModal').classList.remove('hidden');
      document.getElementById('confirmModal').classList.add('flex');
      document.body.style.overflow = 'hidden';
    }

    function closeConfirmModal() {
      document.getElementById('confirmModal').classList.add('hidden');
      document.getElementById('confirmModal').classList.remove('flex');
      document.body.style.overflow = 'auto';
      selectedMaterial = null;
    }

    function proceedWithSelection() {
      if (selectedMaterial) {
        // Redirect ke assessment form dengan material yang dipilih
        window.location.href =
          '{{ route("kurikulum.munaqosyah.assessment-form", $generation) }}?session_id={{ $session->id }}&class_level_tested=' +
          selectedMaterial + '&is_class_adjusted=true';
      }
    }

    // Close modal with ESC key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape') {
        closeConfirmModal();
      }
    });
  </script>

</x-apps>