<x-apps>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      {{ __('Data Kurikulum - Management Target') }}
    </h2>
  </x-slot>

  <div class="py-12 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      <!-- Header Section with Statistics -->
      <div class="grid grid-cols-1 md:grid-cols-5 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
          <div class="text-center">
            <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $statistics['total_targets'] }}</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Total Target</div>
          </div>
        </div>
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
          <div class="text-center">
            <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $statistics['total_classes'] }}</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Kelas</div>
          </div>
        </div>
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
          <div class="text-center">
            <div class="text-2xl font-bold text-purple-600 dark:text-purple-400">{{ $statistics['total_categories'] }}
            </div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Kategori</div>
          </div>
        </div>
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
          <div class="text-center">
            <div class="text-2xl font-bold text-orange-600 dark:text-orange-400">{{ $statistics['rating_type'] }}</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Rating</div>
          </div>
        </div>
        <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-4">
          <div class="text-center">
            <div class="text-2xl font-bold text-red-600 dark:text-red-400">{{ $statistics['pages_type'] }}</div>
            <div class="text-sm text-gray-600 dark:text-gray-400">Halaman</div>
          </div>
        </div>
      </div>

      <!-- Main Content -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-6">

          <!-- Alert Messages -->
          <div id="alert-container"></div>

          <!-- Control Section -->
          <div class="flex justify-between items-center mb-6">
            <!-- Bulk Actions -->
            <div id="bulk-actions" class="hidden space-x-2">
              <span class="text-sm text-gray-600 dark:text-gray-400">
                <span id="selected-count">0</span> item dipilih
              </span>
              <button onclick="bulkDelete()"
                class="inline-flex items-center px-3 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-700 transition">
                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                  </path>
                </svg>
                Hapus Pilihan
              </button>
              <button onclick="clearSelection()"
                class="inline-flex items-center px-3 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                Batal
              </button>
            </div>

            <!-- Add Button -->
            <button onclick="openAddModal()"
              class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700 transition">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
              </svg>
              Tambah Target
            </button>
          </div>

          @php
          $classNames = [
          'CABERAWIT_A' => 'Caberawit A (TK-PAUD)',
          'CABERAWIT_B' => 'Caberawit B (SD 1-2)',
          'CABERAWIT_C' => 'Caberawit C (SD 3-4)',
          'CABERAWIT_D' => 'Caberawit D (SD 5-6)',
          'PRAREMAJA_1' => 'Pra Remaja 1 (SMP 1)',
          'PRAREMAJA_2' => 'Pra Remaja 2 (SMP 2)',
          'PRAREMAJA_3' => 'Pra Remaja 3 (SMP 3)',
          'REMAJA_1' => 'Remaja 1 (SMA 1)',
          'REMAJA_2' => 'Remaja 2 (SMA 2)',
          'REMAJA_3' => 'Remaja 3 (SMA 3)',
          'PRANIKAH1' => 'Pranikah 1 (Usia 19-20)',
          'PRANIKAH2' => 'Pranikah 2 (Usia 21-24)',
          'PRANIKAH3' => 'Pranikah 3 (Usia 25-27)',
          'PRANIKAH4' => 'Pranikah 4 (Usia 27-30)'
          ];
          @endphp

          <!-- Targets by Class Level -->
          @forelse($classLevelOrder as $classLevel)
          @php
          $classTargets = $targets[$classLevel] ?? collect();
          @endphp

          @if($classTargets->isNotEmpty())
          <div class="mb-6 border border-gray-200 dark:border-gray-700 rounded-lg">
            <!-- Class Header -->
            <div
              class="bg-gray-50 dark:bg-gray-700 px-4 py-3 border-b border-gray-200 dark:border-gray-600 cursor-pointer"
              onclick="toggleClassTargets('{{ $classLevel }}')">
              <div class="flex items-center justify-between">
                <div class="flex items-center">
                  <!-- TAMBAHAN: Chevron Icon -->
                  <svg class="w-5 h-5 mr-2 text-gray-500 transition-transform duration-200 chevron-icon"
                    id="chevron-{{ $classLevel }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                  </svg>
                  <h4 class="font-semibold text-lg text-gray-900 dark:text-gray-100">
                    {{ $classNames[$classLevel] }}
                    <span class="ml-2 px-2 py-1 text-xs bg-blue-500 text-white rounded-full">
                      {{ $classTargets->flatten()->count() }} target
                    </span>
                  </h4>
                </div>
                <div class="flex items-center space-x-2">
                  <input type="checkbox"
                    class="class-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    data-class="{{ $classLevel }}" onchange="toggleClassSelection(this)"
                    onclick="event.stopPropagation()">
                  <label class="text-sm text-gray-600 dark:text-gray-400">Pilih semua</label>
                </div>
              </div>
            </div>

            <!-- Targets Table -->
            <div class="overflow-x-auto hidden" id="targets-table-{{ $classLevel }}">
              <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-600">
                <thead class="bg-gray-50 dark:bg-gray-700">
                  <tr>
                    <th
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider w-8">
                      <input type="checkbox" class="category-checkbox rounded border-gray-300"
                        onchange="toggleCategorySelection(this, '{{ $classLevel }}')">
                    </th>
                    <th
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                      Kategori</th>
                    <th
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                      Target</th>
                    <th
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                      Jenis</th>
                    <th
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                      Halaman</th>
                    <th
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                      Status</th>
                    <th
                      class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                      Aksi</th>
                  </tr>
                </thead>
                <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-600">
                  @foreach($classTargets as $category => $categoryTargets)
                  @php
                  $categoryNames = [
                  'bacaan_quran' => '📖 Bacaan Al Qur\'an',
                  'hafalan_surat' => '📿 Hafalan Surat',
                  'hafalan_doa' => '🤲 Hafalan Doa',
                  'hafalan_ayat' => '📜 Hafalan Ayat',
                  'hafalan_dalil' => '📋 Hafalan Dalil',
                  'makna_quran' => '📚 Makna Al Qur\'an',
                  'makna_hadist' => '📖 Makna Hadist'
                  ];
                  @endphp

                  @foreach($categoryTargets as $target)
                  <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">
                    <td class="px-4 py-3">
                      <input type="checkbox"
                        class="target-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        value="{{ $target->id }}" data-class="{{ $classLevel }}" onchange="updateBulkActions()">
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                      {{ $categoryNames[$category] ?? $category }}
                    </td>
                    <td class="px-4 py-3">
                      <div class="text-sm font-medium text-gray-900 dark:text-gray-100">
                        {{ $target->item_name }}
                      </div>
                      @if($target->description)
                      <div class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                        {{ Str::limit($target->description, 100) }}
                      </div>
                      @endif
                    </td>
                    <td class="px-4 py-3">
                      <span
                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                 {{ $target->assessment_type === 'rating' ? 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200' : 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200' }}">
                        {{ $target->assessment_type === 'rating' ? 'Rating' : 'Halaman' }}
                      </span>
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-900 dark:text-gray-100">
                      {{ $target->total_pages ?: '-' }}
                    </td>
                    <td class="px-4 py-3">
                      <button onclick="toggleActive({{ $target->id }})"
                        class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium transition-colors
                               {{ $target->is_active ? 'bg-green-100 text-green-800 hover:bg-green-200 dark:bg-green-900 dark:text-green-200' : 'bg-red-100 text-red-800 hover:bg-red-200 dark:bg-red-900 dark:text-red-200' }}">
                        {{ $target->is_active ? 'Aktif' : 'Nonaktif' }}
                      </button>
                    </td>
                    <td class="px-4 py-3">
                      <div class="flex items-center space-x-2">
                        <button onclick="editTarget({{ $target->id }})"
                          class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-600 transition-colors">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z">
                            </path>
                          </svg>
                        </button>
                        <button onclick="deleteTarget({{ $target->id }})"
                          class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-600 transition-colors">
                          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                            </path>
                          </svg>
                        </button>
                      </div>
                    </td>
                  </tr>
                  @endforeach
                  @endforeach
                </tbody>
              </table>
            </div>
          </div>
          @endif

          @empty
          <div class="text-center py-12 text-gray-500 dark:text-gray-400">
            <svg class="mx-auto h-12 w-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
              </path>
            </svg>
            <p>Belum ada data target kurikulum</p>
            <p class="text-sm mt-1">Klik tombol "Tambah Target" untuk menambahkan target baru</p>
          </div>
          @endforelse

        </div>
      </div>
    </div>
  </div>

  <!-- Add/Edit Modal -->
  <div id="target-modal" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl max-w-md w-full mx-4">
      <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-600">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100" id="modal-title">Tambah Target</h3>
      </div>

      <form id="target-form" class="px-6 py-4 space-y-4">
        <input type="hidden" id="target-id" name="target_id">

        <!-- Class Level -->
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kelas</label>
          <select id="class_level" name="class_level" required
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
            <option value="">Pilih Kelas</option>
            @foreach($classLevels as $value => $label)
            <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
          </select>
        </div>

        <!-- Category -->
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Kategori</label>
          <select id="category" name="category" required onchange="handleCategoryChange(this)"
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
            <option value="">Pilih Kategori</option>
            @foreach($categories as $value => $label)
            <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
            <!-- TAMBAHAN: Separator dan Custom Option -->
            <option disabled>──────────────</option>
            <option value="custom_category" style="font-style: italic; color: #3b82f6;">
              ✏️ Tambah Kategori Lain...
            </option>
          </select>
        </div>

        <!-- TAMBAHAN: Custom Category Input (Hidden by default) -->
        <div id="custom-category-field" class="hidden">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">
            Nama Kategori Baru
          </label>
          <input type="text" id="custom_category_name" name="custom_category_name" placeholder="Contoh: bacaan_quran"
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
          <p class="text-xs text-gray-500 mt-1">
            💡 Masukkan nama kategori baru yang ingin Anda tambahkan
          </p>
        </div>

        <!-- Item Name -->
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Nama Target</label>
          <input type="text" id="item_name" name="item_name" required
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100"
            placeholder="Contoh: Surat Al-Fatihah">
        </div>

        <!-- Assessment Type -->
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Jenis Penilaian</label>
          <select id="assessment_type" name="assessment_type" required onchange="togglePagesField()"
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100">
            <option value="">Pilih Jenis</option>
            <option value="rating">Rating (A, B, C, D)</option>
            <option value="pages">Halaman</option>
          </select>
        </div>

        <!-- Total Pages (conditional) -->
        <div id="pages-field" style="display: none;">
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Total Halaman</label>
          <input type="number" id="total_pages" name="total_pages" min="1"
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100"
            placeholder="Contoh: 10">
        </div>

        <!-- Description -->
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Deskripsi (Opsional)</label>
          <textarea id="description" name="description" rows="3"
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100"
            placeholder="Deskripsi atau catatan tambahan..."></textarea>
        </div>

        <!-- Sort Order -->
        <div>
          <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Urutan (Opsional)</label>
          <input type="number" id="sort_order" name="sort_order" min="0"
            class="w-full px-3 py-2 border border-gray-300 dark:border-gray-600 rounded-md focus:ring-blue-500 focus:border-blue-500 dark:bg-gray-700 dark:text-gray-100"
            placeholder="0">
          <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">Kosongkan untuk urutan otomatis</p>
        </div>
      </form>

      <div class="px-6 py-4 border-t border-gray-200 dark:border-gray-600 flex justify-end space-x-2">
        <button onclick="closeModal()"
          class="px-4 py-2 bg-gray-300 dark:bg-gray-600 text-gray-700 dark:text-gray-300 rounded-md hover:bg-gray-400 dark:hover:bg-gray-500 transition">
          Batal
        </button>
        <button onclick="saveTarget()" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition">
          Simpan
        </button>
      </div>
    </div>
  </div>

  <!-- Loading Overlay -->
  <div id="loading-overlay" class="fixed inset-0 bg-gray-600 bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white dark:bg-gray-800 rounded-lg p-6 flex items-center space-x-3">
      <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
      <span class="text-gray-700 dark:text-gray-300">Memproses...</span>
    </div>
  </div>

  <script>
  let isEditing = false;

  // Toggle pages field based on assessment type
  function togglePagesField() {
    const assessmentType = document.getElementById('assessment_type').value;
    const pagesField = document.getElementById('pages-field');

    if (assessmentType === 'pages') {
      pagesField.style.display = 'block';
      document.getElementById('total_pages').required = true;
    } else {
      pagesField.style.display = 'none';
      document.getElementById('total_pages').required = false;
    }
  }

  // Open Add Modal
  function openAddModal() {
    isEditing = false;
    document.getElementById('modal-title').textContent = 'Tambah Target';
    document.getElementById('target-form').reset();
    document.getElementById('target-id').value = '';
    document.getElementById('pages-field').style.display = 'none';
    showModal();
  }

  // Edit Target
  function editTarget(id) {
    isEditing = true;
    document.getElementById('modal-title').textContent = 'Edit Target';

    showLoading(true);

    fetch(`/kurikulum/data-kurikulum/${id}/get`)
      .then(response => response.json())
      .then(data => {
        showLoading(false);
        if (data.success) {
          const target = data.target;
          document.getElementById('target-id').value = target.id;
          document.getElementById('class_level').value = target.class_level;
          document.getElementById('category').value = target.category;
          document.getElementById('item_name').value = target.item_name;
          document.getElementById('assessment_type').value = target.assessment_type;
          document.getElementById('total_pages').value = target.total_pages || '';
          document.getElementById('description').value = target.description || '';
          document.getElementById('sort_order').value = target.sort_order || '';

          togglePagesField();
          showModal();
        } else {
          showError(data.message);
        }
      })
      .catch(error => {
        showLoading(false);
        showError('Gagal memuat data target');
      });
  }

  // Save Target
  function saveTarget() {
    const form = document.getElementById('target-form');
    const formData = new FormData(form);
    const data = Object.fromEntries(formData.entries());

    // TAMBAHAN: Handle custom category
    const customCategoryName = document.getElementById('custom_category_name').value;
    if (customCategoryName) {
      // Convert to snake_case format
      const categoryKey = customCategoryName.toLowerCase()
        .replace(/[^\w\s]/g, '') // Remove special characters  
        .replace(/\s+/g, '_'); // Replace spaces with underscore

      data.category = categoryKey;
      data.category_display_name = customCategoryName;
    }

    // Validation
    if (!data.class_level || (!data.category && !customCategoryName) || !data.item_name || !data.assessment_type) {
      showError('Mohon lengkapi semua field yang wajib diisi');
      return;
    }

    if (data.assessment_type === 'pages' && !data.total_pages) {
      showError('Total halaman harus diisi untuk jenis penilaian halaman');
      return;
    }

    showLoading(true);

    const url = isEditing ? `/kurikulum/data-kurikulum/${data.target_id}` : '/kurikulum/data-kurikulum';
    const method = isEditing ? 'PUT' : 'POST';

    fetch(url, {
        method: method,
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify(data)
      })
      .then(response => response.json())
      .then(data => {
        showLoading(false);
        if (data.success) {
          showSuccess(data.message);
          closeModal();
          setTimeout(() => location.reload(), 1500);
        } else {
          showError(data.message);
        }
      })
      .catch(error => {
        showLoading(false);
        showError('Terjadi kesalahan saat menyimpan');
      });
  }

  // Delete Target
  function deleteTarget(id) {
    if (!confirm('Yakin ingin menghapus target ini?')) {
      return;
    }

    showLoading(true);

    fetch(`/kurikulum/data-kurikulum/${id}`, {
        method: 'DELETE',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
      })
      .then(response => response.json())
      .then(data => {
        showLoading(false);
        if (data.success) {
          showSuccess(data.message);
          setTimeout(() => location.reload(), 1500);
        } else {
          showError(data.message);
        }
      })
      .catch(error => {
        showLoading(false);
        showError('Terjadi kesalahan saat menghapus');
      });
  }

  // Toggle Active Status
  function toggleActive(id) {
    showLoading(true);

    fetch(`/kurikulum/data-kurikulum/${id}/toggle-active`, {
        method: 'POST',
        headers: {
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
      })
      .then(response => response.json())
      .then(data => {
        showLoading(false);
        if (data.success) {
          showSuccess(data.message);
          setTimeout(() => location.reload(), 1500);
        } else {
          showError(data.message);
        }
      })
      .catch(error => {
        showLoading(false);
        showError('Terjadi kesalahan saat mengubah status');
      });
  }

  // Bulk Actions
  function updateBulkActions() {
    const checkedBoxes = document.querySelectorAll('.target-checkbox:checked');
    const bulkActions = document.getElementById('bulk-actions');
    const selectedCount = document.getElementById('selected-count');

    if (checkedBoxes.length > 0) {
      bulkActions.classList.remove('hidden');
      selectedCount.textContent = checkedBoxes.length;
    } else {
      bulkActions.classList.add('hidden');
    }
  }

  function bulkDelete() {
    const checkedBoxes = document.querySelectorAll('.target-checkbox:checked');
    const selectedTargets = Array.from(checkedBoxes).map(cb => cb.value);

    if (selectedTargets.length === 0) {
      showError('Pilih target yang ingin dihapus');
      return;
    }

    if (!confirm(`Yakin ingin menghapus ${selectedTargets.length} target yang dipilih?`)) {
      return;
    }

    showLoading(true);

    fetch('/kurikulum/data-kurikulum/bulk-delete', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({
          target_ids: selectedTargets
        })
      })
      .then(response => response.json())
      .then(data => {
        showLoading(false);
        if (data.success) {
          showSuccess(data.message);
          setTimeout(() => location.reload(), 1500);
        } else {
          showError(data.message);
        }
      })
      .catch(error => {
        showLoading(false);
        showError('Terjadi kesalahan saat menghapus');
      });
  }

  function clearSelection() {
    document.querySelectorAll('.target-checkbox').forEach(cb => cb.checked = false);
    document.querySelectorAll('.class-checkbox').forEach(cb => cb.checked = false);
    document.querySelectorAll('.category-checkbox').forEach(cb => cb.checked = false);
    updateBulkActions();
  }

  function toggleClassSelection(checkbox) {
    const classLevel = checkbox.dataset.class;
    const targetCheckboxes = document.querySelectorAll(`.target-checkbox[data-class="${classLevel}"]`);

    targetCheckboxes.forEach(cb => cb.checked = checkbox.checked);
    updateBulkActions();
  }

  function toggleCategorySelection(checkbox, classLevel) {
    const targetCheckboxes = document.querySelectorAll(`.target-checkbox[data-class="${classLevel}"]`);
    targetCheckboxes.forEach(cb => cb.checked = checkbox.checked);
    updateBulkActions();
  }

  // Modal Functions
  function showModal() {
    const modal = document.getElementById('target-modal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeModal() {
    const modal = document.getElementById('target-modal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');

    // TAMBAHAN: Reset custom category field
    document.getElementById('custom-category-field').classList.add('hidden');
    document.getElementById('custom_category_name').value = '';
  }

  // Loading Functions
  function showLoading(show) {
    const overlay = document.getElementById('loading-overlay');
    if (show) {
      overlay.classList.remove('hidden');
      overlay.classList.add('flex');
    } else {
      overlay.classList.add('hidden');
      overlay.classList.remove('flex');
    }
  }

  // Alert Functions
  function showError(message) {
    showAlert(message, 'error');
  }

  function showSuccess(message) {
    showAlert(message, 'success');
  }

  function showAlert(message, type) {
    const container = document.getElementById('alert-container');
    const alertClass = type === 'success' ? 'bg-green-100 border-green-400 text-green-700' :
      'bg-red-100 border-red-400 text-red-700';

    container.innerHTML = `
        <div class="${alertClass} border px-4 py-3 rounded mb-4">
          <span class="block sm:inline">${message}</span>
        </div>
      `;

    setTimeout(() => {
      container.innerHTML = '';
    }, 5000);
  }



  // Close modal when clicking outside
  document.addEventListener('click', function(event) {
    const modal = document.getElementById('target-modal');
    if (event.target === modal) {
      closeModal();
    }
  });

  function toggleClassTargets(classLevel) {
    const targetsTable = document.getElementById('targets-table-' + classLevel);
    const chevronIcon = document.getElementById('chevron-' + classLevel);

    if (targetsTable.classList.contains('hidden')) {
      // Show table
      targetsTable.classList.remove('hidden');
      // Rotate chevron down
      chevronIcon.style.transform = 'rotate(90deg)';
    } else {
      // Hide table
      targetsTable.classList.add('hidden');
      // Rotate chevron right
      chevronIcon.style.transform = 'rotate(0deg)';
    }
  }

  // TAMBAHAN: Function untuk handle category change
  function handleCategoryChange(selectElement) {
    const customField = document.getElementById('custom-category-field');
    const customInput = document.getElementById('custom_category_name');

    if (selectElement.value === 'custom_category') {
      // Show custom category input
      customField.classList.remove('hidden');
      customInput.required = true;
      customInput.focus();

      // Reset the select to empty so user can see the custom input clearly
      selectElement.value = '';
    } else {
      // Hide custom category input
      customField.classList.add('hidden');
      customInput.required = false;
      customInput.value = '';
    }
  }
  </script>

</x-apps>