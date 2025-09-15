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

      <!-- Tombol Download Template yang Lebih Menonjol -->
      <div
        class="mb-6 flex flex-col sm:flex-row items-center p-4 bg-gray-50 dark:bg-gray-700 rounded-lg border border-gray-200 dark:border-gray-600">
        <div class="flex-1">
          <h4 class="text-base font-medium text-gray-900 dark:text-white">Template Excel untuk Import</h4>
          <p class="mt-1 text-sm text-gray-600 dark:text-gray-300">Download template Excel dengan format yang sudah
            disesuaikan untuk mempermudah proses import</p>
        </div>
        <a href="{{ route('generations.download-template') }}"
          class="mt-3 sm:mt-0 px-4 py-2 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg text-sm transition duration-300 flex items-center"
          style="background-color: #16a34a; color: white;">
          <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
            </path>
          </svg>
          Download Template Excel
        </a>
      </div>

      <form id="importForm" enctype="multipart/form-data">
        <!-- Form input file dan lainnya tetap seperti yang sebelumnya direkomendasikan -->
        @csrf
        <div class="mb-4">
          <label for="importFile" class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">Pilih File
            Excel/CSV</label>
          <input type="file" name="file" id="importFile" accept=".xlsx,.csv,.txt"
            class="block w-full text-sm text-gray-900 border border-gray-300 rounded-lg cursor-pointer bg-gray-50 dark:text-gray-400 focus:outline-none dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400">
          <p class="mt-1 text-sm text-gray-500 dark:text-gray-300">Format yang didukung: XLSX, CSV, TXT (Max: 5MB)</p>
        </div>

        <div class="p-4 mt-4 border border-gray-200 rounded-lg bg-gray-50 dark:border-gray-700 dark:bg-gray-800">
          <h4 class="mb-2 text-sm font-medium text-gray-900 dark:text-white">Cara Menggunakan Template:</h4>
          <ol style="list-style-type: decimal; margin-left: 1.5rem;"
            class="space-y-1 text-xs text-gray-600 dark:text-gray-400">
            <li>Download template Excel menggunakan tombol di atas</li>
            <li>Buka file template dan lihat data contoh & tabel referensi</li>
            <li>Anda bisa langsung mengedit data contoh atau menghapusnya dan mengisi data baru</li>
            <li>Pastikan data yang Anda isi sesuai dengan tabel referensi (desa, kelompok, jenjang, status)</li>
            <li>Simpan file Excel dan upload di form ini</li>
          </ol>
        </div>

        <div class="p-4 mt-4 border border-gray-200 rounded-lg bg-gray-50 dark:border-gray-700 dark:bg-gray-800">
          <h4 class="mb-2 text-sm font-medium text-gray-900 dark:text-white">Catatan Khusus untuk Format Tanggal:</h4>
          <ul class="space-y-1 list-disc list-inside text-xs text-gray-600 dark:text-gray-400">
            <li>Jika menggunakan Excel, pastikan kolom tanggal lahir diformat sebagai tanggal (Format Cells > Date)</li>
            <li>Format tanggal yang didukung: DD/MM/YYYY, DD-MM-YYYY, atau YYYY-MM-DD</li>
            <li>Sistem akan mencoba mengkonversi tanggal dari format Excel otomatis</li>
            <li>Jika terjadi error pada tanggal, coba salin data Anda ke template baru</li>
            <li>Jika import dari CSV, pastikan format tanggal sudah benar (DD/MM/YYYY)</li>
          </ul>
        </div>

        <div class="mt-4">
          <button type="submit"
            class="text-white bg-primary-600 hover:bg-primary-800 focus:ring-4 focus:outline-none focus:ring-primary-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-primary-600 dark:hover:bg-primary-700 dark:focus:ring-primary-800">
            Impor Data
          </button>
        </div>
        <div class="mt-6">
          <details class="group">
            <summary
              class="flex items-center justify-between cursor-pointer rounded-lg bg-gray-100 dark:bg-gray-700 px-4 py-2">
              <span class="text-sm font-medium text-gray-900 dark:text-white">Pertanyaan Umum tentang Import</span>
              <span class="ml-6 flex-shrink-0">
                <svg class="h-5 w-5 text-gray-500 group-open:rotate-180" xmlns="http://www.w3.org/2000/svg"
                  viewBox="0 0 20 20" fill="currentColor">
                  <path fill-rule="evenodd"
                    d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                    clip-rule="evenodd" />
                </svg>
              </span>
            </summary>
            <div class="mt-3 p-4 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-600">
              <div class="space-y-4 text-sm text-gray-700 dark:text-gray-300">
                <div>
                  <h5 class="font-medium text-gray-900 dark:text-white">Apakah saya perlu membuat sheet baru?</h5>
                  <p>Tidak. Gunakan sheet yang sudah ada dalam template. Anda bisa langsung mengedit contoh data atau
                    menghapusnya dan mengisi data baru.</p>
                </div>
                <div>
                  <h5 class="font-medium text-gray-900 dark:text-white">Apakah petunjuk dan tabel referensi harus
                    dihapus?</h5>
                  <p>Tidak perlu. Sistem hanya akan membaca data yang sesuai format header. Anda bisa membiarkan
                    petunjuk dan tabel referensi tetap ada.</p>
                </div>
                <div>
                  <h5 class="font-medium text-gray-900 dark:text-white">Format file apa saja yang didukung?</h5>
                  <p>Sistem mendukung format .xlsx (Excel), .csv (Comma Separated Values), dan .txt (Text dengan
                    delimiter).</p>
                </div>
                <div>
                  <h5 class="font-medium text-gray-900 dark:text-white">Bagaimana jika ada data duplikat?</h5>
                  <p>Sistem akan mendeteksi data duplikat (berdasarkan nama dan tanggal lahir) dan membatalkan seluruh
                    proses import. Anda akan melihat pesan error dengan detail data yang duplikat.</p>
                </div>
              </div>
            </div>
          </details>
        </div>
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
        class="inline-block align-bottom bg-white dark:bg-gray-800 rounded-lg text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
        <div class="bg-white dark:bg-gray-800 px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
          <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-white" id="importResultTitle"></h3>
          <div class="mt-4" id="importResultContent"></div>

          <!-- Panduan perbaikan jika terjadi error -->
          <div id="errorGuide" class="hidden mt-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
            <h4 class="font-medium text-gray-900 dark:text-white">Panduan Perbaikan:</h4>
            <ul class="mt-2 ml-4 list-disc text-sm text-gray-700 dark:text-gray-300">
              <li>Periksa format tanggal (gunakan DD/MM/YYYY, DD-MM-YYYY, atau YYYY-MM-DD)</li>
              <li>Pastikan kolom jenis kelamin hanya berisi 'L' atau 'P'</li>
              <li>Cek penulisan Desa, Kelompok, Jenjang, Status, dan Ket. Status (harus sesuai database)</li>
              <li>Format nomor HP harus dimulai dengan "628" dan panjang 11-13 digit</li>
              <li>Pastikan tidak ada data duplikat (nama dan tanggal lahir sama dengan yang sudah ada)</li>
              <li>Semua kolom wajib (kecuali nomor HP) harus diisi</li>
            </ul>
          </div>
        </div>
        <div class="bg-gray-50 dark:bg-gray-700 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
          <button type="button" id="closeImportModal"
            class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-primary-600 text-base font-medium text-white hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 sm:ml-3 sm:w-auto sm:text-sm">
            Tutup
          </button>
          <a href="{{ route('generations.download-template') }}" id="downloadTemplateBtn"
            class="hidden mt-3 sm:mt-0 w-full inline-flex justify-center items-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-green-600 text-base font-medium text-white hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 sm:ml-3 sm:w-auto sm:text-sm">
            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"
              xmlns="http://www.w3.org/2000/svg">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
              </path>
            </svg>
            Download Template
          </a>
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

    const formData = new FormData(this);
    const submitButton = this.querySelector('button[type="submit"]');
    const originalButtonText = submitButton.innerHTML;

    // Tampilkan indikator loading
    submitButton.disabled = true;
    submitButton.innerHTML =
      '<svg class="animate-spin -ml-1 mr-2 h-4 w-4 text-white inline-block" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg> Mengimpor...';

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
        // Reset button state
        submitButton.disabled = false;
        submitButton.innerHTML = originalButtonText;

        const modal = document.getElementById('importResultModal');
        const titleEl = document.getElementById('importResultTitle');
        const contentEl = document.getElementById('importResultContent');
        const errorGuide = document.getElementById('errorGuide');
        const downloadTemplateBtn = document.getElementById('downloadTemplateBtn');

        if (data.success) {
          // Sukses - tampilkan pesan berhasil
          titleEl.textContent = 'Import Berhasil';
          titleEl.classList.remove('text-red-600');
          titleEl.classList.add('text-green-600', 'dark:text-green-400');

          contentEl.innerHTML = `
          <div class="flex items-center mb-4">
            <svg class="w-6 h-6 text-green-500 dark:text-green-400 mr-2" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-gray-900 dark:text-white">${data.message}</p>
          </div>
        `;

          errorGuide.classList.add('hidden');
          downloadTemplateBtn.classList.add('hidden');
        } else {
          // Gagal - tampilkan detail error
          titleEl.textContent = 'Import Gagal';
          titleEl.classList.remove('text-green-600', 'dark:text-green-400');
          titleEl.classList.add('text-red-600', 'dark:text-red-400');

          contentEl.innerHTML = `
          <div class="flex items-start mb-4">
            <svg class="w-6 h-6 text-red-500 dark:text-red-400 mr-2 mt-0.5" fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
              <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
            </svg>
            <p class="text-gray-900 dark:text-white">${data.message}</p>
          </div>
        `;

          if (data.errors && data.errors.length > 0) {
            contentEl.innerHTML += `
            <div class="mt-4 p-3 bg-gray-100 dark:bg-gray-700 rounded-lg max-h-60 overflow-y-auto">
              <ul class="space-y-2 text-sm text-gray-800 dark:text-gray-300">
                ${data.errors.map(error => `<li>${error}</li>`).join('')}
              </ul>
            </div>
          `;
          }

          // Tambahkan petunjuk berdasarkan jenis error
          if (contentEl.innerHTML.includes('kosong') || contentEl.innerHTML.includes('wajib')) {
            errorGuide.innerHTML = `
            <h4 class="font-medium text-gray-900 dark:text-white">Panduan Perbaikan:</h4>
            <ul class="mt-2 ml-4 list-disc text-sm text-gray-700 dark:text-gray-300">
              <li>Pastikan semua kolom wajib telah diisi (nama, tanggal lahir, jenis kelamin, desa, kelompok, jenjang, status, keterangan status)</li>
              <li>Jika error muncul di baris dengan petunjuk atau baris kosong, hapus semua baris kosong di data Anda</li>
              <li>Salin data Anda ke template baru dan jangan sisakan baris kosong di tengah data</li>
            </ul>
          `;
          } else if (contentEl.innerHTML.includes('tanggal')) {
            errorGuide.innerHTML = `
            <h4 class="font-medium text-gray-900 dark:text-white">Panduan Perbaikan Format Tanggal:</h4>
            <ul class="mt-2 ml-4 list-disc text-sm text-gray-700 dark:text-gray-300">
              <li><strong>Jika menggunakan Excel:</strong> Pastikan sel berformat sebagai tanggal (klik kanan > Format Cells > Date)</li>
              <li><strong>Jika menggunakan CSV/TXT:</strong> Format tanggal yang diterima: DD/MM/YYYY (mis: 01/01/2000)</li>
              <li>Atau format: DD-MM-YYYY (mis: 01-01-2000)</li>
              <li>Atau format: YYYY-MM-DD (mis: 2000-01-01)</li>
              <li>Excel mungkin menampilkan tanggal dengan benar tetapi sebenarnya menyimpannya sebagai angka serial</li>
              <li>Jika terus bermasalah, coba salin data ke template Excel baru atau gunakan "Format Cells" di Excel</li>
            </ul>
          `;
          } else if (contentEl.innerHTML.includes('desa') || contentEl.innerHTML.includes('kelompok') || contentEl
            .innerHTML.includes('jenjang') || contentEl.innerHTML.includes('status')) {
            errorGuide.innerHTML = `
            <h4 class="font-medium text-gray-900 dark:text-white">Panduan Perbaikan Referensi:</h4>
            <ul class="mt-2 ml-4 list-disc text-sm text-gray-700 dark:text-gray-300">
              <li>Pastikan nama desa, kelompok, jenjang, status, dan keterangan status sesuai dengan yang ada di database</li>
              <li>Perhatikan penulisan harus persis sama, termasuk besar/kecil huruf dan spasi</li>
              <li>Kelompok harus sesuai dengan desa yang dipilih</li>
              <li>Keterangan status harus sesuai dengan status yang dipilih</li>
              <li>Download template baru untuk melihat referensi yang benar</li>
            </ul>
          `;
          } else if (contentEl.innerHTML.includes('duplikat')) {
            errorGuide.innerHTML = `
            <h4 class="font-medium text-gray-900 dark:text-white">Panduan Perbaikan Data Duplikat:</h4>
            <ul class="mt-2 ml-4 list-disc text-sm text-gray-700 dark:text-gray-300">
              <li>Data dengan nama dan tanggal lahir yang sama sudah ada di database</li>
              <li>Hapus atau edit data yang duplikat dari file Anda</li>
              <li>Jika ingin tetap mengimpor, ubah salah satu dari nama atau tanggal lahir</li>
            </ul>
          `;
          } else {
            errorGuide.innerHTML = `
            <h4 class="font-medium text-gray-900 dark:text-white">Panduan Perbaikan Umum:</h4>
            <ul class="mt-2 ml-4 list-disc text-sm text-gray-700 dark:text-gray-300">
              <li>Periksa format setiap kolom sesuai petunjuk</li>
              <li>Buat file baru dengan template yang bersih</li>
              <li>Pastikan tidak ada baris kosong di antara data Anda</li>
              <li>Jangan mengubah header atau struktur file template</li>
            </ul>
          `;
          }

          errorGuide.classList.remove('hidden');
          downloadTemplateBtn.classList.remove('hidden');
        }

        modal.classList.remove('hidden');
      })
      .catch(error => {
        // Reset button state
        submitButton.disabled = false;
        submitButton.innerHTML = originalButtonText;

        console.error('Error:', error);
        Swal.fire({
          title: 'Error!',
          text: 'Terjadi kesalahan saat mengimpor data. Silakan coba lagi.',
          icon: 'error',
          confirmButtonText: 'OK'
        });
      });
  });

  // Event handler untuk tombol tutup di modal
  document.getElementById('closeImportModal').addEventListener('click', function() {
    document.getElementById('importResultModal').classList.add('hidden');
  });

  // Tutup modal dengan klik di luar
  document.getElementById('importResultModal').addEventListener('click', function(e) {
    if (e.target === this) {
      this.classList.add('hidden');
    }
  });
</script>