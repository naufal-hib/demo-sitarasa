@php
use Illuminate\Support\Str;
@endphp
<x-apps>
  <div class="py-4 min-h-screen">

    <!-- ===============================
         NEW: FILTER SECTION (REPOSITIONED)
         =============================== -->
    <div class="mb-6">
      <div class="bg-white dark:bg-gray-800 rounded-lg shadow-md p-4">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
          <h2 class="text-xl font-bold text-gray-900 dark:text-white flex items-center">
            <span class="text-2xl mr-2">📊</span>
            Dashboard Analytics
          </h2>

          <div class="flex items-center space-x-3">
            <label for="village-filter" class="text-sm font-medium text-gray-700 dark:text-gray-300">
              Filter Desa:
            </label>
            <select id="village-filter"
              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-primary-500 focus:border-primary-500 block w-48 p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white dark:focus:ring-primary-500 dark:focus:border-primary-500">
              <option value="all">📍 Sedaerah </option>
              @foreach($villages as $village)
              <option value="{{ $village->id }}">🕌 {{ $village->village }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>
    </div>

    <!-- ===============================
         OPSI 1: CLEAN MINIMALIST LAYOUT
         =============================== -->

    <!-- Total Generus - Blue Gradient Card with Inline Style -->
    <div class="mb-6">
      <div
        class="rounded-xl shadow-xl border border-blue-200 dark:border-blue-700 p-6 text-white transform hover:scale-105 transition-all duration-300"
        style="background: linear-gradient(135deg, #3B82F6 0%, #1E40AF 100%);">
        <div class="flex items-center justify-between">
          <!-- Left: Total -->
          <div>
            <div class="flex items-center mb-2">
              <div class="bg-white bg-opacity-25 backdrop-blur-sm rounded-full p-2 mr-3">
                <span class="text-2xl">👥</span>
              </div>
              <h2 class="text-xl font-bold text-white">Total Generus</h2>
            </div>
            <p id="kpi-total-count" class="text-4xl font-bold text-white">
              {{ number_format($totalGenerus->total) }}
            </p>
          </div>

          <!-- Right: Gender Breakdown -->
          <div class="flex space-x-8">
            <div class="text-center">
              <div class="flex items-center justify-center mb-2">
                <div class="rounded-full p-1 mr-2" style="background-color: #FCD34D;">
                  <span class="text-lg">🧔</span>
                </div>
                <span class="text-sm font-medium text-white">Putra</span>
              </div>
              <p id="kpi-male-count" class="text-2xl font-bold text-white">
                {{ number_format($totalGenerus->male) }}
              </p>
            </div>

            <div class="text-center">
              <div class="flex items-center justify-center mb-2">
                <div class="rounded-full p-1 mr-2" style="background-color: #F472B6;">
                  <span class="text-lg">🧕</span>
                </div>
                <span class="text-sm font-medium text-white">Putri</span>
              </div>
              <p id="kpi-female-count" class="text-2xl font-bold text-white">
                {{ number_format($totalGenerus->female) }}
              </p>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ===============================
         NEW: BREAKDOWN PER JENJANG (SECONDARY)
         =============================== -->
    <div class="mb-6">

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

        <!-- Caberawit -->
        <div class="rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-300"
          style="background: linear-gradient(135deg, #10B981 0%, #059669 100%);">
          <div class="text-center">
            <div class="text-4xl mb-3">👶</div>
            <h4 class="text-lg font-bold text-green-100 mb-2">Caberawit</h4>
            <p id="kpi-caberawit-total" class="text-3xl font-bold mb-4">
              {{ number_format($levelStats->get('Caberawit')->total ?? 0) }}
            </p>
            <div class="flex justify-between text-sm">
              <div class="flex items-center">
                <span class="text-xl mr-1">🧔</span>
                <span id="kpi-caberawit-male">{{ number_format($levelStats->get('Caberawit')->male ?? 0) }}</span>
              </div>
              <div class="flex items-center">
                <span class="text-xl mr-1">🧕</span>
                <span id="kpi-caberawit-female">{{ number_format($levelStats->get('Caberawit')->female ?? 0) }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Pra Remaja -->
        <div class="rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-300"
          style="background: linear-gradient(135deg, #8B5CF6 0%, #7C3AED 100%);">
          <div class="text-center">
            <div class="text-4xl mb-3">👦</div>
            <h4 class="text-lg font-bold text-purple-100 mb-2">Pra Remaja</h4>
            <p id="kpi-praremaja-total" class="text-3xl font-bold mb-4">
              {{ number_format($levelStats->get('Pra Remaja')->total ?? 0) }}
            </p>
            <div class="flex justify-between text-sm">
              <div class="flex items-center">
                <span class="text-xl mr-1">🧔</span>
                <span id="kpi-praremaja-male">{{ number_format($levelStats->get('Pra Remaja')->male ?? 0) }}</span>
              </div>
              <div class="flex items-center">
                <span class="text-xl mr-1">🧕</span>
                <span id="kpi-praremaja-female">{{ number_format($levelStats->get('Pra Remaja')->female ?? 0) }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Remaja -->
        <div class="rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-300"
          style="background: linear-gradient(135deg, #F97316 0%, #EA580C 100%);">
          <div class="text-center">
            <div class="text-4xl mb-3">🧑‍💼</div>
            <h4 class="text-lg font-bold text-orange-100 mb-2">Remaja</h4>
            <p id="kpi-remaja-total" class="text-3xl font-bold mb-4">
              {{ number_format($levelStats->get('Remaja')->total ?? 0) }}
            </p>
            <div class="flex justify-between text-sm">
              <div class="flex items-center">
                <span class="text-xl mr-1">🧔</span>
                <span id="kpi-remaja-male">{{ number_format($levelStats->get('Remaja')->male ?? 0) }}</span>
              </div>
              <div class="flex items-center">
                <span class="text-xl mr-1">🧕</span>
                <span id="kpi-remaja-female">{{ number_format($levelStats->get('Remaja')->female ?? 0) }}</span>
              </div>
            </div>
          </div>
        </div>

        <!-- Usman -->
        <div class="rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-300"
          style="background: linear-gradient(135deg, #EF4444 0%, #DC2626 100%);">
          <div class="text-center">
            <div class="text-4xl mb-3">👨‍🎓</div>
            <h4 class="text-lg font-bold text-red-100 mb-2">Usman</h4>
            <p id="kpi-usman-total" class="text-3xl font-bold mb-4">
              {{ number_format($levelStats->get('Usman')->total ?? 0) }}
            </p>
            <div class="flex justify-between text-sm">
              <div class="flex items-center">
                <span class="text-xl mr-1">🧔</span>
                <span id="kpi-usman-male">{{ number_format($levelStats->get('Usman')->male ?? 0) }}</span>
              </div>
              <div class="flex items-center">
                <span class="text-xl mr-1">🧕</span>
                <span id="kpi-usman-female">{{ number_format($levelStats->get('Usman')->female ?? 0) }}</span>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- ===============================
         NEW: SECONDARY KPI CARDS (INLINE CSS) - WITH IDs FOR FILTER
         =============================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-6">

      <!-- Total Desa & Kelompok -->
      <div class="rounded-xl shadow-lg p-6 border-l-4 transform hover:scale-105 transition-all duration-300"
        style="background: linear-gradient(135deg, #F8FAFC 0%, #F1F5F9 100%); border-left-color: #6366F1;">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-600 text-sm font-medium">Desa & Kelompok</p>
            <div class="flex items-center space-x-4 mt-2">
              <div class="text-center">
                <p id="kpi-total-villages" class="text-2xl font-bold text-indigo-600">{{ $totalVillages }}</p>
                <p class="text-xs text-gray-500">Desa</p>
              </div>
              <div class="text-center">
                <p id="kpi-total-groups" class="text-2xl font-bold text-indigo-600">{{ $totalGroups }}</p>
                <p class="text-xs text-gray-500">Kelompok</p>
              </div>
            </div>
          </div>
          <div class="text-4xl">🕌</div>
        </div>
      </div>

      <!-- Gender Ratio -->
      <div class="rounded-xl shadow-lg p-6 border-l-4 transform hover:scale-105 transition-all duration-300"
        style="background: linear-gradient(135deg, #FDF2F8 0%, #FCE7F3 100%); border-left-color: #EC4899;">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-600 text-sm font-medium">Rasio Gender</p>
            <div class="flex items-center space-x-4 mt-2">
              <div class="flex items-center">
                <span class="text-2xl mr-1">🧔</span>
                <span id="kpi-gender-male-percentage"
                  class="text-lg font-bold text-blue-600">{{ $genderRatio['male_percentage'] }}%</span>
              </div>
              <div class="flex items-center">
                <span class="text-2xl mr-1">🧕</span>
                <span id="kpi-gender-female-percentage"
                  class="text-lg font-bold text-pink-600">{{ $genderRatio['female_percentage'] }}%</span>
              </div>
            </div>
          </div>
          <div class="text-4xl">⚖️</div>
        </div>
      </div>

      <!-- MT Status -->
      <div class="rounded-xl shadow-lg p-6 border-l-4 transform hover:scale-105 transition-all duration-300"
        style="background: linear-gradient(135deg, #FFFBEB 0%, #FEF3C7 100%); border-left-color: #F59E0B;">
        <div class="flex items-center justify-between">
          <div>
            <p class="text-gray-600 text-sm font-medium">MT Status</p>
            <div class="flex items-center space-x-4 mt-2">
              <div class="text-center">
                <p id="kpi-mt-active" class="text-2xl font-bold text-green-600">
                  {{ $villages->sum('mt_active_count') }}
                </p>
                <p class="text-xs text-gray-500">Active</p>
              </div>
              <div class="text-center">
                <p id="kpi-mt-purna" class="text-2xl font-bold text-yellow-600">
                  {{ $villages->sum('mt_purna_count') }}
                </p>
                <p class="text-xs text-gray-500">Segera Purna</p>
              </div>
            </div>
          </div>
          <div class="text-4xl">👳‍♂️</div>
        </div>
      </div>
    </div>

    <!-- ===============================
         RESPONSIVE TABLE FOR VILLAGES - IMPROVED
         =============================== -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 2xl:grid-cols-5 gap-4 mb-6">
      @foreach($villages as $index => $village)
      <div
        class="bg-white dark:bg-gray-800 rounded-xl shadow-lg border border-gray-200 dark:border-gray-700 p-4 transform hover:scale-105 hover:shadow-xl transition-all duration-300">

        <!-- Header Card -->
        <div class="flex items-center justify-between mb-3">
          <h3 class="text-base font-bold text-gray-800 dark:text-gray-200">{{ $village->village }}</h3>
          <span class="text-xl">🕌</span>
        </div>

        <!-- Table Content with smaller font -->
        <div class="overflow-hidden">
          <table class="w-full text-xs">
            <thead class="text-xs text-gray-700 dark:text-gray-300 uppercase bg-gray-100 dark:bg-gray-700">
              <tr>
                <th scope="col" class="px-2 py-1 text-left">Jenjang</th>
                <th scope="col" class="px-1 py-1 text-center">🧔</th>
                <th scope="col" class="px-1 py-1 text-center">🧕</th>
                <th scope="col" class="px-2 py-1 text-center">Total</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-gray-600">
              @foreach($villageData[$index] as $level => $data)
              @if($level !== 'total')
              <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors">
                <td class="px-2 py-1 font-medium text-gray-900 dark:text-white">
                  <span class="flex items-center">
                    @switch($level)
                    @case('Caberawit')
                    <span class="mr-1 text-xs">👶</span>
                    @break
                    @case('Pra Remaja')
                    <span class="mr-1 text-xs">👦</span>
                    @break
                    @case('Remaja')
                    <span class="mr-1 text-xs">🧑‍💼</span>
                    @break
                    @case('Usman')
                    <span class="mr-1 text-xs">👨‍🎓</span>
                    @break
                    @case('MT')
                    <span class="mr-1 text-xs">👳‍♂️</span>
                    @break
                    @default
                    <span class="mr-1 text-xs">📚</span>
                    @endswitch
                    <span class="text-xs">{{ Str::limit($level, 8) }}</span>
                  </span>
                </td>
                <td class="px-1 py-1 text-center">
                  <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium"
                    style="background: #3B82F6; color: white;">
                    {{ $data['male'] }}
                  </span>
                </td>
                <td class="px-1 py-1 text-center">
                  <span class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium"
                    style="background: #EC4899; color: white;">
                    {{ $data['female'] }}
                  </span>
                </td>
                <td class="px-2 py-1 text-center">
                  <span
                    class="inline-flex items-center px-1.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300">
                    {{ $data['total'] }}
                  </span>
                </td>
              </tr>
              @endif
              @endforeach
            </tbody>
            <tfoot class="bg-gray-100 dark:bg-gray-700">
              <tr>
                <th scope="row" class="px-2 py-2 font-bold text-gray-900 dark:text-white">
                  <span class="flex items-center">
                    <span class="mr-1 text-xs">👨‍🎓</span>
                    <span class="text-xs">Total</span>
                  </span>
                </th>
                <td colspan="3" class="px-2 py-2 text-center">
                  <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold"
                    style="background: #6366F1; color: white;">
                    {{ $villageData[$index]['total'] }}
                  </span>
                </td>
              </tr>
            </tfoot>
          </table>
        </div>
      </div>
      @endforeach
    </div>

    <!-- ===============================
         EXISTING: 3 CHARTS (TETAP)
         =============================== -->
    <div class="grid grid-cols-1 sm:grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

      <!-- BAR CHART - EXISTING (TETAP) -->
      <div
        class="border-2 rounded-lg border-gray-300 dark:border-gray-600 p-6 shadow-lg bg-white dark:bg-gray-800 transition-transform transform">
        <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 text-center">
          Jumlah Generus Sekolah per Desa
        </h3>

        <div class="grid grid-cols-1 gap-4 py-3">
          <div class="flex justify-between">
            <dl class="text-center w-1/5">
              <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">TK</dt>
              <dd class="text-xl font-bold !text-pink-500 dark:!text-pink-400" id="tk-count"
                style="color: #EC4899 !important;"></dd>
            </dl>
            <dl class="text-center w-1/5">
              <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">SD</dt>
              <dd class="text-xl font-bold text-green-500 dark:text-green-400" id="sd-count"></dd>
            </dl>
            <dl class="text-center w-1/5">
              <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">SMP</dt>
              <dd class="text-xl font-bold text-red-600 dark:text-red-500" id="smp-count"></dd>
            </dl>
            <dl class="text-center w-1/5">
              <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">SMA/SMK</dt>
              <dd class="text-xl font-bold text-blue-600 dark:text-blue-500" id="sma-smk-count"></dd>
            </dl>
            <dl class="text-center w-1/5">
              <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">Kuliah</dt>
              <dd class="text-xl font-bold text-yellow-600 dark:text-yellow-500" id="kuliah-count"></dd>
            </dl>
          </div>
        </div>

        <div id="bar-chart" class="w-full h-48 mt-4"></div>
      </div>

      <!-- COLUMN CHART - EXISTING (TETAP) -->
      <div
        class="border-2 rounded-lg border-gray-300 dark:border-gray-600 p-6 shadow-lg bg-white dark:bg-gray-800 transition-transform transform">
        <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 text-center">
          Jumlah Generus Mondok/Tugas
        </h3>
        <div class="grid grid-cols-3 gap-4 py-3">
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">Masih Mondok:</dt>
            <dd class="text-xl font-bold text-blue-600 dark:text-blue-500" id="mondok-count"></dd>
          </dl>
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">Mondok HB:</dt>
            <dd class="text-xl font-bold text-[#34D399] dark:text-[#34D399]" id="hb-count"></dd>
          </dl>
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">Tugas:</dt>
            <dd class="text-xl font-bold text-[#FDBA8C] dark:text-[#FDBA8C]" id="tugas-count"></dd>
          </dl>
        </div>

        <div id="column-chart" class="w-full h-48 mt-4"></div>
      </div>

      <!-- PIE CHART - EXISTING (TETAP) -->
      <div
        class="border-2 rounded-lg border-gray-300 dark:border-gray-600 p-6 shadow-lg bg-white dark:bg-gray-800 transition-transform transform">
        <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 text-center">
          Jumlah MT per Desa
        </h3>
        <div class="grid grid-cols-5 gap-2 py-3">
          <dl class="text-center">
            <dt class="text-xs font-normal text-gray-500 dark:text-gray-400">Utara 1</dt>
            <dd class="text-xl font-bold text-blue-600 dark:text-blue-500" id="mtutara1-count"></dd>
          </dl>
          <dl class="text-center">
            <dt class="text-xs font-normal text-gray-500 dark:text-gray-400">Utara 2</dt>
            <dd class="text-xl font-bold text-[#16BDCA] dark:text-[#16BDCA]" id="mtutara2-count"></dd>
          </dl>
          <dl class="text-center">
            <dt class="text-xs font-normal text-gray-500 dark:text-gray-400">Baki 1</dt>
            <dd class="text-xl font-bold text-[#9061F9] dark:text-[#9061F9]" id="mtbaki1-count"></dd>
          </dl>
          <dl class="text-center">
            <dt class="text-xs font-normal text-gray-500 dark:text-gray-400">Baki 2</dt>
            <dd class="text-xl font-bold text-[#10B981] dark:text-[#10B981]" id="mtbaki2-count"></dd>
          </dl>
          <dl class="text-center">
            <dt class="text-xs font-normal text-gray-500 dark:text-gray-400">Selatan</dt>
            <dd class="text-xl font-bold text-[#F59E0B] dark:text-[#F59E0B]" id="mtselatan-count"></dd>
          </dl>
        </div>

        <div class="py-6" id="pie-chart"></div>
      </div>
    </div>

    <!-- ===============================
         DATA CONTAINERS & SCRIPTS
         =============================== -->

    <!-- Container untuk data chart (EXISTING) -->
    <div id="chart-container" data-chart="{{ json_encode($chartData) }}"></div>
    <div id="chart2-container" data-chart="{{ json_encode($chartData) }}"></div>
    <div id="chart3-container" data-chart="{{ json_encode($chartData) }}"></div>

    <!-- NEW: Container untuk KPI data -->
    <div id="kpi-data-container" data-village-kpi="{{ json_encode($villageKPIData) }}"
      data-total-generus="{{ json_encode($totalGenerus) }}" data-level-stats="{{ json_encode($levelStats) }}"></div>

    <!-- ===============================
         ENHANCED FILTER SCRIPT - INCLUDES ALL KPIs
         =============================== -->
    <!-- COPY PASTE SCRIPT INI KE BAGIAN BAWAH DASHBOARD SEBELUM EXISTING CHART SCRIPTS -->
    <script>
      document.addEventListener('DOMContentLoaded', function() {
        // Cek apakah element ada
        const filterElement = document.getElementById('village-filter');
        const kpiContainer = document.getElementById('kpi-data-container');

        if (!filterElement || !kpiContainer) {
          console.error('Required elements not found');
          return;
        }

        // Parse data dengan error handling
        let villageKPIData, totalGenerusData, levelStatsData;

        try {
          villageKPIData = JSON.parse(kpiContainer.dataset.villageKpi || '[]');
          totalGenerusData = JSON.parse(kpiContainer.dataset.totalGenerus || '{}');
          levelStatsData = JSON.parse(kpiContainer.dataset.levelStats || '{}');
        } catch (e) {
          console.error('Error parsing data:', e);
          return;
        }

        // Data keseluruhan (default)
        const overallData = {
          total: totalGenerusData.total || 0,
          male: totalGenerusData.male || 0,
          female: totalGenerusData.female || 0,
          caberawit_total: (levelStatsData.Caberawit && levelStatsData.Caberawit.total) || 0,
          caberawit_male: (levelStatsData.Caberawit && levelStatsData.Caberawit.male) || 0,
          caberawit_female: (levelStatsData.Caberawit && levelStatsData.Caberawit.female) || 0,
          praremaja_total: (levelStatsData['Pra Remaja'] && levelStatsData['Pra Remaja'].total) || 0,
          praremaja_male: (levelStatsData['Pra Remaja'] && levelStatsData['Pra Remaja'].male) || 0,
          praremaja_female: (levelStatsData['Pra Remaja'] && levelStatsData['Pra Remaja'].female) || 0,
          remaja_total: (levelStatsData.Remaja && levelStatsData.Remaja.total) || 0,
          remaja_male: (levelStatsData.Remaja && levelStatsData.Remaja.male) || 0,
          remaja_female: (levelStatsData.Remaja && levelStatsData.Remaja.female) || 0,
          usman_total: (levelStatsData.Usman && levelStatsData.Usman.total) || 0,
          usman_male: (levelStatsData.Usman && levelStatsData.Usman.male) || 0,
          usman_female: (levelStatsData.Usman && levelStatsData.Usman.female) || 0,
          gender_male_pct: totalGenerusData.total > 0 ? Math.round((totalGenerusData.male / totalGenerusData
            .total) * 1000) / 10 : 0,
          gender_female_pct: totalGenerusData.total > 0 ? Math.round((totalGenerusData.female / totalGenerusData
            .total) * 1000) / 10 : 0,
          mt_active: villageKPIData.reduce((sum, v) => sum + (v.mt_active || 0), 0),
          mt_purna: villageKPIData.reduce((sum, v) => sum + (v.mt_purna || 0), 0),
          total_villages: villageKPIData.length || 5, // Default 5 desa
          total_groups: villageKPIData.reduce((sum, v) => sum + (v.total_groups || 0), 0)
        };

        // Event listener untuk filter
        filterElement.addEventListener('change', function() {
          const selectedId = this.value;

          if (selectedId === 'all') {
            updateAllKPIs(overallData);
          } else {
            const villageData = villageKPIData.find(v => String(v.village_id) === String(selectedId));
            if (villageData) {
              const data = {
                total: villageData.total || 0,
                male: villageData.male || 0,
                female: villageData.female || 0,
                caberawit_total: (villageData.level_stats && villageData.level_stats['Caberawit'] && villageData
                  .level_stats['Caberawit'].total) || 0,
                caberawit_male: (villageData.level_stats && villageData.level_stats['Caberawit'] && villageData
                  .level_stats['Caberawit'].male) || 0,
                caberawit_female: (villageData.level_stats && villageData.level_stats['Caberawit'] &&
                  villageData.level_stats['Caberawit'].female) || 0,
                praremaja_total: (villageData.level_stats && villageData.level_stats['Pra Remaja'] &&
                  villageData.level_stats['Pra Remaja'].total) || 0,
                praremaja_male: (villageData.level_stats && villageData.level_stats['Pra Remaja'] && villageData
                  .level_stats['Pra Remaja'].male) || 0,
                praremaja_female: (villageData.level_stats && villageData.level_stats['Pra Remaja'] &&
                  villageData.level_stats['Pra Remaja'].female) || 0,
                remaja_total: (villageData.level_stats && villageData.level_stats['Remaja'] && villageData
                  .level_stats['Remaja'].total) || 0,
                remaja_male: (villageData.level_stats && villageData.level_stats['Remaja'] && villageData
                  .level_stats['Remaja'].male) || 0,
                remaja_female: (villageData.level_stats && villageData.level_stats['Remaja'] && villageData
                  .level_stats['Remaja'].female) || 0,
                usman_total: (villageData.level_stats && villageData.level_stats['Usman'] && villageData
                  .level_stats['Usman'].total) || 0,
                usman_male: (villageData.level_stats && villageData.level_stats['Usman'] && villageData
                  .level_stats['Usman'].male) || 0,
                usman_female: (villageData.level_stats && villageData.level_stats['Usman'] && villageData
                  .level_stats['Usman'].female) || 0,
                gender_male_pct: (villageData.gender_ratio && villageData.gender_ratio.male_percentage) || 0,
                gender_female_pct: (villageData.gender_ratio && villageData.gender_ratio.female_percentage) ||
                  0,
                mt_active: villageData.mt_active || 0,
                mt_purna: villageData.mt_purna || 0,
                total_villages: 1,
                total_groups: villageData.total_groups || 0
              };
              updateAllKPIs(data);
            }
          }
        });

        // Function untuk update semua KPI
        function updateAllKPIs(data) {
          // Update dengan animasi
          updateElement('kpi-total-count', data.total);
          updateElement('kpi-male-count', data.male);
          updateElement('kpi-female-count', data.female);

          updateElement('kpi-caberawit-total', data.caberawit_total);
          updateElement('kpi-caberawit-male', data.caberawit_male);
          updateElement('kpi-caberawit-female', data.caberawit_female);

          updateElement('kpi-praremaja-total', data.praremaja_total);
          updateElement('kpi-praremaja-male', data.praremaja_male);
          updateElement('kpi-praremaja-female', data.praremaja_female);

          updateElement('kpi-remaja-total', data.remaja_total);
          updateElement('kpi-remaja-male', data.remaja_male);
          updateElement('kpi-remaja-female', data.remaja_female);

          updateElement('kpi-usman-total', data.usman_total);
          updateElement('kpi-usman-male', data.usman_male);
          updateElement('kpi-usman-female', data.usman_female);

          updateElement('kpi-total-villages', data.total_villages);
          updateElement('kpi-total-groups', data.total_groups);
          updateElement('kpi-gender-male-percentage', data.gender_male_pct + '%');
          updateElement('kpi-gender-female-percentage', data.gender_female_pct + '%');
          updateElement('kpi-mt-active', data.mt_active);
          updateElement('kpi-mt-purna', data.mt_purna);
        }

        // Helper function untuk update element
        function updateElement(id, value) {
          const el = document.getElementById(id);
          if (el) {
            el.style.opacity = '0.5';
            setTimeout(function() {
              if (typeof value === 'string') {
                el.textContent = value;
              } else {
                el.textContent = Number(value).toLocaleString('id-ID');
              }
              el.style.opacity = '1';
            }, 150);
          }
        }
      });
    </script>

    <!-- EXISTING CHART SCRIPTS (TETAP SAMA) -->

    <script>
      // Helper function untuk mendapatkan warna berdasarkan theme
      function getThemeColors() {
        const isDarkMode = document.documentElement.classList.contains('dark');
        return {
          text: isDarkMode ? '#ffffff' : '#374151', // putih untuk dark, gray-700 untuk light
          textSecondary: isDarkMode ? '#9CA3AF' : '#6B7280', // gray-400 untuk dark, gray-500 untuk light
          gridBorder: isDarkMode ? '#374151' : '#E5E7EB', // gray-700 untuk dark, gray-200 untuk light
        };
      }

      // Listen untuk perubahan theme
      const themeObserver = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
          if (mutation.attributeName === 'class') {
            // Reload charts ketika theme berubah
            if (window.barChart) window.barChart.destroy();
            if (window.columnChart) window.columnChart.destroy();
            if (window.pieChart) window.pieChart.destroy();

            // Re-initialize charts
            initializeCharts();
          }
        });
      });

      themeObserver.observe(document.documentElement, {
        attributes: true
      });
    </script>

    <script>
      // Script untuk Chart 1 (Bar Chart - Sekolah) - EXISTING
      function initializeBarChart() {
        const chartDataElement = document.getElementById('chart-container');
        if (!chartDataElement) return;

        const chartData = JSON.parse(chartDataElement.dataset.chart);
        const themeColors = getThemeColors();

        const tkTotal = chartData.reduce((sum, village) => sum + (Number(village.TK) || 0), 0);
        const sdTotal = chartData.reduce((sum, village) => sum + (Number(village.SD) || 0), 0);
        const smpTotal = chartData.reduce((sum, village) => sum + (Number(village.SMP) || 0), 0);
        const smaTotalTotal = chartData.reduce((sum, village) => sum + (Number(village.SMA_SMK) || 0), 0);
        const kuliahTotal = chartData.reduce((sum, village) => sum + (Number(village.Kuliah) || 0), 0);

        document.getElementById('tk-count').textContent = tkTotal;
        document.getElementById('sd-count').textContent = sdTotal;
        document.getElementById('smp-count').textContent = smpTotal;
        document.getElementById('sma-smk-count').textContent = smaTotalTotal;
        document.getElementById('kuliah-count').textContent = kuliahTotal;

        const villageNames = chartData.map(village => village.village);
        const tkData = chartData.map(village => Number(village.TK) || 0);
        const sdData = chartData.map(village => Number(village.SD) || 0);
        const smpData = chartData.map(village => Number(village.SMP) || 0);
        const smaData = chartData.map(village => Number(village.SMA_SMK) || 0);
        const kuliahData = chartData.map(village => Number(village.Kuliah) || 0);

        const villageTotals = villageNames.map((name, index) => {
          return tkData[index] + sdData[index] + smpData[index] + smaData[index] + kuliahData[index];
        });

        const labelColors = villageTotals.map(total => total > 0 ? '#ffffff' : '#6B7280');

        if (document.getElementById("bar-chart") && typeof ApexCharts !== 'undefined') {
          const options = {
            series: [{
                name: "TK",
                color: "#EC4899",
                data: tkData,
              },
              {
                name: "SD",
                color: "#31C48D",
                data: sdData,
              },
              {
                name: "SMP",
                data: smpData,
                color: "#F05252",
              },
              {
                name: "SMA/SMK",
                data: smaData,
                color: "#45A0E6",
              },
              {
                name: "Kuliah",
                data: kuliahData,
                color: "#F7B32B",
              }
            ],
            chart: {
              type: "bar",
              height: 400,
              fontFamily: "Inter, sans-serif",
              toolbar: {
                show: false,
              },
              background: 'transparent'
            },
            plotOptions: {
              bar: {
                horizontal: true,
                columnWidth: "70%",
                borderRadius: 6,
                barHeight: '70%'
              },
            },
            dataLabels: {
              enabled: false,
            },
            legend: {
              show: true,
              position: "bottom",
              labels: {
                colors: themeColors.text // Gunakan warna dinamis
              }
            },
            xaxis: {
              categories: villageNames,
              labels: {
                style: {
                  colors: Array(villageNames.length).fill(themeColors.text), // Warna dinamis untuk semua label
                  fontSize: '12px',
                  fontWeight: 500
                }
              },
              axisTicks: {
                show: false,
              },
              axisBorder: {
                show: false,
              }
            },
            yaxis: {
              labels: {
                style: {
                  colors: Array(10).fill(themeColors.text), // Warna dinamis
                  fontSize: '12px',
                  fontWeight: 500
                }
              }
            },
            grid: {
              strokeDashArray: 4,
              borderColor: themeColors.gridBorder // Warna grid dinamis
            },
            tooltip: {
              theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
              y: {
                formatter: function(value) {
                  return value + " siswa";
                }
              }
            }
          };

          window.barChart = new ApexCharts(document.getElementById("bar-chart"), options);
          window.barChart.render();
        }
      }

      // Script untuk Chart 2 (Column Chart - Mondok/Tugas) - EXISTING
      function initializeColumnChart() {
        const chartDataElement2 = document.getElementById('chart2-container');
        if (!chartDataElement2) return;

        const chartData2 = JSON.parse(chartDataElement2.dataset.chart);
        const themeColors = getThemeColors(); // Dapatkan warna tema

        const mondokTotal = chartData2.reduce((sum, village) => sum + (Number(village.Masih_Mondok) || 0), 0);
        const hbTotal = chartData2.reduce((sum, village) => sum + (Number(village.Hadis_Besar) || 0), 0);
        const tugasTotal = chartData2.reduce((sum, village) => sum + (Number(village.Tugas) || 0), 0);

        document.getElementById('mondok-count').textContent = mondokTotal;
        document.getElementById('hb-count').textContent = hbTotal;
        document.getElementById('tugas-count').textContent = tugasTotal;

        const villageNames2 = chartData2.map(village => village.village || "Unknown");
        const mondokData = chartData2.map(village => Number(village.Masih_Mondok) || 0);
        const hbData = chartData2.map(village => Number(village.Hadis_Besar) || 0);
        const tugasData = chartData2.map(village => Number(village.Tugas) || 0);

        const villageTotals = villageNames2.map((name, index) => {
          return mondokData[index] + hbData[index] + tugasData[index];
        });

        const labelColors = villageTotals.map(total => total > 0 ? '#ffffff' : '#6B7280');

        if (document.getElementById("column-chart") && typeof ApexCharts !== 'undefined') {
          const optionsMondok = {
            colors: ["#1A56DB", "#34D399", "#FDBA8C"],
            series: [{
              name: "Masih Mondok",
              data: mondokData
            }, {
              name: "Hadis Besar",
              data: hbData
            }, {
              name: "Tugas",
              data: tugasData
            }],
            chart: {
              type: "bar",
              height: 320,
              fontFamily: "Inter, sans-serif",
              toolbar: {
                show: false,
              },
              background: 'transparent'
            },
            plotOptions: {
              bar: {
                horizontal: false,
                columnWidth: "70%",
                borderRadius: 8,
                dataLabels: {
                  position: 'top',
                }
              },
            },
            dataLabels: {
              enabled: true,
              offsetY: -20,
              style: {
                fontSize: '12px',
                colors: [themeColors.text], // Warna dinamis untuk data labels
                fontWeight: 'bold'
              },
              formatter: function(val) {
                return val > 0 ? val : '';
              }
            },
            xaxis: {
              categories: villageNames2,
              labels: {
                style: {
                  colors: Array(villageNames2.length).fill(themeColors.text), // Warna dinamis
                  fontSize: '12px',
                  fontWeight: 500
                }
              }
            },
            yaxis: {
              labels: {
                style: {
                  colors: Array(10).fill(themeColors.text), // Warna dinamis (bukan #ffffff)
                  fontSize: '12px'
                }
              }
            },
            grid: {
              strokeDashArray: 4,
              borderColor: themeColors.gridBorder // Warna grid dinamis
            },
            legend: {
              position: "bottom",
              fontFamily: "Inter, sans-serif",
              labels: {
                colors: themeColors.text // Warna dinamis (bukan #ffffff)
              }
            },
            tooltip: {
              theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
              y: {
                formatter: function(val) {
                  return val + " orang";
                }
              }
            }
          };

          window.columnChart = new ApexCharts(document.getElementById("column-chart"), optionsMondok);
          window.columnChart.render();
        }
      }

      // Script untuk Chart 3 (Pie Chart - MT per Desa) - EXISTING
      function initializePieChart() {
        const chartDataElement3 = document.getElementById('chart3-container');
        if (!chartDataElement3) return;

        const chartData3 = JSON.parse(chartDataElement3.dataset.chart);
        const themeColors = getThemeColors();

        // Update color mapping untuk 5 desa
        const villageColorMap = {
          'Utara 1': "#1C64F2", // Blue
          'Utara 2': "#16BDCA", // Cyan
          'Baki 1': "#9061F9", // Purple
          'Baki 2': "#10B981", // Green
          'Selatan': "#F59E0B" // Orange
        };
        const mtPerVillage = {
          'Utara 1': 0,
          'Utara 2': 0,
          'Baki 1': 0,
          'Baki 2': 0,
          'Selatan': 0
        };

        // Process data - map village names correctly
        chartData3.forEach(village => {
          if (village.village) {
            // Handle both "Baki" and "Baki 1"/"Baki 2" naming
            let villageName = village.village;

            // If it's just "Baki", map it to "Baki 1" (or you can check the actual data)
            if (villageName === 'Baki') {
              villageName = 'Baki 1'; // Default to Baki 1 if just "Baki"
            }

            if (mtPerVillage.hasOwnProperty(villageName)) {
              mtPerVillage[villageName] = Number(village.MT_Active) || 0;
            }
          }
        });

        // Update village IDs untuk 5 desa
        const villageIds = {
          'Utara 1': 'mtutara1-count',
          'Utara 2': 'mtutara2-count',
          'Baki 1': 'mtbaki1-count',
          'Baki 2': 'mtbaki2-count',
          'Selatan': 'mtselatan-count'
        };

        // Update counts in HTML
        Object.keys(villageIds).forEach(villageName => {
          const element = document.getElementById(villageIds[villageName]);
          if (element) {
            element.textContent = mtPerVillage[villageName] || 0;
          }
        });

        // Prepare data for chart (only non-zero values)
        const nonZeroVillages = [];
        const nonZeroValues = [];
        const chartColors = [];

        Object.keys(mtPerVillage).forEach(village => {
          if (mtPerVillage[village] > 0) {
            nonZeroVillages.push(village);
            nonZeroValues.push(mtPerVillage[village]);
            chartColors.push(villageColorMap[village]);
          }
        });

        // If no data, show all villages with 0 values
        if (nonZeroVillages.length === 0) {
          Object.keys(mtPerVillage).forEach(village => {
            nonZeroVillages.push(village);
            nonZeroValues.push(0);
            chartColors.push(villageColorMap[village]);
          });
        }

        if (document.getElementById("pie-chart") && typeof ApexCharts !== 'undefined') {
          const pieChartOptions = {
            series: nonZeroValues,
            labels: nonZeroVillages,
            colors: chartColors,
            chart: {
              height: 320,
              width: "100%",
              type: "pie",
              background: 'transparent'
            },
            stroke: {
              colors: [document.documentElement.classList.contains('dark') ? "#1e293b" : "#ffffff"],
              width: 1
            },
            plotOptions: {
              pie: {
                expandOnClick: true,
                donut: {
                  size: '0%'
                }
              },
            },
            dataLabels: {
              enabled: true,
              formatter: function(val, opts) {
                const value = opts.w.config.series[opts.seriesIndex];
                const total = opts.w.config.series.reduce((a, b) => a + b, 0);
                const percent = total > 0 ? Math.round(value / total * 100) + '%' : '0%';
                return percent;
              },
              style: {
                fontSize: '14px',
                fontFamily: "Inter, sans-serif",
                fontWeight: "bold",
                colors: ["#ffffff"] // Tetap putih untuk kontras dengan pie slices
              },
              dropShadow: {
                enabled: true,
                top: 1,
                left: 1,
                blur: 2,
                color: 'rgba(0,0,0,0.5)',
                opacity: 0.5
              }
            },
            legend: {
              position: "bottom",
              fontFamily: "Inter, sans-serif",
              labels: {
                colors: themeColors.text,
                useSeriesColors: false // Pastikan legend menggunakan warna yang benar
              },
              markers: {
                width: 12,
                height: 12,
                radius: 2
              }
            },
            tooltip: {
              theme: document.documentElement.classList.contains('dark') ? 'dark' : 'light',
              y: {
                formatter: function(val) {
                  return val + " MT Active";
                }
              }
            },
            noData: {
              text: 'Tidak ada data MT Active',
              align: 'center',
              verticalAlign: 'middle',
              offsetX: 0,
              offsetY: 0,
              style: {
                color: themeColors.text,
                fontSize: '14px',
                fontFamily: "Inter, sans-serif"
              }
            }
          };

          window.pieChart = new ApexCharts(document.getElementById("pie-chart"), pieChartOptions);
          window.pieChart.render();
        }
      }

      // Fungsi untuk inisialisasi semua charts
      function initializeCharts() {
        initializeBarChart();
        initializeColumnChart();
        initializePieChart();
      }

      // Panggil saat DOM ready
      document.addEventListener('DOMContentLoaded', function() {
        initializeCharts();
      });
    </script>

  </div>
</x-apps>