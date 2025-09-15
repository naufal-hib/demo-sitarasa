<x-apps>
  <div class="px-4 min-h-screen max-w-4xl mx-auto">
    <div class="py-6">
      <!-- Header -->
      <div class="mb-6">
        <nav class="flex text-sm text-gray-500 dark:text-gray-400 mb-4">
          <a href="{{ route('cai-activities.index') }}" class="hover:text-gray-700 dark:hover:text-gray-300">
            Data CAI Online
          </a>
          <span class="mx-2">/</span>
          <a href="{{ route('cai-activities.show', $activity) }}" class="hover:text-gray-700 dark:hover:text-gray-300">
            {{ $activity->name }}
          </a>
          <span class="mx-2">/</span>
          <span class="text-gray-900 dark:text-gray-100">Setup Absensi</span>
        </nav>

        <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">
          Setup Absensi {{ $activity->name }}
        </h2>
      </div>

      <!-- Setup Form -->
      <form id="setupForm" action="{{ route('cai-attendance.setup', $activity) }}" method="POST">
        @csrf

        <!-- Step 1: Konfigurasi Jumlah Hari -->
        <div id="step1" class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
          <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
            Step 1: Konfigurasi Durasi Kegiatan
          </h3>

          <div>
            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
              Berapa hari kegiatan berlangsung?
            </label>
            <select name="total_days" id="total_days" required
              class="block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
              <option value="">Pilih durasi kegiatan</option>
              @for($i = 3; $i <= 10; $i++) <option value="{{ $i }}">{{ $i }} hari</option>
                @endfor
            </select>
          </div>
        </div>

        <!-- Step 2: Konfigurasi Per Hari (Dynamic) -->
        <div id="step2" class="hidden">
          <div class="bg-white dark:bg-gray-800 rounded-lg shadow p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">
              Step 2: Konfigurasi Tanggal dan Sesi Per Hari
            </h3>

            <div id="dayConfigurations" class="space-y-6">
              <!-- Dynamic content will be inserted here -->
            </div>
          </div>

          <!-- Navigation Buttons -->
          <div class="flex justify-between">
            <x-secondary-button type="button" onclick="backToStep1()">
              <svg class="w-4 h-4 mr-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M12.707 5.293a1 1 0 010 1.414L9.414 10l3.293 3.293a1 1 0 01-1.414 1.414l-4-4a1 1 0 010-1.414l4-4a1 1 0 011.414 0z"
                  clip-rule="evenodd" />
              </svg>
              Kembali
            </x-secondary-button>

            <x-primary-button type="submit">
              Set Absensi
              <svg class="w-4 h-4 ml-2" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd"
                  d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                  clip-rule="evenodd" />
              </svg>
            </x-primary-button>
          </div>
        </div>
      </form>
    </div>
  </div>

  @push('scripts')
  <script>
    // Variables
    let currentDays = 0;

    // Function untuk generate input hari
    window.generateDayInputs = function() {
      console.log('generateDayInputs dipanggil');

      const totalDaysElement = document.getElementById('total_days');
      if (!totalDaysElement) {
        console.error('Element total_days tidak ditemukan');
        return;
      }

      const totalDays = parseInt(totalDaysElement.value);
      console.log('Total hari dipilih:', totalDays);

      if (!totalDays || isNaN(totalDays)) {
        console.log('Tidak ada nilai valid untuk total hari');
        document.getElementById('step2').classList.add('hidden');
        return;
      }

      currentDays = totalDays;
      const container = document.getElementById('dayConfigurations');
      if (!container) {
        console.error('Element dayConfigurations tidak ditemukan');
        return;
      }

      // Clear existing content
      container.innerHTML = '';

      // Generate form untuk setiap hari
      for (let i = 1; i <= totalDays; i++) {
        const dayDiv = document.createElement('div');
        dayDiv.className = 'border border-gray-200 dark:border-gray-700 rounded-lg p-4';

        // Build options for sessions
        let optionsHtml = '<option value="">Pilih jumlah sesi</option>';
        for (let j = 1; j <= 7; j++) {
          optionsHtml += `<option value="${j}">${j} sesi</option>`;
        }

        dayDiv.innerHTML = `
          <h4 class="font-medium text-gray-900 dark:text-gray-100 mb-3">
            Hari ${i}
          </h4>
          
          <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Tanggal
              </label>
              <input type="date" 
                name="activity_dates[]" 
                id="date_day_${i}"
                data-day="${i}"
                required
                class="activity-date block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm"
                onchange="validateSequentialDates()">
            </div>
            
            <div>
              <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                Jumlah Sesi
              </label>
              <select name="sessions_per_day_config[]" 
                required
                class="session-config block w-full rounded-md border-gray-300 shadow-sm focus:border-primary-500 focus:ring-primary-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white sm:text-sm">
                ${optionsHtml}
              </select>
            </div>
          </div>
          
          <div class="mt-2 text-sm text-gray-500 dark:text-gray-400">
            <span class="inline-flex items-center">
              <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd" />
              </svg>
              Sesi akan diberi nama default: Sesi 1, Sesi 2, dst. (bisa diubah nanti)
            </span>
          </div>
        `;

        container.appendChild(dayDiv);
      }

      // Show step 2
      const step2 = document.getElementById('step2');
      if (step2) {
        step2.classList.remove('hidden');
        console.log('Step 2 ditampilkan');
      }

      // TIDAK SET MIN DATE - biarkan user pilih tanggal masa lalu
      // Hapus pembatasan tanggal minimal

      console.log('Input hari berhasil di-generate');
    }

    // Function untuk validasi tanggal sequential (harus urut tapi boleh loncat)
    window.validateSequentialDates = function() {
      console.log('Validating sequential dates...');

      const dateInputs = Array.from(document.querySelectorAll('.activity-date'));
      const dates = dateInputs.map(input => ({
        day: parseInt(input.dataset.day),
        value: input.value,
        element: input
      })).filter(item => item.value);

      // Sort by day number
      dates.sort((a, b) => a.day - b.day);

      // Check if dates are sequential
      let isValid = true;
      let errorMessage = '';

      for (let i = 1; i < dates.length; i++) {
        const prevDate = new Date(dates[i - 1].value);
        const currDate = new Date(dates[i].value);

        if (currDate < prevDate) {
          isValid = false;
          errorMessage = `Tanggal Hari ${dates[i].day} tidak boleh lebih awal dari Hari ${dates[i-1].day}`;

          // Highlight error
          dates[i].element.classList.add('border-red-500');

          // Show error message
          alert(errorMessage);

          // Clear invalid date
          dates[i].element.value = '';
          break;
        } else {
          // Remove error highlight if valid
          dates[i].element.classList.remove('border-red-500');
        }
      }

      return isValid;
    }

    // Function untuk kembali ke step 1
    window.backToStep1 = function() {
      document.getElementById('step2').classList.add('hidden');
      document.getElementById('total_days').value = '';
      currentDays = 0;
    }

    // Wait for DOM ready
    document.addEventListener('DOMContentLoaded', function() {
      console.log('=== CAI Setup Form Loaded ===');

      // Attach event listener untuk dropdown
      const totalDaysSelect = document.getElementById('total_days');
      if (totalDaysSelect) {
        totalDaysSelect.addEventListener('change', generateDayInputs);
        console.log('Event listener berhasil di-attach ke dropdown total_days');
      }

      // Form validation before submit
      const setupForm = document.getElementById('setupForm');
      if (setupForm) {
        setupForm.addEventListener('submit', function(e) {
          console.log('Form submit dipanggil');

          // Validasi sequential dates
          if (!validateSequentialDates()) {
            e.preventDefault();
            console.log('Sequential date validation failed');
            return false;
          }

          // Check semua field terisi
          const dateInputs = this.querySelectorAll('input[name="activity_dates[]"]');
          const sessionInputs = this.querySelectorAll('select[name="sessions_per_day_config[]"]');

          console.log('Date inputs count:', dateInputs.length);
          console.log('Session inputs count:', sessionInputs.length);
          console.log('Current days:', currentDays);

          // Validasi jumlah input
          if (dateInputs.length !== currentDays || sessionInputs.length !== currentDays) {
            e.preventDefault();
            alert('Form tidak lengkap. Silakan generate ulang form.');
            return false;
          }

          // Validasi setiap field
          let allFilled = true;
          let emptyFields = [];

          dateInputs.forEach((input, index) => {
            if (!input.value) {
              allFilled = false;
              emptyFields.push(`Tanggal Hari ${index + 1}`);
            }
          });

          sessionInputs.forEach((input, index) => {
            if (!input.value) {
              allFilled = false;
              emptyFields.push(`Jumlah Sesi Hari ${index + 1}`);
            }
          });

          if (!allFilled) {
            e.preventDefault();
            alert('Harap lengkapi field berikut:\n' + emptyFields.join('\n'));
            return false;
          }

          // Log data yang akan dikirim untuk debugging
          console.log('=== Data yang akan dikirim ===');
          console.log('Total days:', totalDaysSelect.value);
          console.log('Dates:', Array.from(dateInputs).map(i => i.value));
          console.log('Sessions:', Array.from(sessionInputs).map(i => i.value));

          console.log('Form validation passed, submitting...');
          // Form akan submit secara normal
        });
      }
    });
  </script>
  @endpush
</x-apps>