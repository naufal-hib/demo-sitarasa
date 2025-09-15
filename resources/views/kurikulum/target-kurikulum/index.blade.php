<x-apps>
  <x-slot name="header">
    <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
      {{ __('Target Kurikulum PPG Sukoharjo') }}
    </h2>
  </x-slot>

  <div class="py-12 min-h-screen">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

      <!-- Header Section - PERBAIKAN: Hapus tahun ajaran -->
      <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg mb-6">
        <div class="p-6">
          <div class="flex flex-col md:flex-row md:items-center md:justify-between">
            <div>
              <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                Target Kurikulum Per Tingkat
              </h3>
              <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                Standar target pembelajaran untuk semua tingkatan
              </p>
            </div>

            {{-- PERBAIKAN: Hapus button atur tahun ajaran --}}
            {{-- Button tidak diperlukan karena target kurikulum adalah standar --}}
          </div>
        </div>
      </div>

      {{-- STYLE UNTUK HOVER EFFECT --}}
      <style>
      .category-card {
        transition: all 0.3s ease;
      }

      .category-card:hover {
        transform: translateY(-2px);
      }

      .level-item {
        transition: all 0.2s ease;
      }

      .level-item:hover {
        background: linear-gradient(135deg, #f3f4f6 0%, #e5e7eb 100%);
      }
      </style>

      {{-- CABERAWIT SECTION --}}
      @php
      $caberawitLevels = $classLevels->filter(function($level) {
      return str_starts_with($level, 'CABERAWIT_');
      })->values();
      @endphp

      @if($caberawitLevels->count() > 0)
      <div
        class="category-card bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 mb-8 overflow-hidden">
        <div
          class="bg-gradient-to-r from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 px-6 py-4 border-b border-purple-200 dark:border-purple-700">
          <div class="flex items-center">
            <div class="w-10 h-10 bg-purple-500 rounded-lg flex items-center justify-center mr-3">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253">
                </path>
              </svg>
            </div>
            <div>
              <h2 class="text-lg font-semibold text-purple-800 dark:text-purple-200">CABERAWIT</h2>
              <p class="text-sm text-purple-600 dark:text-purple-300">Tingkat Dasar (TK - SD)</p>
            </div>
          </div>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($caberawitLevels as $classLevel)
            @php
            // PERBAIKAN: Hapus filter tahun ajaran pada hitungan
            $semester1Count = \App\Models\KurikulumTarget::where('class_level', $classLevel)
            ->where('is_active', true)
            ->where('semester', 1)
            ->count();

            $semester2Count = \App\Models\KurikulumTarget::where('class_level', $classLevel)
            ->where('is_active', true)
            ->where('semester', 2)
            ->count();

            $unassignedCount = \App\Models\KurikulumTarget::where('class_level', $classLevel)
            ->where('is_active', true)
            ->whereNull('semester')
            ->count();

            $totalCount = $semester1Count + $semester2Count + $unassignedCount;
            @endphp

            <div
              class="level-item bg-gray-50 dark:bg-gray-700 rounded-lg p-4 border border-gray-200 dark:border-gray-600">
              <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-gray-900 dark:text-gray-100">
                  {{ $classLevelNames[$classLevel] ?? $classLevel }}
                </h3>
                <span
                  class="text-xs bg-purple-100 dark:bg-purple-800 text-purple-700 dark:text-purple-200 px-2 py-1 rounded-full">
                  @switch($classLevel)
                  @case('CABERAWIT_A') TK-PAUD @break
                  @case('CABERAWIT_B') SD 1-2 @break
                  @case('CABERAWIT_C') SD 3-4 @break
                  @case('CABERAWIT_D') SD 5-6 @break
                  @endswitch
                </span>
              </div>
              <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Total Target:</span>
                  <span class="font-medium text-gray-900 dark:text-gray-100">{{ $totalCount }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Semester 1:</span>
                  <span class="font-medium text-green-600 dark:text-green-400">{{ $semester1Count }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Semester 2:</span>
                  <span class="font-medium text-blue-600 dark:text-blue-400">{{ $semester2Count }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Belum Ditentukan:</span>
                  <span class="font-medium text-amber-600 dark:text-amber-400">{{ $unassignedCount }}</span>
                </div>
              </div>
              <a href="{{ route('kurikulum.target-kurikulum.show', $classLevel) }}"
                class="w-full mt-4 bg-purple-600 hover:bg-purple-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors text-center block">
                Lihat Target
              </a>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      @endif

      {{-- PRA REMAJA SECTION --}}
      @php
      $praRemajaLevels = $classLevels->filter(function($level) {
      return str_starts_with($level, 'PRAREMAJA_');
      })->values();
      @endphp

      @if($praRemajaLevels->count() > 0)
      <div
        class="category-card bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 mb-8 overflow-hidden">
        <div
          class="bg-gradient-to-r from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 px-6 py-4 border-b border-green-200 dark:border-green-700">
          <div class="flex items-center">
            <div class="w-10 h-10 bg-green-500 rounded-lg flex items-center justify-center mr-3">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>
            <div>
              <h2 class="text-lg font-semibold text-green-800 dark:text-green-200">PRA REMAJA</h2>
              <p class="text-sm text-green-600 dark:text-green-300">Tingkat SMP (Kelas 1-3)</p>
            </div>
          </div>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($praRemajaLevels as $classLevel)
            @php
            $semester1Count = \App\Models\KurikulumTarget::where('class_level', $classLevel)
            ->where('is_active', true)
            ->where('semester', 1)
            ->count();

            $semester2Count = \App\Models\KurikulumTarget::where('class_level', $classLevel)
            ->where('is_active', true)
            ->where('semester', 2)
            ->count();

            $unassignedCount = \App\Models\KurikulumTarget::where('class_level', $classLevel)
            ->where('is_active', true)
            ->whereNull('semester')
            ->count();

            $totalCount = $semester1Count + $semester2Count + $unassignedCount;
            @endphp

            <div
              class="level-item bg-gray-50 dark:bg-gray-700 rounded-lg p-4 border border-gray-200 dark:border-gray-600">
              <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-gray-900 dark:text-gray-100">
                  {{ $classLevelNames[$classLevel] ?? $classLevel }}
                </h3>
                <span
                  class="text-xs bg-green-100 dark:bg-green-800 text-green-700 dark:text-green-200 px-2 py-1 rounded-full">
                  @switch($classLevel)
                  @case('PRAREMAJA_1') SMP 1 @break
                  @case('PRAREMAJA_2') SMP 2 @break
                  @case('PRAREMAJA_3') SMP 3 @break
                  @endswitch
                </span>
              </div>
              <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Total Target:</span>
                  <span class="font-medium text-gray-900 dark:text-gray-100">{{ $totalCount }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Semester 1:</span>
                  <span class="font-medium text-green-600 dark:text-green-400">{{ $semester1Count }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Semester 2:</span>
                  <span class="font-medium text-blue-600 dark:text-blue-400">{{ $semester2Count }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Belum Ditentukan:</span>
                  <span class="font-medium text-amber-600 dark:text-amber-400">{{ $unassignedCount }}</span>
                </div>
              </div>
              <a href="{{ route('kurikulum.target-kurikulum.show', $classLevel) }}"
                class="w-full mt-4 bg-green-600 hover:bg-green-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors text-center block">
                Lihat Target
              </a>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      @endif

      {{-- REMAJA SECTION --}}
      @php
      $remajaLevels = $classLevels->filter(function($level) {
      return str_starts_with($level, 'REMAJA_');
      })->values();
      @endphp

      @if($remajaLevels->count() > 0)
      <div
        class="category-card bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 mb-8 overflow-hidden">
        <div
          class="bg-gradient-to-r from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 px-6 py-4 border-b border-blue-200 dark:border-blue-700">
          <div class="flex items-center">
            <div class="w-10 h-10 bg-blue-500 rounded-lg flex items-center justify-center mr-3">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z">
                </path>
              </svg>
            </div>
            <div>
              <h2 class="text-lg font-semibold text-blue-800 dark:text-blue-200">REMAJA</h2>
              <p class="text-sm text-blue-600 dark:text-blue-300">Tingkat SMA (Kelas 1-3)</p>
            </div>
          </div>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach($remajaLevels as $classLevel)
            @php
            $semester1Count = \App\Models\KurikulumTarget::where('class_level', $classLevel)
            ->where('is_active', true)
            ->where('semester', 1)
            ->count();

            $semester2Count = \App\Models\KurikulumTarget::where('class_level', $classLevel)
            ->where('is_active', true)
            ->where('semester', 2)
            ->count();

            $unassignedCount = \App\Models\KurikulumTarget::where('class_level', $classLevel)
            ->where('is_active', true)
            ->whereNull('semester')
            ->count();

            $totalCount = $semester1Count + $semester2Count + $unassignedCount;
            @endphp

            <div
              class="level-item bg-gray-50 dark:bg-gray-700 rounded-lg p-4 border border-gray-200 dark:border-gray-600">
              <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-gray-900 dark:text-gray-100">
                  {{ $classLevelNames[$classLevel] ?? $classLevel }}
                </h3>
                <span
                  class="text-xs bg-blue-100 dark:bg-blue-800 text-blue-700 dark:text-blue-200 px-2 py-1 rounded-full">
                  @switch($classLevel)
                  @case('REMAJA_1') SMA 1 @break
                  @case('REMAJA_2') SMA 2 @break
                  @case('REMAJA_3') SMA 3 @break
                  @endswitch
                </span>
              </div>
              <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Total Target:</span>
                  <span class="font-medium text-gray-900 dark:text-gray-100">{{ $totalCount }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Semester 1:</span>
                  <span class="font-medium text-green-600 dark:text-green-400">{{ $semester1Count }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Semester 2:</span>
                  <span class="font-medium text-blue-600 dark:text-blue-400">{{ $semester2Count }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Belum Ditentukan:</span>
                  <span class="font-medium text-amber-600 dark:text-amber-400">{{ $unassignedCount }}</span>
                </div>
              </div>
              <a href="{{ route('kurikulum.target-kurikulum.show', $classLevel) }}"
                class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors text-center block">
                Lihat Target
              </a>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      @endif

      {{-- PRA NIKAH SECTION --}}
      @php
      $pranikahLevels = $classLevels->filter(function($level) {
      return str_starts_with($level, 'PRANIKAH');
      })->values();
      @endphp

      @if($pranikahLevels->count() > 0)
      <div
        class="category-card bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 mb-8 overflow-hidden">
        <div
          class="bg-gradient-to-r from-orange-50 to-orange-100 dark:from-orange-900/20 dark:to-orange-800/20 px-6 py-4 border-b border-orange-200 dark:border-orange-700">
          <div class="flex items-center">
            <div class="w-10 h-10 bg-orange-500 rounded-lg flex items-center justify-center mr-3">
              <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z">
                </path>
              </svg>
            </div>
            <div>
              <h2 class="text-lg font-semibold text-orange-800 dark:text-orange-200">PRA NIKAH</h2>
              <p class="text-sm text-orange-600 dark:text-orange-300">Persiapan Pernikahan (Usia 19-30)</p>
            </div>
          </div>
        </div>
        <div class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($pranikahLevels as $classLevel)
            @php
            $semester1Count = \App\Models\KurikulumTarget::where('class_level', $classLevel)
            ->where('is_active', true)
            ->where('semester', 1)
            ->count();

            $semester2Count = \App\Models\KurikulumTarget::where('class_level', $classLevel)
            ->where('is_active', true)
            ->where('semester', 2)
            ->count();

            $unassignedCount = \App\Models\KurikulumTarget::where('class_level', $classLevel)
            ->where('is_active', true)
            ->whereNull('semester')
            ->count();

            $totalCount = $semester1Count + $semester2Count + $unassignedCount;
            @endphp

            <div
              class="level-item bg-gray-50 dark:bg-gray-700 rounded-lg p-4 border border-gray-200 dark:border-gray-600">
              <div class="flex items-center justify-between mb-3">
                <h3 class="font-semibold text-gray-900 dark:text-gray-100">
                  {{ $classLevelNames[$classLevel] ?? $classLevel }}
                </h3>
                <span
                  class="text-xs bg-orange-100 dark:bg-orange-800 text-orange-700 dark:text-orange-200 px-2 py-1 rounded-full">
                  @switch($classLevel)
                  @case('PRANIKAH1') 19-20 @break
                  @case('PRANIKAH2') 21-24 @break
                  @case('PRANIKAH3') 25-27 @break
                  @case('PRANIKAH4') 27-30 @break
                  @endswitch
                </span>
              </div>
              <div class="space-y-2 text-sm">
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Total Target:</span>
                  <span class="font-medium text-gray-900 dark:text-gray-100">{{ $totalCount }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Semester 1:</span>
                  <span class="font-medium text-green-600 dark:text-green-400">{{ $semester1Count }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Semester 2:</span>
                  <span class="font-medium text-blue-600 dark:text-blue-400">{{ $semester2Count }}</span>
                </div>
                <div class="flex justify-between">
                  <span class="text-gray-600 dark:text-gray-400">Belum Ditentukan:</span>
                  <span class="font-medium text-amber-600 dark:text-amber-400">{{ $unassignedCount }}</span>
                </div>
              </div>
              <a href="{{ route('kurikulum.target-kurikulum.show', $classLevel) }}"
                class="w-full mt-4 bg-orange-600 hover:bg-orange-700 text-white text-sm font-medium py-2 px-4 rounded-lg transition-colors text-center block">
                Lihat Target
              </a>
            </div>
            @endforeach
          </div>
        </div>
      </div>
      @endif

    </div>
  </div>

  {{-- PERBAIKAN: Hapus modal tahun ajaran dan JavaScript --}}
  {{-- Modal tidak diperlukan karena target kurikulum adalah standar --}}

</x-apps>