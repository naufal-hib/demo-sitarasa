<x-apps :title="$title">
  <div class="px-2 min-h-screen">
    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <div class="  items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
        <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
            Tambah Data Generus
          </h3>
        </div>

        <form id="createForm">
          @csrf
          <div class="grid gap-6 mb-6 md:grid-cols-2">
            <div>
              <label for="name" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Nama</label>
              <input type="text" id="name" name="name"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                placeholder="Nama Lengkap Generus" required>
            </div>
            <div>
              <label for="born_date" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Tanggal
                Lahir</label>
              <input type="date" id="born_date" name="born_date"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
            </div>
            <div>
              <label for="gender" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenis
                Kelamin</label>
              <select id="gender" name="gender"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Jenis Kelamin</option>
                <option value="L">Laki-laki</option>
                <option value="P">Perempuan</option>
              </select>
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
                    Format Penulisan "62" 62893834789873, No WA pribadi atau Orang Tua
                  </span>
                </span></label>
              <input type="text" id="whatsapp" name="whatsapp"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                placeholder="No Hp / WA pribadi atau Orang Tua">
              <x-input-error :messages="$errors->get('whatsapp')" class="mt-2" />
            </div>
            <div>
              <label for="village_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Desa</label>
              <select id="village_id" name="village_id"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Desa</option>
                @foreach($villages as $village)
                <option value="{{ $village->id }}">{{ $village->village }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label for="group_id"
                class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Kelompok</label>
              <select id="group_id" name="group_id"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Kelompok</option>
              </select>
            </div>
            <div>
              <label for="level_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Jenjang</label>
              <select id="level_id" name="level_id"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Jenjang</option>
                @foreach($levels as $level)
                <option value="{{ $level->id }}">{{ $level->level }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label for="status" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Status</label>
              <select id="status" name="status"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Status</option>
                @foreach($statuses as $status)
                <option value="{{ $status->status }}">{{ $status->status }}</option>
                @endforeach
              </select>
            </div>
            <div>
              <label for="ket_status_id" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Keterangan
                Status</label>
              <select id="ket_status_id" name="status_id"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500"
                required>
                <option value="">Pilih Keterangan Status</option>
              </select>
            </div>

          </div>
          <x-secondary-tag-a href="/generations"
            class="text-primary bg-primary-200 hover:bg-primary-400 hover:text-white focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm  sm:w-auto px-5 py-2.5 text-center">
            Kembali</x-secondary-tag-a>
          <x-primary-button type="submit"
            class="text-white bg-primary-600 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm sm:w-auto px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
            Simpan</x-primary-button>

        </form>
      </div>
    </div>
    <!-- Tambahkan di bagian import section -->
    <div id="import-tab" class="tab-content p-4">
      <div class="flex justify-between items-center pb-4 mb-4 rounded-t border-b sm:mb-5 dark:border-gray-600">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
          Import Data Generus
        </h3>
      </div>
      <div class="mb-4">
        <a href="{{ route('generations.download-template') }}" class="text-blue-600 hover:underline">
          Download Template Excel
        </a>
      </div>
      <form id="importForm" enctype="multipart/form-data">
        @csrf
        <div class="flex items-center space-x-4">
          <input type="file" name="file" id="importFile" accept=".csv,.txt"
            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">
          <button type="submit"
            class="text-white bg-primary-600 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
            Impor
          </button>
        </div>
        <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">
          Unggah file CSV dengan format:
          nama;tanggal_lahir;jenis_kelamin;desa;kelompok;jenjang;status;keterangan_status;no_hp
        </p>
      </form>
    </div>
  </div>

  <!-- Modal untuk menampilkan hasil impor -->
  <div id="importResultModal" class="hidden fixed inset-0 z-50 overflow-y-auto">
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center">
      <div class="fixed inset-0 transition-opacity" aria-hidden="true">
        <div class="absolute inset-0 bg-gray-500 opacity-75"></div>
      </div>
      <div
        class="inline-block align-bottom bg-white rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-lg sm:w-full">
        <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
          <h3 class="text-lg leading-6 font-medium text-gray-900" id="importResultTitle"></h3>
          <div class="mt-2" id="importResultContent"></div>
        </div>
        <div class="bg-gray-50 px-4 py-3 sm:px-6">
          <button type="button" id="closeImportModal"
            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary-600 text-base font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 sm:ml-3 sm:w-auto sm:text-sm">
            Tutup
          </button>
        </div>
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
            ketStatusSelect.appendChild(option);
          });
        });
    });

    document.getElementById('createForm').addEventListener('submit', function(e) {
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

<!-- Tambahkan script untuk handle import -->
<script>
  document.getElementById('importForm').addEventListener('submit', function(e) {
    e.preventDefault();

    var formData = new FormData(this);

    fetch('/generations/import', {
        method: 'POST',
        body: formData,
        headers: {
          'X-Requested-With': 'XMLHttpRequest',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        }
      })
      .then(response => response.json())
      .then(data => {
        const modal = document.getElementById('importResultModal');
        const titleEl = document.getElementById('importResultTitle');
        const contentEl = document.getElementById('importResultContent');

        if (data.success) {
          titleEl.textContent = 'Impor Berhasil';
          titleEl.classList.remove('text-red-900');
          titleEl.classList.add('text-green-900');

          contentEl.innerHTML = `<p>${data.message}</p>`;
        } else {
          titleEl.textContent = 'Impor Sebagian/Gagal';
          titleEl.classList.remove('text-green-900');
          titleEl.classList.add('text-red-900');

          let errorHtml = '<ul class="list-disc list-inside">';
          if (data.errors) {
            data.errors.forEach(error => {
              errorHtml += `<li>${error}</li>`;
            });
          }
          errorHtml += '</ul>';

          contentEl.innerHTML = `
          <p>${data.message}</p>
          ${data.errors ? errorHtml : ''}
        `;
        }

        modal.classList.remove('hidden');
      })
      .catch(error => {
        console.error('Error:', error);
      });
  });

  document.getElementById('closeImportModal').addEventListener('click', function() {
    document.getElementById('importResultModal').classList.add('hidden');
  });
</script>