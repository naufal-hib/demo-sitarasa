<x-apps>
  <div class="px-2 min-h-screen">
    <div class="flex flex-col sm:flex-row items-center justify-between">
      <div class="w-full sm:mr-4 mb-4 sm:mb-0">
        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100">
          Daftar Pengajuan Perubahan Data Generus
        </h2>
      </div>
    </div>

    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <!-- Search Section -->
      <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
        <div class="w-full">
          <form action="{{ route('generations.index') }}" method="GET"
            class="flex flex-col sm:flex-row items-center gap-2">
            <div class="relative w-full">
              <div class="absolute inset-y-0 left-0 flex items-center pl-3 pointer-events-none">
                <svg aria-hidden="true" class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor"
                  viewBox="0 0 20 20">
                  <path fill-rule="evenodd"
                    d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z"
                    clip-rule="evenodd" />
                </svg>
              </div>
              <input type="text" id="simple-search" name="search" value="{{ request('search') }}"
                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full pl-10 p-2 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"
                placeholder="Cari dengan Nama atau NIG">
            </div>
            <div class="flex gap-2 w-full sm:w-auto">
              <x-primary-button class="w-full sm:w-auto">{{ __('Search') }}</x-primary-button>
              <x-secondary-tag-a href="{{ route('generations.index') }}" class="w-full sm:w-auto">{{ __('Reset') }}
              </x-secondary-tag-a>
            </div>
          </form>
        </div>
      </div>

      <!-- Bulk Delete Section -->
      <div class="px-4 py-2">
        <form id="bulk-delete-form" action="{{ route('pengajuan.bulk-destroy') }}" method="POST" class="hidden">
          @csrf
          @method('DELETE')
          <input type="hidden" name="ids" id="ids-to-delete">
        </form>
        <button id="bulk-delete-btn"
          class="hidden text-xs lg:text-xs px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 disabled:opacity-50"
          onclick="confirmBulkDelete()">
          Hapus Data Terpilih
        </button>
      </div>

      <!-- Table/Card View Section -->
      <div class="overflow-x-auto">
        <!-- Desktop Table View (hidden on mobile) -->
        <table class="w-full text-sm text-left text-gray-500 dark:text-gray-400 hidden md:table">
          <thead class="text-xs text-gray-700 uppercase bg-gray-50 dark:bg-gray-700 dark:text-gray-400">
            <tr>
              <th scope="col" class="px-4 py-3 text-center">
                <input type="checkbox" id="select-all" class="rounded border-gray-300 dark:border-gray-600">
              </th>
              <th scope="col" class="px-4 py-3 text-center">No</th>
              <th scope="col" class="px-4 py-4">Nama Generus</th>
              <th scope="col" class="px-4 py-3">Jenis Pengajuan</th>
              <th scope="col" class="px-4 py-3">Pengaju</th>
              <th scope="col" class="px-4 py-3">Tanggal Pengajuan</th>
              <th scope="col" class="px-4 py-3">Detail</th>
              <th scope="col" class="px-4 py-3">Status</th>
              <th scope="col" class="px-4 py-3 text-center">Action</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($pengajuans as $index => $pengajuan)
            <tr class="border-b dark:border-gray-700">
              <td class="px-4 py-3 text-center">
                @if($pengajuan->status_pengajuan != 'pending')
                <input type="checkbox" name="selected_items[]" value="{{ $pengajuan->id }}"
                  class="item-checkbox rounded border-gray-300 dark:border-gray-600">
                @endif
              </td>
              <td class="px-4 py-3 text-center">
                {{ $index + 1 }}
              </td>
              <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{ $pengajuan->nama_baru }}
              </th>
              <td class="px-4 py-3">{{ $pengajuan->jenis_pengajuan }}</td>
              <td class="px-4 py-3">{{ $pengajuan->user->name }}</td>
              <td class="px-4 py-3">{{ $pengajuan->created_at->format('d/m/Y H:i') }}</td>
              <td class="px-4 py-3">
                <button onclick="showDetail('{{ $pengajuan->id }}')" class="text-blue-600 hover:text-blue-800">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                    <path fill-rule="evenodd"
                      d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
                      clip-rule="evenodd" />
                  </svg>
                </button>
              </td>
              <td class="px-4 py-3">
                @if($pengajuan->status_pengajuan == 'pending')
                <span class="inline-flex items-center bg-yellow-500 text-white rounded-full px-3 py-1">
                  <svg class="animate-spin h-5 w-5 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M12 6v6l4 2"></path>
                  </svg>
                  <span>Pending</span>
                </span>
                @elseif($pengajuan->status_pengajuan == 'approved')
                <span class="inline-flex items-center bg-green-500 text-white rounded-full px-3 py-1">
                  <svg class="h-5 w-5 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                  </svg>
                  <span>Disetujui</span>
                </span>
                @else
                <span class="inline-flex items-center bg-red-500 text-white rounded-full px-3 py-1">
                  <svg class="h-5 w-5 mr-2 text-white" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                  </svg>
                  <span>Ditolak</span>
                </span>
                @endif
              </td>
              <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                @if($pengajuan->status_pengajuan == 'pending')
                <div class="flex justify-center items-center space-x-4">
                  <form action="{{ route('pengajuan.approve', $pengajuan->id) }}" method="POST" class="d-inline">
                    @csrf
                    <x-primary-button type="submit">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 -ml-0.5" viewBox="0 0 20 20"
                        fill="currentColor" aria-hidden="true">
                        <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                        <path fill-rule="evenodd"
                          d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z"
                          clip-rule="evenodd" />
                      </svg>
                      Setujui
                    </x-primary-button>
                  </form>
                  <form action="{{ route('pengajuan.reject', $pengajuan->id) }}" method="POST" class="d-inline">
                    @csrf
                    <x-danger-button type="submit">
                      <svg xmlns="http://www.w3.org/2000/svg" viewbox="0 0 24 24" fill="currentColor"
                        class="w-4 h-4 mr-2 -ml-0.5">
                        <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                        <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M1.323 11.447C2.811 6.976 7.028 3.75 12.001 3.75c4.97 0 9.185 3.223 10.675 7.69.12.362.12.752 0 1.113-1.487 4.471-5.705 7.697-10.677 7.697-4.97 0-9.186-3.223-10.675-7.69a1.762 1.762 0 010-1.113zM17.25 12a5.25 5.25 0 11-10.5 0 5.25 5.25 0 0110.5 0z" />
                      </svg>
                      Tolak
                    </x-danger-button>
                  </form>
                </div>
                @else
                <div class="flex justify-center items-center">
                  <form action="{{ route('pengajuan.destroy', $pengajuan->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                      class="text-red-600 hover:text-red-800">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                          d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                          clip-rule="evenodd" />
                      </svg>
                    </button>
                  </form>
                </div>
                @endif
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>

        <!-- Mobile Card View (shown only on mobile) -->
        <div class="grid grid-cols-1 gap-4 p-4 md:hidden">
          @foreach ($pengajuans as $index => $pengajuan)
          <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow space-y-3">
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                  {{ $pengajuan->nama_baru }}
                </h3>
                <p class="text-sm text-gray-600 dark:text-gray-300">
                  {{ $pengajuan->jenis_pengajuan }}
                </p>
              </div>
              @if($pengajuan->status_pengajuan != 'pending')
              <input type="checkbox" name="selected_items[]" value="{{ $pengajuan->id }}"
                class="item-checkbox rounded border-gray-300 dark:border-gray-600">
              @endif
            </div>

            <div class="grid grid-cols-2 gap-2 text-sm">
              <div>
                <p class="text-gray-600 dark:text-gray-400">Pengaju:</p>
                <p class="font-medium text-gray-900 dark:text-white">{{ $pengajuan->user->name }}</p>
              </div>
              <div>
                <p class="text-gray-600 dark:text-gray-400">Tanggal:</p>
                <p class="font-medium text-gray-900 dark:text-white">{{ $pengajuan->created_at->format('d/m/Y H:i') }}
                </p>
              </div>
            </div>

            <div class="flex items-center justify-between">
              <div class="flex items-center space-x-2">
                <button onclick="showDetail('{{ $pengajuan->id }}')" class="text-blue-600 hover:text-blue-800">
                  <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                    <path d="M10 12a2 2 0 100-4 2 2 0 000 4z" />
                    <path fill-rule="evenodd"
                      d="M.458 10C1.732 5.943 5.522 3 10 3s8.268 2.943 9.542 7c-1.274 4.057-5.064 7-9.542 7S1.732 14.057.458 10zM14 10a4 4 0 11-8 0 4 4 0 018 0z"
                      clip-rule="evenodd" />
                  </svg>
                </button>
                <div>
                  @if($pengajuan->status_pengajuan == 'pending')
                  <span class="inline-flex items-center bg-yellow-500 text-white text-sm rounded-full px-2 py-1">
                    <svg class="animate-spin h-4 w-4 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none"
                      viewBox="0 0 24 24">
                      <circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="4" d="M12 6v6l4 2"></path>
                    </svg>
                    Pending
                  </span>
                  @elseif($pengajuan->status_pengajuan == 'approved')
                  <span class="inline-flex items-center bg-green-500 text-white text-sm rounded-full px-2 py-1">
                    <svg class="h-4 w-4 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                      stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Disetujui
                  </span>
                  @else
                  <span class="inline-flex items-center bg-red-500 text-white text-sm rounded-full px-2 py-1">
                    <svg class="h-4 w-4 mr-1" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                      stroke="currentColor">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                    Ditolak
                  </span>
                  @endif
                </div>
              </div>

              <div class="flex space-x-2">
                @if($pengajuan->status_pengajuan == 'pending')
                <form action="{{ route('pengajuan.approve', $pengajuan->id) }}" method="POST" class="d-inline">
                  @csrf
                  <x-primary-button type="submit" class="!px-3 !py-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                    </svg>
                  </x-primary-button>
                </form>
                <form action="{{ route('pengajuan.reject', $pengajuan->id) }}" method="POST" class="d-inline">
                  @csrf
                  <x-danger-button type="submit" class="!px-3 !py-1">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                      <path d="M12 15a3 3 0 100-6 3 3 0 000 6z" />
                    </svg>
                  </x-danger-button>
                </form>
                @else
                <form action="{{ route('pengajuan.destroy', $pengajuan->id) }}" method="POST" class="d-inline">
                  @csrf
                  @method('DELETE')
                  <button type="submit" onclick="return confirm('Apakah Anda yakin ingin menghapus data ini?')"
                    class="text-red-600 hover:text-red-800">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd"
                        d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z"
                        clip-rule="evenodd" />
                    </svg>
                  </button>
                </form>
                @endif
              </div>
            </div>
          </div>
          @endforeach
        </div>
      </div>

      <!-- Pagination -->
      <nav class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-3 md:space-y-0 p-4"
        aria-label="Table navigation">
        {{ $pengajuans->links() }}
      </nav>
    </div>
  </div>


  <!-- Modal Container -->
  <div id="detailModal" class="fixed inset-0 bg-black/50 dark:bg-black/70 flex items-center justify-center p-4 hidden">
    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-xl w-full max-w-3xl max-h-[90vh] overflow-hidden">
      <!-- Modal Header -->
      <div
        class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex justify-between items-center sticky top-0 bg-white dark:bg-gray-800">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Detail Pengajuan</h3>
        <button onclick="closeModal()"
          class="text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
          <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
            <path
              d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z">
            </path>
          </svg>
        </button>
      </div>

      <!-- Modal Body -->
      <div class="p-6 overflow-y-auto max-h-[calc(90vh-130px)]" id="detailContent"></div>
    </div>
  </div>

</x-apps>

<script>
  async function showDetail(id) {
    const modal = document.getElementById('detailModal');
    const content = document.getElementById('detailContent');

    try {
      const response = await fetch(`/pengajuan/${id}/detail`);
      const data = await response.json();

      let detailHtml = '<div class="space-y-6">';

      // Jenis Pengajuan Badge
      const badgeColor = {
        'Edit Data Generus': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
        'Naik Kelas': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
        'Pindah Sambung': 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300',
        'Tambah Generus': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300'
      };

      detailHtml += `
    <div class="mb-6">
      <span class="px-3 py-1 rounded-full text-sm font-medium ${badgeColor[data.jenis_pengajuan] || 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'}">
        ${data.jenis_pengajuan}
      </span>
    </div>`;

      if (data.jenis_pengajuan === 'Tambah Generus') {
        detailHtml += `
      <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4">
          ${renderDataRow('Nama', data.nama_baru)}
          ${renderDataRow('Gender', data.gender_baru)}
          ${renderDataRow('Tanggal Lahir', data.tanggal_lahir_baru)}
          ${renderDataRow('WhatsApp', data.whatsapp_baru)}
          ${renderDataRow('Jenjang', data.jenjang?.level)}
          ${renderDataRow('Desa', data.village?.village)}
          ${renderDataRow('Grup', data.group?.group)}
          ${renderDataRow('Status', `${data.status_baru || '-'} (${data.ketstatus?.ket_status || '-'})`)}
          ${renderDataRow('Status Pengajuan', data.status_pengajuan)}
        </div>
      </div>`;
      } else {
        // Sections based on jenis pengajuan
        const sections = {
          'Edit Data Generus': ['Nama', 'Gender', 'Tanggal Lahir', 'WhatsApp'],
          'Naik Kelas': ['Jenjang', 'Status'],
          'Pindah Sambung': ['Desa', 'Grup']
        };

        const currentSection = sections[data.jenis_pengajuan] || [];

        detailHtml += `<div class="space-y-6">`;

        // Personal Data Section
        detailHtml += renderSection(
          'Data Personal',
          ['Nama', 'Gender', 'Tanggal Lahir', 'WhatsApp'],
          data,
          currentSection.includes('Nama') || currentSection.includes('Gender') ||
          currentSection.includes('Tanggal Lahir') || currentSection.includes('WhatsApp')
        );

        // Academic Data Section
        detailHtml += renderSection(
          'Data Akademik',
          ['Jenjang', 'Status'],
          data,
          currentSection.includes('Jenjang') || currentSection.includes('Status')
        );

        // Location Data Section
        detailHtml += renderSection(
          'Data Lokasi',
          ['Desa', 'Grup'],
          data,
          currentSection.includes('Desa') || currentSection.includes('Grup')
        );

        detailHtml += `</div>`;
      }

      if (data.catatan) {
        detailHtml += `
      <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
        <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Catatan:</h4>
        <p class="text-gray-700 dark:text-gray-300">${data.catatan}</p>
      </div>`;
      }

      detailHtml += '</div>';
      content.innerHTML = detailHtml;
      modal.classList.remove('hidden');
    } catch (error) {
      console.error('Error:', error);
      alert('Terjadi kesalahan saat mengambil detail pengajuan');
    }
  }

  function renderSection(title, fields, data, isActiveSection) {
    const sectionClass = isActiveSection ?
      'border-2 border-blue-500 dark:border-blue-400' :
      'border border-gray-200 dark:border-gray-700';

    return `
    <div class="rounded-lg overflow-hidden ${sectionClass}">
      <div class="bg-gray-50 dark:bg-gray-700 px-4 py-2">
        <h3 class="font-semibold text-gray-900 dark:text-white">${title}</h3>
      </div>
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
          <thead class="bg-gray-50 dark:bg-gray-700">
            <tr>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Data</th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Sebelum</th>
              <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 dark:text-gray-400">Sesudah</th>
            </tr>
          </thead>
          <tbody class="bg-white dark:bg-gray-800 divide-y divide-gray-200 dark:divide-gray-700">
            ${fields.map(field => {
              const isChanged = isActiveSection && fields.includes(field);
              return renderTableRow(field, data, isChanged);
            }).join('')}
          </tbody>
        </table>
      </div>
    </div>`;
  }

  function renderTableRow(field, data, isChanged) {
    const fieldMapping = {
      'Nama': {
        before: data.generation?.name || '-',
        after: data.nama_baru || '-'
      },
      'Gender': {
        before: data.generation?.gender || '-',
        after: data.gender_baru || '-'
      },
      'Tanggal Lahir': {
        before: data.generation?.born_date || '-',
        after: data.tanggal_lahir_baru || '-'
      },
      'WhatsApp': {
        before: data.generation?.whatsapp || '-',
        after: data.whatsapp_baru || '-'
      },
      'Jenjang': {
        before: data.generation?.level?.level || '-',
        after: data.jenjang?.level || '-'
      },
      'Desa': {
        before: data.generation?.village?.village || '-',
        after: data.village?.village || '-'
      },
      'Grup': {
        before: data.generation?.group?.group || '-',
        after: data.group?.group || '-'
      },
      'Status': {
        before: `${data.generation?.status?.status || '-'} (${data.generation?.status?.ket_status || '-'})`,
        after: `${data.status_baru || '-'} (${data.ketstatus?.ket_status || '-'})`
      }
    };

    const rowClass = isChanged ? 'bg-blue-50 dark:bg-blue-900/20' : '';
    const beforeValue = fieldMapping[field]?.before || '-';
    const afterValue = fieldMapping[field]?.after || '-';

    return `
    <tr class="${rowClass}">
      <td class="px-4 py-2 text-sm text-gray-900 dark:text-white">${field}</td>
      <td class="px-4 py-2 text-sm text-gray-500 dark:text-gray-400">${beforeValue}</td>
      <td class="px-4 py-2 text-sm ${isChanged ? 'text-blue-600 dark:text-blue-400 font-medium' : 'text-gray-500 dark:text-gray-400'}">${afterValue}</td>
    </tr>`;
  }

  function renderDataRow(label, value) {
    return `
    <div>
      <span class="text-sm font-medium text-gray-500 dark:text-gray-400">${label}:</span>
      <span class="ml-2 text-sm text-gray-900 dark:text-white">${value || '-'}</span>
    </div>`;
  }

  function closeModal() {
    const modal = document.getElementById('detailModal');
    modal.classList.add('hidden');
  }

  // Close modal when clicking outside
  document.getElementById('detailModal').addEventListener('click', (e) => {
    if (e.target.id === 'detailModal') {
      closeModal();
    }
  });

  // Close modal with Escape key
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') {
      closeModal();
    }
  });
</script>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const selectAllCheckbox = document.getElementById('select-all');
    const itemCheckboxes = document.getElementsByClassName('item-checkbox');
    const bulkDeleteBtn = document.getElementById('bulk-delete-btn');

    // Handle select all checkbox
    selectAllCheckbox.addEventListener('change', function() {
      Array.from(itemCheckboxes).forEach(checkbox => {
        checkbox.checked = this.checked;
      });
      updateBulkDeleteButton();
    });

    // Handle individual checkboxes
    Array.from(itemCheckboxes).forEach(checkbox => {
      checkbox.addEventListener('change', function() {
        updateBulkDeleteButton();
        updateSelectAllCheckbox();
      });
    });

    function updateBulkDeleteButton() {
      const checkedBoxes = Array.from(itemCheckboxes).filter(cb => cb.checked);
      bulkDeleteBtn.classList.toggle('hidden', checkedBoxes.length === 0);
    }

    function updateSelectAllCheckbox() {
      const allChecked = Array.from(itemCheckboxes).every(cb => cb.checked);
      selectAllCheckbox.checked = allChecked;
    }
  });

  function confirmBulkDelete() {
    if (confirm('Apakah Anda yakin ingin menghapus semua data yang dipilih?')) {
      const selectedIds = Array.from(document.getElementsByClassName('item-checkbox'))
        .filter(cb => cb.checked)
        .map(cb => cb.value);

      document.getElementById('ids-to-delete').value = selectedIds.join(',');
      document.getElementById('bulk-delete-form').submit();
    }
  }
</script>