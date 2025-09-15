<x-apps>
  <div class="px-2 min-h-screen">
    <div class="flex flex-col sm:flex-row items-center justify-between mb-4">
      <div class="w-full sm:mr-4 mb-4 sm:mb-0">
        <h2 class="text-xl sm:text-2xl font-bold text-gray-900 dark:text-gray-100">
          Daftar Pengajuan Perubahan Data Generus
        </h2>
        @if(isset($pendingCount) && $pendingCount > 0)
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
          <span class="inline-flex items-center">
            <svg class="w-4 h-4 mr-1 text-yellow-500 animate-pulse" fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z"
                clip-rule="evenodd"></path>
            </svg>
            Terdapat {{ $pendingCount }} pengajuan yang belum ditindaklanjuti
          </span>
        </p>
        @endif
      </div>
      <!-- Tombol Refresh -->
      <div class="flex-shrink-0">
        <a href="{{ route('generations.ajuan', request()->query()) }}"
          class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-primary-500 dark:bg-gray-700 dark:text-gray-300 dark:border-gray-600 dark:hover:bg-gray-600">
          <svg class="mr-2 -ml-0.5 h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
            stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
          </svg>
          Refresh
        </a>
      </div>
    </div>

    <div class="bg-white dark:bg-gray-800 relative shadow-md sm:rounded-lg overflow-hidden">
      <!-- Enhanced Search & Filter Section -->
      <div class="flex flex-col md:flex-row items-center justify-between space-y-3 md:space-y-0 md:space-x-4 p-4">
        <div class="w-full">
          <form action="{{ route('generations.ajuan') }}" method="GET" id="filterForm"
            class="flex flex-col sm:flex-row items-center gap-2">

            <!-- Search Input -->
            <div class="relative w-full sm:w-64">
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
                placeholder="Cari nama atau jenis pengajuan">
            </div>

            <!-- Status Filter -->
            <select name="status"
              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full sm:w-auto p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
              onchange="document.getElementById('filterForm').submit()">
              <option value="">Semua Status</option>
              <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>
                Pending @if(isset($statusCounts['pending']) && $statusCounts['pending'] >
                0)({{ $statusCounts['pending'] }})@endif
              </option>
              <option value="approved" {{ request('status') == 'approved' ? 'selected' : '' }}>
                Disetujui @if(isset($statusCounts['approved']) && $statusCounts['approved'] >
                0)({{ $statusCounts['approved'] }})@endif
              </option>
              <option value="rejected" {{ request('status') == 'rejected' ? 'selected' : '' }}>
                Ditolak @if(isset($statusCounts['rejected']) && $statusCounts['rejected'] >
                0)({{ $statusCounts['rejected'] }})@endif
              </option>
            </select>

            <!-- Jenis Pengajuan Filter -->
            @if(isset($jenisPengajuan) && $jenisPengajuan->count() > 0)
            <select name="jenis_pengajuan"
              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full sm:w-auto p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
              onchange="document.getElementById('filterForm').submit()">
              <option value="">Semua Jenis</option>
              @foreach($jenisPengajuan as $jenis)
              <option value="{{ $jenis }}" {{ request('jenis_pengajuan') == $jenis ? 'selected' : '' }}>
                {{ $jenis }}
              </option>
              @endforeach
            </select>
            @endif

            <!-- Items Per Page Filter -->
            <select name="per_page"
              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-full sm:w-auto p-2 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
              onchange="document.getElementById('filterForm').submit()" title="Jumlah data per halaman">
              <option value="5" {{ request('per_page') == 5 ? 'selected' : '' }}>5 baris</option>
              <option value="8" {{ request('per_page', 8) == 8 ? 'selected' : '' }}>8 baris</option>
              <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10 baris</option>
              <option value="15" {{ request('per_page') == 15 ? 'selected' : '' }}>15 baris</option>
              <option value="20" {{ request('per_page') == 20 ? 'selected' : '' }}>20 baris</option>
              <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25 baris</option>
              <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 baris</option>
            </select>

            <div class="flex gap-2 w-full sm:w-auto">
              <x-primary-button type="submit" class="w-full sm:w-auto">{{ __('Filter') }}</x-primary-button>
              <x-secondary-tag-a href="{{ route('generations.ajuan') }}" class="w-full sm:w-auto">{{ __('Reset') }}
              </x-secondary-tag-a>
            </div>
          </form>
        </div>
      </div>

      <!-- Info Bar for Active Filters -->
      @if(request()->hasAny(['search', 'status', 'jenis_pengajuan', 'per_page']))
      <div class="px-4 py-2 bg-gray-50 dark:bg-gray-700 border-t border-gray-200 dark:border-gray-600">
        <div class="flex items-center text-sm text-gray-600 dark:text-gray-400">
          <span class="mr-2">Filter aktif:</span>
          @if(request('search'))
          <span
            class="inline-flex items-center px-2 py-1 mr-2 text-xs font-medium text-gray-800 bg-gray-200 rounded dark:bg-gray-600 dark:text-gray-200">
            Pencarian: {{ request('search') }}
            <a href="{{ route('generations.ajuan', request()->except('search')) }}"
              class="ml-1 text-gray-500 hover:text-gray-700">×</a>
          </span>
          @endif
          @if(request('status'))
          <span
            class="inline-flex items-center px-2 py-1 mr-2 text-xs font-medium text-gray-800 bg-gray-200 rounded dark:bg-gray-600 dark:text-gray-200">
            Status: {{ ucfirst(request('status')) }}
            <a href="{{ route('generations.ajuan', request()->except('status')) }}"
              class="ml-1 text-gray-500 hover:text-gray-700">×</a>
          </span>
          @endif
          @if(request('jenis_pengajuan'))
          <span
            class="inline-flex items-center px-2 py-1 mr-2 text-xs font-medium text-gray-800 bg-gray-200 rounded dark:bg-gray-600 dark:text-gray-200">
            Jenis: {{ request('jenis_pengajuan') }}
            <a href="{{ route('generations.ajuan', request()->except('jenis_pengajuan')) }}"
              class="ml-1 text-gray-500 hover:text-gray-700">×</a>
          </span>
          @endif
          @if(request('per_page') && request('per_page') != 8)
          <span
            class="inline-flex items-center px-2 py-1 mr-2 text-xs font-medium text-gray-800 bg-gray-200 rounded dark:bg-gray-600 dark:text-gray-200">
            {{ request('per_page') }} baris/halaman
            <a href="{{ route('generations.ajuan', request()->except('per_page')) }}"
              class="ml-1 text-gray-500 hover:text-gray-700">×</a>
          </span>
          @endif
        </div>
      </div>
      @endif

      <!-- Bulk Delete Section -->
      <div class="px-4 py-2 flex items-center justify-between">
        <form id="bulk-delete-form" action="{{ route('pengajuan.bulk-destroy') }}" method="POST" class="hidden">
          @csrf
          @method('DELETE')
          <input type="hidden" name="ids" id="ids-to-delete">
        </form>
        <button id="bulk-delete-btn"
          class="hidden text-xs lg:text-xs px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700 disabled:opacity-50"
          onclick="confirmBulkDelete()">
          Hapus Data Terpilih (<span id="selected-count">0</span>)
        </button>

        <!-- Summary Stats -->
        <div class="text-sm text-gray-600 dark:text-gray-400">
          Total: {{ $pengajuans->total() }} pengajuan
        </div>
      </div>

      <!-- Table/Card View Section dengan highlight untuk pending -->
      <div class="overflow-x-auto">
        <!-- Desktop Table View -->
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
            @forelse ($pengajuans as $index => $pengajuan)
            <tr
              class="border-b dark:border-gray-700 {{ $pengajuan->status_pengajuan == 'pending' ? 'bg-yellow-50 dark:bg-yellow-900/20' : '' }}">
              <td class="px-4 py-3 text-center">
                @if($pengajuan->status_pengajuan != 'pending')
                <input type="checkbox" name="selected_items[]" value="{{ $pengajuan->id }}"
                  class="item-checkbox rounded border-gray-300 dark:border-gray-600">
                @endif
              </td>
              <td class="px-4 py-3 text-center">
                {{ $pengajuans->firstItem() + $index }}
              </td>
              <th scope="row" class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                {{ $pengajuan->nama_baru ?? ($pengajuan->generation->name ?? 'N/A') }}
              </th>
              <td class="px-4 py-3">{{ $pengajuan->jenis_pengajuan }}</td>
              <td class="px-4 py-3">{{ $pengajuan->user->name ?? 'N/A' }}</td>
              <td class="px-4 py-3">{{ $pengajuan->created_at->format('d/m/Y H:i') }}</td>
              <td class="px-4 py-3">
                <button onclick="showDetail('{{ $pengajuan->id }}')"
                  class="text-blue-600 hover:text-blue-800 transition-colors">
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
                <div class="flex justify-center items-center space-x-2">
                  <form action="{{ route('pengajuan.approve', $pengajuan->id) }}" method="POST"
                    onsubmit="return handleApproveConfirm(event)">
                    @csrf
                    <!-- Hidden inputs untuk preserve filters -->
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <input type="hidden" name="jenis_pengajuan" value="{{ request('jenis_pengajuan') }}">
                    <input type="hidden" name="per_page" value="{{ request('per_page') }}">
                    <input type="hidden" name="page" value="{{ request('page') }}">

                    <button type="submit" class="text-green-600 hover:text-green-800 transition-colors" title="Setujui">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                          d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                          clip-rule="evenodd" />
                      </svg>
                    </button>
                  </form>
                  <form action="{{ route('pengajuan.reject', $pengajuan->id) }}" method="POST"
                    onsubmit="return handleRejectConfirm(event)">
                    @csrf
                    <!-- Hidden inputs untuk preserve filters -->
                    <input type="hidden" name="search" value="{{ request('search') }}">
                    <input type="hidden" name="status" value="{{ request('status') }}">
                    <input type="hidden" name="jenis_pengajuan" value="{{ request('jenis_pengajuan') }}">
                    <input type="hidden" name="per_page" value="{{ request('per_page') }}">
                    <input type="hidden" name="page" value="{{ request('page') }}">

                    <button type="submit" class="text-red-600 hover:text-red-800 transition-colors" title="Tolak">
                      <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                          d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                          clip-rule="evenodd" />
                      </svg>
                    </button>
                  </form>
                </div>
                @else
                <div class="flex justify-center items-center">
                  <form action="{{ route('pengajuan.destroy', $pengajuan->id) }}" method="POST"
                    onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="text-red-600 hover:text-red-800 transition-colors">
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
            @empty
            <tr>
              <td colspan="9" class="px-4 py-8 text-center text-gray-500 dark:text-gray-400">
                Tidak ada data pengajuan yang ditemukan
              </td>
            </tr>
            @endforelse
          </tbody>
        </table>

        <!-- Mobile Card View -->
        <div class="grid grid-cols-1 gap-4 p-4 md:hidden">
          @forelse ($pengajuans as $index => $pengajuan)
          <div class="bg-white dark:bg-gray-700 p-4 rounded-lg shadow space-y-3
                            {{ $pengajuan->status_pengajuan == 'pending' ? 'border-2 border-yellow-400' : '' }}">
            <div class="flex justify-between items-start">
              <div class="flex-1">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                  {{ $pengajuan->nama_baru ?? ($pengajuan->generation->name ?? 'N/A') }}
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
                <p class="font-medium text-gray-900 dark:text-white">{{ $pengajuan->user->name ?? 'N/A' }}</p>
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
                  <!-- Hidden inputs untuk preserve filters -->
                  <input type="hidden" name="search" value="{{ request('search') }}">
                  <input type="hidden" name="status" value="{{ request('status') }}">
                  <input type="hidden" name="jenis_pengajuan" value="{{ request('jenis_pengajuan') }}">
                  <input type="hidden" name="per_page" value="{{ request('per_page') }}">
                  <input type="hidden" name="page" value="{{ request('page') }}">

                  <button type="submit" class="text-green-600 hover:text-green-800"
                    onclick="return handleApproveConfirmMobile(event)">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd"
                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                        clip-rule="evenodd" />
                    </svg>
                  </button>
                </form>
                <form action="{{ route('pengajuan.reject', $pengajuan->id) }}" method="POST" class="d-inline">
                  @csrf
                  <!-- Hidden inputs untuk preserve filters -->
                  <input type="hidden" name="search" value="{{ request('search') }}">
                  <input type="hidden" name="status" value="{{ request('status') }}">
                  <input type="hidden" name="jenis_pengajuan" value="{{ request('jenis_pengajuan') }}">
                  <input type="hidden" name="per_page" value="{{ request('per_page') }}">
                  <input type="hidden" name="page" value="{{ request('page') }}">

                  <button type="submit" class="text-red-600 hover:text-red-800"
                    onclick="return handleRejectConfirmMobile(event)">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                      <path fill-rule="evenodd"
                        d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                        clip-rule="evenodd" />
                    </svg>
                  </button>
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
          @empty
          <div class="text-center py-8 text-gray-500 dark:text-gray-400">
            Tidak ada data pengajuan yang ditemukan
          </div>
          @endforelse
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
  <div id="detailModal"
    class="fixed inset-0 bg-black/50 dark:bg-black/70 flex items-center justify-center p-4 hidden z-50">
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

      <!-- Modal Body with Loading State -->
      <div class="p-6 overflow-y-auto max-h-[calc(90vh-130px)]">
        <div id="detailContent"></div>
        <div id="detailLoading" class="hidden">
          <div class="flex justify-center items-center py-8">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-primary-500"></div>
          </div>
        </div>
      </div>
    </div>
  </div>
</x-apps>

<!-- JavaScript -->
<script>
  (function() {
    'use strict';

    // Cache DOM elements
    const elements = {
      selectAll: document.getElementById('select-all'),
      bulkDeleteBtn: document.getElementById('bulk-delete-btn'),
      bulkDeleteForm: document.getElementById('bulk-delete-form'),
      idsToDelete: document.getElementById('ids-to-delete'),
      selectedCount: document.getElementById('selected-count'),
      detailModal: document.getElementById('detailModal'),
      detailContent: document.getElementById('detailContent'),
      detailLoading: document.getElementById('detailLoading')
    };

    // Event delegation for checkboxes
    document.addEventListener('change', function(e) {
      if (e.target.classList.contains('item-checkbox')) {
        updateBulkDeleteButton();
        updateSelectAllCheckbox();
      }
    });

    // Select all functionality
    if (elements.selectAll) {
      elements.selectAll.addEventListener('change', function() {
        const checkboxes = document.querySelectorAll('.item-checkbox');
        checkboxes.forEach(cb => cb.checked = this.checked);
        updateBulkDeleteButton();
      });
    }

    function updateBulkDeleteButton() {
      const checkedBoxes = document.querySelectorAll('.item-checkbox:checked');
      const count = checkedBoxes.length;

      elements.bulkDeleteBtn.classList.toggle('hidden', count === 0);
      if (elements.selectedCount) {
        elements.selectedCount.textContent = count;
      }
    }

    function updateSelectAllCheckbox() {
      const checkboxes = document.querySelectorAll('.item-checkbox');
      const checkedBoxes = document.querySelectorAll('.item-checkbox:checked');

      if (elements.selectAll) {
        elements.selectAll.checked = checkboxes.length > 0 && checkboxes.length === checkedBoxes.length;
        elements.selectAll.indeterminate = checkedBoxes.length > 0 && checkedBoxes.length < checkboxes.length;
      }
    }

    // SweetAlert Confirmation Functions untuk Desktop (Form Submit)
    window.handleApproveConfirm = function(event) {
      event.preventDefault();

      Swal.fire({
        title: 'Konfirmasi Persetujuan',
        text: 'Apakah Anda yakin ingin menyetujui pengajuan ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10B981',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Ya, Setujui!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          event.target.submit();
        }
      });

      return false;
    };

    window.handleRejectConfirm = function(event) {
      event.preventDefault();

      Swal.fire({
        title: 'Konfirmasi Penolakan',
        text: 'Apakah Anda yakin ingin menolak pengajuan ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Ya, Tolak!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          event.target.submit();
        }
      });

      return false;
    };

    // SweetAlert Confirmation Functions untuk Mobile (Button Click)
    window.handleApproveConfirmMobile = function(event) {
      event.preventDefault();

      Swal.fire({
        title: 'Konfirmasi Persetujuan',
        text: 'Apakah Anda yakin ingin menyetujui pengajuan ini?',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#10B981',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Ya, Setujui!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          event.target.closest('form').submit();
        }
      });

      return false;
    };

    window.handleRejectConfirmMobile = function(event) {
      event.preventDefault();

      Swal.fire({
        title: 'Konfirmasi Penolakan',
        text: 'Apakah Anda yakin ingin menolak pengajuan ini?',
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#EF4444',
        cancelButtonColor: '#6B7280',
        confirmButtonText: 'Ya, Tolak!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          event.target.closest('form').submit();
        }
      });

      return false;
    };

    // Bulk delete confirmation
    window.confirmBulkDelete = function() {
      const checkedBoxes = document.querySelectorAll('.item-checkbox:checked');
      const count = checkedBoxes.length;

      if (count === 0) return;

      Swal.fire({
        title: 'Konfirmasi Hapus',
        text: `Apakah Anda yakin ingin menghapus ${count} data yang dipilih?`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'Ya, Hapus!',
        cancelButtonText: 'Batal'
      }).then((result) => {
        if (result.isConfirmed) {
          const selectedIds = Array.from(checkedBoxes).map(cb => cb.value);
          elements.idsToDelete.value = selectedIds.join(',');
          elements.bulkDeleteForm.submit();
        }
      });
    };

    // Show detail with loading state
    window.showDetail = async function(id) {
      elements.detailModal.classList.remove('hidden');
      elements.detailContent.innerHTML = '';
      elements.detailLoading.classList.remove('hidden');

      try {
        const response = await fetch(`/pengajuan/${id}/detail`);
        if (!response.ok) throw new Error('Network response was not ok');

        const data = await response.json();
        elements.detailLoading.classList.add('hidden');
        elements.detailContent.innerHTML = renderDetailContent(data);
      } catch (error) {
        console.error('Error:', error);
        elements.detailLoading.classList.add('hidden');

        Swal.fire({
          icon: 'error',
          title: 'Error',
          text: 'Terjadi kesalahan saat mengambil detail pengajuan'
        });
      }
    };

    // Render detail content
    function renderDetailContent(data) {
      const badgeColors = {
        'Edit Data Generus': 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-300',
        'Naik Kelas': 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-300',
        'Pindah Sambung': 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-300',
        'Tambah Generus': 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-300',
        'Hapus Generus': 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-300'
      };

      let html = `<div class="space-y-6">
                <div class="mb-6">
                    <span class="px-3 py-1 rounded-full text-sm font-medium ${badgeColors[data.jenis_pengajuan] || 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300'}">
                        ${data.jenis_pengajuan}
                    </span>
                </div>`;

      if (data.jenis_pengajuan === 'Tambah Generus') {
        html += renderTambahGenerusDetail(data);
      } else if (data.jenis_pengajuan === 'Hapus Generus') {
        html += renderHapusGenerusDetail(data);
      } else {
        html += renderUpdateDetail(data);
      }

      if (data.catatan) {
        html += `
                    <div class="mt-6 p-4 bg-gray-50 dark:bg-gray-700 rounded-lg">
                        <h4 class="font-semibold text-gray-900 dark:text-white mb-2">Catatan:</h4>
                        <p class="text-gray-700 dark:text-gray-300">${data.catatan}</p>
                    </div>`;
      }

      html += '</div>';
      return html;
    }

    function renderTambahGenerusDetail(data) {
      return `
                <div class="bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-4">
                        ${renderDataRow('Nama', data.nama_baru)}
                        ${renderDataRow('Gender', data.gender_baru === 'L' ? 'Laki-laki' : 'Perempuan')}
                        ${renderDataRow('Tanggal Lahir', formatDate(data.tanggal_lahir_baru))}
                        ${renderDataRow('WhatsApp', data.whatsapp_baru)}
                        ${renderDataRow('Jenjang', data.jenjang?.level)}
                        ${renderDataRow('Desa', data.village?.village)}
                        ${renderDataRow('Grup', data.group?.group)}
                        ${renderDataRow('Status', `${data.status_baru || '-'} (${data.ketstatus?.ket_status || '-'})`)}
                        ${renderDataRow('Status Pengajuan', getStatusBadge(data.status_pengajuan))}
                    </div>
                </div>`;
    }

    function renderUpdateDetail(data) {
      const sections = {
        'Edit Data Generus': ['Nama', 'Gender', 'Tanggal Lahir', 'WhatsApp'],
        'Naik Kelas': ['Jenjang', 'Status'],
        'Pindah Sambung': ['Desa', 'Grup']
      };

      const currentSection = sections[data.jenis_pengajuan] || [];

      return `
                <div class="space-y-6">
                    ${renderSection('Data Personal', ['Nama', 'Gender', 'Tanggal Lahir', 'WhatsApp'], data,
                        currentSection.some(field => ['Nama', 'Gender', 'Tanggal Lahir', 'WhatsApp'].includes(field)))}
                    ${renderSection('Data Akademik', ['Jenjang', 'Status'], data,
                        currentSection.includes('Jenjang') || currentSection.includes('Status'))}
                    ${renderSection('Data Lokasi', ['Desa', 'Grup'], data,
                        currentSection.includes('Desa') || currentSection.includes('Grup'))}
                </div>`;
    }

    // NEW FUNCTION: Render detail untuk Hapus Generus
    function renderHapusGenerusDetail(data) {
      // Helper function untuk convert alasan hapus ke label yang readable
      function getAlasanHapusLabel(alasan) {
        const labels = {
          'menikah': 'Generus Sudah Menikah',
          'pindah_daerah_lain': 'Generus Pindah Sambung Ke Daerah Lain',
          'lainnya': 'Alasan Lainnya'
        };
        return labels[alasan] || alasan;
      }

      let html = `
      <div class="bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 rounded-lg p-4 mb-6">
        <h4 class="text-red-800 dark:text-red-300 font-medium flex items-center mb-4">
          <svg class="w-5 h-5 mr-2" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" clip-rule="evenodd" />
            <path fill-rule="evenodd" d="M4 5a2 2 0 012-2v1a1 1 0 001 1h6a1 1 0 001-1V3a2 2 0 012 2v6.5a1.5 1.5 0 01-1.5 1.5h-9A1.5 1.5 0 014 11.5V5z" clip-rule="evenodd" />
          </svg>
          Detail Penghapusan Generus
        </h4>
        
        <div class="space-y-4">`;

      // Informasi Generus yang akan dihapus
      if (data.generation) {
        html += `
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4 p-3 bg-white dark:bg-gray-800 rounded-lg border border-red-200 dark:border-red-700">
            <div>
              <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Nama Generus:</span>
              <span class="ml-2 text-sm font-semibold text-gray-900 dark:text-white">${data.generation.name || '-'}</span>
            </div>
            <div>
              <span class="text-sm font-medium text-gray-600 dark:text-gray-400">NIG:</span>
              <span class="ml-2 text-sm font-mono text-gray-900 dark:text-white">${data.generation.NIG || '-'}</span>
            </div>
            <div>
              <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Desa:</span>
              <span class="ml-2 text-sm text-gray-900 dark:text-white">${data.generation.village?.village || '-'}</span>
            </div>
            <div>
              <span class="text-sm font-medium text-gray-600 dark:text-gray-400">Kelompok:</span>
              <span class="ml-2 text-sm text-gray-900 dark:text-white">${data.generation.group?.group || '-'}</span>
            </div>
          </div>`;
      }

      // Alasan Penghapusan
      if (data.alasan_hapus) {
        html += `
          <div>
            <label class="block text-sm font-medium text-red-700 dark:text-red-300 mb-2">Alasan Penghapusan:</label>
            <div class="p-3 bg-red-100 dark:bg-red-800/30 rounded-lg">
              <p class="text-red-900 dark:text-red-100 font-medium">${getAlasanHapusLabel(data.alasan_hapus)}</p>
            </div>
          </div>`;

        // Detail alasan jika "lainnya"
        if (data.alasan_hapus === 'lainnya' && data.alasan_hapus_detail) {
          html += `
          <div>
            <label class="block text-sm font-medium text-red-700 dark:text-red-300 mb-2">Detail Alasan:</label>
            <div class="p-3 bg-red-100 dark:bg-red-800/30 rounded-lg border border-red-300 dark:border-red-600">
              <p class="text-red-900 dark:text-red-100 text-sm whitespace-pre-wrap">${data.alasan_hapus_detail}</p>
            </div>
          </div>`;
        }
      }

      // Peringatan
      html += `
          <div class="mt-4 p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800 rounded-lg">
            <div class="flex items-start">
              <svg class="w-5 h-5 text-amber-600 dark:text-amber-400 mr-2 mt-0.5 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
              </svg>
              <div>
                <h5 class="text-amber-800 dark:text-amber-200 font-medium">Perhatian!</h5>
                <p class="text-amber-700 dark:text-amber-300 text-sm mt-1">
                  Setelah pengajuan ini disetujui, generus akan dihapus dari sistem utama dan dipindahkan ke history penghapusan. 
                  Data dapat dipulihkan oleh Superadmin jika diperlukan.
                </p>
              </div>
            </div>
          </div>
        </div>
      </div>`;

      return html;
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
                                ${fields.map(field => renderTableRow(field, data, isActiveSection && fields.includes(field))).join('')}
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
          before: data.generation?.gender === 'L' ? 'Laki-laki' : 'Perempuan',
          after: data.gender_baru === 'L' ? 'Laki-laki' : 'Perempuan'
        },
        'Tanggal Lahir': {
          before: formatDate(data.generation?.born_date),
          after: formatDate(data.tanggal_lahir_baru)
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

    function formatDate(dateString) {
      if (!dateString) return '-';
      const date = new Date(dateString);
      return date.toLocaleDateString('id-ID', {
        day: '2-digit',
        month: 'long',
        year: 'numeric'
      });
    }

    function getStatusBadge(status) {
      const badges = {
        'pending': '<span class="px-2 py-1 text-xs font-medium bg-yellow-100 text-yellow-800 rounded-full">Pending</span>',
        'approved': '<span class="px-2 py-1 text-xs font-medium bg-green-100 text-green-800 rounded-full">Disetujui</span>',
        'rejected': '<span class="px-2 py-1 text-xs font-medium bg-red-100 text-red-800 rounded-full">Ditolak</span>'
      };
      return badges[status] || status;
    }

    // Close modal
    window.closeModal = function() {
      elements.detailModal.classList.add('hidden');
    };

    // Close modal when clicking outside
    elements.detailModal.addEventListener('click', function(e) {
      if (e.target === this) {
        closeModal();
      }
    });

    // Close modal with Escape key
    document.addEventListener('keydown', function(e) {
      if (e.key === 'Escape' && !elements.detailModal.classList.contains('hidden')) {
        closeModal();
      }
    });

    // Initial setup
    updateBulkDeleteButton();
  })();
</script>