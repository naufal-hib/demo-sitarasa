<!-- Enhanced Sidebar - FINAL FIXES -->
<aside
  class="fixed top-0 left-0 z-40 w-64 h-screen pt-16 transition-all duration-300 -translate-x-full bg-white/95 dark:bg-gray-900/95 backdrop-blur-xl border-r border-gray-200/50 dark:border-gray-700/50 lg:translate-x-0 shadow-2xl shadow-gray-200/20 dark:shadow-gray-900/40"
  aria-label="Sidenav" id="drawer-navigation">

  <!-- Sidebar Content with Fixed Scroll -->
  <div class="relative h-full flex flex-col">

    <!-- Scrollable Content Area -->
    <div
      class="flex-1 overflow-y-auto py-4 px-3 scrollbar-thin scrollbar-track-transparent scrollbar-thumb-gray-300 dark:scrollbar-thumb-gray-600">

      <!-- Welcome Card - IMPROVED -->
      <div
        class="mb-4 p-3 bg-gradient-to-br from-primary-500/10 to-primary-600/10 dark:from-primary-500/5 dark:to-primary-600/5 rounded-xl border border-primary-200/30 dark:border-primary-700/30">
        <div class="flex items-center space-x-2.5">
          <!-- Animated Wave Hand Icon -->
          <div class="p-2 bg-gradient-to-br from-primary-500 to-primary-600 rounded-lg shadow-lg">
            <svg class="w-4 h-4 text-white animate-bounce" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z">
              </path>
            </svg>
          </div>
          <div class="min-w-0 flex-1">
            <h3 class="text-sm font-semibold text-gray-900 dark:text-white">Selamat Datang!</h3>
            <p class="text-xs text-gray-600 dark:text-gray-400 truncate">{{ Auth::user()->name }}</p>
            <p class="text-xs text-gray-500 dark:text-gray-500">{{ Auth::user()->getRoleDisplayName() }}</p>
          </div>
        </div>
      </div>

      <!-- Main Navigation -->
      <nav class="space-y-2">

        <!-- Dashboard Item - SMALLER -->
        <div class="group">
          <a href="/dashboard"
            class="flex items-center p-2.5 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gradient-to-r hover:from-primary-500/10 hover:to-primary-600/10 dark:hover:from-primary-500/5 dark:hover:to-primary-600/5 transition-all duration-300 hover:scale-105 hover:shadow-md hover:shadow-primary-500/10"
            data-menu="dashboard">

            <!-- Icon Container - SMALLER -->
            <div
              class="flex-shrink-0 p-2 rounded-lg bg-gradient-to-br from-blue-500/10 to-blue-600/10 dark:from-blue-500/5 dark:to-blue-600/5 group-hover:from-blue-500/20 group-hover:to-blue-600/20 transition-all duration-300">
              <svg
                class="w-4 h-4 text-blue-600 dark:text-blue-400 group-hover:scale-110 transition-transform duration-300"
                fill="currentColor" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                  d="M3 15v3c0 .5523.44772 1 1 1h8v-8m-9 4v-4m0 4h9m-9-4V6c0-.55228.44772-1 1-1h16c.5523 0 1 .44772 1 1v4M3 11h11m6.25 5c0 1.2426-1.0073 2.25-2.25 2.25M20.25 16c0-1.2426-1.0073-2.25-2.25-2.25M20.25 16H21m-3 2.25c-1.2426 0-2.25-1.0074-2.25-2.25M18 18.25V19m-2.25-3c0-1.2426 1.0074-2.25 2.25-2.25M15.75 16H15m3-2.25V13m-1.591 1.409-.5303-.5303m4.2426 4.2426-.5303-.5303m-3.182 0-.5303.5303m4.2426-4.2426-.5303.5303" />
              </svg>
            </div>

            <!-- Label - SMALLER -->
            <span
              class="ml-3 text-sm font-medium group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-300">Dashboard</span>

            <!-- Active Indicator -->
            <div
              class="ml-auto w-1 h-6 bg-gradient-to-b from-primary-500 to-primary-600 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
          </a>
        </div>

        <!-- Generus Section - IMPROVED ACTIVE STATE -->
        @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
        auth()->user()->roles->pluck('name')->contains('admindaerah') ||
        auth()->user()->roles->pluck('name')->contains('admindesa') ||
        auth()->user()->roles->pluck('name')->contains('adminkelompok'))
        <div class="group" x-data="dropdownState('generus')" x-init="initDropdown()">
          <!-- Main Button -->
          <button type="button" @click="toggleDropdown()"
            class="w-full flex items-center p-2.5 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gradient-to-r hover:from-green-500/10 hover:to-green-600/10 dark:hover:from-green-500/5 dark:hover:to-green-600/5 transition-all duration-300 hover:scale-105 hover:shadow-md hover:shadow-green-500/10"
            :class="{ 'bg-gradient-to-r from-green-500/10 to-green-600/10 dark:from-green-500/5 dark:to-green-600/5': isOpen }"
            data-menu="generus">

            <!-- Icon Container - SMALLER -->
            <div
              class="flex-shrink-0 p-2 rounded-lg bg-gradient-to-br from-green-500/10 to-green-600/10 dark:from-green-500/5 dark:to-green-600/5 group-hover:from-green-500/20 group-hover:to-green-600/20 transition-all duration-300">
              <svg
                class="w-4 h-4 text-green-600 dark:text-green-400 group-hover:scale-110 transition-transform duration-300"
                fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
                  clip-rule="evenodd"></path>
              </svg>
            </div>

            <!-- Label - SMALLER -->
            <span
              class="flex-1 ml-3 text-left text-sm font-medium group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-300">Generus</span>

            <!-- Dropdown Arrow -->
            <svg class="w-4 h-4 text-gray-400 transition-transform duration-300" :class="{ 'rotate-180': isOpen }"
              fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                clip-rule="evenodd"></path>
            </svg>
          </button>

          <!-- Submenu with Persistent State -->
          <div x-show="isOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform -translate-y-2"
            x-transition:enter-end="opacity-100 transform translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform translate-y-0"
            x-transition:leave-end="opacity-0 transform -translate-y-2"
            class="mt-1 ml-3 space-y-1 border-l-2 border-green-500/20 pl-3">

            @if(auth()->user()->roles->pluck('name')->contains('superadmin'))
            <a href="/generations"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-green-500/5 hover:to-green-600/5 hover:text-green-600 dark:hover:text-green-400 transition-all duration-300 hover:scale-105"
              data-submenu="/generations">
              <div class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Data Seluruh Generus</span>
            </a>
            @endif

            @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
            auth()->user()->roles->pluck('name')->contains('admindaerah'))
            <a href="/generations/sedaerah"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-green-500/5 hover:to-green-600/5 hover:text-green-600 dark:hover:text-green-400 transition-all duration-300 hover:scale-105"
              data-submenu="/generations/sedaerah">
              <div class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Generus SeDaerah</span>
            </a>
            @endif

            @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
            auth()->user()->roles->pluck('name')->contains('admindesa'))
            <a href="/generations/sedesa"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-green-500/5 hover:to-green-600/5 hover:text-green-600 dark:hover:text-green-400 transition-all duration-300 hover:scale-105"
              data-submenu="/generations/sedesa">
              <div class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Generus SeDesa</span>
            </a>
            @endif

            @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
            auth()->user()->roles->pluck('name')->contains('adminkelompok'))
            <a href="/generations/sekelompok"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-green-500/5 hover:to-green-600/5 hover:text-green-600 dark:hover:text-green-400 transition-all duration-300 hover:scale-105"
              data-submenu="/generations/sekelompok">
              <div class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Generus SeKelompok</span>
            </a>
            @endif

            @if(auth()->user()->roles->pluck('name')->contains('superadmin'))
            <a href="/generations/ajuan"
              class="flex items-center justify-between p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-green-500/5 hover:to-green-600/5 hover:text-green-600 dark:hover:text-green-400 transition-all duration-300 hover:scale-105"
              data-submenu="/generations/ajuan">
              <div class="flex items-center">
                <div class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2.5 opacity-60"></div>
                <span class="text-xs">Data Ajuan</span>
              </div>
              @if(isset($pendingPengajuanCount) && $pendingPengajuanCount > 0)
              <span class="ml-2 px-2 py-0.5 text-xs font-semibold text-white bg-red-500 rounded-full animate-pulse">
                {{ $pendingPengajuanCount }}
              </span>
              @endif
            </a>

            <!-- ADD: History Delete Menu untuk Superadmin -->
            <a href="/generus/deleted-history"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-red-500/5 hover:to-red-600/5 hover:text-red-600 dark:hover:text-red-400 transition-all duration-300 hover:scale-105"
              data-submenu="/generus/deleted-history">
              <div class="flex items-center">
                <div class="w-1.5 h-1.5 rounded-full bg-red-500 mr-2.5 opacity-60"></div>
                <span class="text-xs">History Delete</span>
              </div>
              <!-- Optional: Badge untuk jumlah data terhapus -->
              <svg class="w-3.5 h-3.5 ml-auto text-red-500 opacity-60" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M9 2a1 1 0 000 2h2a1 1 0 100-2H9z" clip-rule="evenodd" />
                <path fill-rule="evenodd"
                  d="M4 5a2 2 0 012-2v1a1 1 0 001 1h6a1 1 0 001-1V3a2 2 0 012 2v6.5a1.5 1.5 0 01-1.5 1.5h-9A1.5 1.5 0 014 11.5V5z"
                  clip-rule="evenodd" />
              </svg>
            </a>
            @endif

            @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
            auth()->user()->roles->pluck('name')->contains('admindesa') ||
            auth()->user()->roles->pluck('name')->contains('admindaerah'))
            <a href="/generations/cetak-generus"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-green-500/5 hover:to-green-600/5 hover:text-green-600 dark:hover:text-green-400 transition-all duration-300 hover:scale-105"
              data-submenu="/generations/cetak-generus">
              <div class="w-1.5 h-1.5 rounded-full bg-green-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Cetak Data Generus</span>
            </a>
            @endif
          </div>
        </div>
        @endif

        <!-- Absensi Section -->
        @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
        auth()->user()->roles->pluck('name')->contains('admindaerah') ||
        auth()->user()->roles->pluck('name')->contains('admindesa') ||
        auth()->user()->roles->pluck('name')->contains('adminkelompok'))
        <div class="group" x-data="dropdownState('absensi')" x-init="initDropdown()">
          <!-- Main Button -->
          <button type="button" @click="toggleDropdown()"
            class="w-full flex items-center p-2.5 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gradient-to-r hover:from-purple-500/10 hover:to-purple-600/10 dark:hover:from-purple-500/5 dark:hover:to-purple-600/5 transition-all duration-300 hover:scale-105 hover:shadow-md hover:shadow-purple-500/10"
            :class="{ 'bg-gradient-to-r from-purple-500/10 to-purple-600/10 dark:from-purple-500/5 dark:to-purple-600/5': isOpen }"
            data-menu="absensi">

            <!-- Icon Container -->
            <div
              class="flex-shrink-0 p-2 rounded-lg bg-gradient-to-br from-purple-500/10 to-purple-600/10 dark:from-purple-500/5 dark:to-purple-600/5 group-hover:from-purple-500/20 group-hover:to-purple-600/20 transition-all duration-300">
              <svg
                class="w-4 h-4 text-purple-600 dark:text-purple-400 group-hover:scale-110 transition-transform duration-300"
                fill="currentColor" viewBox="0 0 24 24">
                <path stroke="currentColor" stroke-linejoin="round" stroke-width="2.5"
                  d="M4 4h6v6H4V4Zm10 10h6v6h-6v-6Zm0-10h6v6h-6V4Zm-4 10h.01v.01H10V14Zm0 4h.01v.01H10V18Zm-3 2h.01v.01H7V20Zm0-4h.01v.01H7V16Zm-3 2h.01v.01H4V18Zm0-4h.01v.01H4V14Z" />
                <path stroke="currentColor" stroke-linejoin="round" stroke-width="2.5"
                  d="M7 7h.01v.01H7V7Zm10 10h.01v.01H17V17Z" />
              </svg>
            </div>

            <!-- Label -->
            <span
              class="flex-1 ml-3 text-left text-sm font-medium group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-300">Absensi</span>

            <!-- Dropdown Arrow -->
            <svg class="w-4 h-4 text-gray-400 transition-transform duration-300" :class="{ 'rotate-180': isOpen }"
              fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                clip-rule="evenodd"></path>
            </svg>
          </button>

          <!-- Submenu -->
          <div x-show="isOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform -translate-y-2"
            x-transition:enter-end="opacity-100 transform translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform translate-y-0"
            x-transition:leave-end="opacity-0 transform -translate-y-2"
            class="mt-1 ml-3 space-y-1 border-l-2 border-purple-500/20 pl-3">

            @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
            auth()->user()->roles->pluck('name')->contains('admindaerah'))
            <a href="/attendance/kegiatan-daerah"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-purple-500/5 hover:to-purple-600/5 hover:text-purple-600 dark:hover:text-purple-400 transition-all duration-300 hover:scale-105"
              data-submenu="/attendance/kegiatan-daerah">
              <div class="w-1.5 h-1.5 rounded-full bg-purple-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Kegiatan Daerah</span>
            </a>
            @endif

            @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
            auth()->user()->roles->pluck('name')->contains('admindesa'))
            <a href="/attendance/kegiatan-desa"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-purple-500/5 hover:to-purple-600/5 hover:text-purple-600 dark:hover:text-purple-400 transition-all duration-300 hover:scale-105"
              data-submenu="/attendance/kegiatan-desa">
              <div class="w-1.5 h-1.5 rounded-full bg-purple-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Kegiatan Desa</span>
            </a>
            @endif

            @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
            auth()->user()->roles->pluck('name')->contains('adminkelompok'))
            <a href="/attendance/kegiatan-kelompok"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-purple-500/5 hover:to-purple-600/5 hover:text-purple-600 dark:hover:text-purple-400 transition-all duration-300 hover:scale-105"
              data-submenu="/attendance/kegiatan-kelompok">
              <div class="w-1.5 h-1.5 rounded-full bg-purple-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Kegiatan Kelompok</span>
            </a>
            @endif

            <!-- <a href="#"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-purple-500/5 hover:to-purple-600/5 hover:text-purple-600 dark:hover:text-purple-400 transition-all duration-300 hover:scale-105">
              <div class="w-1.5 h-1.5 rounded-full bg-purple-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Dashboard Kehadiran</span>
            </a> -->
          </div>
        </div>
        @endif

        <!-- Kurikulum Section -->
        <!-- Kurikulum Menu - UPDATED DENGAN ROLE-BASED ACCESS -->
        @if(auth()->user()->hasRole(['superadmin', 'admindaerah', 'admindesa', 'adminkelompok']))
        <div class="group" x-data="dropdownState('kurikulum')" x-init="initDropdown()">
          <!-- Main Button -->
          <button type="button" @click="toggleDropdown()"
            class="w-full flex items-center p-2.5 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gradient-to-r hover:from-orange-500/10 hover:to-orange-600/10 dark:hover:from-orange-500/5 dark:hover:to-orange-600/5 transition-all duration-300 hover:scale-105 hover:shadow-md hover:shadow-orange-500/10"
            :class="{ 'bg-gradient-to-r from-orange-500/10 to-orange-600/10 dark:from-orange-500/5 dark:to-orange-600/5': isOpen }"
            data-menu="kurikulum">

            <!-- Icon Container -->
            <div
              class="flex-shrink-0 p-2 rounded-lg bg-gradient-to-br from-orange-500/10 to-orange-600/10 dark:from-orange-500/5 dark:to-orange-600/5 group-hover:from-orange-500/20 group-hover:to-orange-600/20 transition-all duration-300">
              <svg
                class="w-4 h-4 text-orange-600 dark:text-orange-400 group-hover:scale-110 transition-transform duration-300"
                fill="currentColor" viewBox="0 0 20 20">
                <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
              </svg>
            </div>

            <!-- Label -->
            <span
              class="flex-1 ml-3 text-left text-sm font-medium group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-300">Kurikulum</span>

            <!-- Dropdown Arrow -->
            <svg class="w-4 h-4 text-gray-400 transition-transform duration-300" :class="{ 'rotate-180': isOpen }"
              fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                clip-rule="evenodd"></path>
            </svg>
          </button>

          <!-- Submenu -->
          <div x-show="isOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform -translate-y-2"
            x-transition:enter-end="opacity-100 transform translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform translate-y-0"
            x-transition:leave-end="opacity-0 transform -translate-y-2"
            class="mt-1 ml-3 space-y-1 border-l-2 border-orange-500/20 pl-3">

            <!-- Menu yang belum diimplementasi -->
            <!-- <a href="#"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-orange-500/5 hover:to-orange-600/5 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-300 hover:scale-105">
              <div class="w-1.5 h-1.5 rounded-full bg-orange-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Detail Kurikulum</span>
            </a> -->

            <!-- MENU TARGET KURIKULUM - BARU DITAMBAHKAN -->
            <a href="{{ route('kurikulum.target-kurikulum') }}"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-orange-500/5 hover:to-orange-600/5 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-300 hover:scale-105"
              data-submenu="/kurikulum/target-kurikulum">
              <div class="w-1.5 h-1.5 rounded-full bg-orange-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Target Kurikulum</span>
            </a>

            <!-- MENU DATA KURIKULUM - HANYA UNTUK SUPERADMIN & ADMIN DAERAH -->
            @if(auth()->user()->hasRole(['superadmin', 'admindaerah']))
            <a href="{{ route('kurikulum.data-kurikulum') }}"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-orange-500/5 hover:to-orange-600/5 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-300 hover:scale-105"
              data-submenu="/kurikulum/data-kurikulum">
              <div class="w-1.5 h-1.5 rounded-full bg-orange-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Data Kurikulum</span>
            </a>
            @endif

            <!-- MENU PENCAPAIAN GENERUS - SEMUA ADMIN BISA AKSES -->
            <a href="{{ route('kurikulum.pencapaian-generus.index') }}"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-orange-500/5 hover:to-orange-600/5 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-300 hover:scale-105"
              data-submenu="/kurikulum/pencapaian-generus">
              <div class="w-1.5 h-1.5 rounded-full bg-orange-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Pencapaian Generus</span>
            </a>

            <a href="{{ route('kurikulum.munaqosyah.index') }}"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-orange-500/5 hover:to-orange-600/5 hover:text-orange-600 dark:hover:text-orange-400 transition-all duration-300 hover:scale-105"
              data-submenu="/kurikulum/munaqosyah">
              <div class="w-1.5 h-1.5 rounded-full bg-orange-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Munaqosyah</span>
            </a>
          </div>
        </div>
        @endif
      </nav>

      <!-- Divider -->
      <div class="my-4 border-t border-gray-300/50 dark:border-gray-600/50"></div>

      <!-- Secondary Navigation -->
      <nav class="space-y-2">
        <!-- CAI Section -->
        @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
        auth()->user()->roles->pluck('name')->contains('admindaerah'))
        <div class="group" x-data="dropdownState('cai')" x-init="initDropdown()">
          <!-- Main Button -->
          <!-- <button type="button" @click="toggleDropdown()"
            class="w-full flex items-center p-2.5 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gradient-to-r hover:from-teal-500/10 hover:to-teal-600/10 dark:hover:from-teal-500/5 dark:hover:to-teal-600/5 transition-all duration-300 hover:scale-105 hover:shadow-md hover:shadow-teal-500/10"
            :class="{ 'bg-gradient-to-r from-teal-500/10 to-teal-600/10 dark:from-teal-500/5 dark:to-teal-600/5': isOpen }"
            data-menu="cai">

            
            <div
              class="flex-shrink-0 p-2 rounded-lg bg-gradient-to-br from-teal-500/10 to-teal-600/10 dark:from-teal-500/5 dark:to-teal-600/5 group-hover:from-teal-500/20 group-hover:to-teal-600/20 transition-all duration-300">
              <svg
                class="w-4 h-4 text-teal-600 dark:text-teal-400 group-hover:scale-110 transition-transform duration-300"
                fill="currentColor" viewBox="0 0 20 20">
                <path
                  d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z" />
              </svg>
            </div>

            
            <span
              class="flex-1 ml-3 text-left text-sm font-medium group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-300">CAI</span>

            
            <svg class="w-4 h-4 text-gray-400 transition-transform duration-300" :class="{ 'rotate-180': isOpen }"
              fill="currentColor" viewBox="0 0 20 20">
              <path fill-rule="evenodd"
                d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                clip-rule="evenodd"></path>
            </svg>
          </button> -->

          <!-- Submenu -->
          <!-- <div x-show="isOpen" x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0 transform -translate-y-2"
            x-transition:enter-end="opacity-100 transform translate-y-0"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100 transform translate-y-0"
            x-transition:leave-end="opacity-0 transform -translate-y-2"
            class="mt-1 ml-3 space-y-1 border-l-2 border-teal-500/20 pl-3">

            <a href="/cai/data-cai-online"
              class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-teal-500/5 hover:to-teal-600/5 hover:text-teal-600 dark:hover:text-teal-400 transition-all duration-300 hover:scale-105"
              data-submenu="/cai/data-cai-online">
              <div class="w-1.5 h-1.5 rounded-full bg-teal-500 mr-2.5 opacity-60"></div>
              <span class="text-xs">Data CAI Online</span>
            </a>

            <div
              class="flex items-center p-2 text-xs text-gray-400 dark:text-gray-600 rounded-md cursor-not-allowed opacity-50">
              <div class="w-1.5 h-1.5 rounded-full bg-gray-400 mr-2.5"></div>
              <span class="text-xs">Data Outbond CAI</span>
              <span class="ml-auto text-xs bg-gray-200 dark:bg-gray-700 px-2 py-0.5 rounded">Soon</span>
            </div>
          </div>
        </div> -->
          @endif

          <!-- Kalender Daerah -->
          <!-- @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
        auth()->user()->roles->pluck('name')->contains('admindaerah'))
        <div class="group">
          <a href="#"
            class="flex items-center p-2.5 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gradient-to-r hover:from-cyan-500/10 hover:to-cyan-600/10 dark:hover:from-cyan-500/5 dark:hover:to-cyan-600/5 transition-all duration-300 hover:scale-105 hover:shadow-md hover:shadow-cyan-500/10">

            <div
              class="flex-shrink-0 p-2 rounded-lg bg-gradient-to-br from-cyan-500/10 to-cyan-600/10 dark:from-cyan-500/5 dark:to-cyan-600/5 group-hover:from-cyan-500/20 group-hover:to-cyan-600/20 transition-all duration-300">
              <svg
                class="w-4 h-4 text-cyan-600 dark:text-cyan-400 group-hover:scale-110 transition-transform duration-300"
                fill="currentColor" viewBox="0 0 24 24">
                <path fill-rule="evenodd"
                  d="M5 5a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1 2 2 0 0 1 2 2v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a2 2 0 0 1 2-2ZM3 19v-7a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Zm6.01-6a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm-10 4a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Z"
                  clip-rule="evenodd" />
              </svg>
            </div>

           
            <span
              class="ml-3 text-sm font-medium group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-300">Kalender
              Daerah</span>

            
            <div
              class="ml-auto w-1 h-6 bg-gradient-to-b from-cyan-500 to-cyan-600 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
          </a>
        </div>
        @endif -->

          @if(Auth::user()->roles->pluck('name')->contains('superadmin'))
          <!-- Support Chat Menu -->
          <!-- <div class="group">
          <a href="{{ route('support-chat.index') }}"
            class="flex items-center p-2.5 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gradient-to-r hover:from-indigo-500/10 hover:to-indigo-600/10 dark:hover:from-indigo-500/5 dark:hover:to-indigo-600/5 transition-all duration-300 hover:scale-105 hover:shadow-md hover:shadow-indigo-500/10"
            data-menu="support-chat">

            
            <div
              class="flex-shrink-0 p-2 rounded-lg bg-gradient-to-br from-indigo-500/10 to-indigo-600/10 dark:from-indigo-500/5 dark:to-indigo-600/5 group-hover:from-indigo-500/20 group-hover:to-indigo-600/20 transition-all duration-300">
              <svg
                class="w-4 h-4 text-indigo-600 dark:text-indigo-400 group-hover:scale-110 transition-transform duration-300"
                fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                  d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z" />
              </svg>
            </div>

            
            <span
              class="flex-1 ml-3 text-sm font-medium group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-300 flex items-center justify-between">
              <span>Support Chat</span>
              @php
              $unansweredCount = \App\Models\SupportChat::whereNull('answer')->count();
              @endphp
              @if($unansweredCount > 0)
              <span class="ml-2 px-2 py-0.5 text-xs font-semibold text-white bg-red-500 rounded-full animate-pulse">
                {{ $unansweredCount }}
              </span>
              @endif
            </span>

           
            <div
              class="ml-auto w-1 h-6 bg-gradient-to-b from-indigo-500 to-indigo-600 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300">
            </div>
          </a>
        </div> -->
          @endif

          <!-- Master Data Section (Superadmin Only) -->
          @if(auth()->user()->roles->pluck('name')->contains('superadmin'))
          <div class="group" x-data="dropdownState('masterdata')" x-init="initDropdown()">
            <!-- Main Button -->
            <button type="button" @click="toggleDropdown()"
              class="w-full flex items-center p-2.5 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gradient-to-r hover:from-red-500/10 hover:to-red-600/10 dark:hover:from-red-500/5 dark:hover:to-red-600/5 transition-all duration-300 hover:scale-105 hover:shadow-md hover:shadow-red-500/10"
              :class="{ 'bg-gradient-to-r from-red-500/10 to-red-600/10 dark:from-red-500/5 dark:to-red-600/5': isOpen }"
              data-menu="masterdata">

              <!-- Icon Container -->
              <div
                class="flex-shrink-0 p-2 rounded-lg bg-gradient-to-br from-red-500/10 to-red-600/10 dark:from-red-500/5 dark:to-red-600/5 group-hover:from-red-500/20 group-hover:to-red-600/20 transition-all duration-300">
                <svg
                  class="w-4 h-4 text-red-600 dark:text-red-400 group-hover:scale-110 transition-transform duration-300"
                  fill="currentColor" viewBox="0 0 20 20">
                  <path
                    d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z">
                  </path>
                </svg>
              </div>

              <!-- Label -->
              <span
                class="flex-1 ml-3 text-left text-sm font-medium group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-300">Master
                Data</span>

              <!-- Dropdown Arrow -->
              <svg class="w-4 h-4 text-gray-400 transition-transform duration-300" :class="{ 'rotate-180': isOpen }"
                fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                  clip-rule="evenodd"></path>
              </svg>
            </button>

            <!-- Submenu -->
            <div x-show="isOpen" x-transition:enter="transition ease-out duration-300"
              x-transition:enter-start="opacity-0 transform -translate-y-2"
              x-transition:enter-end="opacity-100 transform translate-y-0"
              x-transition:leave="transition ease-in duration-200"
              x-transition:leave-start="opacity-100 transform translate-y-0"
              x-transition:leave-end="opacity-0 transform -translate-y-2"
              class="mt-1 ml-3 space-y-1 border-l-2 border-red-500/20 pl-3">

              <a href="/users"
                class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-red-500/5 hover:to-red-600/5 hover:text-red-600 dark:hover:text-red-400 transition-all duration-300 hover:scale-105"
                data-submenu="/users">
                <div class="w-1.5 h-1.5 rounded-full bg-red-500 mr-2.5 opacity-60"></div>
                <span class="text-xs">Data User</span>
              </a>

              <a href="/villages"
                class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-red-500/5 hover:to-red-600/5 hover:text-red-600 dark:hover:text-red-400 transition-all duration-300 hover:scale-105"
                data-submenu="/villages">
                <div class="w-1.5 h-1.5 rounded-full bg-red-500 mr-2.5 opacity-60"></div>
                <span class="text-xs">Data Desa</span>
              </a>

              <a href="/groups"
                class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-red-500/5 hover:to-red-600/5 hover:text-red-600 dark:hover:text-red-400 transition-all duration-300 hover:scale-105"
                data-submenu="/groups">
                <div class="w-1.5 h-1.5 rounded-full bg-red-500 mr-2.5 opacity-60"></div>
                <span class="text-xs">Data Kelompok</span>
              </a>

              <a href="/levels"
                class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-red-500/5 hover:to-red-600/5 hover:text-red-600 dark:hover:text-red-400 transition-all duration-300 hover:scale-105"
                data-submenu="/levels">
                <div class="w-1.5 h-1.5 rounded-full bg-red-500 mr-2.5 opacity-60"></div>
                <span class="text-xs">Data Jenjang</span>
              </a>

              <a href="/status"
                class="flex items-center p-2 text-xs text-gray-600 dark:text-gray-400 rounded-md hover:bg-gradient-to-r hover:from-red-500/5 hover:to-red-600/5 hover:text-red-600 dark:hover:text-red-400 transition-all duration-300 hover:scale-105"
                data-submenu="/status">
                <div class="w-1.5 h-1.5 rounded-full bg-red-500 mr-2.5 opacity-60"></div>
                <span class="text-xs">Data Status</span>
              </a>
            </div>
          </div>

          <!-- Token Menu -->
          <div class="group">
            <a href="{{ route('token.edit') }}"
              class="flex items-center p-2.5 text-gray-700 dark:text-gray-300 rounded-lg hover:bg-gradient-to-r hover:from-yellow-500/10 hover:to-yellow-600/10 dark:hover:from-yellow-500/5 dark:hover:to-yellow-600/5 transition-all duration-300 hover:scale-105 hover:shadow-md hover:shadow-yellow-500/10"
              data-menu="token">

              <!-- Icon Container -->
              <div
                class="flex-shrink-0 p-2 rounded-lg bg-gradient-to-br from-yellow-500/10 to-yellow-600/10 dark:from-yellow-500/5 dark:to-yellow-600/5 group-hover:from-yellow-500/20 group-hover:to-yellow-600/20 transition-all duration-300">
                <svg
                  class="w-4 h-4 text-yellow-600 dark:text-yellow-400 group-hover:scale-110 transition-transform duration-300"
                  fill="currentColor" viewBox="0 0 20 20">
                  <path fill-rule="evenodd"
                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-2 0c0 .993-.241 1.929-.668 2.754l-1.524-1.525a3.997 3.997 0 00.078-2.183l1.562-1.562C15.802 8.249 16 9.1 16 10zm-5.165 3.913l1.58 1.58A5.98 5.98 0 0110 16a5.976 5.976 0 01-2.516-.552l1.562-1.562a4.006 4.006 0 001.789.027zm-4.677-2.796a4.002 4.002 0 01-.041-2.08l-.08.08-1.53-1.533A5.98 5.98 0 004 10c0 .954.223 1.856.619 2.657l1.54-1.54zm1.088-6.45A5.974 5.974 0 0110 4c.954 0 1.856.223 2.657.619l-1.54 1.54a4.002 4.002 0 00-2.346.033L7.246 4.668zM12 10a2 2 0 11-4 0 2 2 0 014 0z"
                    clip-rule="evenodd"></path>
                </svg>
              </div>

              <!-- Label -->
              <span
                class="ml-3 text-sm font-medium group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-300">Token</span>

              <!-- Active Indicator -->
              <div
                class="ml-auto w-1 h-6 bg-gradient-to-b from-yellow-500 to-yellow-600 rounded-full opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              </div>
            </a>
          </div>
          @endif
      </nav>
    </div>

    <!-- Version Info - Always at Bottom -->
    <div class="flex-shrink-0 p-3 border-t border-gray-200/50 dark:border-gray-700/50">
      <div
        class="p-2.5 bg-gradient-to-br from-primary-500/5 to-primary-600/5 dark:from-primary-500/5 dark:to-primary-600/5 rounded-lg border border-primary-200/30 dark:border-primary-700/30">
        <div class="flex items-center space-x-2.5">
          <div class="p-1.5 bg-gradient-to-br from-primary-500 to-primary-600 rounded-md">
            <svg class="w-3 h-3 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"></path>
            </svg>
          </div>
          <div>
            <p class="text-xs font-medium text-gray-900 dark:text-white">Version 2.1</p>
            <p class="text-xs text-gray-600 dark:text-gray-400">created by Muh Naufal H</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</aside>

<!-- ENHANCED JavaScript for Persistent Dropdowns & Active States -->
<script>
  // Alpine.js dropdown state component
  function dropdownState(menuId) {
    return {
      isOpen: false,
      menuId: menuId,

      // Initialize dropdown state from localStorage
      initDropdown() {
        // Check if dropdown should be open based on localStorage
        const savedState = localStorage.getItem(`sidebar_dropdown_${this.menuId}`);
        if (savedState === 'true') {
          this.isOpen = true;
        }

        // Auto-open if current page is in this menu section
        this.checkActiveMenu();

        // Set active states
        this.setActiveStates();
      },

      // Toggle dropdown and save state
      toggleDropdown() {
        this.isOpen = !this.isOpen;
        localStorage.setItem(`sidebar_dropdown_${this.menuId}`, this.isOpen.toString());
      },

      // Check if current page belongs to this menu section - PERBAIKAN KURIKULUM
      checkActiveMenu() {
        const currentPath = window.location.pathname;
        let shouldOpen = false;

        switch (this.menuId) {
          case 'generus':
            shouldOpen = currentPath.startsWith('/generations') || currentPath.startsWith('/generus');
            break;
          case 'absensi':
            shouldOpen = currentPath.startsWith('/attendance');
            break;
          case 'kurikulum':
            // PERBAIKAN: Deteksi kurikulum yang lebih akurat
            shouldOpen = currentPath.startsWith('/achievements') ||
              currentPath.startsWith('/kurikulum') ||
              currentPath.includes('/munaqosyah');
            break;
          case 'masterdata':
            shouldOpen = ['/users', '/villages', '/groups', '/levels', '/status', '/achievement-chapters'].some(path =>
              currentPath.startsWith(path));
            break;
          case 'support-chat':
            shouldOpen = currentPath.startsWith('/support-chat');
            break;
          case 'cai':
            shouldOpen = currentPath.startsWith('/cai');
            break;
        }

        if (shouldOpen) {
          this.isOpen = true;
          localStorage.setItem(`sidebar_dropdown_${this.menuId}`, 'true');
        }
      },

      // Set active states for menu items - PERBAIKAN LENGKAP UNTUK KURIKULUM
      setActiveStates() {
        const currentPath = window.location.pathname;

        // Remove all active states first
        document.querySelectorAll('[data-menu], [data-submenu]').forEach(element => {
          element.classList.remove('!bg-gradient-to-r', '!from-primary-500/20', '!to-primary-600/20',
            '!text-primary-600', 'dark:!text-primary-400', '!shadow-md');
        });

        // Set active state for submenu dengan matching yang lebih akurat
        document.querySelectorAll('[data-submenu]').forEach(element => {
          const href = element.getAttribute('data-submenu') || element.getAttribute('href');
          if (href) {
            let isActive = false;

            // Exact match atau starts with
            if (currentPath === href || (currentPath.startsWith(href + '/') && href.length > 1)) {
              isActive = true;
            }

            if (isActive) {
              element.classList.add('!bg-gradient-to-r', '!from-primary-500/20', '!to-primary-600/20',
                '!text-primary-600', 'dark:!text-primary-400', '!shadow-md');
            }
          }
        });

        // Set active state for main menu items
        document.querySelectorAll('[data-menu]').forEach(element => {
          const menuType = element.getAttribute('data-menu');
          let isActive = false;

          switch (menuType) {
            case 'dashboard':
              isActive = currentPath === '/dashboard';
              break;
            case 'generus':
              isActive = currentPath.startsWith('/generations');
              break;
            case 'absensi':
              isActive = currentPath.startsWith('/attendance');
              break;
            case 'kurikulum':
              isActive = currentPath.startsWith('/kurikulum') || currentPath.startsWith('/achievements');
              break;
            case 'masterdata':
              isActive = ['/users', '/villages', '/groups', '/levels', '/status', '/achievement-chapters'].some(
                path => currentPath.startsWith(path));
              break;
            case 'token':
              isActive = currentPath.startsWith('/token');
              break;
          }

          if (isActive) {
            element.classList.add('!bg-gradient-to-r', '!from-primary-500/20', '!to-primary-600/20',
              '!text-primary-600', 'dark:!text-primary-400', '!shadow-md');
          }
        });


        // Set active state for main menu items - PERBAIKAN UNTUK KURIKULUM
        document.querySelectorAll('[data-menu]').forEach(element => {
          const menuType = element.getAttribute('data-menu');
          let isActive = false;

          switch (menuType) {
            case 'dashboard':
              isActive = currentPath === '/dashboard';
              break;
            case 'generus':
              isActive = currentPath.startsWith('/generations');
              break;
            case 'absensi':
              isActive = currentPath.startsWith('/attendance');
              break;
            case 'kurikulum':
              // PERBAIKAN: Deteksi kurikulum yang lebih akurat
              isActive = currentPath.startsWith('/achievements') ||
                currentPath.startsWith('/kurikulum') ||
                currentPath.includes('/munaqosyah');
              break;
            case 'masterdata':
              isActive = ['/users', '/villages', '/groups', '/levels', '/status', '/achievement-chapters'].some(
                path => currentPath.startsWith(path));
              break;
            case 'token':
              isActive = currentPath.startsWith('/token');
              break;
          }

          if (isActive) {
            element.classList.add('!bg-gradient-to-r', '!from-primary-500/20', '!to-primary-600/20',
              '!text-primary-600', 'dark:!text-primary-400', '!shadow-md');
          }
        });
      }
    }
  }

  document.addEventListener('DOMContentLoaded', function() {
    // Update main content margin based on sidebar width (64 = w-64)
    const mainContent = document.querySelector('main');
    if (mainContent && window.innerWidth >= 1024) { // lg breakpoint
      mainContent.style.marginLeft = '16rem'; // w-64 = 16rem
    }
  });
</script>