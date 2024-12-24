<!-- Modal -->
<div id="dashboardModal" tabindex="-1" aria-hidden="true"
  class="fixed top-0 left-0 right-0 z-50 hidden w-full p-4 overflow-x-hidden overflow-y-auto md:inset-0 h-[calc(100%-1rem)] max-h-full flex items-center justify-center">
  <div class="relative w-full max-w-4xl max-h-[80vh]">
    <!-- Ubah max-w-7xl menjadi max-w-4xl dan tambah max-height -->
    <!-- Modal content -->
    <div class="relative bg-gray-50 rounded-lg shadow dark:bg-gray-800">
      <!-- Tambah bg-gray-50 untuk light mode -->
      <!-- Modal header -->
      <div class="flex items-center justify-between p-4 border-b rounded-t dark:border-gray-600">
        <h3 class="text-center text-md sm:text-sm md:text-xl font-semibold text-gray-900 dark:text-white">
          Dashboard Generus Desa {{ $villageName }}
        </h3>
        <button type="button"
          class="text-gray-400 bg-transparent hover:bg-gray-200 hover:text-gray-900 rounded-lg text-sm w-8 h-8 ml-auto inline-flex justify-center items-center dark:hover:bg-gray-600 dark:hover:text-white"
          data-modal-hide="dashboardModal">
          <svg class="w-3 h-3" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 14">
            <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
              d="m1 1 6 6m0 0 6 6M7 7l6-6M7 7l-6 6" />
          </svg>
          <span class="sr-only">Close modal</span>
        </button>
      </div>

      <!-- Modal body -->
      <div class="p-6 space-y-6 overflow-y-auto max-h-[calc(70vh)]">
        <!-- Sesuaikan max-height -->
        <div class="grid grid-cols-1 gap-6">
          @foreach($groups as $index => $group)
          <div
            class="border-2 rounded-lg border-gray-300 dark:border-gray-600 p-4 md:p-6 shadow-lg bg-white dark:bg-gray-800 transition-transform transform hover:shadow-xl">
            <h3 class="text-center text-sm sm:text-sm md:text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">
              Jumlah Generus Kelompok {{ $group->group }}
            </h3>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-2 md:gap-4 py-3">
              <dl class="text-center p-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
                <dt class="text-xs md:text-sm font-normal text-gray-500 dark:text-gray-400">Caberawit</dt>
                <dd class="text-lg md:text-xl font-bold text-green-500 dark:text-green-400"
                  id="caberawit-count-{{ $index }}"></dd>
              </dl>
              <dl class="text-center p-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
                <dt class="text-xs md:text-sm font-normal text-gray-500 dark:text-gray-400">Pra Remaja</dt>
                <dd class="text-lg md:text-xl font-bold text-red-600 dark:text-red-500"
                  id="praremaja-count-{{ $index }}"></dd>
              </dl>
              <dl class="text-center p-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
                <dt class="text-xs md:text-sm font-normal text-gray-500 dark:text-gray-400">Remaja</dt>
                <dd class="text-lg md:text-xl font-bold text-blue-600 dark:text-blue-500"
                  id="remaja-count-{{ $index }}"></dd>
              </dl>
              <dl class="text-center p-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
                <dt class="text-xs md:text-sm font-normal text-gray-500 dark:text-gray-400">Usman</dt>
                <dd class="text-lg md:text-xl font-bold text-yellow-600 dark:text-yellow-500"
                  id="usman-count-{{ $index }}"></dd>
              </dl>
              <dl class="text-center p-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
                <dt class="text-xs md:text-sm font-normal text-gray-500 dark:text-gray-400">MT</dt>
                <dd class="text-lg md:text-xl font-bold text-purple-600 dark:text-purple-500"
                  id="mt-count-{{ $index }}"></dd>
              </dl>
            </div>

            <div id="bar-chart-{{ $index }}" class="w-full h-48 md:h-64 mt-4"></div>
          </div>
          @endforeach
        </div>
      </div>

      <!-- Modal footer -->
      <div class="flex items-center justify-end p-6 space-x-2 border-t border-gray-200 rounded-b dark:border-gray-600">
        <button data-modal-hide="dashboardModal" type="button"
          class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 text-center dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800">
          Tutup
        </button>
      </div>
    </div>
  </div>
</div>

<div id="chart-container" data-chart="{{ json_encode($chartData) }}" class="hidden"></div>

<script>
  document.addEventListener('DOMContentLoaded', function() {
    const chartDataElement = document.getElementById('chart-container');
    const chartData = JSON.parse(chartDataElement.dataset.chart);

    // Function to get dynamic chart height based on screen size
    const getChartHeight = () => {
      return window.innerWidth < 768 ? 300 : 350;
    };

    chartData.forEach((groupData, index) => {
      // Update count displays
      document.getElementById(`caberawit-count-${index}`).textContent = groupData.Caberawit;
      document.getElementById(`praremaja-count-${index}`).textContent = groupData.Pra_Remaja;
      document.getElementById(`remaja-count-${index}`).textContent = groupData.Remaja;
      document.getElementById(`usman-count-${index}`).textContent = groupData.Usman;
      document.getElementById(`mt-count-${index}`).textContent = groupData.MT;

      const options = {
        series: [{
          name: 'Jumlah',
          data: [
            groupData.Caberawit,
            groupData.Pra_Remaja,
            groupData.Remaja,
            groupData.Usman,
            groupData.MT
          ]
        }],
        chart: {
          type: 'bar',
          height: getChartHeight(),
          toolbar: {
            show: false
          },
          animations: {
            enabled: true,
            easing: 'easeinout',
            speed: 800,
            animateGradually: {
              enabled: true,
              delay: 150
            }
          }
        },
        plotOptions: {
          bar: {
            horizontal: false,
            columnWidth: '55%',
            borderRadius: 6,
            distributed: true,
            dataLabels: {
              position: 'top'
            }
          }
        },
        colors: ['#31C48D', '#F05252', '#45A0E6', '#F7B32B', '#9333EA'],
        dataLabels: {
          enabled: true,
          formatter: function(val) {
            return val;
          },
          offsetY: -20,
          style: {
            fontSize: '12px',
            colors: ["#304758"]
          }
        },
        xaxis: {
          categories: ['Caberawit', 'Pra Remaja', 'Remaja', 'Usman', 'MT'],
          labels: {
            style: {
              fontSize: window.innerWidth < 768 ? '10px' : '12px',
              colors: ['#31C48D', '#F05252', '#45A0E6', '#F7B32B', '#9333EA']
            },
            rotate: window.innerWidth < 768 ? -45 : 0,
          },
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false
          }
        },
        yaxis: {
          axisBorder: {
            show: false
          },
          axisTicks: {
            show: false
          },
          labels: {
            show: true,
            formatter: function(val) {
              return val;
            }
          }
        },
        grid: {
          show: true,
          borderColor: '#f1f1f1',
          strokeDashArray: 4,
          padding: {
            top: 20,
            right: 0,
            bottom: 0,
            left: 0
          }
        },
        legend: {
          show: false
        },
        tooltip: {
          y: {
            formatter: function(val) {
              return val + " orang";
            }
          }
        }
      };

      if (document.getElementById(`bar-chart-${index}`)) {
        const chart = new ApexCharts(document.getElementById(`bar-chart-${index}`), options);
        chart.render();
      }
    });

    // Handle resize
    window.addEventListener('resize', function() {
      chartData.forEach((_, index) => {
        const chart = ApexCharts.getChartByID(`bar-chart-${index}`);
        if (chart) {
          chart.updateOptions({
            chart: {
              height: getChartHeight()
            },
            xaxis: {
              labels: {
                style: {
                  fontSize: window.innerWidth < 768 ? '10px' : '12px'
                },
                rotate: window.innerWidth < 768 ? -45 : 0
              }
            }
          });
        }
      });
    });
  });
</script>