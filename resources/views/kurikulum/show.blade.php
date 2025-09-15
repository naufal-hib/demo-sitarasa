<x-apps>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      Pencapaian Kurikulum - {{ $generation->name }}
    </h2>
  </x-slot>

  <div class="py-12 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      <!-- Header Info Generus -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6 text-gray-900 dark:text-gray-100">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div>
              <h4 class="font-semibold text-sm text-gray-600 dark:text-gray-400">INFORMASI GENERUS</h4>
              <p class="mt-1"><strong>Nama:</strong> {{ $generation->name }}</p>
              <p><strong>Jenjang:</strong> {{ $generation->level->level ?? '-' }}</p>
              <p><strong>Status:</strong> {{ $generation->status->status ?? '-' }}</p>
            </div>
            <div>
              <h4 class="font-semibold text-sm text-gray-600 dark:text-gray-400">LOKASI</h4>
              <p class="mt-1"><strong>Desa:</strong> {{ $generation->village->village ?? '-' }}</p>
              <p><strong>Kelompok:</strong> {{ $generation->group->group ?? '-' }}</p>
            </div>
            <div>
              <h4 class="font-semibold text-sm text-gray-600 dark:text-gray-400">KELAS CURRENT</h4>
              <p class="mt-1 text-lg font-bold text-blue-600 dark:text-blue-400">
                {{ $currentClass ?: 'Belum Ditentukan' }}
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Main Content: Layout Kiri-Kanan -->
      <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        <!-- KIRI: Hierarki Kelas dengan Progress Bars -->
        <div class="lg:col-span-1">
          <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">
              <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
                Pilih Kelas untuk Penilaian
              </h3>

              <div class="space-y-2" id="class-hierarchy">

                @foreach($classStructure as $jenjangKey => $jenjangData)
                <div class="class-jenjang" data-jenjang="{{ $jenjangKey }}">

                  @if($jenjangData['type'] === 'single')
                  <!-- Jenjang Single (PAUD, TK) -->
                  <div
                    class="class-item border rounded-lg p-3 cursor-pointer transition-all hover:shadow-md border-gray-200 dark:border-gray-700 hover:border-gray-300"
                    onclick="loadClassTargets('{{ $jenjangData['class'] }}')" data-class="{{ $jenjangData['class'] }}">
                    <div class="flex items-center justify-between">
                      <div class="flex items-center space-x-3">
                        <div class="text-lg">
                          @if($jenjangKey === 'PAUD')
                          🧸
                          @elseif($jenjangKey === 'TK')
                          🎨
                          @endif
                        </div>
                        <div>
                          <h4 class="font-medium text-gray-900 dark:text-gray-100">
                            {{ $jenjangData['name'] }}
                          </h4>
                          @if($currentClass && $currentClass === $jenjangData['class'])
                          <span class="text-xs text-blue-600 dark:text-blue-400 font-medium">Kelas Current</span>
                          @endif
                        </div>
                      </div>
                      <div class="text-right">
                        @php $progress = $classProgress[$jenjangData['class']] ?? 0; @endphp
                        <div class="text-sm font-medium text-gray-900 dark:text-gray-100 progress-text">
                          {{ number_format($progress, 1) }}%
                        </div>
                        <div class="w-16 bg-gray-200 rounded-full h-2 mt-1">
                          <div class="bg-blue-600 h-2 rounded-full progress-bar" style="width: {{ $progress }}%"></div>
                        </div>
                      </div>
                    </div>
                  </div>

                  @else
                  <!-- Jenjang Multiple (SD, SMP, SMA, DEWASA) -->
                  <div class="jenjang-container">
                    <!-- Header Jenjang -->
                    <div
                      class="jenjang-header border rounded-lg p-3 cursor-pointer transition-all hover:shadow-md border-gray-200 dark:border-gray-700 hover:border-gray-300"
                      onclick="toggleJenjang('{{ $jenjangKey }}')">
                      <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                          <div class="text-lg">
                            @if($jenjangKey === 'SD')
                            📚
                            @elseif($jenjangKey === 'SMP')
                            📖
                            @elseif($jenjangKey === 'SMA')
                            🎓
                            @elseif($jenjangKey === 'DEWASA')
                            👥
                            @endif
                          </div>
                          <div>
                            <h4 class="font-medium text-gray-900 dark:text-gray-100">
                              {{ $jenjangData['name'] }}
                            </h4>
                          </div>
                        </div>
                        <div class="flex items-center space-x-2">
                          @php
                          $totalProgress = 0;
                          $kelasCount = 0;
                          foreach($jenjangData['classes'] as $classKey => $className) {
                          $totalProgress += $classProgress[$classKey] ?? 0;
                          $kelasCount++;
                          }
                          $avgProgress = $kelasCount > 0 ? $totalProgress / $kelasCount : 0;
                          @endphp
                          <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                            {{ number_format($avgProgress, 1) }}%
                          </div>
                          <svg class="w-5 h-5 text-gray-400 transform transition-transform duration-200 jenjang-chevron"
                            data-jenjang="{{ $jenjangKey }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7">
                            </path>
                          </svg>
                        </div>
                      </div>
                    </div>

                    <!-- Sub Kelas (Hidden by default) -->
                    <div class="jenjang-subclasses mt-2 space-y-1 hidden" id="subclasses-{{ $jenjangKey }}">
                      @foreach($jenjangData['classes'] as $classKey => $className)
                      <div
                        class="class-item ml-6 border rounded-lg p-3 cursor-pointer transition-all hover:shadow-md border-gray-200 dark:border-gray-700 hover:border-gray-300"
                        onclick="loadClassTargets('{{ $classKey }}')" data-class="{{ $classKey }}">
                        <div class="flex items-center justify-between">
                          <div>
                            <h5 class="font-medium text-gray-900 dark:text-gray-100">{{ $className }}</h5>
                            @if($currentClass && $currentClass === $classKey)
                            <span class="text-xs text-blue-600 dark:text-blue-400 font-medium">Kelas Current</span>
                            @endif
                          </div>
                          <div class="text-right">
                            @php $progress = $classProgress[$classKey] ?? 0; @endphp
                            <div class="text-sm font-medium text-gray-900 dark:text-gray-100 progress-text">
                              {{ number_format($progress, 1) }}%
                            </div>
                            <div class="w-16 bg-gray-200 rounded-full h-2 mt-1">
                              <div class="bg-blue-600 h-2 rounded-full progress-bar" style="width: {{ $progress }}%">
                              </div>
                            </div>
                          </div>
                        </div>
                      </div>
                      @endforeach
                    </div>
                  </div>
                  @endif

                </div>
                @endforeach

              </div>
            </div>
          </div>
        </div>

        <!-- KANAN: Target & Penilaian dengan Kategori Collapsible -->
        <div class="lg:col-span-2">
          <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
            <div class="p-6">

              <!-- Header Target Section -->
              <div class="flex items-center justify-between mb-6">
                <div>
                  <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                    Target & Penilaian
                  </h3>
                  <p class="text-sm text-gray-600 dark:text-gray-400 mt-1" id="selected-class-info">
                    Pilih kelas di sebelah kiri untuk memulai penilaian
                  </p>
                </div>

                <!-- Control Buttons -->
                <div class="flex space-x-2" id="control-buttons" style="display: none;">
                  <button onclick="saveProgress()"
                    class="inline-flex items-center px-3 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-700 transition"
                    id="save-btn">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    Simpan
                  </button>

                  <button onclick="resetProgress()"
                    class="inline-flex items-center px-3 py-2 bg-yellow-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-yellow-700 transition">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                      </path>
                    </svg>
                    Reset
                  </button>

                  <button onclick="undoChanges()"
                    class="inline-flex items-center px-3 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition"
                    id="undo-btn" style="display: none;">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"></path>
                    </svg>
                    Undo
                  </button>
                </div>
              </div>

              <!-- Targets Content -->
              <div id="targets-content">
                <div class="text-center py-12 text-gray-500 dark:text-gray-400">
                  <svg class="mx-auto h-12 w-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                    </path>
                  </svg>
                  <p>Pilih kelas untuk memulai penilaian</p>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>
  </div>

  <!-- Loading Modal -->
  <div id="loading-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 max-w-sm mx-auto">
      <div class="text-center">
        <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto mb-4"></div>
        <p class="text-gray-900 dark:text-gray-100">Memproses...</p>
      </div>
    </div>
  </div>

  <script>
  // Global Variables
  let currentClassLevel = null;
  let originalData = {};
  let currentTargetsData = {};
  let hasUnsavedChanges = false;
  let canEdit = true;

  // Toggle Jenjang Submenu (SD->1-6, SMP->1-3, etc)
  function toggleJenjang(jenjang) {
    const subclassesDiv = document.getElementById('subclasses-' + jenjang);
    const chevron = document.querySelector('.jenjang-chevron[data-jenjang="' + jenjang + '"]');

    if (subclassesDiv.classList.contains('hidden')) {
      // Show
      subclassesDiv.classList.remove('hidden');
      chevron.style.transform = 'rotate(180deg)';
    } else {
      // Hide
      subclassesDiv.classList.add('hidden');
      chevron.style.transform = 'rotate(0deg)';
    }
  }

  // Toggle Category Section
  function toggleCategory(categoryElement) {
    const categoryContent = categoryElement.nextElementSibling;
    const chevron = categoryElement.querySelector('.category-chevron');

    if (categoryContent.classList.contains('hidden')) {
      categoryContent.classList.remove('hidden');
      chevron.style.transform = 'rotate(180deg)';
    } else {
      categoryContent.classList.add('hidden');
      chevron.style.transform = 'rotate(0deg)';
    }
  }

  // Load Class Targets (ENHANCED with better error handling)
  function loadClassTargets(classLevel) {
    // Validasi input
    if (!classLevel) {
      showError('Class level tidak valid');
      return;
    }

    currentClassLevel = classLevel;

    // Update UI - highlight selected class
    document.querySelectorAll('.class-item').forEach(item => {
      item.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50');
    });

    // Find and highlight current selected class
    const selectedClassElement = document.querySelector(`[data-class="${classLevel}"]`);
    if (selectedClassElement) {
      selectedClassElement.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50');
    }

    // Show loading
    document.getElementById('targets-content').innerHTML = `
    <div class="text-center py-8">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600 mx-auto"></div>
      <p class="mt-2 text-gray-500">Memuat target...</p>
    </div>
  `;

    // Update header
    const classNames = {
      'CABERAWIT_A': 'Caberawit A (TK-PAUD)',
      'CABERAWIT_B': 'Caberawit B (SD 1-2)',
      'CABERAWIT_C': 'Caberawit C (SD 3-4)',
      'CABERAWIT_D': 'Caberawit D (SD 5-6)',
      'PRAREMAJA_1': 'Pra Remaja 1 (SMP 1)',
      'PRAREMAJA_2': 'Pra Remaja 2 (SMP 2)',
      'PRAREMAJA_3': 'Pra Remaja 3 (SMP 3)',
      'REMAJA_1': 'Remaja 1 (SMA 1)',
      'REMAJA_2': 'Remaja 2 (SMA 2)',
      'REMAJA_3': 'Remaja 3 (SMA 3)',
      'PRANIKAH1': 'Pranikah 1 (Usia 19-20)', // Tanpa underscore
      'PRANIKAH2': 'Pranikah 2 (Usia 21-24)', // Tanpa underscore
      'PRANIKAH3': 'Pranikah 3 (Usia 25-27)', // Tanpa underscore
      'PRANIKAH4': 'Pranikah 4 (Usia 27-30)' // Tanpa underscore
    };

    document.getElementById('selected-class-info').textContent = `Target untuk ${classNames[classLevel] || classLevel}`;

    if (canEdit) {
      document.getElementById('control-buttons').style.display = 'flex';
    }

    // Reset unsaved changes
    hasUnsavedChanges = false;
    document.getElementById('undo-btn').style.display = 'none';

    // AJAX call to get targets dengan error handling yang lebih baik
    fetch(
        `/kurikulum/get-class-targets?class_level=${encodeURIComponent(classLevel)}&generation_id={{ $generation->id }}`, {
          method: 'GET',
          headers: {
            'X-Requested-With': 'XMLHttpRequest',
            'Accept': 'application/json'
          }
        })
      .then(response => {
        if (!response.ok) {
          throw new Error(`HTTP error! status: ${response.status}`);
        }
        return response.json();
      })
      .then(data => {
        if (data.success) {
          // Render targets dengan data yang sudah diperbaiki
          renderTargetsWithCollapse(data.targets, data.existing_progress);

          // Store original data for undo
          originalData = JSON.parse(JSON.stringify(data.existing_progress));
          currentTargetsData = JSON.parse(JSON.stringify(data.targets));

          // Reset state
          hasUnsavedChanges = false;
          document.getElementById('undo-btn').style.display = 'none';

          console.log('Targets loaded successfully:', {
            classLevel: classLevel,
            targetCount: Object.keys(data.targets).length,
            progressCount: Object.keys(data.existing_progress).length
          });
        } else {
          throw new Error(data.message || 'Gagal memuat target');
        }
      })
      .catch(error => {
        console.error('Error loading class targets:', error);

        // Show user-friendly error message
        let errorMessage = 'Terjadi kesalahan saat memuat data';
        if (error.message.includes('HTTP error! status: 500')) {
          errorMessage = 'Terjadi kesalahan pada server. Silakan coba lagi.';
        } else if (error.message.includes('HTTP error! status: 404')) {
          errorMessage = 'Data tidak ditemukan.';
        } else if (error.message !== 'Failed to fetch') {
          errorMessage = error.message;
        }

        // Show error in content area
        document.getElementById('targets-content').innerHTML = `
        <div class="text-center py-12 text-red-500">
          <svg class="mx-auto h-12 w-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
          </svg>
          <p class="mb-4">${errorMessage}</p>
          <button onclick="loadClassTargets('${classLevel}')" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600 transition-colors">
            Coba Lagi
          </button>
        </div>
      `;

        showError(errorMessage);
      });
  }

  // Render Targets with Collapsible Categories (FIXED)
  function renderTargetsWithCollapse(targets, existingProgress) {
    let html = '';

    if (Object.keys(targets).length === 0) {
      html = `
      <div class="text-center py-12 text-gray-500 dark:text-gray-400">
        <svg class="mx-auto h-12 w-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
          <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
        </svg>
        <p>Belum ada target untuk kelas ini</p>
      </div>
    `;
    } else {
      Object.keys(targets).forEach(category => {
        const categoryTargets = targets[category];
        const categoryNames = {
          'bacaan_quran': '📖 Bacaan Al Qur\'an',
          'hafalan_surat': '📿 Hafalan Surat',
          'hafalan_doa': '🤲 Hafalan Doa',
          'hafalan_ayat': '📜 Hafalan Ayat',
          'hafalan_dalil': '📋 Hafalan Dalil',
          'makna_quran': '📚 Makna Al Qur\'an',
          'makna_hadist': '📖 Makna Hadist'
        };

        // Calculate category progress (PERBAIKAN UTAMA)
        let categoryProgress = 0;
        let totalTargetsInCategory = categoryTargets.length;

        if (totalTargetsInCategory > 0) {
          categoryTargets.forEach(target => {
            const progressKey = category + '_' + target.item_name;
            const existingData = existingProgress[progressKey];

            if (existingData) {
              // PERBAIKAN: Handle data format dengan benar
              if (existingData.assessment_type === 'rating') {
                categoryProgress += parseFloat(existingData.percentage || 0);
              } else if (existingData.assessment_type === 'pages') {
                categoryProgress += parseFloat(existingData.page_percentage || 0);
              }
            }
          });
        }

        const avgCategoryProgress = totalTargetsInCategory > 0 ? categoryProgress / totalTargetsInCategory : 0;

        // Category Header (Collapsible)
        html += `
        <div class="mb-4 border border-gray-200 dark:border-gray-700 rounded-lg" data-category="${category}">
          <div class="category-header bg-gray-50 dark:bg-gray-700 px-4 py-3 cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 transition-colors"
               onclick="toggleCategory(this)">
            <div class="flex items-center justify-between">
              <div class="flex items-center space-x-3">
                <h4 class="font-semibold text-gray-900 dark:text-gray-100">
                  ${categoryNames[category] || category}
                </h4>
                <span class="px-2 py-1 text-xs bg-blue-500 text-white rounded-full">
                  ${categoryTargets.length} target
                </span>
              </div>
              <div class="flex items-center space-x-3">
                <div class="text-right">
                  <div class="text-sm font-medium text-gray-900 dark:text-gray-100 category-progress-text">${avgCategoryProgress.toFixed(1)}%</div>
                  <div class="w-20 bg-gray-200 rounded-full h-2">
                    <div class="bg-blue-600 h-2 rounded-full category-progress-bar transition-all duration-300" style="width: ${Math.min(avgCategoryProgress, 100)}%"></div>
                  </div>
                </div>
                <svg class="w-5 h-5 text-gray-400 transform transition-transform duration-200 category-chevron" 
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
              </div>
            </div>
          </div>

          <!-- Category Content (Hidden by default) -->
          <div class="category-content p-4 space-y-4 hidden">
      `;

        categoryTargets.forEach(target => {
          const progressKey = category + '_' + target.item_name;
          const existingData = existingProgress[progressKey] || {};

          html += `
          <div class="target-item border border-gray-200 dark:border-gray-600 rounded-lg p-4" 
               data-category="${category}" 
               data-item="${target.item_name}" 
               data-assessment="${target.assessment_type}"
               data-total-pages="${target.total_pages || ''}">
            
            <div class="flex items-start justify-between mb-3">
              <div class="flex-1">
                <h5 class="font-medium text-gray-900 dark:text-gray-100 mb-1">
                  ${target.item_name}
                </h5>
                ${target.description ? `<p class="text-sm text-gray-600 dark:text-gray-400">${target.description}</p>` : ''}
              </div>
            </div>

            <div class="assessment-controls">
        `;

          if (target.assessment_type === 'rating') {
            // Rating buttons (A, B, C, D, Kosong)
            const currentRating = existingData.rating || '';
            html += `
            <div class="flex items-center space-x-2 flex-wrap gap-2">
              <span class="text-sm font-medium text-gray-700 dark:text-gray-300 mr-2">Penilaian:</span>
              <button onclick="setRating(this, '')" 
                      class="rating-btn px-3 py-1 text-sm border rounded transition-colors ${currentRating === '' || !currentRating ? 'bg-gray-200 border-gray-400' : 'bg-white border-gray-300 hover:bg-gray-100'}">
                Kosong (0%)
              </button>
              <button onclick="setRating(this, 'D')" 
                      class="rating-btn px-3 py-1 text-sm border rounded transition-colors ${currentRating === 'D' ? 'bg-red-200 border-red-400' : 'bg-white border-gray-300 hover:bg-red-100'}">
                D (25%)
              </button>
              <button onclick="setRating(this, 'C')" 
                      class="rating-btn px-3 py-1 text-sm border rounded transition-colors ${currentRating === 'C' ? 'bg-yellow-200 border-yellow-400' : 'bg-white border-gray-300 hover:bg-yellow-100'}">
                C (50%)
              </button>
              <button onclick="setRating(this, 'B')" 
                      class="rating-btn px-3 py-1 text-sm border rounded transition-colors ${currentRating === 'B' ? 'bg-blue-200 border-blue-400' : 'bg-white border-gray-300 hover:bg-blue-100'}">
                B (75%)
              </button>
              <button onclick="setRating(this, 'A')" 
                      class="rating-btn px-3 py-1 text-sm border rounded transition-colors ${currentRating === 'A' ? 'bg-green-200 border-green-400' : 'bg-white border-gray-300 hover:bg-green-100'}">
                A (100%)
              </button>
            </div>
          `;
          } else {
            // Pages input
            const completedPages = existingData.completed_pages || 0;
            const totalPages = target.total_pages || 0;
            const pagePercentage = existingData.page_percentage || 0;

            html += `
            <div class="flex items-center space-x-4">
              <div class="flex items-center space-x-2">
                <label class="text-sm font-medium text-gray-700 dark:text-gray-300">Halaman Selesai:</label>
                <input type="number" 
                       class="pages-input w-20 px-2 py-1 text-sm border border-gray-300 rounded focus:ring-blue-500 focus:border-blue-500" 
                       value="${completedPages}" 
                       min="0" 
                       max="${totalPages}"
                       onchange="updatePages(this)"
                       oninput="updatePages(this)">
                <span class="text-sm text-gray-600">/ ${totalPages}</span>
              </div>
              <div class="flex-1">
                <div class="text-sm text-gray-600 mb-1">Progress: <span class="pages-percentage">${pagePercentage.toFixed(1)}%</span></div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                  <div class="bg-blue-600 h-2 rounded-full pages-progress-bar transition-all duration-300" style="width: ${Math.min(pagePercentage, 100)}%"></div>
                </div>
              </div>
            </div>
          `;
          }

          html += `
            </div>
          </div>
        `;
        });

        html += `
          </div>
        </div>
      `;
      });
    }

    document.getElementById('targets-content').innerHTML = html;
  }

  // Set Rating (ENHANCED with category progress update)
  function setRating(button, rating) {
    const targetItem = button.closest('.target-item');
    const buttons = targetItem.querySelectorAll('.rating-btn');

    // Reset all buttons
    buttons.forEach(btn => {
      btn.className = btn.className.replace(
        /bg-(red|yellow|blue|green|gray)-200 border-(red|yellow|blue|green|gray)-400/, 'bg-white border-gray-300');
    });

    // Set active button
    if (rating === '') {
      button.className = button.className.replace('bg-white border-gray-300', 'bg-gray-200 border-gray-400');
    } else if (rating === 'D') {
      button.className = button.className.replace('bg-white border-gray-300', 'bg-red-200 border-red-400');
    } else if (rating === 'C') {
      button.className = button.className.replace('bg-white border-gray-300', 'bg-yellow-200 border-yellow-400');
    } else if (rating === 'B') {
      button.className = button.className.replace('bg-white border-gray-300', 'bg-blue-200 border-blue-400');
    } else if (rating === 'A') {
      button.className = button.className.replace('bg-white border-gray-300', 'bg-green-200 border-green-400');
    }

    // Update category progress real-time
    updateCategoryProgress(targetItem.dataset.category);

    // Mark as changed
    hasUnsavedChanges = true;
    document.getElementById('undo-btn').style.display = canEdit ? 'inline-flex' : 'none';
  }

  // Update Pages (ENHANCED with better validation)
  function updatePages(input) {
    const targetItem = input.closest('.target-item');
    const totalPages = parseInt(targetItem.dataset.totalPages) || 1;
    let completedPages = parseInt(input.value) || 0;

    // VALIDASI: Pastikan input tidak negatif
    if (completedPages < 0) {
      completedPages = 0;
      input.value = 0;
    }

    // VALIDASI: Halaman selesai tidak boleh lebih dari total halaman
    if (completedPages > totalPages) {
      completedPages = totalPages;
      input.value = totalPages;
      showError(`Halaman selesai tidak boleh lebih dari total halaman (${totalPages})`);
    }

    // Hitung percentage dengan validasi
    const percentage = totalPages > 0 ? Math.min(Math.round((completedPages / totalPages) * 100), 100) : 0;

    // Update UI elements
    const percentageElement = targetItem.querySelector('.pages-percentage');
    const progressBarElement = targetItem.querySelector('.pages-progress-bar');

    if (percentageElement) {
      percentageElement.textContent = percentage.toFixed(1) + '%';
    }

    if (progressBarElement) {
      progressBarElement.style.width = percentage + '%';
    }

    // Update category progress real-time
    updateCategoryProgress(targetItem.dataset.category);

    // Mark as changed
    hasUnsavedChanges = true;
    if (canEdit) {
      document.getElementById('undo-btn').style.display = 'inline-flex';
    }
  }

  // NEW FUNCTION: Update Category Progress Real-time (ENHANCED)
  function updateCategoryProgress(category) {
    const categoryDiv = document.querySelector(`[data-category="${category}"]`);
    if (!categoryDiv) return;

    const targetItems = categoryDiv.querySelectorAll('.target-item');
    let totalProgress = 0;
    let targetCount = targetItems.length;

    targetItems.forEach(item => {
      const assessmentType = item.dataset.assessment;

      if (assessmentType === 'rating') {
        // Get active rating button
        const activeBtn = item.querySelector(
          '.rating-btn.bg-red-200, .rating-btn.bg-yellow-200, .rating-btn.bg-blue-200, .rating-btn.bg-green-200, .rating-btn.bg-gray-200'
        );
        if (activeBtn) {
          const btnText = activeBtn.textContent.trim();
          let rating = '';

          if (btnText.includes('A (100%)')) rating = 'A';
          else if (btnText.includes('B (75%)')) rating = 'B';
          else if (btnText.includes('C (50%)')) rating = 'C';
          else if (btnText.includes('D (25%)')) rating = 'D';

          const percentageMap = {
            'A': 100,
            'B': 75,
            'C': 50,
            'D': 25
          };
          totalProgress += percentageMap[rating] || 0;
        }
      } else {
        // Get pages percentage
        const pagesPercentageElement = item.querySelector('.pages-percentage');
        if (pagesPercentageElement) {
          const pagesPercentageText = pagesPercentageElement.textContent;
          const percentage = parseFloat(pagesPercentageText.replace('%', '')) || 0;
          totalProgress += percentage;
        }
      }
    });

    const avgProgress = targetCount > 0 ? totalProgress / targetCount : 0;

    // Update category progress bar
    const progressBar = categoryDiv.querySelector('.category-progress-bar');
    const progressText = categoryDiv.querySelector('.category-progress-text');

    if (progressBar) {
      progressBar.style.width = Math.min(avgProgress, 100) + '%';
    }
    if (progressText) {
      progressText.textContent = avgProgress.toFixed(1) + '%';
    }
  }

  // NEW FUNCTION: Update Category Progress Real-time
  function updateCategoryProgress(category) {
    const categoryDiv = document.querySelector(`[data-category="${category}"]`);
    if (!categoryDiv) return;

    const targetItems = categoryDiv.querySelectorAll('.target-item');
    let totalProgress = 0;
    let targetCount = targetItems.length;

    targetItems.forEach(item => {
      const assessmentType = item.dataset.assessment;

      if (assessmentType === 'rating') {
        // Get active rating button
        const activeBtn = item.querySelector(
          '.rating-btn.bg-red-200, .rating-btn.bg-yellow-200, .rating-btn.bg-blue-200, .rating-btn.bg-green-200, .rating-btn.bg-gray-200'
        );
        if (activeBtn) {
          const rating = activeBtn.textContent.trim().charAt(0);
          const percentageMap = {
            'A': 100,
            'B': 75,
            'C': 50,
            'D': 25
          };
          totalProgress += percentageMap[rating] || 0;
        }
      } else {
        // Get pages percentage
        const pagesPercentageText = item.querySelector('.pages-percentage').textContent;
        const percentage = parseFloat(pagesPercentageText.replace('%', ''));
        totalProgress += percentage || 0;
      }
    });

    const avgProgress = targetCount > 0 ? totalProgress / targetCount : 0;

    // Update category progress bar
    const progressBar = categoryDiv.querySelector('.category-progress-bar');
    const progressText = categoryDiv.querySelector('.category-progress-text');

    if (progressBar) {
      progressBar.style.width = avgProgress + '%';
    }
    if (progressText) {
      progressText.textContent = avgProgress.toFixed(1) + '%';
    }
  }

  // Save Progress (ENHANCED)
  function saveProgress() {
    if (!currentClassLevel) {
      showError('Pilih kelas terlebih dahulu');
      return;
    }

    const targets = [];
    const targetItems = document.querySelectorAll('.target-item');

    targetItems.forEach(item => {
      const category = item.dataset.category;
      const itemName = item.dataset.item;
      const assessmentType = item.dataset.assessment;

      const targetData = {
        category: category,
        item_name: itemName,
        assessment_type: assessmentType
      };

      if (assessmentType === 'rating') {
        // Get selected rating
        const activeBtn = item.querySelector(
          '.rating-btn.bg-red-200, .rating-btn.bg-yellow-200, .rating-btn.bg-blue-200, .rating-btn.bg-green-200, .rating-btn.bg-gray-200'
        );
        const rating = activeBtn ? activeBtn.textContent.trim().charAt(0) : '';
        targetData.rating = rating === 'K' ? '' : rating; // 'Kosong' -> ''
      } else {
        // Get pages data
        const completedPages = parseInt(item.querySelector('.pages-input').value) || 0;
        const totalPages = parseInt(item.dataset.totalPages) || 1;
        targetData.completed_pages = completedPages;
        targetData.total_pages = totalPages;
      }

      targets.push(targetData);
    });

    // Show loading
    showLoading(true);

    // AJAX Save
    fetch(`/kurikulum/pencapaian-generus/{{ $generation->uuid }}/save-progress`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
          class_level: currentClassLevel,
          targets: targets
        })
      })
      .then(response => response.json())
      .then(data => {
        showLoading(false);
        if (data.success) {
          showSuccess(data.message);
          hasUnsavedChanges = false;
          document.getElementById('undo-btn').style.display = 'none';

          // Update progress bars in sidebar
          if (data.class_progress) {
            updateProgressBars(data.class_progress);
          }

          // ENHANCEMENT: Reload data untuk menampilkan perubahan yang baru disimpan
          setTimeout(() => {
            loadClassTargets(currentClassLevel);
          }, 1000);
        } else {
          showError(data.message);
        }
      })
      .catch(error => {
        showLoading(false);
        console.error('Error:', error);
        showError('Terjadi kesalahan saat menyimpan');
      });
  }

  // Reset Progress (ENHANCED)
  function resetProgress() {
    if (!currentClassLevel) {
      showError('Pilih kelas terlebih dahulu');
      return;
    }

    if (!confirm('Yakin ingin mereset semua progress untuk kelas ini? Data yang sudah disimpan akan hilang.')) {
      return;
    }

    showLoading(true);

    fetch(`/kurikulum/pencapaian-generus/{{ $generation->uuid }}/reset-class-progress`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
          class_level: currentClassLevel
        })
      })
      .then(response => response.json())
      .then(data => {
        showLoading(false);
        if (data.success) {
          showSuccess(data.message);

          // Update progress bars
          if (data.class_progress) {
            updateProgressBars(data.class_progress);
          }

          // ENHANCEMENT: Reload data untuk menampilkan reset yang baru
          setTimeout(() => {
            loadClassTargets(currentClassLevel);
          }, 1000);
        } else {
          showError(data.message);
        }
      })
      .catch(error => {
        showLoading(false);
        console.error('Error:', error);
        showError('Terjadi kesalahan saat reset');
      });
  }

  // Undo Changes (ENHANCED)
  function undoChanges() {
    if (!hasUnsavedChanges) {
      return;
    }

    if (confirm('Yakin ingin membatalkan perubahan yang belum disimpan?')) {
      // Reload targets untuk kembali ke state asli
      loadClassTargets(currentClassLevel);
      hasUnsavedChanges = false;
      document.getElementById('undo-btn').style.display = 'none';
      showSuccess('Perubahan dibatalkan');
    }
  }

  // Update Progress Bars in Sidebar (ENHANCED)
  function updateProgressBars(classProgress) {
    Object.keys(classProgress).forEach(classKey => {
      const progress = classProgress[classKey];
      const classItem = document.querySelector(`[data-class="${classKey}"]`);

      if (classItem) {
        const progressBar = classItem.querySelector('.progress-bar');
        const progressText = classItem.querySelector('.progress-text');

        if (progressBar) {
          progressBar.style.width = progress + '%';
        }
        if (progressText) {
          progressText.textContent = parseFloat(progress).toFixed(1) + '%';
        }
      }
    });
  }

  // Utility Functions
  function showLoading(show) {
    const modal = document.getElementById('loading-modal');
    if (show) {
      modal.classList.remove('hidden');
      modal.classList.add('flex');
    } else {
      modal.classList.add('hidden');
      modal.classList.remove('flex');
    }
  }

  function showSuccess(message) {
    const notification = document.createElement('div');
    notification.className =
      'fixed top-4 right-4 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300 translate-x-full';
    notification.textContent = message;
    document.body.appendChild(notification);

    setTimeout(() => {
      notification.classList.remove('translate-x-full');
    }, 100);

    setTimeout(() => {
      notification.classList.add('translate-x-full');
      setTimeout(() => {
        notification.remove();
      }, 300);
    }, 3000);
  }

  function showError(message) {
    const notification = document.createElement('div');
    notification.className =
      'fixed top-4 right-4 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 transform transition-all duration-300 translate-x-full';
    notification.textContent = message;
    document.body.appendChild(notification);

    setTimeout(() => {
      notification.classList.remove('translate-x-full');
    }, 100);

    setTimeout(() => {
      notification.classList.add('translate-x-full');
      setTimeout(() => {
        notification.remove();
      }, 300);
    }, 5000);
  }

  // Auto-expand current class jenjang on load
  document.addEventListener('DOMContentLoaded', function() {
    const currentClass = '{{ $currentClass }}';
    if (currentClass) {
      let jenjangToExpand = '';
      if (currentClass.startsWith('SD')) jenjangToExpand = 'SD';
      else if (currentClass.startsWith('SMP')) jenjangToExpand = 'SMP';
      else if (currentClass.startsWith('SMA')) jenjangToExpand = 'SMA';
      else if (currentClass.startsWith('DEWASA')) jenjangToExpand = 'DEWASA';

      if (jenjangToExpand) {
        toggleJenjang(jenjangToExpand);
      }
    }
  });

  // Warn before leaving if unsaved changes
  window.addEventListener('beforeunload', function(e) {
    if (hasUnsavedChanges && canEdit) {
      e.preventDefault();
      e.returnValue = '';
    }
  });
  </script>
</x-apps>