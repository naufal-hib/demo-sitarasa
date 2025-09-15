<x-apps :title="$title">
  <div class="px-2 min-h-screen">

    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="  items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
        <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            Edit Data {{ $generation->gender == 'L' ? 'Mas' : 'Mba' }} {{ $generation->name }}
          </h3>
        </div>

        <form method="POST" action="{{ route('sedesa.store', $generation->uuid) }}">
          <input type="hidden" name="generation_id" value="{{ $generation->id }}">
          <input type="hidden" name="return_tab" value="{{ $queryParams['tab'] ?? 'database' }}">
          <input type="hidden" name="return_search" value="{{ $queryParams['search'] ?? '' }}">
          <input type="hidden" name="return_group" value="{{ $queryParams['group'] ?? '' }}">
          <input type="hidden" name="return_level" value="{{ $queryParams['level'] ?? '' }}">
          <input type="hidden" name="return_page" value="{{ $queryParams['page'] ?? '' }}">

          @csrf

          <!-- Display Validation Errors -->
          @if ($errors->any())
          <div class="bg-red-50 dark:bg-red-900 border border-red-200 dark:border-red-700 rounded-lg p-4 mb-6">
            <div class="flex">
              <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-red-400" viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd"
                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z"
                    clip-rule="evenodd" />
                </svg>
              </div>
              <div class="ml-3">
                <h3 class="text-sm font-medium text-red-800 dark:text-red-200">
                  Terjadi kesalahan pada form:
                </h3>
                <div class="mt-2 text-sm text-red-700 dark:text-red-300">
                  <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                  </ul>
                </div>
              </div>
            </div>
          </div>
          @endif

          <div class="grid gap-6 mb-6 md:grid-cols-2">
            <div class="mb-6">
              <label for="jenis_pengajuan" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                Jenis Pengajuan
              </label>
              <select id="jenis_pengajuan" name="jenis_pengajuan"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Jenis Pengajuan</option>
                <option value="Edit Data Generus" {{ old('jenis_pengajuan') == 'Edit Data Generus' ? 'selected' : '' }}>
                  Edit Data Generus</option>
                <option value="Naik Kelas" {{ old('jenis_pengajuan') == 'Naik Kelas' ? 'selected' : '' }}>Naik Kelas
                </option>
                <option value="Pindah Sambung" {{ old('jenis_pengajuan') == 'Pindah Sambung' ? 'selected' : '' }}>Pindah
                  Sambung</option>
                <option value="Hapus Generus" {{ old('jenis_pengajuan') == 'Hapus Generus' ? 'selected' : '' }}>Hapus
                  Generus</option>
              </select>
              @error('jenis_pengajuan')
              <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
              @enderror
            </div>

            <!-- FORM EDIT DATA -->
            <div id="form-edit-data" class="hidden">
              <div>
                <label for="nama_baru" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama</label>
                <input type="text" id="nama_baru" name="nama_baru" value="{{ old('nama_baru', $generation->name) }}"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                @error('nama_baru')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label for="tanggal_lahir_baru"
                  class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir_baru" name="tanggal_lahir_baru"
                  value="{{ old('tanggal_lahir_baru', $generation->born_date ? $generation->born_date->format('Y-m-d') : '') }}"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                @error('tanggal_lahir_baru')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label for="gender_baru" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenis
                  Kelamin</label>
                <select id="gender_baru" name="gender_baru"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                  <option value="">Pilih Jenis Kelamin</option>
                  <option value="L" {{ old('gender_baru', $generation->gender) == 'L' ? 'selected' : '' }}>Laki-laki
                  </option>
                  <option value="P" {{ old('gender_baru', $generation->gender) == 'P' ? 'selected' : '' }}>Perempuan
                  </option>
                </select>
                @error('gender_baru')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label for="whatsapp_baru" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                  Nomor WhatsApp <span class="text-sm text-gray-500">(Opsional)</span>
                </label>
                <input type="text" id="whatsapp_baru" name="whatsapp_baru"
                  value="{{ old('whatsapp_baru', $generation->whatsapp) }}" placeholder="628xxxxxxxxxx"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                <p class="mt-1 text-sm text-gray-500">Format: 628xxxxxxxxxx (diawali 62)</p>
                @error('whatsapp_baru')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <!-- FORM NAIK KELAS -->
            <div id="form-naik-kelas" class="hidden">
              <div>
                <label for="jenjang_baru" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenjang
                  Baru</label>
                <select id="jenjang_baru" name="jenjang_baru"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                  @foreach($levels as $level)
                  <option value="{{ $level->id }}"
                    {{ old('jenjang_baru', $generation->level_id) == $level->id ? 'selected' : '' }}>{{ $level->level }}
                  </option>
                  @endforeach
                </select>
                @error('jenjang_baru')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label for="status_baru" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Status
                  Baru</label>
                <select id="status_baru" name="status_baru"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                  @foreach($statuses as $status)
                  <option value="{{ $status->status }}"
                    {{ old('status_baru', $selectedStatus ?? '') == $status->status ? 'selected' : '' }}>
                    {{ $status->status }}
                  </option>
                  @endforeach
                </select>
                @error('status_baru')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label for="ket_status_baru"
                  class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Keterangan Status Baru</label>
                <select id="ket_status_baru" name="ket_status_baru"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                  <option value="">Pilih Keterangan Status</option>
                  <!-- Will be filled by JavaScript based on status_baru selection -->
                </select>
                @error('ket_status_baru')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <!-- FORM PINDAH SAMBUNG -->
            <div id="form-pindah-sambung" class="hidden">
              <div>
                <label for="village_baru" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Desa
                  Baru</label>
                <select id="village_baru" name="village_baru"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                  @foreach($villages as $village)
                  <option value="{{ $village->id }}"
                    {{ old('village_baru', $generation->village_id) == $village->id ? 'selected' : '' }}>
                    {{ $village->village }}
                  </option>
                  @endforeach
                </select>
                @error('village_baru')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
              </div>
              <div>
                <label for="group_baru" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kelompok
                  Baru</label>
                <select id="group_baru" name="group_baru"
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
                  @foreach($groups as $group)
                  <option value="{{ $group->id }}"
                    {{ old('group_baru', $generation->group_id) == $group->id ? 'selected' : '' }}>{{ $group->group }}
                  </option>
                  @endforeach
                </select>
                @error('group_baru')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <!-- FORM HAPUS GENERUS (BARU) -->
            <div id="form-hapus-generus" class="hidden">
              <div class="col-span-2">
                <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                  Alasan Penghapusan
                </label>
                <div class="grid grid-cols-1 gap-4">
                  <div class="flex items-center">
                    <input id="hapus-menikah" type="radio" name="alasan_hapus" value="menikah"
                      {{ old('alasan_hapus') == 'menikah' ? 'checked' : '' }} disabled
                      class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="hapus-menikah" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                      Generus Sudah Menikah
                    </label>
                  </div>
                  <div class="flex items-center">
                    <input id="hapus-pindah" type="radio" name="alasan_hapus" value="pindah_daerah_lain"
                      {{ old('alasan_hapus') == 'pindah_daerah_lain' ? 'checked' : '' }} disabled
                      class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="hapus-pindah" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                      Generus Pindah Sambung Ke Daerah Lain
                    </label>
                  </div>
                  <div class="flex items-center">
                    <input id="hapus-lainnya" type="radio" name="alasan_hapus" value="lainnya"
                      {{ old('alasan_hapus') == 'lainnya' ? 'checked' : '' }} disabled
                      class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                    <label for="hapus-lainnya" class="ml-2 text-sm font-medium text-gray-900 dark:text-gray-300">
                      Alasan Lainnya
                    </label>
                  </div>
                </div>
                @error('alasan_hapus')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
              </div>

              <div id="detail-alasan-hapus" class="col-span-2 hidden">
                <label for="alasan_hapus_detail" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                  Detail Alasan Penghapusan
                </label>
                <textarea id="alasan_hapus_detail" name="alasan_hapus_detail" rows="3" disabled
                  placeholder="Jelaskan alasan penghapusan..."
                  class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">{{ old('alasan_hapus_detail') }}</textarea>
                @error('alasan_hapus_detail')
                <p class="mt-2 text-sm text-red-600 dark:text-red-500">{{ $message }}</p>
                @enderror
              </div>

              <div class="col-span-2">
                <div class="p-4 mb-4 text-sm text-red-800 rounded-lg bg-red-50 dark:bg-gray-800 dark:text-red-400"
                  role="alert">
                  <span class="font-medium">Perhatian!</span> Pengajuan penghapusan ini akan mengirim data ke Superadmin
                  untuk disetujui.
                  Setelah disetujui, data generus akan dihapus dari sistem utama dan dipindahkan ke history penghapusan.
                </div>
              </div>
            </div>
          </div>

          <div class="flex items-center space-x-4">
            <button type="submit"
              class="text-white bg-primary-700 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
              Ajukan Perubahan
            </button>
            <a href="{{ route('sedesa.index') }}"
              class="text-red-600 inline-flex items-center hover:text-white border border-red-600 hover:bg-red-600 focus:ring-4 focus:outline-none focus:ring-red-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:border-red-500 dark:text-red-500 dark:hover:text-white dark:hover:bg-red-600 dark:focus:ring-red-900">
              Batal
            </a>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      const jenisPengajuan = document.getElementById('jenis_pengajuan');
      const formEditData = document.getElementById('form-edit-data');
      const formNaikKelas = document.getElementById('form-naik-kelas');
      const formPindahSambung = document.getElementById('form-pindah-sambung');
      const formHapusGenerus = document.getElementById('form-hapus-generus');
      const statusBaru = document.getElementById('status_baru');
      const ketStatusBaru = document.getElementById('ket_status_baru');
      const villageBaru = document.getElementById('village_baru');
      const groupBaru = document.getElementById('group_baru');

      const alasanHapusRadios = document.querySelectorAll('input[name="alasan_hapus"]');
      const detailAlasanHapus = document.getElementById('detail-alasan-hapus');

      // Pre-selected values dari server
      const selectedStatus = "{{ old('status_baru', $selectedStatus ?? '') }}";
      const selectedKetStatus = "{{ old('ket_status_baru', $generation->status_id ?? '') }}";
      const selectedVillageId = "{{ old('village_baru', $generation->village_id) }}";
      const selectedGroupId = "{{ old('group_baru', $generation->group_id) }}";

      // Jenis pengajuan change handler
      jenisPengajuan.addEventListener('change', function() {
        // Hide all forms
        formEditData.classList.add('hidden');
        formNaikKelas.classList.add('hidden');
        formPindahSambung.classList.add('hidden');
        formHapusGenerus.classList.add('hidden');

        // Clear and disable alasan hapus fields when not Hapus Generus
        if (this.value !== 'Hapus Generus') {
          alasanHapusRadios.forEach(radio => {
            radio.checked = false;
            radio.disabled = true;
          });
          const detailField = document.getElementById('alasan_hapus_detail');
          detailField.value = '';
          detailField.disabled = true;
          detailAlasanHapus.classList.add('hidden');
        }

        const selectedValue = this.value;
        if (selectedValue === 'Edit Data Generus') {
          formEditData.classList.remove('hidden');
        } else if (selectedValue === 'Naik Kelas') {
          formNaikKelas.classList.remove('hidden');
          // Load keterangan status jika ada status terpilih
          if (selectedStatus) {
            loadKetStatuses(selectedStatus, selectedKetStatus);
          }
        } else if (selectedValue === 'Pindah Sambung') {
          formPindahSambung.classList.remove('hidden');
          // Load groups jika ada village terpilih
          if (selectedVillageId) {
            loadGroups(selectedVillageId, selectedGroupId);
          }
        } else if (selectedValue === 'Hapus Generus') {
          formHapusGenerus.classList.remove('hidden');
          // Enable alasan hapus fields
          alasanHapusRadios.forEach(radio => {
            radio.disabled = false;
          });
        }
      });

      // Status change handler  
      statusBaru.addEventListener('change', function() {
        const selectedStatus = this.value;
        if (selectedStatus) {
          loadKetStatuses(selectedStatus);
        } else {
          ketStatusBaru.innerHTML = '<option value="">Pilih Keterangan Status</option>';
        }
      });

      // Village change handler
      villageBaru.addEventListener('change', function() {
        const villageId = this.value;
        if (villageId) {
          loadGroups(villageId);
        } else {
          groupBaru.innerHTML = '<option value="">Pilih Kelompok Baru</option>';
        }
      });

      // Alasan hapus change handler
      alasanHapusRadios.forEach(radio => {
        radio.addEventListener('change', function() {
          const detailField = document.getElementById('alasan_hapus_detail');
          if (this.value === 'lainnya') {
            detailAlasanHapus.classList.remove('hidden');
            detailField.disabled = false;
          } else {
            detailAlasanHapus.classList.add('hidden');
            detailField.disabled = true;
            detailField.value = ''; // Clear value when not needed
          }
        });
      });

      // Function untuk load keterangan statuses
      function loadKetStatuses(statusValue, selectedKetStatusId = null) {
        fetch(`/get-ket-statuses/${encodeURIComponent(statusValue)}`)
          .then(response => {
            if (!response.ok) {
              throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
          })
          .then(data => {
            ketStatusBaru.innerHTML = '<option value="">Pilih Keterangan Status</option>';
            // API return format: {id: ket_status}
            Object.entries(data).forEach(([id, ketStatus]) => {
              const selected = selectedKetStatusId && selectedKetStatusId == id ? 'selected' : '';
              ketStatusBaru.innerHTML += `<option value="${id}" ${selected}>${ketStatus}</option>`;
            });
          })
          .catch(error => {
            console.error('Error loading keterangan status:', error);
            ketStatusBaru.innerHTML = '<option value="">Error loading data</option>';
          });
      }

      // Function untuk load groups
      function loadGroups(villageId, selectedGroupId = null) {
        fetch(`/get-groups/${villageId}`)
          .then(response => {
            if (!response.ok) {
              throw new Error(`HTTP error! status: ${response.status}`);
            }
            return response.json();
          })
          .then(data => {
            groupBaru.innerHTML = '<option value="">Pilih Kelompok Baru</option>';
            data.forEach(group => {
              const selected = selectedGroupId && selectedGroupId == group.id ? 'selected' : '';
              groupBaru.innerHTML += `<option value="${group.id}" ${selected}>${group.group}</option>`;
            });
          })
          .catch(error => {
            console.error('Error loading groups:', error);
            groupBaru.innerHTML = '<option value="">Error loading data</option>';
          });
      }

      // Trigger initial form display jika ada old input jenis pengajuan
      const oldJenisPengajuan = '{{ old("jenis_pengajuan") }}';
      const oldAlasanHapus = '{{ old("alasan_hapus") }}';

      if (oldJenisPengajuan) {
        jenisPengajuan.value = oldJenisPengajuan;
        jenisPengajuan.dispatchEvent(new Event('change'));
      }

      if (oldAlasanHapus) {
        const radioButton = document.querySelector(`input[name="alasan_hapus"][value="${oldAlasanHapus}"]`);
        if (radioButton) {
          radioButton.checked = true;
          radioButton.dispatchEvent(new Event('change'));
        }
      }

      // Form submit handler untuk enable field yang relevan
      const form = document.querySelector('form');
      form.addEventListener('submit', function(e) {
        const jenisPengajuanValue = jenisPengajuan.value;

        // Enable field yang relevan berdasarkan jenis pengajuan
        if (jenisPengajuanValue === 'Hapus Generus') {
          // Enable semua field alasan hapus
          const alasanHapusFields = form.querySelectorAll('input[name="alasan_hapus"]');
          const detailField = document.getElementById('alasan_hapus_detail');

          alasanHapusFields.forEach(field => {
            field.disabled = false;
          });

          // Hanya enable textarea detail jika alasan = 'lainnya'
          const selectedAlasan = form.querySelector('input[name="alasan_hapus"]:checked');
          if (selectedAlasan && selectedAlasan.value === 'lainnya') {
            detailField.disabled = false;
          }
        } else if (jenisPengajuanValue === 'Edit Data Generus') {
          // Enable edit data fields
          const editFields = form.querySelectorAll(
            'input[name="nama_baru"], input[name="gender_baru"], input[name="tanggal_lahir_baru"], input[name="whatsapp_baru"]'
          );
          editFields.forEach(field => {
            field.disabled = false;
          });
        } else if (jenisPengajuanValue === 'Naik Kelas') {
          // Enable naik kelas fields
          const naikKelasFields = form.querySelectorAll(
            'select[name="jenjang_baru"], select[name="status_baru"], select[name="ket_status_baru"]');
          naikKelasFields.forEach(field => {
            field.disabled = false;
          });
        } else if (jenisPengajuanValue === 'Pindah Sambung') {
          // Enable pindah sambung fields
          const pindahSambungFields = form.querySelectorAll(
            'select[name="village_baru"], select[name="group_baru"]');
          pindahSambungFields.forEach(field => {
            field.disabled = false;
          });
        }
      });
    });
  </script>
</x-apps>