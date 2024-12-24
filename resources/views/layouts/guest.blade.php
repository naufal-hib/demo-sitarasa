<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">

  <title>{{ config('app.name', 'Sitara') }}</title>

  <!-- Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap"
    rel="stylesheet">
  <link href="/img/logo.svg" rel="icon">

  <!-- Scripts -->
  @vite(['resources/css/app.css', 'resources/js/app.js'])

  <script>
    // On page load or when changing themes, best to add inline in `head` to avoid FOUC
    if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia(
        '(prefers-color-scheme: dark)').matches)) {
      document.documentElement.classList.add('dark');
    } else {
      document.documentElement.classList.remove('dark')
    }
  </script>

</head>

<body class="font-sans text-gray-900 antialiased">
  <div class="min-h-screen bg-primary-200 dark:bg-primary-600">
    <div class="w-full h-full">
      <div class="min-h-screen w-full flex flex-col lg:flex-row">
        <!-- Dark Mode Button - Ditambahkan di sini -->
        <div class="absolute top-4 right-4 z-50">
          <x-darkmode-button></x-darkmode-button>
        </div>
        <!-- Left Side - Illustration -->
        <div class="hidden lg:flex lg:flex-1 bg-cyan-800 relative overflow-hidden">
          <!-- Primary Image with Fallback Pattern -->
          <div class="absolute inset-0">
            <!-- Option 1: Menggunakan gambar lokal (recommended) -->
            <img src="https://images.pexels.com/photos/3408744/pexels-photo-3408744.jpeg" alt="Nature"
              class="w-full h-full object-cover opacity-50">
            <!-- Fallback Pattern jika gambar tidak ada -->
            <div class="absolute inset-0"
              style="background-image: url('data:image/svg+xml,%3Csvg width=\'60\' height=\'60\' viewBox=\'0 0 60 60\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'none\' fill-rule=\'evenodd\'%3E%3Cg fill=\'%239CC0C4\' fill-opacity=\'0.15\'%3E%3Cpath d=\'M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z\'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E');">
            </div>

            <!-- Decorative Overlay -->
            <div class="absolute inset-0 bg-gradient-to-br from-primary-950/70 to-cyan-700/70">
              <!-- Optional: Tambahkan elemen dekoratif -->
              <div class="absolute bottom-0 left-0 right-0 p-20">
                <div class="text-white text-4xl font-bold opacity-90">Selamat Datang</div>
                <div class="text-cyan-100 text-xl mt-4 opacity-80">Di Sistem Informasi Sukoharjo Utara</div>
              </div>
            </div>
          </div>
        </div>

        {{ $slot }}
      </div>
    </div>
  </div>
</body>
<script>
  var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
  var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');
  var toggleText = document.getElementById('toggle-text');

  // Change the icons inside the button based on previous settings
  if (localStorage.getItem('color-theme') === 'dark' || (!('color-theme' in localStorage) && window.matchMedia(
      '(prefers-color-scheme: dark)').matches)) {
    themeToggleLightIcon.classList.remove('hidden');
    themeToggleDarkIcon.classList.add('hidden');
    toggleText.textContent = 'Dark';
  } else {
    themeToggleDarkIcon.classList.remove('hidden');
    themeToggleLightIcon.classList.add('hidden');
    toggleText.textContent = 'Light';
  }

  var themeToggleBtn = document.getElementById('theme-toggle');

  themeToggleBtn.addEventListener('click', function() {
    // toggle icons inside button
    themeToggleDarkIcon.classList.toggle('hidden');
    themeToggleLightIcon.classList.toggle('hidden');

    // if set via local storage previously
    if (localStorage.getItem('color-theme')) {
      if (localStorage.getItem('color-theme') === 'light') {
        document.documentElement.classList.add('dark');
        localStorage.setItem('color-theme', 'dark');
        toggleText.textContent = 'Dark';
      } else {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('color-theme', 'light');
        toggleText.textContent = 'Light';
      }

      // if NOT set via local storage previously
    } else {
      if (document.documentElement.classList.contains('dark')) {
        document.documentElement.classList.remove('dark');
        localStorage.setItem('color-theme', 'light');
        toggleText.textContent = 'Light';
      } else {
        document.documentElement.classList.add('dark');
        localStorage.setItem('color-theme', 'dark');
        toggleText.textContent = 'Dark';
      }
    }
  });
</script>

</html>