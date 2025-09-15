<x-apps>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      {{ __('Target Kurikulum - ' . $classLevelName) }}
    </h2>
  </x-slot>

  <div class="py-12 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      <!-- Header Section -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6">
          <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
            <div class="flex items-center space-x-4 mb-4 lg:mb-0">
              <a href="{{ route('kurikulum.target-kurikulum') }}"
                class="inline-flex items-center text-gray-600 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
                Kembali
              </a>
              <div class="border-l border-gray-300 dark:border-gray-600 h-6"></div>
              <div>
                <h3 class="text-xl font-semibold text-gray-900 dark:text-gray-100">{{ $classLevelName }}</h3>
                <p class="text-sm text-gray-600 dark:text-gray-400">
                  Target pembelajaran standar untuk tingkat ini
                </p>
              </div>
            </div>

            <div class="flex flex-col sm:flex-row space-y-2 sm:space-y-0 sm:space-x-3">
              @if($canEdit)
              <button onclick="toggleEditMode()" id="edit-mode-btn"
                class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                  </path>
                </svg>
                <span id="edit-mode-text">Mode Edit</span>
              </button>
              @endif

              <!-- Semester Tabs -->
              <div class="inline-flex rounded-md shadow-sm" role="group">
                <button type="button" onclick="showSemester('all')" id="tab-all"
                  class="px-4 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-l-lg hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600 active-tab">
                  Semua
                </button>
                <button type="button" onclick="showSemester('1')" id="tab-1"
                  class="px-4 py-2 text-sm font-medium text-gray-900 bg-white border-t border-b border-gray-200 hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600">
                  Semester 1
                </button>
                <button type="button" onclick="showSemester('2')" id="tab-2"
                  class="px-4 py-2 text-sm font-medium text-gray-900 bg-white border border-gray-200 rounded-r-md hover:bg-gray-100 hover:text-blue-700 focus:z-10 focus:ring-2 focus:ring-blue-700 focus:text-blue-700 dark:bg-gray-700 dark:border-gray-600 dark:text-white dark:hover:text-white dark:hover:bg-gray-600">
                  Semester 2
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>

      @if($canEdit)
      <!-- Edit Mode Controls -->
      <div id="edit-controls"
        class="bg-amber-50 dark:bg-amber-900 border border-amber-200 dark:border-amber-700 rounded-lg p-4 mb-6 hidden">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between space-y-4 lg:space-y-0">
          <div class="flex items-center space-x-4">
            <span class="text-sm font-medium text-amber-800 dark:text-amber-200">Mode Edit Aktif</span>
            <div class="flex items-center space-x-2">
              <input type="checkbox" id="select-all" onchange="toggleSelectAll()"
                class="rounded border-gray-300 text-blue-600 shadow-sm focus:border-blue-300 focus:ring focus:ring-blue-200 focus:ring-opacity-50">
              <label for="select-all" class="text-sm text-amber-700 dark:text-amber-300">Pilih Semua</label>
            </div>
          </div>

          <div class="flex flex-wrap gap-2">
            <button onclick="bulkUpdateSemester('1')"
              class="px-3 py-2 text-xs bg-green-600 text-white rounded hover:bg-green-700 transition">
              Set ke Semester 1
            </button>
            <button onclick="bulkUpdateSemester('2')"
              class="px-3 py-2 text-xs bg-blue-600 text-white rounded hover:bg-blue-700 transition">
              Set ke Semester 2
            </button>
            <button onclick="bulkUpdateSemester(null)"
              class="px-3 py-2 text-xs bg-gray-600 text-white rounded hover:bg-gray-700 transition">
              Belum Ditentukan
            </button>
          </div>
        </div>
      </div>
      @endif

      <!-- Content Sections -->
      <div id="content-all">
        <!-- Semester 1 Section -->
        <div class="mb-8">
          <div class="bg-green-50 dark:bg-green-900 border border-green-200 dark:border-green-700 rounded-lg mb-4">
            <div class="px-4 py-3 border-b border-green-200 dark:border-green-700">
              <h4 class="text-lg font-semibold text-green-800 dark:text-green-200">
                📚 Semester 1
              </h4>
            </div>
            <div class="p-4">
              @if(count($semester1Targets) > 0)
              @foreach($semester1Targets as $category => $targets)
              @if(count($targets) > 0)
              <div class="mb-6 last:mb-0">
                <h5
                  class="text-md font-semibold text-gray-900 dark:text-gray-100 mb-3 pb-2 border-b border-gray-200 dark:border-gray-600">
                  {{ $categoryNames[$category] ?? $category }}
                </h5>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                  @foreach($targets as $target)
                  <div
                    class="target-item bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg p-4"
                    data-target-id="{{ $target->id }}" data-semester="1">
                    <div class="flex items-start justify-between">
                      <div class="flex-1">
                        @if($canEdit)
                        <div class="flex items-center mb-2 edit-only hidden">
                          <input type="checkbox" class="target-checkbox rounded border-gray-300 text-blue-600 mr-3"
                            onchange="updateTargetSelection(this)">
                          <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full">Semester 1</span>
                        </div>
                        @endif
                        <h6 class="font-medium text-gray-900 dark:text-gray-100">{{ $target->item_name }}</h6>
                        @if($target->description)
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $target->description }}</p>
                        @endif
                        <div class="flex items-center mt-2 space-x-4">
                          <span
                            class="text-xs px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded">
                            {{ $target->assessment_type === 'rating' ? 'Penilaian Rating' : 'Penilaian Halaman' }}
                          </span>
                          @if($target->total_pages)
                          <span class="text-xs text-gray-500 dark:text-gray-400">{{ $target->total_pages }}
                            halaman</span>
                          @endif
                        </div>
                      </div>
                    </div>
                  </div>
                  @endforeach
                </div>
              </div>
              @endif
              @endforeach
              @else
              <div class="text-center py-12 text-gray-500 dark:text-gray-400">
                <svg class="mx-auto h-12 w-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p>Belum ada target untuk Semester 1</p>
              </div>
              @endif
            </div>
          </div>
        </div>

        <!-- Semester 2 Section -->
        <div class="mb-8">
          <div class="bg-blue-50 dark:bg-blue-900 border border-blue-200 dark:border-blue-700 rounded-lg mb-4">
            <div class="px-4 py-3 border-b border-blue-200 dark:border-blue-700">
              <h4 class="text-lg font-semibold text-blue-800 dark:text-blue-200">
                📖 Semester 2
              </h4>
            </div>
            <div class="p-4">
              @if(count($semester2Targets) > 0)
              @foreach($semester2Targets as $category => $targets)
              @if(count($targets) > 0)
              <div class="mb-6 last:mb-0">
                <h5
                  class="text-md font-semibold text-gray-900 dark:text-gray-100 mb-3 pb-2 border-b border-gray-200 dark:border-gray-600">
                  {{ $categoryNames[$category] ?? $category }}
                </h5>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                  @foreach($targets as $target)
                  <div
                    class="target-item bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg p-4"
                    data-target-id="{{ $target->id }}" data-semester="2">
                    <div class="flex items-start justify-between">
                      <div class="flex-1">
                        @if($canEdit)
                        <div class="flex items-center mb-2 edit-only hidden">
                          <input type="checkbox" class="target-checkbox rounded border-gray-300 text-blue-600 mr-3"
                            onchange="updateTargetSelection(this)">
                          <span class="text-xs px-2 py-1 bg-blue-100 text-blue-800 rounded-full">Semester 2</span>
                        </div>
                        @endif
                        <h6 class="font-medium text-gray-900 dark:text-gray-100">{{ $target->item_name }}</h6>
                        @if($target->description)
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $target->description }}</p>
                        @endif
                        <div class="flex items-center mt-2 space-x-4">
                          <span
                            class="text-xs px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded">
                            {{ $target->assessment_type === 'rating' ? 'Penilaian Rating' : 'Penilaian Halaman' }}
                          </span>
                          @if($target->total_pages)
                          <span class="text-xs text-gray-500 dark:text-gray-400">{{ $target->total_pages }}
                            halaman</span>
                          @endif
                        </div>
                      </div>
                    </div>
                  </div>
                  @endforeach
                </div>
              </div>
              @endif
              @endforeach
              @else
              <div class="text-center py-12 text-gray-500 dark:text-gray-400">
                <svg class="mx-auto h-12 w-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <p>Belum ada target untuk Semester 2</p>
              </div>
              @endif
            </div>
          </div>
        </div>

        @if($canEdit && count($unassignedTargets) > 0)
        <!-- Unassigned Section -->
        <div class="mb-8">
          <div class="bg-amber-50 dark:bg-amber-900 border border-amber-200 dark:border-amber-700 rounded-lg mb-4">
            <div class="px-4 py-3 border-b border-amber-200 dark:border-amber-700">
              <h4 class="text-lg font-semibold text-amber-800 dark:text-amber-200">
                ⚠️ Belum Ditentukan Semester
              </h4>
            </div>
            <div class="p-4">
              @foreach($unassignedTargets as $category => $targets)
              @if(count($targets) > 0)
              <div class="mb-6 last:mb-0">
                <h5
                  class="text-md font-semibold text-gray-900 dark:text-gray-100 mb-3 pb-2 border-b border-gray-200 dark:border-gray-600">
                  {{ $categoryNames[$category] ?? $category }}
                </h5>
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
                  @foreach($targets as $target)
                  <div
                    class="target-item bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg p-4"
                    data-target-id="{{ $target->id }}" data-semester="">
                    <div class="flex items-start justify-between">
                      <div class="flex-1">
                        <div class="flex items-center mb-2 edit-only hidden">
                          <input type="checkbox" class="target-checkbox rounded border-gray-300 text-blue-600 mr-3"
                            onchange="updateTargetSelection(this)">
                          <span class="text-xs px-2 py-1 bg-amber-100 text-amber-800 rounded-full">Belum
                            Ditentukan</span>
                        </div>
                        <h6 class="font-medium text-gray-900 dark:text-gray-100">{{ $target->item_name }}</h6>
                        @if($target->description)
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">{{ $target->description }}</p>
                        @endif
                        <div class="flex items-center mt-2 space-x-4">
                          <span
                            class="text-xs px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded">
                            {{ $target->assessment_type === 'rating' ? 'Penilaian Rating' : 'Penilaian Halaman' }}
                          </span>
                          @if($target->total_pages)
                          <span class="text-xs text-gray-500 dark:text-gray-400">{{ $target->total_pages }}
                            halaman</span>
                          @endif
                        </div>
                      </div>
                    </div>
                  </div>
                  @endforeach
                </div>
              </div>
              @endif
              @endforeach
            </div>
          </div>
        </div>
        @endif
      </div>

      <!-- Individual Semester Views (Hidden by default) -->
      <div id="content-1" class="hidden">
        <!-- Will be populated by JavaScript -->
      </div>

      <div id="content-2" class="hidden">
        <!-- Will be populated by JavaScript -->
      </div>
    </div>
  </div>

  <script>
  let editMode = false;
  let selectedTargets = [];

  // Tab functionality
  function showSemester(semester) {
    // Update tab styles
    document.querySelectorAll('[id^="tab-"]').forEach(tab => {
      tab.classList.remove('active-tab', 'bg-blue-100', 'text-blue-700', 'dark:bg-blue-800');
      tab.classList.add('bg-white', 'text-gray-900', 'dark:bg-gray-700', 'dark:text-white');
    });

    document.getElementById(`tab-${semester}`).classList.add('active-tab', 'bg-blue-100', 'text-blue-700',
      'dark:bg-blue-800');
    document.getElementById(`tab-${semester}`).classList.remove('bg-white', 'text-gray-900', 'dark:bg-gray-700',
      'dark:text-white');

    // Show/hide content
    document.querySelectorAll('[id^="content-"]').forEach(content => {
      content.classList.add('hidden');
    });

    if (semester === 'all') {
      document.getElementById('content-all').classList.remove('hidden');
    } else {
      loadSemesterContent(semester);
      document.getElementById(`content-${semester}`).classList.remove('hidden');
    }
  }

  // Load semester-specific content
  function loadSemesterContent(semester) {
    const contentDiv = document.getElementById(`content-${semester}`);

    fetch(`/kurikulum/target-kurikulum-data/{{ $classLevel }}?semester=${semester}`)
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          contentDiv.innerHTML = renderSemesterTargets(data.targets, data.category_names, semester);
        }
      })
      .catch(error => {
        console.error('Error loading semester content:', error);
        contentDiv.innerHTML = '<div class="text-center py-12 text-red-500">Error loading content</div>';
      });
  }

  // Render semester targets
  function renderSemesterTargets(targets, categoryNames, semester) {
    if (Object.keys(targets).length === 0) {
      return `
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
          <div class="p-12 text-center text-gray-500 dark:text-gray-400">
            <svg class="mx-auto h-12 w-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3m0 0v3m0-3h3m-3 0H9m12 0a9 9 0 11-18 0 9 9 0 0118 0z"></path>
            </svg>
            <p>Belum ada target untuk Semester ${semester}</p>
          </div>
        </div>
      `;
    }

    let html = '';
    const semesterColors = {
      '1': {
        bg: 'bg-green-50 dark:bg-green-900',
        border: 'border-green-200 dark:border-green-700',
        text: 'text-green-800 dark:text-green-200',
        badge: 'bg-green-100 text-green-800'
      },
      '2': {
        bg: 'bg-blue-50 dark:bg-blue-900',
        border: 'border-blue-200 dark:border-blue-700',
        text: 'text-blue-800 dark:text-blue-200',
        badge: 'bg-blue-100 text-blue-800'
      }
    };

    const colors = semesterColors[semester];

    Object.keys(targets).forEach(category => {
      const categoryTargets = targets[category];
      if (categoryTargets.length > 0) {
        html += `
          <div class="${colors.bg} ${colors.border} border rounded-lg mb-6">
            <div class="px-4 py-3 border-b ${colors.border}">
              <h4 class="text-lg font-semibold ${colors.text}">
                ${semester === '1' ? '📚' : '📖'} ${categoryNames[category] || category}
              </h4>
            </div>
            <div class="p-4">
              <div class="grid grid-cols-1 lg:grid-cols-2 gap-3">
        `;

        categoryTargets.forEach(target => {
          html += `
            <div class="target-item bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-600 rounded-lg p-4" 
                 data-target-id="${target.id}" 
                 data-semester="${semester}">
              <div class="flex items-start justify-between">
                <div class="flex-1">
                  ${editMode ? `
                  <div class="flex items-center mb-2 edit-only">
                    <input type="checkbox" class="target-checkbox rounded border-gray-300 text-blue-600 mr-3" onchange="updateTargetSelection(this)">
                    <span class="text-xs px-2 py-1 ${colors.badge} rounded-full">Semester ${semester}</span>
                  </div>
                  ` : ''}
                  <h6 class="font-medium text-gray-900 dark:text-gray-100">${target.item_name}</h6>
                  ${target.description ? `<p class="text-sm text-gray-600 dark:text-gray-400 mt-1">${target.description}</p>` : ''}
                  <div class="flex items-center mt-2 space-x-4">
                    <span class="text-xs px-2 py-1 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 rounded">
                      ${target.assessment_type === 'rating' ? 'Penilaian Rating' : 'Penilaian Halaman'}
                    </span>
                    ${target.total_pages ? `<span class="text-xs text-gray-500 dark:text-gray-400">${target.total_pages} halaman</span>` : ''}
                  </div>
                </div>
              </div>
            </div>
          `;
        });

        html += `
              </div>
            </div>
          </div>
        `;
      }
    });

    return html;
  }

  @if($canEdit)
  // Edit mode functions
  function toggleEditMode() {
    editMode = !editMode;
    const editBtn = document.getElementById('edit-mode-btn');
    const editText = document.getElementById('edit-mode-text');
    const editControls = document.getElementById('edit-controls');

    if (editMode) {
      editBtn.classList.remove('bg-blue-600', 'hover:bg-blue-700');
      editBtn.classList.add('bg-red-600', 'hover:bg-red-700');
      editText.textContent = 'Keluar Edit';
      editControls.classList.remove('hidden');

      // Show checkboxes and make items clickable
      document.querySelectorAll('.edit-only').forEach(element => {
        element.classList.remove('hidden');
      });

      document.querySelectorAll('.target-item').forEach(item => {
        item.classList.add('cursor-pointer', 'hover:border-blue-300', 'dark:hover:border-blue-500');
        item.setAttribute('onclick', 'toggleTargetSelection(this)');
      });
    } else {
      editBtn.classList.remove('bg-red-600', 'hover:bg-red-700');
      editBtn.classList.add('bg-blue-600', 'hover:bg-blue-700');
      editText.textContent = 'Mode Edit';
      editControls.classList.add('hidden');

      // Hide checkboxes and remove click handlers
      document.querySelectorAll('.edit-only').forEach(element => {
        element.classList.add('hidden');
      });

      document.querySelectorAll('.target-item').forEach(item => {
        item.classList.remove('cursor-pointer', 'hover:border-blue-300', 'dark:hover:border-blue-500',
          'border-blue-300', 'dark:border-blue-500');
        item.removeAttribute('onclick');

        const checkbox = item.querySelector('.target-checkbox');
        if (checkbox) {
          checkbox.checked = false;
        }
      });

      selectedTargets = [];
    }
  }

  // Target selection functions
  function toggleTargetSelection(element) {
    if (!editMode) return;

    const checkbox = element.querySelector('.target-checkbox');
    checkbox.checked = !checkbox.checked;
    updateTargetSelection(checkbox);
  }

  function updateTargetSelection(checkbox) {
    const targetItem = checkbox.closest('.target-item');
    const targetId = parseInt(targetItem.dataset.targetId);

    if (checkbox.checked) {
      if (!selectedTargets.includes(targetId)) {
        selectedTargets.push(targetId);
      }
      targetItem.classList.add('border-blue-300', 'dark:border-blue-500');
    } else {
      selectedTargets = selectedTargets.filter(id => id !== targetId);
      targetItem.classList.remove('border-blue-300', 'dark:border-blue-500');
    }

    // Update select all checkbox
    const allCheckboxes = document.querySelectorAll('.target-checkbox');
    const selectAllCheckbox = document.getElementById('select-all');
    if (selectAllCheckbox) {
      selectAllCheckbox.checked = allCheckboxes.length > 0 && Array.from(allCheckboxes).every(cb => cb.checked);
    }
  }

  function toggleSelectAll() {
    const selectAll = document.getElementById('select-all');
    const checkboxes = document.querySelectorAll('.target-checkbox');

    checkboxes.forEach(checkbox => {
      checkbox.checked = selectAll.checked;
      updateTargetSelection(checkbox);
    });
  }

  // Bulk update semester
  function bulkUpdateSemester(semester) {
    if (selectedTargets.length === 0) {
      alert('Pilih target terlebih dahulu');
      return;
    }

    const semesterText = semester ? `Semester ${semester}` : 'Belum Ditentukan';

    if (!confirm(`Yakin ingin mengubah ${selectedTargets.length} target ke ${semesterText}?`)) {
      return;
    }

    const formData = new FormData();
    formData.append('_token', document.querySelector('meta[name="csrf-token"]').getAttribute('content'));
    formData.append('semester', semester || '');
    selectedTargets.forEach(id => {
      formData.append('target_ids[]', id);
    });

    fetch('{{ route("kurikulum.target-kurikulum.bulk-update-semester") }}', {
        method: 'POST',
        body: formData
      })
      .then(response => response.json())
      .then(data => {
        if (data.success) {
          showNotification(data.message, 'success');
          setTimeout(() => {
            window.location.reload();
          }, 1500);
        } else {
          showNotification(data.message, 'error');
        }
      })
      .catch(error => {
        console.error('Error:', error);
        showNotification('Terjadi kesalahan saat memperbarui', 'error');
      });
  }
  @endif

  // Notification function
  function showNotification(message, type) {
    const notification = document.createElement('div');
    notification.className = `fixed top-4 right-4 px-6 py-3 rounded-lg shadow-lg z-50 ${
      type === 'success' ? 'bg-green-500 text-white' : 'bg-red-500 text-white'
    }`;
    notification.textContent = message;

    document.body.appendChild(notification);

    setTimeout(() => {
      notification.remove();
    }, 3000);
  }

  // Initialize
  document.addEventListener('DOMContentLoaded', function() {
    @if($canEdit)
    // Hide checkboxes initially
    document.querySelectorAll('.edit-only').forEach(element => {
      element.classList.add('hidden');
    });
    @endif
  });
  </script>

  <style>
  .active-tab {
    background-color: rgb(219 234 254) !important;
    color: rgb(29 78 216) !important;
  }

  .dark .active-tab {
    background-color: rgb(30 58 138) !important;
    color: rgb(147 197 253) !important;
  }
  </style>
</x-apps>