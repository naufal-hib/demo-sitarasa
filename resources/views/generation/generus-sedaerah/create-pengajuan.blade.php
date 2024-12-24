<x-apps :title="$title">
  <div class="px-2 min-h-screen">
    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="  items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
        <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            Tambah Data Generus
          </h3>
        </div>
        <form id="createForm" method="POST" action="{{  route('generations.store.pengajuan-daerah') }}">
          @csrf
          <input type="hidden" name="jenis_pengajuan" value="Tambah Generus">
          <div class="grid gap-6 mb-6 md:grid-cols-2">
            <div>
              <label for="nama_baru" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama</label>
              <input type="text" id="nama_baru" name="nama_baru" value="{{ old('nama_baru') }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
              <x-input-error :messages="$errors->get('nama_baru')" class="mt-2" />
            </div>
            <div>
              <label for="tanggal_lahir_baru"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal Lahir</label>
              <input type="date" id="tanggal_lahir_baru" name="tanggal_lahir_baru"
                value="{{ old('tanggal_lahir_baru') }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
              <x-input-error :messages="$errors->get('tanggal_lahir_baru')" class="mt-2" />
            </div>

            <div>
              <label for="gender_baru" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenis
                Kelamin</label>
              <select id="gender_baru" name="gender_baru"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Jenis Kelamin</option>
                <option value="L" {{ old('gender_baru') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                <option value="P" {{ old('gender_baru') == 'P' ? 'selected' : '' }}>Perempuan</option>
              </select>
              <x-input-error :messages="$errors->get('gender_baru')" class="mt-2" />
            </div>
            <div>
              <label for="whatsapp" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">No Hp <span
                  class="inline-block relative group ml-1 cursor-pointer">
                  <!-- Ikon informasi lingkaran -->
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor" stroke-width="2">
                    <circle cx="12" cy="12" r="10" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0 0V8m0 4h.01" />
                  </svg>
                  <!-- Tooltip -->
                  <span
                    class="absolute left-full transform translate-x-2 -bottom-8 mb-1 w-48 text-xs text-white bg-gray-800 rounded-md p-2 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                    Masukkan nomor WA pribadi atau orang tua. Gunakan format penulisan dimulai dengan '62', contoh:
                    6281234567890 (10-11 digit setelah '62').
                  </span>
                </span></label>
              <input type="text" id="whatsapp_baru" name="whatsapp_baru" value="{{ old('whatsapp_baru') }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                placeholder="No Hp / WA pribadi atau Orang Tua">
              <x-input-error :messages="$errors->get('whatsapp_baru')" class="mt-2" />
            </div>
            <div>
              <label for="village_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Desa</label>
              <select id="village_id" name="village_baru"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Desa</option>
                @foreach($villages as $village)
                <option value="{{ $village->id }}" {{ old('village_baru') == $village->id ? 'selected' : '' }}>
                  {{ $village->village }}
                </option>
                @endforeach
              </select>
              <x-input-error :messages="$errors->get('village_baru')" class="mt-2" />
            </div>
            <div>
              <label for="group_id"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kelompok</label>
              <select id="group_id" name="group_baru" value=""
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Kelompok</option>
              </select>
              <x-input-error :messages="$errors->get('group_baru')" class="mt-2" />
            </div>
            <div>
              <label for="level_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenjang</label>
              <select id="level_id" name="jenjang_baru"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Jenjang</option>
                @foreach($levels as $level)
                <option value="{{ $level->id }}" {{ old('jenjang_baru') == $level->id ? 'selected' : '' }}>
                  {{ $level->level }}
                </option>
                @endforeach
              </select>
              <x-input-error :messages="$errors->get('jenjang_baru')" class="mt-2" />
            </div>
            <div>
              <label for="status" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Status</label>
              <select id="status" name="status_baru"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Status</option>
                @foreach($statuses as $status)
                <option value="{{ $status->status }}" {{ old('status_baru') == $status->status ? 'selected' : '' }}>
                  {{ $status->status }}
                </option>
                @endforeach
              </select>
              <x-input-error :messages="$errors->get('status_baru')" class="mt-2" />
            </div>
            <div>
              <label for="ket_status_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Keterangan
                Status</label>
              <select id="ket_status_id" name="ket_status_baru" value=""
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Keterangan Status</option>
              </select>
              <x-input-error :messages="$errors->get('ket_status_baru')" class="mt-2" />
            </div>

          </div>
          <x-secondary-tag-a onclick="history.back()" class=" text-sm  sm:w-auto px-5 py-2.5 ">
            Kembali</x-secondary-tag-a>
          <x-primary-button type="submit"
            class="text-white bg-primary-600 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm sm:w-auto px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
            Ajukan Tambah</x-primary-button>

        </form>
      </div>
    </div>
  </div>
</x-apps>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const villageSelect = document.getElementById('village_id');
    const groupSelect = document.getElementById('group_id');
    const statusSelect = document.getElementById('status');
    const ketStatusSelect = document.getElementById('ket_status_id');

    // Capture old values if available
    const oldGroupId = "{{ old('group_baru') }}";
    const oldKetStatusId = "{{ old('ket_status_baru') }}";

    villageSelect.addEventListener('change', function() {
      const villageId = this.value;
      fetch(`/get-groups/${villageId}`)
        .then(response => response.json())
        .then(data => {
          groupSelect.innerHTML = '<option value="">Pilih Kelompok</option>';
          data.forEach(group => {
            const option = document.createElement('option');
            option.value = group.id;
            option.textContent = group.group;

            // Check if the option should be selected based on old value
            if (group.id == oldGroupId) {
              option.selected = true;
            }

            groupSelect.appendChild(option);
          });
        });
    });

    statusSelect.addEventListener('change', function() {
      const status = this.value;
      fetch(`/get-ket-statuses/${status}`)
        .then(response => response.json())
        .then(data => {
          ketStatusSelect.innerHTML = '<option value="">Pilih Keterangan Status</option>';
          Object.entries(data).forEach(([id, ketStatus]) => {
            const option = document.createElement('option');
            option.value = id;
            option.textContent = ketStatus;

            // Check if the option should be selected based on old value
            if (id == oldKetStatusId) {
              option.selected = true;
            }

            ketStatusSelect.appendChild(option);
          });
        });
    });

    // Trigger change events to load options on page load if old values exist
    if (villageSelect.value) {
      villageSelect.dispatchEvent(new Event('change'));
    }
    if (statusSelect.value) {
      statusSelect.dispatchEvent(new Event('change'));
    }
  });
</script>