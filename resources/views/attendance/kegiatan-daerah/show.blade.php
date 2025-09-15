<x-apps>

  <div class="container px-4 min-h-screen sm:px-6 mx-auto max-w-7xl">
    <div class="py-6">
      <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100 mb-6">
        {{ $title }}
      </h2>

      <!-- Session Information -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md mb-6">
        <div class="p-5">
          <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200">Informasi Kegiatan</h3>
          <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
              <p class="text-sm text-gray-500 dark:text-gray-400">Nama Kegiatan</p>
              <p class="font-medium text-gray-900 dark:text-gray-100">{{ $session->activityType->name }}</p>
            </div>
            <div>
              <p class="text-sm text-gray-500 dark:text-gray-400">Waktu Pelaksanaan</p>
              <p class="font-medium text-gray-900 dark:text-gray-100">
                {{ \Carbon\Carbon::parse($session->start_time)->format('d M Y H:i') }} -
                {{ \Carbon\Carbon::parse($session->end_time)->format('H:i') }}
              </p>
            </div>
          </div>
        </div>
      </div>

      <!-- Statistics Cards -->
      <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-6">
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
          <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Total Peserta</p>
          <p class="text-xl font-bold text-gray-900 dark:text-gray-100">{{ $statistics['total'] }}</p>
        </div>
        <div class="bg-green-50 dark:bg-green-900/30 rounded-lg shadow-md p-4">
          <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Hadir</p>
          <p class="text-xl font-bold text-green-700 dark:text-green-300">{{ $statistics['hadir'] }}</p>
        </div>
        <div class="bg-yellow-50 dark:bg-yellow-900/30 rounded-lg shadow-md p-4">
          <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Izin</p>
          <p class="text-xl font-bold text-yellow-700 dark:text-yellow-300">{{ $statistics['izin'] }}</p>
        </div>
        <div class="bg-red-50 dark:bg-red-900/30 rounded-lg shadow-md p-4">
          <p class="text-sm text-gray-500 dark:text-gray-400 mb-2">Alfa</p>
          <p class="text-xl font-bold text-red-700 dark:text-red-300">{{ $statistics['alfa'] }}</p>
        </div>
      </div>

      <!-- Attendance Table -->
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md overflow-hidden">
        <div class="overflow-x-auto">
          <table class="w-full">
            <thead class="bg-gray-100 dark:bg-gray-700">
              <tr>
                <th
                  class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  No</th>
                <th
                  class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  NIG</th>
                <th
                  class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Nama</th>
                <th
                  class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Kelompok</th>
                <th
                  class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Status</th>
                <th
                  class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Waktu Presensi</th>
                <th
                  class="px-4 py-3 text-left text-xs font-medium text-gray-500 dark:text-gray-300 uppercase tracking-wider">
                  Catatan</th>
              </tr>
            </thead>
            <tbody>
              @foreach($attendances as $index => $attendance)
              <tr class="border-b dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors">
                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $index + 1 }}</td>
                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $attendance->generation->NIG }}</td>
                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $attendance->generation->name }}</td>
                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                  {{ $attendance->generation->group->group ?? '-' }}
                </td>
                <td class="px-4 py-3">
                  <span class="px-2 py-1 text-xs font-medium rounded-full 
                  {{ $attendance->status === 'hadir' ? 'bg-green-100 text-green-800 dark:bg-green-900/50 dark:text-green-300' : 
                     ($attendance->status === 'izin' ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/50 dark:text-yellow-300' : 
                     'bg-red-100 text-red-800 dark:bg-red-900/50 dark:text-red-300') }}">
                    {{ ucfirst($attendance->status) }}
                  </span>
                </td>
                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                  {{ $attendance->attendance_time ? \Carbon\Carbon::parse($attendance->attendance_time)->format('H:i') : '-' }}
                </td>
                <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                  {{ $attendance->notes ?? '-' }}
                </td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      </div>

      <!-- Back Button -->
      <div class="mt-6 flex justify-start">
        <a onclick="history.back()"
          class="px-4 py-2 text-sm font-medium text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 rounded-lg transition-colors dark:bg-blue-500 dark:hover:bg-blue-600 dark:focus:ring-blue-400">
          Kembali
        </a>
      </div>
    </div>
  </div>
</x-apps>