<x-apps>
  <div class="px-2 min-h-screen">
    <div class="flex flex-row items-center justify-between">
      <div class="mr-4">
        <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">
          Edit User: {{ $user->name }}
        </h2>
      </div>
    </div>

    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="p-6">
        <form method="POST" action="{{ route('users.update', $user) }}">
          @csrf
          @method('PUT')

          <div class="grid gap-6 mb-6 md:grid-cols-2">
            <!-- Name -->
            <div>
              <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Name</label>
              <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
              @error('name')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>

            <!-- Username -->
            <div>
              <label for="username"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Username</label>
              <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
              @error('username')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>

            <!-- Email -->
            <div>
              <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Email</label>
              <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
              @error('email')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>

            <!-- Village Selection -->
            <div>
              <label for="village_id"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Village</label>
              <select id="village_id" name="village_id"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Select Village</option>
                @foreach($villages as $village)
                <option value="{{ $village->id }}"
                  {{ old('village_id', $user->village_id) == $village->id ? 'selected' : '' }}>
                  {{ $village->village }}
                </option>
                @endforeach
              </select>
              @error('village_id')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>

            <!-- Group Selection (will be dynamically updated based on village) -->
            <div>
              <label for="group_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Group</label>
              <select id="group_id" name="group_id"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Select Group</option>
                @foreach($groups as $group)
                <option value="{{ $group->id }}" data-village="{{ $group->village_id }}"
                  {{ old('group_id', $user->group_id) == $group->id ? 'selected' : '' }}>
                  {{ $group->group }}
                </option>
                @endforeach
              </select>
              @error('group_id')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>

            <!-- Password -->
            <div>
              <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Password (leave blank to keep current)
              </label>
              <input type="password" id="password" name="password"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
              @error('password')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>

            <!-- Password Confirmation -->
            <div>
              <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Confirm Password
              </label>
              <input type="password" id="password_confirmation" name="password_confirmation"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
            </div>
          </div>

          <!-- Roles Selection -->
          <div class="mb-6">
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Roles</label>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
              @foreach($roles as $role)
              <div class="flex items-center">
                <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                  class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:bg-gray-700 dark:border-gray-600"
                  {{ in_array($role->id, old('roles', $user->roles->pluck('id')->toArray())) ? 'checked' : '' }}>
                <label class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                  {{ $role->display_name }}
                </label>
              </div>
              @endforeach
            </div>
            @error('roles')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- Additional Permissions -->
          <div class="mb-6">
            <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Additional Permissions</label>
            <div class="grid grid-cols-2 gap-4 md:grid-cols-3 lg:grid-cols-4">
              @foreach($permissions as $permission)
              <div class="flex items-center">
                <input type="checkbox" name="permissions[]" value="{{ $permission->id }}"
                  class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 dark:bg-gray-700 dark:border-gray-600"
                  {{ in_array($permission->id, old('permissions', $user->permissions->pluck('id')->toArray())) ? 'checked' : '' }}>
                <label class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                  {{ $permission->display_name }}
                </label>
              </div>
              @endforeach
            </div>
            @error('permissions')
            <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
            @enderror
          </div>

          <!-- Action Buttons -->
          <div class="flex items-center justify-end space-x-4">
            <a href="{{ route('users.index') }}"
              class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">
              Cancel
            </a>
            <button type="submit"
              class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-primary-600 dark:hover:bg-primary-700 focus:outline-none dark:focus:ring-primary-800">
              Update User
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

      // If editing and group was previously selected, try to reselect it
      var groupId = '{{ $user->group_id }}';
      const currentGroup = groupId;
      if (currentGroup) {
        const groupOption = Array.from(groupSelect.options).find(option => option.value === currentGroup);
        if (groupOption && groupOption.dataset.village === selectedVillage) {
          groupSelect.value = currentGroup;
        }
      }
    }

    // Add event listener for village change
    villageSelect.addEventListener('change', updateGroupOptions);

    // Initial setup
    updateGroupOptions();
  });
</script>