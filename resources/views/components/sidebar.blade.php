<!-- Sidebar -->
<aside
  class="fixed top-0 left-0 z-40 w-64 h-screen pt-14 transition-transform -translate-x-full bg-white border-r border-gray-200 lg:translate-x-0 dark:bg-gray-800 dark:border-gray-700"
  aria-label="Sidenav" id="drawer-navigation">
  <div class="overflow-y-auto py-5 px-3 h-full bg-white dark:bg-gray-800">
    <ul class="space-y-2">
      {{-- Dashboard selalu tampil untuk semua role --}}
      <li>
        <a href="/dashboard"
          class="flex items-center p-2 text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">
          <svg aria-hidden="true"
            class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-200 dark:text-gray-400 dark:group-hover:text-white"
            fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
              d="M3 15v3c0 .5523.44772 1 1 1h8v-8m-9 4v-4m0 4h9m-9-4V6c0-.55228.44772-1 1-1h16c.5523 0 1 .44772 1 1v4M3 11h11m6.25 5c0 1.2426-1.0073 2.25-2.25 2.25M20.25 16c0-1.2426-1.0073-2.25-2.25-2.25M20.25 16H21m-3 2.25c-1.2426 0-2.25-1.0074-2.25-2.25M18 18.25V19m-2.25-3c0-1.2426 1.0074-2.25 2.25-2.25M15.75 16H15m3-2.25V13m-1.591 1.409-.5303-.5303m4.2426 4.2426-.5303-.5303m-3.182 0-.5303.5303m4.2426-4.2426-.5303.5303" />
          </svg>
          <span class="ml-3">Dashboard</span>
        </a>
      </li>

      {{-- Menu Generus --}}
      @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
      auth()->user()->roles->pluck('name')->contains('admindaerah') ||
      auth()->user()->roles->pluck('name')->contains('admindesa') ||
      auth()->user()->roles->pluck('name')->contains('adminkelompok'))
      <li>
        <button type="button"
          class="flex items-center p-2 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700"
          aria-controls="dropdown-pages" data-collapse-toggle="dropdown-pages">
          <svg aria-hidden="true"
            class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white"
            fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd"
              d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4zm2 6a1 1 0 011-1h6a1 1 0 110 2H7a1 1 0 01-1-1zm1 3a1 1 0 100 2h6a1 1 0 100-2H7z"
              clip-rule="evenodd"></path>
          </svg>
          <span class="flex-1 ml-3 text-left whitespace-nowrap">Generus</span>
          <svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
            xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd"
              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
              clip-rule="evenodd"></path>
          </svg>
        </button>
        <ul id="dropdown-pages" class="hidden py-2 space-y-2">
          @if(auth()->user()->roles->pluck('name')->contains('superadmin'))
          <li>
            <a href="/generations"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">Data
              Seluruh Generus</a>
          </li>
          @endif

          @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
          auth()->user()->roles->pluck('name')->contains('admindaerah'))
          <li>
            <a href="/generations/sedaerah"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">Generus
              SeDaerah</a>
          </li>
          @endif

          @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
          auth()->user()->roles->pluck('name')->contains('admindesa'))
          <li>
            <a href="/generations/sedesa"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">Generus
              SeDesa</a>
          </li>
          @endif

          @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
          auth()->user()->roles->pluck('name')->contains('adminkelompok'))
          <li>
            <a href="/generations/sekelompok"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">Generus
              SeKelompok</a>
          </li>
          @endif

          @if(auth()->user()->roles->pluck('name')->contains('superadmin'))
          <li>
            <a href="/generations/ajuan"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">Data
              Ajuan</a>
          </li>
          @endif

          @if(auth()->user()->roles->pluck('name')->contains('superadmin'))
          <li>
            <a href="/generations/cetak-generus"
              class="flex items-center p-2 pl-11 w-full text-base font-mediumtext-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">Cetak
              Data Generus</a>
          </li>
          @endif
        </ul>
      </li>
      @endif

      {{-- Menu Absensi --}}
      @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
      auth()->user()->roles->pluck('name')->contains('admindaerah') ||
      auth()->user()->roles->pluck('name')->contains('admindesa') ||
      auth()->user()->roles->pluck('name')->contains('adminkelompok'))
      <li>
        <button type="button"
          class="flex items-center p-2 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700"
          aria-controls="dropdown-sales" data-collapse-toggle="dropdown-sales">
          <svg aria-hidden="true"
            class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white"
            fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path stroke="currentColor" stroke-linejoin="round" stroke-width="2.5"
              d="M4 4h6v6H4V4Zm10 10h6v6h-6v-6Zm0-10h6v6h-6V4Zm-4 10h.01v.01H10V14Zm0 4h.01v.01H10V18Zm-3 2h.01v.01H7V20Zm0-4h.01v.01H7V16Zm-3 2h.01v.01H4V18Zm0-4h.01v.01H4V14Z" />
            <path stroke="currentColor" stroke-linejoin="round" stroke-width="2.5"
              d="M7 7h.01v.01H7V7Zm10 10h.01v.01H17V17Z" />
          </svg>
          <span class="flex-1 ml-3 text-left whitespace-nowrap">Absensi</span>
          <svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
            xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd"
              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
              clip-rule="evenodd"></path>
          </svg>
        </button>
        <ul id="dropdown-sales" class="hidden py-2 space-y-2">
          @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
          auth()->user()->roles->pluck('name')->contains('admindaerah'))
          <li>
            <a href="/attendance/kegiatan-daerah"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">Kegiatan
              Daerah</a>
          </li>
          @endif

          @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
          auth()->user()->roles->pluck('name')->contains('admindesa'))
          <li>
            <a href="/attendance/kegiatan-desa"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">Kegiatan
              Desa</a>
          </li>
          @endif

          @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
          auth()->user()->roles->pluck('name')->contains('adminkelompok'))
          <li>
            <a href="/attendance/kegiatan-kelompok"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">Kegiatan
              Kelompok</a>
          </li>
          @endif

          @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
          auth()->user()->roles->pluck('name')->contains('admindaerah') ||
          auth()->user()->roles->pluck('name')->contains('admindesa') ||
          auth()->user()->roles->pluck('name')->contains('adminkelompok'))
          <li>
            <a href="#"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">Dashboard
              Kehadiran</a>
          </li>
          @endif
        </ul>
      </li>
      @endif

      {{-- Menu Kurikulum --}}
      @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
      auth()->user()->roles->pluck('name')->contains('admindaerah')||
      auth()->user()->roles->pluck('name')->contains('admindesa')||
      auth()->user()->roles->pluck('name')->contains('adminkelompok'))
      <li>
        <button type="button"
          class="flex items-center p-2 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700"
          aria-controls="dropdown-authentication" data-collapse-toggle="dropdown-authentication">
          <svg aria-hidden="true"
            class="flex-shrink-0 w-5 h-5 text-gray-500 transition duration-75 group-hover:text-gray-900 dark:text-gray-400 dark:group-hover:text-white"
            fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd"
              d="M6 2a2 2 0 0 0-2 2v15a3 3 0 0 0 3 3 h12a1 1 0 1 0 0-2h-2v-2h2a1 1 0 0 0 1-1V4a2 2 0 0 0-2-2h-8v16h5v2H7a1 1 0 1 1 0-2h1V2H6Z"
              clip-rule="evenodd"></path>
          </svg>
          <span class="flex-1 ml-3 text-left whitespace-nowrap">Kurikulum</span>
          <svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"
            xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd"
              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
              clip-rule="evenodd"></path>
          </svg>
        </button>
        <ul id="dropdown-authentication" class="hidden py-2 space-y-2">
          <li>
            <a href="#"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">Detail
              Kurikulum</a>
          </li>
          <li>
            <a href="#"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">Target
              Kurikulum</a>
          </li>
          <li>
            <a href="#"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">Pencapaian
              Generus</a>
          </li>
        </ul>
      </li>
      @endif
    </ul>

    <ul class="pt-5 mt-5 space-y-2 border-t border-gray-200 dark:border-gray-700">
      {{-- Kalender Daerah --}}
      @if(auth()->user()->roles->pluck('name')->contains('superadmin') ||
      auth()->user()->roles->pluck('name')->contains('admindaerah'))
      <li>
        <a href="#"
          class="flex items-center p-2 text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">
          <svg aria-hidden="true"
            class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-200 dark:text-gray-400 dark:group-hover:text-white"
            fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd"
              d="M5 5a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1h1a1 1 0 0 0 1-1 1 1 0 1 1 2 0 1 1 0 0 0 1 1 2 2 0 0 1 2 2v1a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V7a2 2 0 0 1 2-2ZM3 19v-7a1 1 0 0 1 1-1h16a1 1 0 0 1 1 1v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2Zm6.01-6a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm-10 4a1 1 0 1 1 2 0 1 1 0 0 1-2 0Zm6 0a1 1 0 1 0-2 0 1 1 0 0 0 2 0Zm2 0a1 1 0 1 1 2 0 1 1 0 0 1-2 0Z"
              clip-rule="evenodd" />
          </svg>
          <span class="ml-3">Kalender Daerah</span>
        </a>
      </li>
      @endif

      {{-- Master Data (hanya untuk superadmin) --}}
      @if(auth()->user()->roles->pluck('name')->contains('superadmin'))
      <li>
        <button type="button"
          class="flex items-center p-2 w-full text-base font-medium text-gray-900 rounded-lg transition duration-75 group hover:bg-gray-100 dark:text-white dark:hover:bg-gray-700"
          aria-controls="dropdown-pages2" data-collapse-toggle="dropdown-pages2">
          <svg aria-hidden="true"
            class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-200 dark:text-gray-400 dark:group-hover:text-white"
            fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path
              d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z">
            </path>
          </svg>
          <span class="flex-1 ml-3 text-left whitespace-nowrap">Master Data</span>
          <svg aria-hidden="true" class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20"
            xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd"
              d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
              clip-rule="evenodd"></path>
          </svg>
        </button>
        <ul id="dropdown-pages2" class="hidden py-2 space-y-2">
          <li>
            <a href="/users"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">
              Data User</a>
          </li>
          <li>
            <a href="/villages"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">
              Data Desa</a>
          </li>
          <li>
            <a href="/groups"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">
              Data Kelompok</a>
          </li>
          <li>
            <a href="/levels"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">
              Data Jenjang</a>
          </li>
          <li>
            <a href="/status"
              class="flex items-center p-2 pl-11 w-full text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">
              Data Status</a>
          </li>
        </ul>
      </li>

      {{-- Token Menu (hanya untuk superadmin) --}}
      <li>
        <a href="{{ route('token.edit') }}"
          class="flex items-center p-2 text-base font-medium text-gray-900 rounded-lg dark:text-white hover:bg-gray-700 dark:hover:bg-gray-700 hover:text-white group">
          <svg aria-hidden="true"
            class="flex-shrink-0 w-6 h-6 text-gray-500 transition duration-75 group-hover:text-gray-200 dark:text-gray-400 dark:group-hover:text-white"
            fill="currentColor" viewBox="0 0 20 20" xmlns="http://www.w3.org/2000/svg">
            <path fill-rule="evenodd"
              d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-2 0c0 .993-.241 1.929-.668 2.754l-1.524-1.525a3.997 3.997 0 00.078-2.183l1.562-1.562C15.802 8.249 16 9.1 16 10zm-5.165 3.913l1.58 1.58A5.98 5.98 0 0110 16a5.976 5.976 0 01-2.516-.552l1.562-1.562a4.006 4.006 0 001.789.027zm-4.677-2.796a4.002 4.002 0 01-.041-2.08l-.08.08-1.53-1.533A5.98 5.98 0 004 10c0 .954.223 1.856.619 2.657l1.54-1.54zm1.088-6.45A5.974 5.974 0 0110 4c.954 0 1.856.223 2.657.619l-1.54 1.54a4.002 4.002 0 00-2.346.033L7.246 4.668zM12 10a2 2 0 11-4 0 2 2 0 014 0z"
              clip-rule="evenodd"></path>
          </svg>
          <span class="ml-3">Token</span>
        </a>
      </li>
      @endif
    </ul>
  </div>
</aside>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk mengatur active state pada link
    function setActiveLink() {
      const currentPath = window.location.pathname;
      const sidebarLinks = document.querySelectorAll('aside a');

      sidebarLinks.forEach(link => {
        // Hapus semua active state terlebih dahulu
        link.classList.remove('!text-gray-200');

        // Jika path cocok dengan href, tambahkan class Tailwind untuk active state
        if (link.getAttribute('href') === currentPath) {
          link.classList.add(
            'bg-gray-700',
            'dark:bg-gray-700',
            'text-white',
            'dark:text-blue-400',
            'font-semibold'
          );
        }
      });
    }

    // Fungsi untuk mengatur active state pada dropdown
    function setActiveDropdown() {
      const dropdownButtons = document.querySelectorAll('[data-collapse-toggle]');

      dropdownButtons.forEach(button => {
        const dropdownId = button.getAttribute('data-collapse-toggle');
        const dropdownContent = document.getElementById(dropdownId);
        const dropdownLinks = dropdownContent.querySelectorAll('a');

        // Cek apakah ada link active di dalam dropdown
        const hasActiveLink = Array.from(dropdownLinks).some(link =>
          link.getAttribute('href') === window.location.pathname
        );

        if (hasActiveLink) {
          button.classList.add('bg-gray-100', 'dark:bg-gray-700');
          dropdownContent.classList.remove('hidden');
        }
      });
    }

    // Panggil fungsi saat halaman dimuat
    setActiveLink();
    setActiveDropdown();

    // Event listener untuk toggle dropdown
    const dropdownButtons = document.querySelectorAll('[data-collapse-toggle]');
    dropdownButtons.forEach(button => {
      button.addEventListener('click', function(e) {
        e.preventDefault();
        const dropdownId = this.getAttribute('data-collapse-toggle');
        const dropdownContent = document.getElementById(dropdownId);
        dropdownContent.classList.toggle('hidden');
      });
    });
  });
</script>