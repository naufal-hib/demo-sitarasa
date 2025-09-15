<x-apps>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      {{ __('Munaqosyah ') }} {{ $generation->name }}
    </h2>
  </x-slot>


  <div class="py-6 min-h-screen">
    <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

      <!-- Main Card -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
        <div class="p-8">

          <!-- Header -->
          <div class="text-center mb-6">
            <h3 class="text-xl font-bold text-gray-900 dark:text-gray-100">Data Saat ini</h3>
          </div>

          <!-- Data Information - COMPACT SINGLE LINE -->
          <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4 mb-8">
            <div class="text-center">
              <p class="text-gray-700 dark:text-gray-300">
                <span class="font-medium">Jenjang:</span> {{ $generation->level->level ?? 'Pra Remaja' }} |
                <span class="font-medium">Kelas:</span> {{ $generation->status->ket_status ?? 'Sekolah' }}
                @if($generation->current_class)
                Kelas {{ $generation->current_class }}
                @endif |
                <span class="font-medium">Materi Seharusnya:</span>
                <span class="text-blue-600 dark:text-blue-400 font-semibold">
                  @switch($expectedClass)
                  @case('PRAREMAJA_3') Pra Remaja Kelas 3 SMP @break
                  @case('PRAREMAJA_2') Pra Remaja Kelas 2 SMP @break
                  @case('PRAREMAJA_1') Pra Remaja Kelas 1 SMP @break
                  @case('REMAJA_3') Remaja Kelas 3 SMA @break
                  @case('REMAJA_2') Remaja Kelas 2 SMA @break
                  @case('REMAJA_1') Remaja Kelas 1 SMA @break
                  @case('CABERAWIT_D') Caberawit D @break
                  @case('CABERAWIT_C') Caberawit C @break
                  @case('CABERAWIT_B') Caberawit B @break
                  @case('CABERAWIT_A') Caberawit A @break
                  @case('PRANIKAH1') Pranikah 1 (19-20 thn) @break
                  @case('PRANIKAH2') Pranikah 2 (21-24 thn) @break
                  @case('PRANIKAH3') Pranikah 3 (25-27 thn) @break
                  @case('PRANIKAH4') Pranikah 4 (28-30 thn) @break
                  @default {{ $expectedClass }}
                  @endswitch
                </span>
              </p>
            </div>
          </div>

          <!-- Main Question -->
          <div class="text-center mb-8">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-2">
              Apakah {{ $generation->name }} Mempelajari Sesuai Dengan Materi Kelas Yang sudah disesuaikan dari PPG?
            </h2>
            <p class="text-gray-600 dark:text-gray-400 text-sm">
              Yaitu Materi {{ $generation->name }}
              @switch($expectedClass)
              @case('PRAREMAJA_3') Pra Remaja Kelas 3 SMP @break
              @case('PRAREMAJA_2') Pra Remaja Kelas 2 SMP @break
              @case('PRAREMAJA_1') Pra Remaja Kelas 1 SMP @break
              @case('REMAJA_3') Remaja Kelas 3 SMA @break
              @case('REMAJA_2') Remaja Kelas 2 SMA @break
              @case('REMAJA_1') Remaja Kelas 1 SMA @break
              @case('CABERAWIT_D') Caberawit D @break
              @case('CABERAWIT_C') Caberawit C @break
              @case('CABERAWIT_B') Caberawit B @break
              @case('CABERAWIT_A') Caberawit A @break
              @case('PRANIKAH1') Pranikah 1 @break
              @case('PRANIKAH2') Pranikah 2 @break
              @case('PRANIKAH3') Pranikah 3 @break
              @case('PRANIKAH4') Pranikah 4 @break
              @default {{ $expectedClass }}
              @endswitch
              ()
            </p>
          </div>

          <!-- Answer Buttons - LAYOUT SEPERTI GAMBAR 5 -->
          <div class="flex flex-col sm:flex-row gap-6 justify-center mb-8">

            <!-- YA Button -->
            <div class="flex-1 max-w-md">
              <button onclick="confirmYes()"
                class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-6 px-8 rounded-lg transition duration-200 text-center">
                <div class="text-2xl mb-2">YA</div>
                <div class="text-sm leading-relaxed">
                  Tekan Ya Jika Sesuai, Maka {{ $generation->name }} akan Melaksanakan Ujian Munaqosyah Pada Jenjang
                  @switch($expectedClass)
                  @case('PRAREMAJA_3') Pra Remaja Kelas 3 SMP @break
                  @case('PRAREMAJA_2') Pra Remaja Kelas 2 SMP @break
                  @case('PRAREMAJA_1') Pra Remaja Kelas 1 SMP @break
                  @case('REMAJA_3') Remaja Kelas 3 SMA @break
                  @case('REMAJA_2') Remaja Kelas 2 SMA @break
                  @case('REMAJA_1') Remaja Kelas 1 SMA @break
                  @case('CABERAWIT_D') Caberawit D @break
                  @case('CABERAWIT_C') Caberawit C @break
                  @case('CABERAWIT_B') Caberawit B @break
                  @case('CABERAWIT_A') Caberawit A @break
                  @case('PRANIKAH1') Pranikah 1 @break
                  @case('PRANIKAH2') Pranikah 2 @break
                  @case('PRANIKAH3') Pranikah 3 @break
                  @case('PRANIKAH4') Pranikah 4 @break
                  @default {{ $expectedClass }}
                  @endswitch
                </div>
              </button>
            </div>

            <!-- TIDAK Button -->
            <div class="flex-1 max-w-md">
              <button onclick="confirmNo()"
                class="w-full bg-red-600 hover:bg-red-700 text-white font-bold py-6 px-8 rounded-lg transition duration-200 text-center">
                <div class="text-2xl mb-2">TIDAK</div>
                <div class="text-sm leading-relaxed">
                  Tekan Tidak Jika {{ $generation->name }} Menerima Materi tidak sesuai dengan kelasnya, maka nanti
                  Pengajar akan memilih kelas manual sesuai yang di ajarkan ke {{ $generation->name }}
                </div>
              </button>
            </div>

          </div>

          <!-- Back Button -->
          <div class="text-center">
            <a href="{{ route('kurikulum.pencapaian-generus.index') }}"
              class="inline-flex items-center px-6 py-2 bg-gray-600 border border-transparent rounded-md font-semibold text-sm text-white uppercase tracking-widest hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500 transition duration-150 ease-in-out">
              <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18">
                </path>
              </svg>
              KEMBALI
            </a>
          </div>

        </div>
      </div>

    </div>
  </div>

  <script>
    function confirmYes() {
      // Redirect ke form assessment langsung dengan kelas yang seharusnya (status: Sesuai)
      window.location.href =
        '{{ route("kurikulum.munaqosyah.assessment-form", $generation) }}?session_id={{ request("session_id") }}&use_current_class=true';
    }

    function confirmNo() {
      // Redirect ke halaman pilih materi kelas (untuk disesuaikan manual)
      window.location.href =
        '{{ route("kurikulum.munaqosyah.select-material", $generation) }}?session_id={{ request("session_id") }}';
    }
  </script>

</x-apps>