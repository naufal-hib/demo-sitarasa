<x-apps>
  <div class="py-6 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      <div class="verflow-hidden shadow-sm sm:rounded-lg mb-4">
        <div
          class="bg-gradient-to-r from-blue-500 to-blue-600 dark:from-blue-600 dark:to-blue-700 border border-blue-200 dark:border-blue-700 rounded-lg p-6 shadow-lg">
          <div class="flex items-center justify-between">
            <div class="flex items-center space-x-4">
              <div>
                <h1 class="text-xs md:text-base sm:text-sm font-bold text-white">
                  Munaqosyah {{ $generation->name }}
                </h1>
              </div>
            </div>
          </div>
        </div>
      </div>

      <!-- Header Information -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-4 gap-2 text-xs md:text-base">
            <div>
              <span class="block font-medium text-gray-600 dark:text-gray-400">Jenjang:</span>
              <span class="text-gray-900 dark:text-gray-100">{{ $generation->level->level ?? '-' }}</span>
            </div>
            <div>
              <span class="block font-medium text-gray-600 dark:text-gray-400">Status:</span>
              <span class="text-gray-900 dark:text-gray-100">{{ $generation->status->status ?? '-' }}</span>
            </div>
            <div>
              <span class="block font-medium text-gray-600 dark:text-gray-400">Kelas:</span>
              <span class="text-gray-900 dark:text-gray-100">
                @if($generation->status && $generation->status->ket_status)
                {{ $generation->status->ket_status }}
                @if($generation->current_class)
                Kelas {{ $generation->current_class }}
                @else
                Kelas ? (belum ada kelas)
                @endif
                @else
                Belum Ditentukan
                @endif
              </span>
            </div>
            <div>
              <span class="block font-medium text-gray-600 dark:text-gray-400">Materi:</span>
              <span class="text-gray-900 dark:text-gray-100">
                @switch($classToTest)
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
                @default {{ $classToTest }}
                @endswitch
              </span>
            </div>
          </div>

          @if($isAdjusted)
          <div
            class="mt-4 p-4 bg-orange-100 dark:bg-orange-900 border border-orange-300 dark:border-orange-700 rounded-lg">
            <div class="flex items-center">
              <svg class="w-5 h-5 text-orange-600 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16c-.77.833.192 2.5 1.732 2.5z">
                </path>
              </svg>
              <div>
                <p class="font-medium text-orange-800 dark:text-orange-200">STATUS: DITURUNKAN</p>
                <p class="text-sm text-orange-700 dark:text-orange-300">
                  Catatan: Status {{ $generation->name }} saat ini Munaqosyah Dengan Materi Kelas {{ $classToTest }}
                  yang tidak sesuai dengan kelasnya, maka nanti Pengajar akan memilih kelas manual sesuai yang di
                  ajarkan ke {{ $generation->name }}
                </p>
              </div>
            </div>
          </div>
          @endif
        </div>
      </div>

      <!-- Assessment Form -->
      <form id="assessmentForm" class="space-y-6">
        <input type="hidden" name="session_id" value="{{ $session->id }}">
        <input type="hidden" name="generation_id" value="{{ $generation->id }}">
        <input type="hidden" name="class_level_tested" value="{{ $classToTest }}">
        <input type="hidden" name="is_class_adjusted" value="{{ $isAdjusted ? '1' : '0' }}">

        <!-- Main Assessment Content -->
        <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">

          <!-- Left: Categories Navigation -->
          <div class="lg:col-span-1">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm  sm:rounded-lg sticky  top-6">
              <div class="p-4">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Kategori</h3>
                <div id="categoryNav" class="space-y-2">
                  <!-- Categories akan di-generate via JavaScript dengan dark mode fix -->
                </div>

                <!-- STEP 2B: TAMBAHAN KETERANGAN NILAI -->
                <div
                  class="mt-6 p-4 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-600 rounded-lg border border-gray-200 dark:border-gray-600">
                  <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-3 flex items-center">
                    <svg class="w-4 h-4 mr-2 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    Keterangan Nilai
                  </h4>
                  <div class="space-y-2 text-xs">
                    <div class="flex items-center justify-between">
                      <span class="text-gray-600 dark:text-gray-400">Kosong (0%)</span>
                      <span class="font-medium text-gray-700 dark:text-gray-300">Belum</span>
                    </div>
                    <div class="flex items-center justify-between">
                      <span class="text-red-600 dark:text-red-400">D (25%)</span>
                      <span class="font-medium text-gray-700 dark:text-gray-300">Tidak Lancar</span>
                    </div>
                    <div class="flex items-center justify-between">
                      <span class="text-yellow-600 dark:text-yellow-400">C (50%)</span>
                      <span class="font-medium text-gray-700 dark:text-gray-300">Kurang Lancar</span>
                    </div>
                    <div class="flex items-center justify-between">
                      <span class="text-blue-600 dark:text-blue-400">B (75%)</span>
                      <span class="font-medium text-gray-700 dark:text-gray-300">Lumayan Lancar</span>
                    </div>
                    <div class="flex items-center justify-between">
                      <span class="text-green-600 dark:text-green-400">A (100%)</span>
                      <span class="font-medium text-gray-700 dark:text-gray-300">Lancar</span>
                    </div>
                  </div>
                </div>

                <!-- Overall Progress (existing dengan dark mode fix) -->
                <div class="mt-4 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg">
                  <div class="text-sm font-medium text-gray-600 dark:text-gray-400 mb-2">Progress Keseluruhan</div>
                  <div class="w-full bg-gray-200 dark:bg-gray-600 rounded-full h-2">
                    <div id="overallProgress" class="bg-blue-600 h-2 rounded-full" style="width: 0%"></div>
                  </div>
                  <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                    <span id="overallPercentage">0%</span> selesai
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Right: Assessment Forms -->
          <div class="lg:col-span-3">
            <div id="assessmentContent" class="space-y-6">

              @if($targets->count() > 0)
              @foreach($targets as $category => $categoryTargets)
              <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg category-section"
                data-category="{{ $category }}">
                <div class="p-6">
                  <div class="flex items-center justify-between mb-6">
                    <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100 capitalize">
                      @switch($category)
                      @case('hafalan') 📿 Hafalan @break
                      @case('bacaan_quran') 📖 Bacaan Al Qur'an @break
                      @case('hafalan_surat') 📿 Hafalan Surat @break
                      @case('hafalan_doa') 🤲 Hafalan Doa @break
                      @case('hafalan_ayat') 📜 Hafalan Ayat @break
                      @case('hafalan_dalil') 📋 Hafalan Dalil @break
                      @case('makna_quran') 📚 Makna Al Qur'an @break
                      @case('makna_hadist') 📖 Makna Hadist @break
                      @default {{ ucfirst(str_replace('_', ' ', $category)) }}
                      @endswitch
                    </h3>
                    <div class="category-progress-indicator">
                      <div class="w-32 bg-gray-200 rounded-full h-3 dark:bg-gray-700">
                        <div class="bg-blue-600 h-3 rounded-full category-progress-bar" style="width: 0%"
                          data-category="{{ $category }}"></div>
                      </div>
                      <div class="text-xs text-gray-500 dark:text-gray-400 mt-1 text-right">
                        <span class="category-progress-text" data-category="{{ $category }}">0%</span>
                      </div>
                    </div>
                  </div>

                  <div class="space-y-4">
                    @foreach($categoryTargets as $target)
                    @php
                    $key = $category . '_' . $target->item_name;
                    $existing = $existingProgress[$key] ?? null;
                    @endphp

                    <div class="p-4 border border-gray-200 dark:border-gray-600 rounded-lg assessment-item"
                      data-category="{{ $category }}" data-item="{{ $target->item_name }}"
                      data-assessment-type="{{ $target->assessment_type }}">
                      <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex-1 mb-4 sm:mb-0">
                          <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-1">{{ $target->item_name }}</h4>
                          @if($target->description)
                          <p class="text-sm text-gray-600 dark:text-gray-400">{{ $target->description }}</p>
                          @endif

                          <!-- Show existing progress if any -->
                          @if($existing)
                          <div class="mt-2 text-xs text-blue-600 dark:text-blue-400">
                            Progress sebelumnya:
                            @if($target->assessment_type === 'rating')
                            {{ $existing->rating }} ({{ $existing->percentage }}%)
                            @else
                            {{ $existing->completed_pages }}/{{ $existing->total_pages }} halaman
                            @endif
                          </div>
                          @endif
                        </div>

                        <div class="flex-shrink-0">
                          @if($target->assessment_type === 'rating')
                          <!-- Rating Assessment - MODERN COLORFUL BUTTONS -->
                          <div class="flex flex-col space-y-3">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Nilai:</span>

                            <div class="grid grid-cols-5 gap-2">

                              <!-- KOSONG BUTTON -->
                              <label class="cursor-pointer group">
                                <input type="radio" name="assessment[{{ $category }}][{{ $target->item_name }}][rating]"
                                  value="" class="sr-only rating-radio" data-category="{{ $category }}"
                                  data-item="{{ $target->item_name }}" data-type="rating" onchange="updateProgress()"
                                  {{ (!$existing || !$existing->rating) ? 'checked' : '' }}>
                                <div
                                  class="rating-button border-2 border-gray-300 dark:border-gray-600 bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-400 rounded-lg px-3 py-2 text-center transition-all duration-200 hover:border-gray-400 dark:hover:border-gray-500 group-hover:scale-105">
                                  <div class="text-xs font-medium">Belum (0%)</div>
                                </div>
                              </label>

                              <!-- D BUTTON -->
                              <label class="cursor-pointer group">
                                <input type="radio" name="assessment[{{ $category }}][{{ $target->item_name }}][rating]"
                                  value="D" class="sr-only rating-radio" data-category="{{ $category }}"
                                  data-item="{{ $target->item_name }}" data-type="rating" onchange="updateProgress()"
                                  {{ $existing && $existing->rating === 'D' ? 'checked' : '' }}>
                                <div
                                  class="rating-button border-2 border-red-300 dark:border-red-600 bg-red-50 dark:bg-red-900/20 text-red-700 dark:text-red-400 rounded-lg px-3 py-2 text-center transition-all duration-200 hover:border-red-400 dark:hover:border-red-500 group-hover:scale-105">
                                  <div class="text-xs font-bold">D</div>
                                </div>
                              </label>

                              <!-- C BUTTON -->
                              <label class="cursor-pointer group">
                                <input type="radio" name="assessment[{{ $category }}][{{ $target->item_name }}][rating]"
                                  value="C" class="sr-only rating-radio" data-category="{{ $category }}"
                                  data-item="{{ $target->item_name }}" data-type="rating" onchange="updateProgress()"
                                  {{ $existing && $existing->rating === 'C' ? 'checked' : '' }}>
                                <div
                                  class="rating-button border-2 border-yellow-300 dark:border-yellow-600 bg-yellow-50 dark:bg-yellow-900/20 text-yellow-700 dark:text-yellow-400 rounded-lg px-3 py-2 text-center transition-all duration-200 hover:border-yellow-400 dark:hover:border-yellow-500 group-hover:scale-105">
                                  <div class="text-xs font-bold">C</div>
                                </div>
                              </label>

                              <!-- B BUTTON -->
                              <label class="cursor-pointer group">
                                <input type="radio" name="assessment[{{ $category }}][{{ $target->item_name }}][rating]"
                                  value="B" class="sr-only rating-radio" data-category="{{ $category }}"
                                  data-item="{{ $target->item_name }}" data-type="rating" onchange="updateProgress()"
                                  {{ $existing && $existing->rating === 'B' ? 'checked' : '' }}>
                                <div
                                  class="rating-button border-2 border-blue-300 dark:border-blue-600 bg-blue-50 dark:bg-blue-900/20 text-blue-700 dark:text-blue-400 rounded-lg px-3 py-2 text-center transition-all duration-200 hover:border-blue-400 dark:hover:border-blue-500 group-hover:scale-105">
                                  <div class="text-xs font-bold">B</div>
                                </div>
                              </label>

                              <!-- A BUTTON -->
                              <label class="cursor-pointer group">
                                <input type="radio" name="assessment[{{ $category }}][{{ $target->item_name }}][rating]"
                                  value="A" class="sr-only rating-radio" data-category="{{ $category }}"
                                  data-item="{{ $target->item_name }}" data-type="rating" onchange="updateProgress()"
                                  {{ $existing && $existing->rating === 'A' ? 'checked' : '' }}>
                                <div
                                  class="rating-button border-2 border-green-300 dark:border-green-600 bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400 rounded-lg px-3 py-2 text-center transition-all duration-200 hover:border-green-400 dark:hover:border-green-500 group-hover:scale-105">
                                  <div class="text-xs font-bold">A</div>
                                </div>
                              </label>

                            </div>
                          </div>
                          @else
                          <!-- Pages Assessment (tidak berubah) -->
                          <div class="flex items-center space-x-3">
                            <span class="text-sm font-medium text-gray-700 dark:text-gray-300">Halaman:</span>
                            <div class="flex items-center space-x-2">
                              <input type="number"
                                name="assessment[{{ $category }}][{{ $target->item_name }}][completed_pages]" min="0"
                                max="{{ $target->total_pages }}" placeholder="0"
                                class="w-20 px-2 py-1 border border-gray-300 dark:border-gray-600 rounded text-sm focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100"
                                data-category="{{ $category }}" data-item="{{ $target->item_name }}" data-type="pages"
                                data-total-pages="{{ $target->total_pages }}" onchange="updateProgress()"
                                oninput="validatePagesInput(this)"
                                value="{{ $existing ? $existing->completed_pages : '' }}">
                              <span class="text-sm text-gray-500 dark:text-gray-400">/ {{ $target->total_pages }}
                                hal</span>
                            </div>
                          </div>
                          @endif
                        </div>
                      </div>
                    </div>
                    @endforeach
                  </div>
                </div>
              </div>
              @endforeach
              @else
              <!-- Empty State -->
              <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-12">
                  <div class="text-center">
                    <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" fill="none" stroke="currentColor"
                      viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                      </path>
                    </svg>
                    <h3 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-2">
                      Belum Ada Target Materi
                    </h3>
                    <p class="text-gray-600 dark:text-gray-400 max-w-md mx-auto">
                      Tidak ada target materi yang ditentukan untuk
                      <span class="font-medium">{{ $classToTest }}</span>
                      semester <span class="font-medium">{{ $session->semester }}</span>.
                    </p>
                    <p class="text-sm text-gray-500 dark:text-gray-500 mt-3">
                      Silahkan hubungi admin untuk menambahkan target materi terlebih dahulu.
                    </p>
                  </div>
                </div>
              </div>
              @endif

            </div>
          </div>
        </div>

        <!-- Notes Section -->
        @if($targets->count() > 0)
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6">
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Catatan Tambahan (Opsional)
            </label>
            <textarea id="notes" name="notes" rows="3"
              class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100"
              placeholder="Tambahkan catatan mengenai hasil munaqosyah..."></textarea>
          </div>
        </div>

        <!-- Action Buttons -->
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-6">
            <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center space-y-4 sm:space-y-0">
              <div class="text-sm text-gray-600 dark:text-gray-400">
                Pastikan semua penilaian sudah diisi dengan benar sebelum mengirim hasil munaqosyah.
              </div>

              <div class="flex space-x-4">
                <button type="button" onclick="cancelAssessment()"
                  class="px-6 py-3 bg-gray-500 text-white rounded-lg font-medium hover:bg-gray-600 transition">
                  <svg class="w-5 h-5 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12">
                    </path>
                  </svg>
                  Batal
                </button>

                <button type="button" onclick="submitAssessment()" @if($targets->count() == 0)
                  disabled
                  class="inline-flex items-center px-6 py-2 bg-gray-400 border border-transparent rounded-md
                  font-semibold text-sm text-white uppercase tracking-widest cursor-not-allowed"
                  @else
                  class="inline-flex items-center px-6 py-2 bg-blue-600 border border-transparent rounded-md
                  font-semibold text-sm text-white uppercase tracking-widest hover:bg-blue-700 focus:outline-none
                  focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-150 ease-in-out"
                  @endif
                  >
                  <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                  </svg>
                  @if($targets->count() == 0)
                  TIDAK ADA TARGET
                  @else
                  KIRIM MUNAQOSYAH
                  @endif
                </button>
              </div>
            </div>
          </div>
        </div>
        @endif

      </form>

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

  <style>
    /* STEP 4A: CSS untuk Rating Button Modern */

    /* Style untuk button yang selected */
    .rating-radio:checked+.rating-button {
      transform: scale(1.05);
      box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
      border-width: 3px;
    }

    /* Kosong Selected */
    .rating-radio:checked[value=""]+.rating-button {
      background-color: rgb(156 163 175) !important;
      /* gray-400 */
      border-color: rgb(107 114 128) !important;
      /* gray-500 */
      color: white !important;
    }

    .dark .rating-radio:checked[value=""]+.rating-button {
      background-color: rgb(75 85 99) !important;
      /* gray-600 */
      border-color: rgb(55 65 81) !important;
      /* gray-700 */
      color: white !important;
    }

    /* D Selected */
    .rating-radio:checked[value="D"]+.rating-button {
      background-color: rgb(239 68 68) !important;
      /* red-500 */
      border-color: rgb(220 38 38) !important;
      /* red-600 */
      color: white !important;
    }

    /* C Selected */
    .rating-radio:checked[value="C"]+.rating-button {
      background-color: rgb(245 158 11) !important;
      /* yellow-500 */
      border-color: rgb(217 119 6) !important;
      /* yellow-600 */
      color: white !important;
    }

    /* B Selected */
    .rating-radio:checked[value="B"]+.rating-button {
      background-color: rgb(59 130 246) !important;
      /* blue-500 */
      border-color: rgb(37 99 235) !important;
      /* blue-600 */
      color: white !important;
    }

    /* A Selected */
    .rating-radio:checked[value="A"]+.rating-button {
      background-color: rgb(34 197 94) !important;
      /* green-500 */
      border-color: rgb(22 163 74) !important;
      /* green-600 */
      color: white !important;
    }

    /* Animation untuk hover effect */
    .rating-button {
      transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
    }

    .rating-button:hover {
      transform: translateY(-1px);
      box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
    }

    /* Fix untuk dark mode category navigation */
    .category-nav-item {
      color: rgb(55 65 81) !important;
      /* gray-700 */
    }

    .dark .category-nav-item {
      color: rgb(229 231 235) !important;
      /* gray-200 */
    }

    .category-nav-item.active {
      color: rgb(37 99 235) !important;
      /* blue-600 */
    }

    .dark .category-nav-item.active {
      color: rgb(96 165 250) !important;
      /* blue-400 */
    }
  </style>

  <script>
    // Global variables - FIXED: menggunakan PHP untuk pass data ke JavaScript
    const targets = @json($targets);
    const existingProgress = @json($existingProgress);

    document.addEventListener('DOMContentLoaded', function() {
      generateCategoryNav();
      updateAllProgress();
    });

    function generateCategoryNav() {
      const categoryNav = document.getElementById('categoryNav');
      categoryNav.innerHTML = '';

      // PERBAIKAN: Handle targets kosong
      if (!targets || Object.keys(targets).length === 0) {
        categoryNav.innerHTML = `
          <div class="text-center py-4 text-gray-500 dark:text-white">
            <p class="text-sm">Tidak ada kategori</p>
          </div>
        `;
        return;
      }

      Object.keys(targets).forEach(category => {
        const button = document.createElement('button');
        button.type = 'button';
        button.className =
          'w-full text-left px-3 py-2 text-sm rounded-lg hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700 transition category-nav-btn';
        button.setAttribute('data-category', category);

        const categoryName = getCategoryDisplayName(category);
        button.innerHTML = `
          <div class="flex items-center justify-between">
            <span>${categoryName}</span>
            <span class="category-progress-text text-xs text-gray-500" data-category="${category}">0%</span>
          </div>
        `;

        button.onclick = () => scrollToCategory(category);
        categoryNav.appendChild(button);
      });
    }

    function getCategoryDisplayName(category) {
      const names = {
        'hafalan': '📿 Hafalan',
        'bacaan_quran': '📖 Bacaan Al Qur\'an',
        'hafalan_surat': '📿 Hafalan Surat',
        'hafalan_doa': '🤲 Hafalan Doa',
        'hafalan_ayat': '📜 Hafalan Ayat',
        'hafalan_dalil': '📋 Hafalan Dalil',
        'makna_quran': '📚 Makna Al Qur\'an',
        'makna_hadist': '📖 Makna Hadist'
      };
      return names[category] || category.replace('_', ' ').replace(/\b\w/g, l => l.toUpperCase());
    }

    function scrollToCategory(category) {
      const element = document.querySelector(`.category-section[data-category="${category}"]`);
      if (element) {
        element.scrollIntoView({
          behavior: 'smooth',
          block: 'start'
        });
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      // Initialize rating button states
      initializeRatingButtons();

      // Fix dark mode untuk category navigation
      updateCategoryNavigation();
    });

    function initializeRatingButtons() {
      // Set initial state untuk semua rating buttons
      const ratingInputs = document.querySelectorAll('.rating-radio');

      ratingInputs.forEach(input => {
        // Trigger change event untuk mengatur initial state
        if (input.checked) {
          input.dispatchEvent(new Event('change'));
        }

        // Add event listener untuk visual feedback
        input.addEventListener('change', function() {
          updateRatingButtonVisual(this);
        });
      });
    }

    function updateRatingButtonVisual(inputElement) {
      // Remove active state dari semua siblings
      const name = inputElement.name;
      const allInputs = document.querySelectorAll(`input[name="${name}"]`);

      allInputs.forEach(input => {
        const button = input.nextElementSibling;
        if (button) {
          button.classList.remove('ring-2', 'ring-offset-2');
        }
      });

      // Add active state ke yang selected
      if (inputElement.checked) {
        const button = inputElement.nextElementSibling;
        if (button) {
          button.classList.add('ring-2', 'ring-offset-2');

          // Add ring color based on value
          const value = inputElement.value;
          switch (value) {
            case '':
              button.classList.add('ring-gray-400');
              break;
            case 'D':
              button.classList.add('ring-red-400');
              break;
            case 'C':
              button.classList.add('ring-yellow-400');
              break;
            case 'B':
              button.classList.add('ring-blue-400');
              break;
            case 'A':
              button.classList.add('ring-green-400');
              break;
          }
        }
      }
    }

    function updateCategoryNavigation() {
      // Fix dark mode untuk category navigation yang di-generate JavaScript
      const categoryItems = document.querySelectorAll('#categoryNav .cursor-pointer');

      categoryItems.forEach(item => {
        item.classList.add('category-nav-item');

        // Update text color untuk dark mode
        const textElements = item.querySelectorAll('span, div');
        textElements.forEach(el => {
          if (!el.classList.contains('category-progress-text')) {
            el.classList.add('text-gray-700', 'dark:text-gray-200');
          }
        });
      });
    }

    // Override existing updateProgress function untuk compatibility
    function updateProgress() {
      updateAllProgress();

      // Update visual state untuk rating buttons
      const checkedInputs = document.querySelectorAll('.rating-radio:checked');
      checkedInputs.forEach(input => {
        updateRatingButtonVisual(input);
      });
    }

    function updateCategoryProgress(category) {
      const categoryTargets = targets[category];
      let totalItems = categoryTargets.length;
      let completedItems = 0;
      let totalPercentage = 0;

      categoryTargets.forEach(target => {
        const percentage = getItemPercentage(category, target.item_name, target.assessment_type);
        if (percentage > 0) {
          completedItems++;
          totalPercentage += percentage;
        }
      });

      const averagePercentage = totalItems > 0 ? Math.round(totalPercentage / totalItems) : 0;

      // Update progress bar
      const progressBar = document.querySelector(`.category-progress-bar[data-category="${category}"]`);
      if (progressBar) {
        progressBar.style.width = averagePercentage + '%';
      }

      // Update progress text
      const progressTexts = document.querySelectorAll(`.category-progress-text[data-category="${category}"]`);
      progressTexts.forEach(text => {
        text.textContent = averagePercentage + '%';
      });
    }

    function updateOverallProgress() {
      // PERBAIKAN: Handle targets kosong
      if (!targets || Object.keys(targets).length === 0) {
        const overallProgressBar = document.getElementById('overallProgress');
        const overallPercentageText = document.getElementById('overallPercentage');

        if (overallProgressBar) {
          overallProgressBar.style.width = '0%';
        }
        if (overallPercentageText) {
          overallPercentageText.textContent = '0%';
        }
        return;
      }

      const categories = Object.keys(targets);
      let totalCategoryPercentage = 0;

      // PERBAIKAN KENDALA 2: Gunakan total kategori yang ada, bukan hanya yang completed
      const totalCategories = categories.length;

      categories.forEach(category => {
        const categoryTargets = targets[category];
        let categoryTotal = 0;
        let categoryItemCount = 0;

        // Hitung rata-rata per kategori
        categoryTargets.forEach(target => {
          const percentage = getItemPercentage(category, target.item_name, target.assessment_type);
          categoryTotal += percentage;
          categoryItemCount++;
        });

        // Rata-rata kategori ini (termasuk 0% jika belum ada progress)
        const categoryAverage = categoryItemCount > 0 ? (categoryTotal / categoryItemCount) : 0;

        // PERBAIKAN: Selalu tambahkan ke total, meskipun 0%
        totalCategoryPercentage += categoryAverage;
      });

      // PERBAIKAN: OVERALL = Total persentase kategori dibagi TOTAL kategori (bukan hanya yang completed)
      const overallPercentage = totalCategories > 0 ?
        Math.round(totalCategoryPercentage / totalCategories) : 0;

      // Update progress bar
      const overallProgressBar = document.getElementById('overallProgress');
      const overallPercentageText = document.getElementById('overallPercentage');

      if (overallProgressBar) {
        overallProgressBar.style.width = overallPercentage + '%';
      }
      if (overallPercentageText) {
        overallPercentageText.textContent = overallPercentage + '%';
      }
    }

    function getItemPercentage(category, itemName, assessmentType) {
      if (assessmentType === 'rating') {
        const ratingInput = document.querySelector(`input[name="assessment[${category}][${itemName}][rating]"]:checked`);
        if (ratingInput) {
          const ratingMap = {
            'A': 100,
            'B': 75,
            'C': 50,
            'D': 25,
            '': 0 // TAMBAHKAN SUPPORT UNTUK KOSONG
          };
          return ratingMap[ratingInput.value] || 0;
        }
      } else if (assessmentType === 'pages') {
        const pagesInput = document.querySelector(`input[name="assessment[${category}][${itemName}][completed_pages]"]`);
        if (pagesInput && pagesInput.value) {
          const completed = parseInt(pagesInput.value) || 0;
          const total = parseInt(pagesInput.getAttribute('data-total-pages')) || 1;

          // VALIDASI: Pastikan completed tidak melebihi total
          const validCompleted = Math.min(completed, total);
          return Math.round((validCompleted / total) * 100);
        }
      }
      return 0;
    }

    function updateAllProgress() {
      // PERBAIKAN: Handle targets kosong
      if (!targets || Object.keys(targets).length === 0) {
        updateOverallProgress();
        return;
      }

      Object.keys(targets).forEach(category => {
        updateCategoryProgress(category);
      });
      updateOverallProgress();
    }

    function collectAssessmentData() {
      const assessmentData = [];

      // PERBAIKAN: Handle targets kosong
      if (!targets || Object.keys(targets).length === 0) {
        return assessmentData;
      }

      Object.keys(targets).forEach(category => {
        const categoryData = {
          category: category,
          items: []
        };

        targets[category].forEach(target => {
          const itemData = {
            item_name: target.item_name,
            assessment_type: target.assessment_type,
            rating: null,
            completed_pages: null,
            total_pages: target.total_pages || null
          };

          if (target.assessment_type === 'rating') {
            const ratingInput = document.querySelector(
              `input[name="assessment[${category}][${target.item_name}][rating]"]:checked`);
            itemData.rating = ratingInput ? ratingInput.value : null;
          } else {
            const pagesInput = document.querySelector(
              `input[name="assessment[${category}][${target.item_name}][completed_pages]"]`);
            itemData.completed_pages = pagesInput ? parseInt(pagesInput.value) || 0 : 0;
            itemData.total_pages = target.total_pages;
          }

          categoryData.items.push(itemData);
        });

        assessmentData.push(categoryData);
      });

      return assessmentData;
    }

    function submitAssessment() {
      // PERBAIKAN: Check jika targets kosong
      if (!targets || Object.keys(targets).length === 0) {
        alert(
          'Tidak ada target materi untuk dinilai. Silahkan hubungi admin untuk menambahkan target materi terlebih dahulu.'
        );
        return;
      }

      if (!confirm('Yakin akan mengirim hasil munaqosyah? Data tidak dapat diubah setelah dikirim.')) {
        return;
      }

      const assessmentData = collectAssessmentData();
      const notes = document.getElementById('notes').value;

      showLoading();

      const formData = {
        session_id: document.querySelector('input[name="session_id"]').value,
        generation_id: document.querySelector('input[name="generation_id"]').value,
        class_level_tested: document.querySelector('input[name="class_level_tested"]').value,
        is_class_adjusted: document.querySelector('input[name="is_class_adjusted"]').value === '1',
        assessment_data: assessmentData,
        notes: notes
      };

      fetch('{{ route("kurikulum.munaqosyah.store-assessment") }}', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify(formData)
        })
        .then(response => response.json())
        .then(data => {
          hideLoading();
          if (data.success) {
            alert('Hasil munaqosyah berhasil disimpan!');
            if (data.redirect_url) {
              window.location.href = data.redirect_url;
            } else {
              window.location.href = '{{ route("kurikulum.munaqosyah.index") }}';
            }
          } else {
            alert('Error: ' + data.message);
          }
        })
        .catch(error => {
          hideLoading();
          alert('Terjadi kesalahan: ' + error.message);
        });
    }

    function cancelAssessment() {
      if (confirm('Yakin akan membatalkan munaqosyah? Data yang sudah diisi akan hilang.')) {
        window.history.back();
      }
    }

    function showLoading() {
      document.getElementById('loadingModal').classList.remove('hidden');
      document.getElementById('loadingModal').classList.add('flex');
    }

    function hideLoading() {
      document.getElementById('loadingModal').classList.add('hidden');
      document.getElementById('loadingModal').classList.remove('flex');
    }

    function validatePagesInput(input) {
      const totalPages = parseInt(input.getAttribute('data-total-pages')) || 1;
      const category = input.getAttribute('data-category');
      const itemName = input.getAttribute('data-item').replace(/\s/g, '_');
      let completedPages = parseInt(input.value) || 0;

      // Clear previous error
      const errorElement = document.getElementById(`error-${category}-${itemName}`);
      if (errorElement) {
        errorElement.classList.add('hidden');
      }

      // VALIDASI: Pastikan tidak negatif
      if (completedPages < 0) {
        completedPages = 0;
        input.value = 0;
      }

      // VALIDASI: Pastikan tidak melebihi total halaman
      if (completedPages > totalPages) {
        completedPages = totalPages;
        input.value = totalPages;

        // Show error message
        if (errorElement) {
          errorElement.classList.remove('hidden');
          errorElement.textContent = `Maksimal ${totalPages} halaman!`;
        }

        // Show alert untuk user feedback
        showAlert(`Halaman selesai tidak boleh lebih dari ${totalPages} halaman!`, 'warning');
      }

      // Update progress setelah validasi
      updateProgress();
    }

    // TAMBAHKAN FUNCTION: showAlert untuk user feedback
    function showAlert(message, type = 'info') {
      // Create alert element if not exists
      let alertContainer = document.getElementById('alert-container');
      if (!alertContainer) {
        alertContainer = document.createElement('div');
        alertContainer.id = 'alert-container';
        alertContainer.className = 'fixed top-4 right-4 z-50';
        document.body.appendChild(alertContainer);
      }

      const alertElement = document.createElement('div');
      const alertClass = type === 'warning' ? 'bg-yellow-500' : 'bg-blue-500';

      alertElement.className =
        `${alertClass} text-white px-4 py-2 rounded shadow-lg mb-2 transform transition-all duration-300 translate-x-full`;
      alertElement.textContent = message;

      alertContainer.appendChild(alertElement);

      // Animate in
      setTimeout(() => {
        alertElement.classList.remove('translate-x-full');
      }, 100);

      // Animate out after 3 seconds
      setTimeout(() => {
        alertElement.classList.add('translate-x-full');
        setTimeout(() => {
          if (alertElement.parentNode) {
            alertElement.parentNode.removeChild(alertElement);
          }
        }, 300);
      }, 3000);
    }
  </script>

</x-apps>