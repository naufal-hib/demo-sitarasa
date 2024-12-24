<!-- resources/views/components/preview-modal.blade.php -->
<div id="previewModal" tabindex="-1" aria-hidden="true"
  class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto h-screen flex justify-center items-center">
  <div class="relative w-full max-w-2xl max-h-full">
    <!-- Modal content -->
    <div class="relative bg-white rounded-lg shadow dark:bg-gray-700">
      <!-- Modal header -->
      <div class="flex items-start justify-between p-4 border-b rounded-t dark:border-gray-600">
        <h3 class="text-xl font-semibold text-gray-900 dark:text-white">
          Preview Absensi <span id="modalActivityName"></span>
        </h3>
        <button type="button"
          class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
          onclick="closePreviewModal()">
          <svg class="w-3 h-3" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
          </svg>
        </button>
      </div>
      <!-- Modal body -->
      <div class="p-6 space-y-6">
        <p class="text-base leading-relaxed text-gray-500 dark:text-gray-400">
          Tanggal: <span id="modalSessionDate"></span>
        </p>
        <div class="relative overflow-x-auto">
          <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
              <tr>
                <th scope="col" class="px-6 py-3">Kelompok</th>
                <th scope="col" class="px-6 py-3">Laki-laki (L)</th>
                <th scope="col" class="px-6 py-3">Perempuan (P)</th>
                <th scope="col" class="px-6 py-3">Total</th>
              </tr>
            </thead>
            <tbody id="modalTableBody">
              <!-- Data will be inserted here -->
            </tbody>
          </table>
        </div>
      </div>
      <!-- Modal footer -->
      <div class="flex items-center justify-end p-6 space-x-2 border-t border-gray-200 rounded-b dark:border-gray-600">
        <button type="button"
          class="text-gray-500 bg-white hover:bg-gray-100 focus:ring-4 focus:outline-none focus:ring-blue-300 rounded-lg border border-gray-200 text-sm font-medium px-5 py-2.5 hover:text-gray-900 focus:z-10 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-500 dark:hover:text-white dark:hover:bg-gray-600 dark:focus:ring-gray-600"
          onclick="closePreviewModal()">Tutup</button>
        <a id="downloadPdfButton" href="#"
          class="text-white bg-green-500 hover:bg-green-600 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
          Download PDF
        </a>
      </div>
    </div>
  </div>
</div>

<!-- Add this to your layout or view where you need the modal -->
<script>
  function openPreviewModal(sessionId) {
    // Tampilkan status loading
    document.getElementById('previewModal').classList.remove('hidden');
    document.getElementById('modalTableBody').innerHTML = '<tr><td colspan="4" class="text-center">Loading...</td></tr>';

    // Ambil data dari endpoint
    fetch(`/attendance/keg-desa/${sessionId}/preview`)
      .then(response => response.json())
      .then(data => {
        // Perbarui konten modal dengan data dari response
        document.getElementById('modalActivityName').textContent = data.activityName;
        document.getElementById('modalSessionDate').textContent = data.sessionDate;

        // Perbarui link tombol unduh PDF
        document.getElementById('downloadPdfButton').href = `/attendance/keg-desa/${sessionId}/download-pdf`;

        // Inisialisasi variabel untuk total per kelompok
        let tableHtml = '';
        let totalMale = 0;
        let totalFemale = 0;
        let grandTotal = 0;

        // Render data hadir (presentGroupData) saja
        data.presentGroupData.forEach(item => {
          totalMale += item.male;
          totalFemale += item.female;
          grandTotal += item.total;

          tableHtml += `
          <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
            <td class="px-6 py-4">${item.group}</td>
            <td class="px-6 py-4">${item.male}</td>
            <td class="px-6 py-4">${item.female}</td>
            <td class="px-6 py-4">${item.total}</td>
          </tr>
        `;
        });

        // Tambahkan baris total
        tableHtml += `
        <tr class="bg-gray-50 font-semibold dark:bg-gray-700">
          <td class="px-6 py-4">Total</td>
          <td class="px-6 py-4">${totalMale}</td>
          <td class="px-6 py-4">${totalFemale}</td>
          <td class="px-6 py-4">${grandTotal}</td>
        </tr>
      `;

        document.getElementById('modalTableBody').innerHTML = tableHtml;
      })
      .catch(error => {
        console.error('Error:', error);
        document.getElementById('modalTableBody').innerHTML =
          '<tr><td colspan="4" class="text-center text-red-500">Terjadi kesalahan saat memuat data</td></tr>';
      });
  }

  function closePreviewModal() {
    document.getElementById('previewModal').classList.add('hidden');
  }
</script>