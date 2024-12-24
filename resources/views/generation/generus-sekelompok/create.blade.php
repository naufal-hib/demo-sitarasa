<x-apps :title="$title">
  <div class="px-2 min-h-screen">

    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="  items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
        <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            Edit Data {{ $generation->gender == 'L' ? 'Mas' : 'Mba' }} {{ $generation->name }}
          </h3>
        </div>

        <form method="POST" action="{{ route('sekelompok.store', $generation->uuid) }}">
          <input type="hidden" name="generation_id" value="{{ $generation->id }}">
          @csrf
          <div class="grid gap-6 mb-6 md:grid-cols-2">
            <div class="mb-6">
              <label for="jenis_pengajuan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Jenis Pengajuan
              </label>
              <select id="jenis_pengajuan" name="jenis_pengajuan"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Jenis Pengajuan</option>
                <option value="Edit Data Generus">Edit Data Generus</option>
                <option value="Naik Kelas">Naik Kelas</option>
                <option value="Pindah Sambung">Pindah Sambung</option>
              </select>
            </div>
            <div id="form-edit-data" class="hidden">
              <div>
                <label for="nama_baru" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama</label>
                <input type="text" id="nama_baru" name="nama_baru" value="{{ old('name', $generation->name) }}"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                  required>
              </div>
              <div>
                <label for="tanggal_lahir_baru"
                  class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal
                  Lahir</label>
                <input type="date" id="tanggal_lahir_baru" name="tanggal_lahir_baru"
                  value="{{ old('born_date', $generation->born_date ? $generation->born_date->format('Y-m-d') : '') }}"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                  required>
              </div>
              <div>
                <label for="gender_baru" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenis
                  Kelamin</label>
                <select id="gender_baru" name="gender_baru"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                  required>
                  <option value="L" {{ old('gender', $generation->gender) == 'L' ? 'selected' : '' }}>Laki-laki</option>
                  <option value="P" {{ old('gender', $generation->gender) == 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
              </div>
              <div>
                <label for="whatsapp" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">No Hp <span
                    class="inline-block relative group ml-1 cursor-pointer">
                    <!-- Ikon informasi lingkaran -->
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-400" fill="none"
                      viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                      <circle cx="12" cy="12" r="10" />
                      <path stroke-linecap="round" stroke-linejoin="round" d="M12 16v-4m0 0V8m0 4h.01" />
                    </svg>
                    <!-- Tooltip -->
                    <span
                      class="absolute left-full transform translate-x-2 -bottom-8 mb-1 w-48 text-xs text-white bg-gray-800 rounded-md p-2 opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                      Format Penulisan "62" 62893834789873, No WA pribadi atau Orang Tua
                    </span>
                  </span></label>
                <input type="text" id="whatsapp_baru" name="whatsapp_baru"
                  value="{{ old('whatsapp', $generation->whatsapp) }}"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                  placeholder="No Hp / WA pribadi atau Orang Tua">
                <x-input-error :messages="$errors->get('whatsapp_baru')" class="mt-2" />
              </div>
            </div>
            <div id="form-pindah-sambung" class="hidden">
              <div>
                <label for="village_id"
                  class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Desa</label>
                <select id="village_id" name="village_baru"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                  required>
                  @foreach($villages as $village)
                  <option value="{{ $village->id }}"
                    {{ old('village_id', $generation->village_id) == $village->id ? 'selected' : '' }}>
                    {{ $village->village }}
                  </option>
                  @endforeach
                </select>
              </div>
              <div>
                <label for="group_id"
                  class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kelompok</label>
                <select id="group_id" name="group_baru"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                  required>
                  @foreach($groups as $group)
                  <option value="{{ $group->id }}"
                    {{ old('group_id', $generation->group_id) == $group->id ? 'selected' : '' }}>
                    {{ $group->group }}
                  </option>
                  @endforeach
                </select>
              </div>
            </div>
            <div id="form-naik-kelas" class="hidden">
              <div>
                <label for="jenjang_baru"
                  class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenjang</label>
                <select id="jenjang_baru" name="jenjang_baru"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                  required>
                  @foreach($levels as $level)
                  <option value="{{ $level->id }}"
                    {{ old('level_id', $generation->level_id) == $level->id ? 'selected' : '' }}>
                    {{ $level->level }}
                  </option>
                  @endforeach
                </select>
              </div>
              <div>
                <label for="status" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Status</label>
                <select id="status" name="status_baru"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                  required>
                  @foreach($statuses as $status)
                  <option value="{{ $status->status }}"
                    {{ old('status', $generation->status) == $status->status ? 'selected' : '' }}>
                    {{ $status->status }}
                  </option>
                  @endforeach
                </select>
              </div>
              <div>
                <label for="ket_status_id"
                  class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Keterangan
                  Status</label>
                <select id="ket_status_id" name="ket_status_baru"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                  required>
                  <option value="">Pilih Keterangan Status</option>
                </select>
              </div>
            </div>


          </div>
          <x-secondary-tag-a onclick="history.back()">
            Kembali</x-secondary-tag-a>
          <x-primary-button type="submit">
            Ajukan Perubahan</x-primary-button>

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

    // Fungsi untuk memuat keterangan status
    function loadKetStatuses(status) {
      fetch(`/get-ket-statuses/${status}`)
        .then(response => response.json())
        .then(data => {
          ketStatusSelect.innerHTML = '<option value="">Pilih Keterangan Status</option>';
          Object.entries(data).forEach(([id, ketStatus]) => {
            const option = document.createElement('option');
            option.value = id;
            option.textContent = ketStatus;
            if (id == '{{ $generation->status_id }}') {
              option.selected = true;
            }
            ketStatusSelect.appendChild(option);
          });
        });
    }

    // Load keterangan status saat halaman dimuat
    if (statusSelect.value) {
      loadKetStatuses(statusSelect.value);
    }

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
            if (group.id == '{{ $generation->group_id }}') {
              option.selected = true;
            }
            groupSelect.appendChild(option);
          });
        });
    });

    statusSelect.addEventListener('change', function() {
      loadKetStatuses(this.value);
    });

    document.getElementById('editForm').addEventListener('submit', function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      fetch('/generations', {
          method: 'POST',
          body: formData,
          headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
            'Accept': 'application/json'
          }
        })
        .then(response => response.json())
        .then(data => {
          if (data.success) {
            Swal.fire({
              title: 'Success!',
              text: 'Data berhasil disimpan',
              icon: 'success',
              confirmButtonText: 'OK'
            }).then(() => {
              location.reload(); // reload halaman setelah OK
            });
          } else {
            Swal.fire({
              title: 'Error!',
              text: data.message || 'Gagal menyimpan data',
              icon: 'error',
              confirmButtonText: 'OK'
            });
          }
        })
        .catch(error => {
          console.error('Error:', error);
          Swal.fire({
            title: 'Error!',
            text: 'Terjadi kesalahan pada server',
            icon: 'error',
            confirmButtonText: 'OK'
          });
        });
    });


  });
</script>


<script>
  document.getElementById('jenis_pengajuan').addEventListener('change', function() {
    let selected = this.value;
    document.getElementById('form-edit-data').classList.toggle('hidden', selected !== 'Edit Data Generus');
    document.getElementById('form-naik-kelas').classList.toggle('hidden', selected !== 'Naik Kelas');
    document.getElementById('form-pindah-sambung').classList.toggle('hidden', selected !== 'Pindah Sambung');
  });
</script>

<script>
  var selectedStatus = "{{ $selectedStatus }}";
</script>