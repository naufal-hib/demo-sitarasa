<div class="grid grid-cols-1 gap-6 mt-6">
  @foreach($groups as $index => $group)
  <div class="border-2 rounded-lg border-gray-300 dark:border-gray-600 p-4 md:p-6 shadow-lg bg-white dark:bg-gray-800">
    <h3 class="text-center text-xl font-semibold mb-4 text-gray-800 dark:text-gray-200">
      Grafik Kelompok {{ $group->group }}
    </h3>

    <div class="grid grid-cols-2 md:grid-cols-5 gap-2 md:gap-4 py-3">
      <dl class="text-center p-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
        <dt class="text-xs md:text-sm font-normal text-gray-500 dark:text-gray-400">Caberawit</dt>
        <dd class="text-lg md:text-xl font-bold text-green-500 dark:text-green-400" id="caberawit-count-{{ $index }}">
        </dd>
      </dl>
      <dl class="text-center p-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
        <dt class="text-xs md:text-sm font-normal text-gray-500 dark:text-gray-400">Pra Remaja</dt>
        <dd class="text-lg md:text-xl font-bold text-red-600 dark:text-red-500" id="praremaja-count-{{ $index }}"></dd>
      </dl>
      <dl class="text-center p-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
        <dt class="text-xs md:text-sm font-normal text-gray-500 dark:text-gray-400">Remaja</dt>
        <dd class="text-lg md:text-xl font-bold text-blue-600 dark:text-blue-500" id="remaja-count-{{ $index }}"></dd>
      </dl>
      <dl class="text-center p-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
        <dt class="text-xs md:text-sm font-normal text-gray-500 dark:text-gray-400">Usman</dt>
        <dd class="text-lg md:text-xl font-bold text-yellow-600 dark:text-yellow-500" id="usman-count-{{ $index }}">
        </dd>
      </dl>
      <dl class="text-center p-2 bg-gray-50 dark:bg-gray-700 rounded-lg">
        <dt class="text-xs md:text-sm font-normal text-gray-500 dark:text-gray-400">MT</dt>
        <dd class="text-lg md:text-xl font-bold text-purple-600 dark:text-purple-500" id="mt-count-{{ $index }}"></dd>
      </dl>
    </div>

    <div id="bar-chart-{{ $index }}" class="w-full h-64"></div>
  </div>
  @endforeach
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