<x-apps :title="$title">
  <div class="px-2 min-h-screen">

    <div class="max-w-4xl mx-auto">
      <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden">
        <!-- Header Section -->
        <div class="border-b border-gray-200 dark:border-gray-700">
          <div class="p-6">
            <div class="flex justify-between items-center">
              <h3 class="text-xl font-bold text-gray-900 dark:text-white">
                Detail Data Generus
              </h3>
              <div class="flex space-x-2">
                <x-secondary-tag-a onclick="history.back()" class="px-4 py-2 text-sm">
                  Kembali
                </x-secondary-tag-a>
              </div>
            </div>
          </div>
        </div>

        <!-- Main Content -->
        <div class="p-6">
          <!-- Profile Section -->
          <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
            <div class="space-y-2">
              <h2 class="text-3xl font-bold text-gray-900 dark:text-white">
                {{ $generation->name }}
              </h2>
              <div class="flex items-center space-x-2 text-gray-600 dark:text-gray-300">
                <span
                  class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-primary-100 text-primary-800 dark:bg-primary-900 dark:text-primary-200">
                  {{ $generation->level->level }}
                </span>
                <span class="text-sm">NIG: {{ $generation->NIG }}</span>
              </div>
            </div>
          </div>

          <!-- Details Grid -->
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Personal Information -->
            <div class="space-y-4">
              <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Informasi Pribadi</h4>
                <div class="space-y-3">
                  <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-300">Jenis Kelamin</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $generation->gender }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-300">Tanggal Lahir</span>
                    <span class="font-medium text-gray-900 dark:text-white">
                      {{ \Carbon\Carbon::parse($generation->born_date)->format('d-m-Y') }}
                    </span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-300">No HP</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $generation->whatsapp }}</span>
                  </div>
                </div>
              </div>
            </div>

            <!-- Organization Information -->
            <div class="space-y-4">
              <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                <h4 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Informasi Organisasi</h4>
                <div class="space-y-3">
                  <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-300">Status</span>
                    <span class="font-medium text-gray-900 dark:text-white">
                      {{ $generation->status->status }} - {{ $generation->status->ket_status }}
                    </span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-300">Kelompok</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $generation->group->group }}</span>
                  </div>
                  <div class="flex justify-between">
                    <span class="text-gray-600 dark:text-gray-300">Desa</span>
                    <span class="font-medium text-gray-900 dark:text-white">{{ $generation->village->village }}</span>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Action Buttons -->
          <div class="mt-8 flex justify-between space-x-3">
            <x-primary-tag-a href="/generations/{{ $generation->uuid }}/edit"
              class="inline-flex items-center px-4 py-2 bg-primary-600 hover:bg-primary-700 text-white rounded-lg text-sm">
              <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path d="M17.414 2.586a2 2 0 00-2.828 0L7 10.172V13h2.828l7.586-7.586a2 2 0 000-2.828z" />
                <path fill-rule="evenodd"
                  d="M2 6a2 2 0 012-2h4a1 1 0 010 2H4v10h10v-4a1 1 0 112 0v4a2 2 0 01-2 2H4a2 2 0 01-2-2V6z" />
              </svg>
              Edit
            </x-primary-tag-a>

            <form action="/generations/{{ $generation->uuid }}" method="POST" id="deleteForm{{ $generation->uuid }}"
              class="inline">
              @csrf
              @method('delete')
              <x-danger-button type="button" onclick="confirmDelete('{{ $generation->uuid }}')"
                class="inline-flex items-center px-4 py-2 bg-red-600 hover:bg-red-700 text-white rounded-lg text-sm">
                <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd"
                    d="M9 2a1 1 0 00-.894.553L7.382 4H4a1 1 0 000 2v10a2 2 0 002 2h8a2 2 0 002-2V6a1 1 0 100-2h-3.382l-.724-1.447A1 1 0 0011 2H9zM7 8a1 1 0 012 0v6a1 1 0 11-2 0V8zm5-1a1 1 0 00-1 1v6a1 1 0 102 0V8a1 1 0 00-1-1z" />
                </svg>
                Hapus
              </x-danger-button>
            </form>
          </div>
        </div>
      </div>
    </div>

  </div>
  </x-layout>

  <script>
    function confirmDelete(id) {
      Swal.fire({
        title: 'Apakah kamu yakin?',
        text: 'Data ini akan dihapus secara permanen!',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Ya, hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          document.getElementById('deleteForm' + id).submit();
        }
      });
    }
  </script>