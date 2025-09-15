<x-apps :title="$title">
  <div class="px-2 min-h-screen">
    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="  items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
        <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            Tambah Kegiatan Desa
          </h3>
        </div>
        <form action="{{ route('kegiatan-desa.store') }}" method="post" id="createForm">
          @csrf
          <div class="grid gap-6 mb-6 md:grid-cols-1">
            <input type="text" name="level" value="desa" hidden>

            <!-- Modified Village Selection -->
            @php
            $user = Auth::user();
            $isAdminDesa = $user->roles->pluck('name')->contains('admindesa');
            $isSuperAdmin = $user->roles->pluck('name')->contains('superadmin');
            @endphp

            <div>
              <label for="village_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Desa</label>
              @if($isAdminDesa && !$isSuperAdmin)
              <!-- For Admin Desa: Show readonly input with their village -->
              <input type="hidden" name="village_id" value="{{ $user->village_id }}">
              <input type="text"
                class="bg-gray-100 border border-gray-300 text-gray-900 text-sm rounded-lg block w-full p-2.5 dark:bg-gray-600 dark:border-gray-600 dark:text-gray-300 cursor-not-allowed"
                value="{{ $user->village->village }}" readonly disabled>
              <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                <i class="fas fa-info-circle"></i> Desa otomatis sesuai dengan desa Anda
              </p>
              @else
              <!-- For Superadmin: Show dropdown -->
              <select id="village_id" name="village_id"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Desa</option>
                @foreach($villages as $village)
                <option value="{{ $village->id }}">{{ $village->village }}</option>
                @endforeach
              </select>
              @endif
            </div>

            <div>
              <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama
                Kegiatan</label>
              <input type="text" id="name" name="name"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
              <x-input-error :messages="$errors->get('name')" class="mt-2" />
            </div>
            <div>
              <label for="description" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Deskripsi
                <small>(optional)</small></label>
              <input type="text" id="description" name="description" rows="4"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"></input>
            </div>
            <x-input-error :messages="$errors->get('description')" class="mt-2" />


          </div>
          <x-secondary-tag-a href="/attendance/kegiatan-desa" class="py-3">
            Kembali</x-secondary-tag-a>
          <x-primary-button type="submit" class="py-3 ml-2">
            Simpan</x-primary-button>

        </form>
      </div>
    </div>
  </div>
</x-apps>