<nav class="fixed left-0 right-0 top-0 z-50 transition-all duration-300">
  <!-- Glassmorphism Background -->
  <div
    class="bg-white/80 dark:bg-gray-900/80 backdrop-blur-xl border-b border-gray-200/50 dark:border-gray-700/50 shadow-lg shadow-gray-200/20 dark:shadow-gray-900/20">
    <div class="px-4 py-3">
      <div class="flex flex-wrap justify-between items-center">

        <!-- Left Section: Logo & Toggle -->
        <div class="flex justify-start items-center space-x-4">
          <!-- Mobile Menu Toggle with Animation -->
          <button data-drawer-target="drawer-navigation" data-drawer-toggle="drawer-navigation"
            aria-controls="drawer-navigation"
            class="group p-2.5 text-gray-600 dark:text-gray-400 rounded-xl lg:hidden hover:bg-gray-100/80 dark:hover:bg-gray-700/50 focus:bg-gray-100 dark:focus:bg-gray-700 focus:ring-2 focus:ring-primary-500/20 transition-all duration-300 hover:scale-105 active:scale-95">

            <!-- Animated Hamburger Icon -->
            <div class="relative w-6 h-6">
              <span
                class="absolute top-1 left-0 w-6 h-0.5 bg-current rounded-full transform transition-all duration-300 group-hover:rotate-45 group-hover:top-2.5"></span>
              <span
                class="absolute top-2.5 left-0 w-6 h-0.5 bg-current rounded-full transition-all duration-300 group-hover:opacity-0"></span>
              <span
                class="absolute top-4 left-0 w-6 h-0.5 bg-current rounded-full transform transition-all duration-300 group-hover:-rotate-45 group-hover:top-2.5"></span>
            </div>
          </button>

          <!-- Enhanced Logo Section -->
          <a href="/dashboard"
            class="group flex items-center justify-between space-x-3 hover:scale-105 transition-all duration-300">
            <!-- Logo with Glow Effect -->
            <div class="relative">
              <img src="/img/logo.svg" class="h-8 md:h-9 transition-all duration-300 group-hover:drop-shadow-lg"
                alt="Sitarasa Logo" />
              <div
                class="absolute inset-0 bg-primary-500/20 rounded-full blur-md opacity-0 group-hover:opacity-100 transition-opacity duration-300">
              </div>
            </div>

            <!-- Enhanced Title -->
            <span
              class="text-xl md:text-2xl font-bold bg-gradient-to-r from-primary-600 to-primary-800 dark:from-primary-400 dark:to-primary-600 bg-clip-text text-transparent">
              Sitarasa
            </span>
          </a>
        </div>

        <!-- Right Section: Actions & Profile -->
        <div class="flex items-center space-x-3">

          <!-- Enhanced Dark Mode Toggle - FIXED -->
          <button id="theme-toggle" type="button"
            class="group relative p-2.5 rounded-xl bg-gray-100/80 dark:bg-gray-800/80 hover:bg-gradient-to-r hover:from-primary-500/10 hover:to-primary-600/10 focus:ring-2 focus:ring-primary-500/20 transition-all duration-300 hover:scale-105 active:scale-95">
            <!-- Sun Icon (Show in Dark Mode) -->
            <svg id="theme-toggle-dark-icon"
              class="w-5 h-5 text-gray-600 dark:text-gray-400 transition-all duration-300 group-hover:text-primary-600 group-hover:rotate-180"
              fill="currentColor" viewBox="0 0 20 20">
              <path d="M10 2L13.09 8.26L20 9L14 14.74L15.18 21.02L10 17.77L4.82 21.02L6 14.74L0 9L6.91 8.26L10 2Z">
              </path>
            </svg>
            <!-- Moon Icon (Show in Light Mode) -->
            <svg id="theme-toggle-light-icon"
              class="hidden w-5 h-5 text-gray-600 dark:text-gray-400 transition-all duration-300 group-hover:text-primary-400 group-hover:-rotate-12"
              fill="currentColor" viewBox="0 0 20 20">
              <path d="M17.293 13.293A8 8 0 016.707 2.707a8.001 8.001 0 1010.586 10.586z"></path>
            </svg>

            <!-- Glow Effect -->
            <div
              class="absolute inset-0 bg-gradient-to-r from-primary-500/20 to-primary-600/20 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 blur-sm">
            </div>
          </button>

          <!-- Enhanced Profile Dropdown - FIXED WIDTH -->
          <div class="relative">
            <button type="button"
              class="group flex items-center space-x-3 p-1.5 rounded-xl bg-gradient-to-r from-primary-50 to-primary-100 dark:from-gray-800 dark:to-gray-700 hover:from-primary-100 hover:to-primary-200 dark:hover:from-gray-700 dark:hover:to-gray-600 focus:ring-2 focus:ring-primary-500/20 transition-all duration-300 hover:scale-105 active:scale-95 hover:shadow-lg hover:shadow-primary-500/20"
              id="user-menu-button" aria-expanded="false" data-dropdown-toggle="dropdown">

              <!-- Enhanced Avatar -->
              <div class="relative">
                <img
                  class="w-9 h-9 rounded-xl border-2 border-white dark:border-gray-600 shadow-lg transition-all duration-300 group-hover:border-primary-300 dark:group-hover:border-primary-500"
                  src="{{ Auth::user()->getAvatarUrl() }}" alt="user photo" />

                <!-- Online Status Indicator -->
                <div
                  class="absolute -bottom-0.5 -right-0.5 w-3 h-3 bg-green-400 border-2 border-white dark:border-gray-700 rounded-full animate-pulse">
                </div>

                <!-- Glow Effect on Hover -->
                <div
                  class="absolute inset-0 bg-gradient-to-r from-primary-500/30 to-primary-600/30 rounded-xl opacity-0 group-hover:opacity-100 transition-opacity duration-300 blur-md">
                </div>
              </div>

              <!-- User Info (Hidden on Mobile) - SHORTENED -->
              <div class="hidden lg:block text-left max-w-32">
                <p
                  class="text-sm font-semibold text-gray-900 dark:text-white group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-300 truncate">
                  {{ Auth::user()->name }}
                </p>
                <p class="text-xs text-gray-500 dark:text-gray-400 truncate">
                  {{ Auth::user()->getRoleDisplayName() }}
                </p>
              </div>

              <!-- Dropdown Arrow -->
              <svg
                class="w-4 h-4 text-gray-500 group-hover:text-primary-600 transition-all duration-300 group-hover:rotate-180"
                fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                  clip-rule="evenodd"></path>
              </svg>
            </button>

            <!-- Enhanced Dropdown Menu - FIXED WIDTH & POSITIONING -->
            <div
              class="hidden absolute right-0 mt-3 w-72 bg-white/95 dark:bg-gray-800/95 backdrop-blur-xl rounded-2xl shadow-2xl shadow-gray-200/20 dark:shadow-gray-900/40 border border-gray-200/50 dark:border-gray-700/50 z-50 overflow-hidden"
              id="dropdown">

              <!-- User Profile Header -->
              <div
                class="relative p-4 bg-gradient-to-br from-primary-50 to-primary-100 dark:from-gray-800 dark:to-gray-700">
                <div class="flex items-center space-x-3">
                  <img class="w-12 h-12 rounded-xl border-2 border-white dark:border-gray-600 shadow-lg"
                    src="{{ Auth::user()->getAvatarUrl() }}" alt="user photo" />
                  <div class="min-w-0 flex-1">
                    <h3 class="font-semibold text-gray-900 dark:text-white truncate">{{ Auth::user()->name }}</h3>
                    <p class="text-sm text-gray-600 dark:text-gray-300 truncate">{{ Auth::user()->email }}</p>
                    <span
                      class="inline-flex items-center px-2 py-1 mt-1 rounded-full text-xs font-medium {{ Auth::user()->getRoleBadgeClass() }}">
                      {{ Auth::user()->getRoleDisplayName() }}
                    </span>
                  </div>
                </div>

                <!-- Decorative Element -->
                <div
                  class="absolute top-0 right-0 w-20 h-20 bg-gradient-to-br from-primary-500/10 to-primary-600/10 rounded-full blur-2xl">
                </div>
              </div>

              <!-- Menu Items -->
              <div class="py-2">
                <a href="/profile"
                  class="group flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gradient-to-r hover:from-primary-50 hover:to-primary-100 dark:hover:from-gray-700 dark:hover:to-gray-600 transition-all duration-300">
                  <div
                    class="p-2 rounded-lg bg-primary-100 dark:bg-gray-700 group-hover:bg-primary-200 dark:group-hover:bg-gray-600 transition-colors duration-300 mr-3">
                    <svg class="w-4 h-4 text-primary-600 dark:text-primary-400" fill="none" stroke="currentColor"
                      viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                  </div>
                  <span
                    class="group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-300">Profil
                    Saya</span>
                </a>

                <a href="/pengajuan/data-ajuan"
                  class="group flex items-center px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gradient-to-r hover:from-primary-50 hover:to-primary-100 dark:hover:from-gray-700 dark:hover:to-gray-600 transition-all duration-300">
                  <div
                    class="p-2 rounded-lg bg-primary-100 dark:bg-gray-700 group-hover:bg-primary-200 dark:group-hover:bg-gray-600 transition-colors duration-300 mr-3">
                    <svg class="w-4 h-4 text-primary-600 dark:text-primary-400" fill="currentColor" viewBox="0 0 20 20">
                      <path
                        d="M7 3a1 1 0 000 2h6a1 1 0 100-2H7zM4 7a1 1 0 011-1h10a1 1 0 110 2H5a1 1 0 01-1-1zM2 11a2 2 0 012-2h12a2 2 0 012 2v4a2 2 0 01-2 2H4a2 2 0 01-2-2v-4z">
                      </path>
                    </svg>
                  </div>
                  <span
                    class="group-hover:text-primary-600 dark:group-hover:text-primary-400 transition-colors duration-300">Data
                    Ajuan Saya</span>
                </a>

                <!-- Divider -->
                <div class="my-2 mx-4 border-t border-gray-200/50 dark:border-gray-700/50"></div>

                <form method="POST" action="{{ route('logout') }}">
                  @csrf
                  <a href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();"
                    class="group flex items-center px-4 py-3 text-sm text-red-600 dark:text-red-400 hover:bg-gradient-to-r hover:from-red-50 hover:to-red-100 dark:hover:from-red-900/20 dark:hover:to-red-800/20 transition-all duration-300">
                    <div
                      class="p-2 rounded-lg bg-red-100 dark:bg-red-900/30 group-hover:bg-red-200 dark:group-hover:bg-red-800/40 transition-colors duration-300 mr-3">
                      <svg class="w-4 h-4 text-red-600 dark:text-red-400" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1">
                        </path>
                      </svg>
                    </div>
                    <span
                      class="group-hover:text-red-700 dark:group-hover:text-red-300 transition-colors duration-300">Logout</span>
                  </a>
                </form>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Progress Bar (Optional - for page loading) -->
  <div
    class="absolute bottom-0 left-0 right-0 h-0.5 bg-gradient-to-r from-primary-500 to-primary-600 transform scale-x-0 transition-transform duration-300"
    id="progress-bar"></div>
</nav>

<!-- FIXED Dark Mode Toggle Script -->
<script>
  document.addEventListener('DOMContentLoaded', function() {
    const themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
    const themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
    const themeToggleBtn = document.getElementById('theme-toggle');

    // Function to update icons based on current theme
    function updateThemeIcons() {
      if (document.documentElement.classList.contains('dark')) {
        themeToggleLightIcon.classList.remove('hidden');
        themeToggleDarkIcon.classList.add('hidden');
      } else {
        themeToggleDarkIcon.classList.remove('hidden');
        themeToggleLightIcon.classList.add('hidden');
      }
    }

    // Initialize icons
    updateThemeIcons();

    // Theme toggle functionality
    if (themeToggleBtn) {
      themeToggleBtn.addEventListener('click', function() {
        // Toggle theme
        if (document.documentElement.classList.contains('dark')) {
          document.documentElement.classList.remove('dark');
          localStorage.setItem('color-theme', 'light');
        } else {
          document.documentElement.classList.add('dark');
          localStorage.setItem('color-theme', 'dark');
        }

        // Update icons
        updateThemeIcons();
      });
    }
  });
</script>