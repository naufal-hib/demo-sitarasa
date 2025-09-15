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
              <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Name <span class="text-red-500">*</span>
              </label>
              <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
              @error('name')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>

            <!-- Username -->
            <div>
              <label for="username" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Username <span class="text-red-500">*</span>
              </label>
              <input type="text" id="username" name="username" value="{{ old('username', $user->username) }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
              @error('username')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>

            <!-- Email -->
            <div>
              <label for="email" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Email <span class="text-red-500">*</span>
              </label>
              <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
              @error('email')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>

            <!-- Village Selection -->
            <div>
              <label for="village_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Village <span class="text-red-500">*</span>
              </label>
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

            <!-- Group Selection -->
            <div>
              <label for="group_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Group <span class="text-red-500">*</span>
              </label>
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

            <!-- Role Selection (Single) -->
            <div class="md:col-span-2">
              <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Role <span class="text-red-500">*</span>
              </label>
              <div
                class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 p-4 bg-gray-50 dark:bg-gray-700 border border-gray-300 dark:border-gray-600 rounded-lg">
                @foreach($roles as $role)
                <div class="flex items-center">
                  <input type="radio" id="role_{{ $role->id }}" name="role" value="{{ $role->id }}"
                    class="w-4 h-4 text-primary-600 bg-gray-100 border-gray-300 focus:ring-primary-500 dark:focus:ring-primary-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600"
                    {{ old('role', $user->roles->first()->id ?? '') == $role->id ? 'checked' : '' }}>
                  <label for="role_{{ $role->id }}"
                    class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300 cursor-pointer">
                    {{ $role->display_name }}
                  </label>
                </div>
                @endforeach
              </div>
              @error('role')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>

            <!-- Password (Optional) -->
            <div>
              <label for="password" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                New Password (leave blank to keep current)
              </label>
              <input type="password" id="password" name="password"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                placeholder="Enter new password">
              @error('password')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>

            <!-- Password Confirmation -->
            <div>
              <label for="password_confirmation" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Confirm New Password
              </label>
              <input type="password" id="password_confirmation" name="password_confirmation"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-600 focus:border-primary-600 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                placeholder="Confirm new password">
            </div>
          </div>

          <!-- User Info -->
          <div class="mb-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
            <h3 class="text-sm font-medium text-gray-900 dark:text-white mb-2">User Information</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
              <div>
                <span class="text-gray-500 dark:text-gray-400">Created:</span>
                <span class="ml-2 text-gray-900 dark:text-white">{{ $user->created_at->format('d M Y H:i') }}</span>
              </div>
              <div>
                <span class="text-gray-500 dark:text-gray-400">Last Updated:</span>
                <span class="ml-2 text-gray-900 dark:text-white">{{ $user->updated_at->format('d M Y H:i') }}</span>
              </div>
              <div>
                <span class="text-gray-500 dark:text-gray-400">Email Verified:</span>
                <span class="ml-2">
                  @if($user->hasVerifiedEmail())
                  <span class="text-green-600 dark:text-green-400">
                    <i class="fas fa-check-circle"></i> Yes
                  </span>
                  @else
                  <span class="text-red-600 dark:text-red-400">
                    <i class="fas fa-times-circle"></i> No
                  </span>
                  @endif
                </span>
              </div>
              <div>
                <span class="text-gray-500 dark:text-gray-400">Avatar ID:</span>
                <span class="ml-2 text-gray-900 dark:text-white">{{ $user->avatar_id ?? 'Default' }}</span>
              </div>
            </div>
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
      const currentGroupId = '{{ $user->group_id }}';

      // Reset group options
      groupSelect.innerHTML = '<option value="">Select Group</option>';

      // Filter and add relevant group options
      groupOptions.forEach(option => {
        if (option.value && (!selectedVillage || option.dataset.village === selectedVillage)) {
          groupSelect.appendChild(option.cloneNode(true));
        }
      });

      // If editing and group was previously selected, try to reselect it
      if (currentGroupId) {
        const groupOption = Array.from(groupSelect.options).find(option => option.value === currentGroupId);
        if (groupOption && groupOption.dataset.village === selectedVillage) {
          groupSelect.value = currentGroupId;
        }
      }
    }

    // Add event listener for village change
    villageSelect.addEventListener('change', updateGroupOptions);

    // Initial setup
    updateGroupOptions();

    // Password validation
    const passwordInput = document.getElementById('password');
    const confirmInput = document.getElementById('password_confirmation');

    function validatePasswords() {
      if (passwordInput.value && passwordInput.value !== confirmInput.value) {
        confirmInput.setCustomValidity('Passwords do not match');
      } else {
        confirmInput.setCustomValidity('');
      }
    }

    passwordInput.addEventListener('change', validatePasswords);
    confirmInput.addEventListener('input', validatePasswords);
  });
</script>