<div class="space-y-4">
  <!-- Filter Section -->
  <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-4">
    <form id="filterForm" action="{{ route('sedesa.index') }}" method="GET"
      class="grid grid-cols-1 md:grid-cols-4 gap-4 items-end">

      <!-- Search Input -->
      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Cari Generus</label>
        <div class="relative">
          <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
            <svg class="w-4 h-4 text-gray-500 dark:text-gray-400" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
              fill="none" viewBox="0 0 20 20">
              <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="m19 19-4-4m0-7A7 7 0 1 1 1 8a7 7 0 0 1 14 0Z" />
            </svg>
          </div>
          <input type="text" name="search" value="{{ request('search') }}" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                                  focus:ring-blue-500 focus:border-blue-500 block w-full pl-10 p-2.5 
                                  dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 
                                  dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500"
            placeholder="Nama/NIG">
        </div>
      </div>

      <!-- Group Filter -->
      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kelompok</label>
        <select name="group" id="group" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                           focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 
                           dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 
                           dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
          <option value="">Semua Kelompok</option>
          @foreach($groups as $group)
          <option value="{{ $group->id }}" {{ request('group') == $group->id ? 'selected' : '' }}>
            {{ $group->group }}
          </option>
          @endforeach
        </select>
      </div>

      <!-- Level Filter -->
      <div>
        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenjang</label>
        <select name="level" id="level" class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg 
                           focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 
                           dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 
                           dark:text-white dark:focus:ring-blue-500 dark:focus:border-blue-500">
          <option value="">Semua Jenjang</option>
          @foreach($levels as $level)
          <option value="{{ $level->id }}" {{ request('level') == $level->id ? 'selected' : '' }}>
            {{ $level->level }}
          </option>
          @endforeach
        </select>
      </div>

      <!-- Action Buttons -->
      <div class="flex gap-2">
        <x-secondary-tag-a href="{{ route('sedesa.index') }}" class="w-full">
          Reset
        </x-secondary-tag-a>

        <x-primary-tag-a href="{{ route('generations.create.pengajuan-desa') }}"
          class="bg-blue-700 hover:bg-blue-800 w-full">
          <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
            <path d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" />
          </svg>
          Tambah
        </x-primary-tag-a>
      </div>
    </form>
  </div>

  <!-- Generus List -->
  <div class="bg-white dark:bg-gray-800 rounded-lg shadow">
    <div class="divide-y divide-gray-200 dark:divide-gray-700">
      @foreach ($generations as $generation)
      <div class="p-4 hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer transition-colors
                        {{ $loop->even ? 'bg-gray-50 dark:bg-gray-900' : '' }}" data-modal-target="editModal"
        data-modal-toggle="editModal" onclick="loadGenerationData('{{ $generation->uuid }}')">

        <div class="flex items-center justify-between">
          <div>
            <h3 class="font-semibold text-gray-900 dark:text-white">
              {{ $generation->name }}
              <span class="text-sm text-gray-500 dark:text-gray-400">({{ $generation->NIG }})</span>
            </h3>
            <div class="mt-1 text-sm text-gray-600 dark:text-gray-300">
              <span class="mr-2">{{ $generation->group->group }}</span> •
              <span class="mx-2">{{ $generation->level->level }}</span> •
              <span class="ml-2">{{ $generation->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
            </div>
          </div>
          <div class="text-sm text-gray-500 dark:text-gray-400">
            {{ $generation->age }} Tahun
          </div>
        </div>
      </div>
      @endforeach
    </div>

    <!-- Pagination -->
    <div class="p-4">
      {{ $generations->appends(request()->except('page'))->links() }}
    </div>
  </div>
</div>

<!-- Edit Modal -->
@include('generation.generus-sedesa.partials.edit-modal')