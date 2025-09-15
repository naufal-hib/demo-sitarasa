<x-apps>
  <div class="px-2 min-h-screen">
    <div class="flex flex-row items-center justify-between mb-4">
      <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
        Users Management
      </h2>
    </div>

    <!-- Filter & Action Section -->
    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden mb-4">
      <form method="GET" action="{{ route('users.index') }}" id="filterForm">
        <div class="p-4">
          <!-- First Row: Search and Filters -->
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-3 mb-3">
            <!-- Search -->
            <div>
              <input type="text" name="search" id="search" value="{{ request('search') }}"
                placeholder="Search name, username, email..."
                class="w-full px-3 py-2 text-sm border rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600">
            </div>

            <!-- Village Filter -->
            <div>
              <select name="village_id" id="village_id"
                class="w-full px-3 py-2 text-sm border rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-gray-700 dark:border-gray-600 text-gray-900 dark:text-gray-100">
                <option value="">All Villages</option>
                @foreach($villages as $village)
                <option value="{{ $village->id }}" {{ request('village_id') == $village->id ? 'selected' : '' }}>
                  {{ $village->village }}
                </option>
                @endforeach
              </select>
            </div>

            <!-- Group Filter -->
            <div>
              <select name="group_id" id="group_id"
                class="w-full px-3 py-2 text-sm border rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-gray-700 dark:border-gray-600 text-gray-900 dark:text-gray-100">
                <option value="">All Groups</option>
                @foreach($groups as $group)
                <option value="{{ $group->id }}" data-village="{{ $group->village_id }}"
                  {{ request('group_id') == $group->id ? 'selected' : '' }}>
                  {{ $group->group }}
                </option>
                @endforeach
              </select>
            </div>

            <!-- Role Filter -->
            <div>
              <select name="role" id="role"
                class="w-full px-3 py-2 text-sm border rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-gray-700 dark:border-gray-600 text-gray-900 dark:text-gray-100">
                <option value="">All Roles</option>
                @foreach($roles as $role)
                <option value="{{ $role->name }}" {{ request('role') == $role->name ? 'selected' : '' }}>
                  {{ $role->display_name }}
                </option>
                @endforeach
              </select>
            </div>

            <!-- Per Page -->
            <div>
              <select name="per_page" id="per_page"
                class="w-full px-3 py-2 text-sm border rounded-md focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-gray-700 dark:border-gray-600 text-gray-900 dark:text-gray-100">
                <option value="10" {{ request('per_page', 10) == 10 ? 'selected' : '' }}>10 per page</option>
                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 per page</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 per page</option>
                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 per page</option>
              </select>
            </div>
          </div>

          <!-- Second Row: Buttons -->
          <div class="flex flex-col sm:flex-row gap-2 justify-between">
            <div class="flex gap-2">
              <button type="submit"
                class="px-4 py-2 text-sm font-medium text-white bg-primary-600 rounded-md hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500">
                <i class="fas fa-search mr-1"></i> Filter
              </button>
              <a href="{{ route('users.index') }}"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">
                <i class="fas fa-redo mr-1"></i> Reset
              </a>
            </div>

            <div class="flex gap-2">
              <!-- Bulk Delete Button (hidden by default) -->
              <button type="button" id="bulkDeleteBtn" style="display: none;"
                class="px-4 py-2 text-sm font-medium text-white bg-red-600 rounded-md hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-red-500">
                <i class="fas fa-trash mr-1"></i> Delete Selected (<span id="selectedCount">0</span>)
              </button>

              <!-- Import/Export Buttons -->
              <button type="button" id="importBtn"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">
                <i class="fas fa-file-import mr-1"></i> Import
              </button>

              <a href="{{ route('users.export', request()->all()) }}"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300 focus:outline-none focus:ring-2 focus:ring-gray-400 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600">
                <i class="fas fa-file-export mr-1"></i> Export
              </a>

              <!-- Add User Button -->
              <a href="{{ route('users.create') }}"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">
                <i class="fas fa-plus mr-1"></i> Tambah User
              </a>
            </div>
          </div>
        </div>
      </form>
    </div>

    <!-- Data Table -->
    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <!-- Summary Info -->
      <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
        <p class="text-sm text-gray-700 dark:text-gray-300">
          Showing <span class="font-medium">{{ $users->firstItem() ?? 0 }}</span> to
          <span class="font-medium">{{ $users->lastItem() ?? 0 }}</span> of
          <span class="font-medium">{{ $users->total() }}</span> users
          @if(request()->hasAny(['search', 'village_id', 'group_id', 'role']))
          <span class="text-primary-600 dark:text-primary-400">(filtered)</span>
          @endif
        </p>
      </div>

      <!-- Table -->
      <div class="overflow-x-auto">
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
          <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
              <th scope="col" class="px-4 py-3">
                <input type="checkbox" id="selectAll"
                  class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 rounded focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
              </th>
              <th scope="col" class="px-4 py-3">
                <a href="?{{ http_build_query(array_merge(request()->all(), ['sort_by' => 'name', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}"
                  class="flex items-center">
                  Name
                  @if(request('sort_by') == 'name')
                  <i class="fas fa-sort-{{ request('sort_order', 'desc') == 'asc' ? 'up' : 'down' }} ml-1"></i>
                  @endif
                </a>
              </th>
              <th scope="col" class="px-4 py-3">Username</th>
              <th scope="col" class="px-4 py-3">Email</th>
              <th scope="col" class="px-4 py-3">Village</th>
              <th scope="col" class="px-4 py-3">Group</th>
              <th scope="col" class="px-4 py-3">Role</th>
              <th scope="col" class="px-4 py-3">
                <a href="?{{ http_build_query(array_merge(request()->all(), ['sort_by' => 'created_at', 'sort_order' => request('sort_order') == 'asc' ? 'desc' : 'asc'])) }}"
                  class="flex items-center">
                  Created
                  @if(request('sort_by', 'created_at') == 'created_at')
                  <i class="fas fa-sort-{{ request('sort_order', 'desc') == 'asc' ? 'up' : 'down' }} ml-1"></i>
                  @endif
                </a>
              </th>
              <th scope="col" class="px-4 py-3 text-right">Actions</th>
            </tr>
          </thead>
          <tbody>
            @forelse($users as $user)
            <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-600">
              <td class="px-4 py-3">
                <input type="checkbox" name="user_ids[]" value="{{ $user->id }}"
                  class="user-checkbox w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 rounded focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                  {{ $user->id == auth()->id() ? 'disabled' : '' }}>
              </td>
              <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                <div class="flex items-center">
                  <img src="{{ $user->getAvatarUrl() }}" alt="{{ $user->name }}" class="w-8 h-8 rounded-full mr-3">
                  {{ $user->name }}
                </div>
              </td>
              <td class="px-4 py-3">{{ $user->username }}</td>
              <td class="px-4 py-3">
                {{ $user->email }}
                @if($user->hasVerifiedEmail())
                <i class="fas fa-check-circle text-green-500 ml-1" title="Verified"></i>
                @endif
              </td>
              <td class="px-4 py-3">{{ $user->village->village ?? '-' }}</td>
              <td class="px-4 py-3">{{ $user->group->group ?? '-' }}</td>
              <td class="px-4 py-3">
                <span class="{{ $user->getRoleBadgeClass() }} px-2 py-1 text-xs font-semibold rounded-full">
                  {{ $user->getRoleDisplayName() }}
                </span>
              </td>
              <td class="px-4 py-3 text-xs text-gray-500">
                {{ $user->created_at->format('d M Y') }}
              </td>
              <td class="px-4 py-3 text-right">
                <div class="flex items-center justify-end space-x-2">
                  <a href="{{ route('users.edit', $user) }}"
                    class="text-primary-600 hover:text-primary-900 dark:text-primary-400 dark:hover:text-primary-300">
                    <i class="fas fa-edit"></i>
                  </a>
                  @if($user->id !== auth()->id())
                  <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline"
                    onsubmit="return confirm('Are you sure you want to delete this user?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                      class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300">
                      <i class="fas fa-trash"></i>
                    </button>
                  </form>
                  @endif
                </div>
              </td>
            </tr>
            @empty
            <tr>
              <td colspan="9" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                No users found
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <!-- Pagination -->
      <div class="px-4 py-3 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600">
        {{ $users->links() }}
      </div>
    </div>
  </div>

  <!-- Import Modal -->
  <div id="importModal" class="fixed inset-0 z-50 hidden overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen px-4">
      <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
      <div class="relative bg-white dark:bg-gray-800 rounded-lg max-w-md w-full">
        <div class="p-6">
          <h3 class="text-lg font-medium text-gray-900 dark:text-white mb-4">Import Users</h3>
          <form action="{{ route('users.import') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-4">
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Select Excel/CSV File
              </label>
              <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-700 dark:border-gray-600">
            </div>
            <div class="mb-4">
              <a href="{{ route('users.template') }}" class="text-sm text-primary-600 hover:text-primary-500">
                <i class="fas fa-download mr-1"></i> Download Template
              </a>
            </div>
            <div class="flex justify-end space-x-2">
              <button type="button" onclick="closeImportModal()"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-gray-200 rounded-md hover:bg-gray-300">
                Cancel
              </button>
              <button type="submit"
                class="px-4 py-2 text-sm font-medium text-white bg-primary-600 rounded-md hover:bg-primary-700">
                Import
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- Bulk Delete Form -->
  <form id="bulkDeleteForm" action="{{ route('users.bulk-destroy') }}" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
    <input type="hidden" name="user_ids" id="bulkDeleteIds">
  </form>
</x-apps>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Store original group options
    const groupSelect = document.getElementById('group_id');
    const allGroupOptions = Array.from(groupSelect.options).slice(1); // Skip "All Groups" option

    // Function to update group options based on selected village
    function updateGroupOptions(selectedVillage) {
      const currentGroupValue = groupSelect.value;

      // Clear all options except first
      groupSelect.innerHTML = '<option value="">All Groups</option>';

      // Add filtered options
      allGroupOptions.forEach(option => {
        if (!selectedVillage || option.dataset.village === selectedVillage) {
          const newOption = option.cloneNode(true);
          groupSelect.appendChild(newOption);
        }
      });

      // Try to restore previous selection if still valid
      if (currentGroupValue) {
        const validOption = Array.from(groupSelect.options).find(opt => opt.value === currentGroupValue);
        if (validOption) {
          groupSelect.value = currentGroupValue;
        }
      }
    }

    // Initialize on page load with current village filter
    const initialVillage = document.getElementById('village_id').value;
    if (initialVillage) {
      updateGroupOptions(initialVillage);
    }

    // Auto-submit form on change
    const filterInputs = ['village_id', 'group_id', 'role', 'per_page'];
    filterInputs.forEach(id => {
      const element = document.getElementById(id);
      if (element) {
        element.addEventListener('change', (e) => {
          // Special handling for village change
          if (id === 'village_id') {
            updateGroupOptions(e.target.value);
            // Reset group selection when village changes
            document.getElementById('group_id').value = '';
          }
          document.getElementById('filterForm').submit();
        });
      }
    });

    // Checkbox handling
    const selectAll = document.getElementById('selectAll');
    const checkboxes = document.querySelectorAll('.user-checkbox:not(:disabled)');
    const bulkDeleteBtn = document.getElementById('bulkDeleteBtn');
    const selectedCount = document.getElementById('selectedCount');

    selectAll.addEventListener('change', function() {
      checkboxes.forEach(cb => cb.checked = this.checked);
      updateBulkActions();
    });

    checkboxes.forEach(cb => {
      cb.addEventListener('change', updateBulkActions);
    });

    function updateBulkActions() {
      const checkedBoxes = document.querySelectorAll('.user-checkbox:checked:not(:disabled)');
      const count = checkedBoxes.length;

      if (count > 0) {
        bulkDeleteBtn.style.display = 'inline-flex';
        selectedCount.textContent = count;
      } else {
        bulkDeleteBtn.style.display = 'none';
      }

      selectAll.checked = count === checkboxes.length && count > 0;
    }

    // Bulk delete
    bulkDeleteBtn.addEventListener('click', function() {
      if (confirm('Are you sure you want to delete the selected users?')) {
        const selectedIds = Array.from(document.querySelectorAll('.user-checkbox:checked:not(:disabled)'))
          .map(cb => cb.value);

        document.getElementById('bulkDeleteIds').value = JSON.stringify(selectedIds);
        document.getElementById('bulkDeleteForm').submit();
      }
    });

    // Import modal
    document.getElementById('importBtn').addEventListener('click', function() {
      document.getElementById('importModal').classList.remove('hidden');
    });
  });

  function closeImportModal() {
    document.getElementById('importModal').classList.add('hidden');
  }
</script>