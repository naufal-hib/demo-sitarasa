<x-apps>
  <div class="px-2 min-h-screen bg-gray-50 dark:bg-gray-900">
    <div class="flex flex-row items-center justify-between">
      <div class="mr-4">
        <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">
          {{ __('Create New User') }}
        </h2>
      </div>
    </div>

    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="p-6 bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700">
        <form method="POST" action="{{ route('users.store') }}" class="space-y-6">
          @csrf

          <!-- Basic Information -->
          <div class="grid gap-6 mb-6 md:grid-cols-2">
            <div>
              <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">Name</label>
              <input type="text" id="name" name="name" value="{{ old('name') }}"
                class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                required>
              @error('name')
              <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label for="username"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">Username</label>
              <input type="text" id="username" name="username" value="{{ old('username') }}"
                class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                required>
              @error('username')
              <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">Email</label>
              <input type="email" id="email" name="email" value="{{ old('email') }}"
                class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                required>
              @error('email')
              <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label for="password"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">Password</label>
              <input type="password" id="password" name="password"
                class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                required>
              @error('password')
              <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
            </div>

            <div>
              <label for="password_confirmation"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">Confirm Password</label>
              <input type="password" id="password_confirmation" name="password_confirmation"
                class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                required>
            </div>

            <!-- Village dropdown (pindahkan ke atas) -->
            <div>
              <label for="village_id"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">Village</label>
              <select id="village_id" name="village_id"
                class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                required>
                <option value="">Select Village</option>
                @foreach($villages as $village)
                <option value="{{ $village->id }}" {{ old('village_id') == $village->id ? 'selected' : '' }}>
                  {{ $village->village }}
                </option>
                @endforeach
              </select>
              @error('village_id')
              <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
            </div>

            <!-- Group dropdown -->
            <div>
              <label for="group_id"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">Group</label>
              <select id="group_id" name="group_id"
                class="bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 text-gray-900 dark:text-gray-100 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5"
                required>
                <option value="">Select Group</option>
                @foreach($groups as $group)
                <option value="{{ $group->id }}" data-village="{{ $group->village_id }}"
                  {{ old('group_id') == $group->id ? 'selected' : '' }}>
                  {{ $group->group }}
                </option>
                @endforeach
              </select>
              @error('group_id')
              <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
            </div>

            <!-- Roles Selection -->
            <div class="mb-6">
              <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">Roles</label>
              <div
                class="grid grid-cols-2 gap-4 p-4 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg md:grid-cols-3 lg:grid-cols-4">
                @foreach($roles as $role)
                <div class="flex items-center">
                  <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                    class="w-4 h-4 text-blue-600 border-gray-300 dark:border-gray-600 rounded focus:ring-blue-500"
                    {{ in_array($role->id, old('roles', [])) ? 'checked' : '' }}>
                  <label class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                    {{ $role->display_name }}
                  </label>
                </div>
                @endforeach
              </div>
              @error('roles')
              <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
            </div>

            <!-- Permissions Selection -->
            <div class="mb-6">
              <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-gray-100">Additional
                Permissions</label>
              <div
                class="grid grid-cols-2 gap-4 p-4 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg md:grid-cols-3 lg:grid-cols-4">
                @foreach($permissions as $permission)
                <div class="flex items-center">
                  <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                    class="w-4 h-4 text-blue-600 border-gray-300 dark:border-gray-600 rounded focus:ring-blue-500"
                    {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
                  <label class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-100">
                    {{ $permission->display_name }}
                  </label>
                </div>
                @endforeach
              </div>
              @error('permissions')
              <p class="mt-2 text-sm text-red-600 dark:text-red-400">{{ $message }}</p>
              @enderror
            </div>

            <!-- Action Buttons -->
            <div class="flex items-center justify-end space-x-3">
              <a href="{{ route('users.index') }}"
                class="px-4 py-2 text-sm font-medium text-gray-700 dark:text-gray-200 bg-gray-200 dark:bg-gray-700 rounded-lg hover:bg-gray-300 dark:hover:bg-gray-600 focus:outline-none focus:ring-2 focus:ring-gray-400 focus:ring-offset-2 dark:focus:ring-offset-gray-800">
                Cancel
              </a>
              <button type="submit"
                class="px-4 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                Create User
              </button>
            </div>
        </form>
      </div>
    </div>
  </div>
</x-apps>

<script>
document.addEventListener('DOMContentLoaded', function() {
  const villageSelect = document.getElementById('village_id');
  const groupSelect = document.getElementById('group_id');
  const groupOptions = Array.from(groupSelect.options);

  function updateGroupOptions() {
    const selectedVillage = villageSelect.value;

    // Reset group options
    groupSelect.innerHTML = '<option value="">Select Group</option>';

    // Filter and add relevant group options
    groupOptions.forEach(option => {
      if (!selectedVillage || option.dataset.village === selectedVillage) {
        groupSelect.appendChild(option.cloneNode(true));
      }
    });

    // If there's an old value after validation error, try to reselect it
    const oldGroupId = '{{ old("group_id") }}';
    if (oldGroupId) {
      const groupOption = Array.from(groupSelect.options).find(option => option.value === oldGroupId);
      if (groupOption && groupOption.dataset.village === selectedVillage) {
        groupSelect.value = oldGroupId;
      }
    }
  }

  // Add event listener for village change
  villageSelect.addEventListener('change', updateGroupOptions);

  // Initial setup
  updateGroupOptions();
});
</script>