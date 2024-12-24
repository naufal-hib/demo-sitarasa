<x-apps>
  <div class="px-2 min-h-screen">
    <div class="flex flex-row items-center justify-between">
      <div class="mr-4">
        <h2 class="text-2xl font-bold mb-4 text-gray-900 dark:text-gray-100">
          Users Management
        </h2>
      </div>
    </div>

    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
        <!-- Search by Name -->
        <div class="w-full md:w-1/4">
          <input type="text" id="search-name" placeholder="Search by name..."
            class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
        </div>

        <!-- Filter by Village -->
        <div class="w-full md:w-1/4">
          <select id="village-filter"
            class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <option value="">All Villages</option>
            @foreach($villages as $village)
            <option value="{{ $village->id }}">{{ $village->village }}</option>
            @endforeach
          </select>
        </div>

        <!-- Filter by Group -->
        <div class="w-full md:w-1/4">
          <select id="group-filter"
            class="w-full px-3 py-2 border rounded-md focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
            <option value="">All Groups</option>
            @foreach($groups as $group)
            <option value="{{ $group->id }}" data-village="{{ $group->village_id }}">
              {{ $group->group }}
            </option>
            @endforeach
          </select>
        </div>

        <!-- Add User Button -->
        <div class="w-full md:w-auto flex justify-end">
          <x-primary-tag-a href="{{ route('users.create') }}"
            class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-white bg-blue-600 border border-transparent rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors duration-200">
            <svg class="h-4 w-4 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path clip-rule="evenodd" fill-rule="evenodd"
                d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
            </svg>
            Tambah User
          </x-primary-tag-a>
        </div>
      </div>

      @if(session('success'))
      <div class="p-4 mb-4 text-sm text-green-800 rounded-lg bg-green-50 dark:bg-gray-800 dark:text-green-400"
        role="alert">
        {{ session('success') }}
      </div>
      @endif

      <!-- Mobile View -->
      <div class="block lg:hidden">
        @foreach($users as $user)
        <div class="bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 p-4 user-row"
          data-village="{{ $user->village_id }}" data-group="{{ $user->group_id }}"
          data-name="{{ strtolower($user->name) }}">
          <div class="flex justify-between items-start mb-2">
            <div>
              <p class="text-sm font-medium text-gray-900 dark:text-white">{{ $user->name }}</p>
              <p class="text-xs text-gray-500 dark:text-gray-400">Username: {{ $user->username }}</p>
              <p class="text-xs text-gray-500 dark:text-gray-400">Email: {{ $user->email }}</p>
              <p class="text-xs text-gray-500 dark:text-gray-400">Village: {{ $user->village->village }}</p>
              <p class="text-xs text-gray-500 dark:text-gray-400">Group: {{ $user->group->group }}</p>
              <div class="mt-2">
                @foreach($user->roles as $role)
                <span class="px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">
                  {{ $role->display_name }}
                </span>
                @endforeach
              </div>
            </div>
          </div>

          <div class="flex flex-col-3 space-x-2">
            <x-primary-tag-a href="{{ route('users.edit', $user) }}"
              class="w-full text-center rounded-lg flex items-center justify-center">
              <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 -ml-0.5" viewBox="0 0 20 20"
                fill="currentColor">
                <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                <path fill-rule="evenodd"
                  d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                  clip-rule="evenodd" />
              </svg>
              Edit
            </x-primary-tag-a>

            <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline">
              @csrf
              @method('DELETE')
              <button type="submit" onclick="return confirm('Are you sure you want to delete this user?')"
                class="flex items-center text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-2 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900 justify-center">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 -ml-0.5" viewBox="0 0 20 20"
                  fill="currentColor">
                  <path fill-rule="evenodd"
                    d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                    clip-rule="evenodd" />
                </svg>
                Delete
              </button>
            </form>
          </div>
        </div>
        @endforeach
      </div>

      <!-- Desktop View -->
      <div class="hidden lg:block">
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
              <tr>
                <th scope="col" class="px-4 py-3">Name</th>
                <th scope="col" class="px-4 py-3">Username</th>
                <th scope="col" class="px-4 py-3">Email</th>
                <th scope="col" class="px-4 py-3">Village</th>
                <th scope="col" class="px-4 py-3">Group</th>
                <th scope="col" class="px-4 py-3">Roles</th>
                <th scope="col" class="px-4 py-3 text-right">Actions</th>
              </tr>
            </thead>
            <tbody>
              @foreach($users as $user)
              <tr class="border-b dark:border-gray-700 user-row" data-village="{{ $user->village_id }}"
                data-group="{{ $user->group_id }}" data-name="{{ strtolower($user->name) }}">
                <td class="px-4 py-3">{{ $user->name }}</td>
                <td class="px-4 py-3">{{ $user->username }}</td>
                <td class="px-4 py-3">{{ $user->email }}</td>
                <td class="px-4 py-3">{{ $user->village->village }}</td>
                <td class="px-4 py-3">{{ $user->group->group }}</td>
                <td class="px-4 py-3">
                  @foreach($user->roles as $role)
                  <span class="px-2 py-1 text-xs font-semibold text-blue-800 bg-blue-100 rounded-full">
                    {{ $role->display_name }}
                  </span>
                  @endforeach
                </td>
                <td class="px-4 py-3 flex items-center justify-end">
                  <x-primary-tag-a href="{{ route('users.edit', $user) }}" class="mr-2">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                      <path fill-rule="evenodd"
                        d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                        clip-rule="evenodd" />
                    </svg>
                  </x-primary-tag-a>

                  <form action="{{ route('users.destroy', $user) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Are you sure you want to delete this user?')"
                      class="text-red-700 hover:text-white border border-red-700 hover:bg-red-800 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm p-2 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                          d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                          clip-rule="evenodd" />
                      </svg>
                    </button>
                  </form>
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <div class="p-4">
        {{ $users->links() }}
      </div>
    </div>
  </div>
</x-apps>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const villageFilter = document.getElementById('village-filter');
    const groupFilter = document.getElementById('group-filter');
    const searchName = document.getElementById('search-name');
    const groupOptions = Array.from(groupFilter.options);

    // Function to update group options based on selected village
    function updateGroupOptions() {
      const selectedVillage = villageFilter.value;

      // Reset group filter
      groupFilter.innerHTML = '<option value="">All Groups</option>';

      // Filter and add relevant group options
      groupOptions.forEach(option => {
        if (!selectedVillage || option.dataset.village === selectedVillage) {
          groupFilter.appendChild(option.cloneNode(true));
        }
      });
    }

    // Function to filter users
    function filterUsers() {
      const nameFilter = searchName.value.toLowerCase();
      const selectedVillage = villageFilter.value;
      const selectedGroup = groupFilter.value;

      document.querySelectorAll('.user-row').forEach(row => {
        const name = row.dataset.name;
        const village = row.dataset.village;
        const group = row.dataset.group;

        const nameMatch = name.includes(nameFilter);
        const villageMatch = !selectedVillage || village === selectedVillage;
        const groupMatch = !selectedGroup || group === selectedGroup;

        if (nameMatch && villageMatch && groupMatch) {
          row.style.display = '';
        } else {
          row.style.display = 'none';
        }
      });
    }

    // Add event listeners
    villageFilter.addEventListener('change', function() {
      updateGroupOptions();
      filterUsers();
    });

    groupFilter.addEventListener('change', filterUsers);
    searchName.addEventListener('input', filterUsers);

    // Initial setup
    updateGroupOptions();
  });
</script>