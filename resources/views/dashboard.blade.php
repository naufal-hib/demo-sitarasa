<x-apps>
  <div class="py-4 min-h-screen">
    <!-- Menambahkan min-h-screen agar div selalu sesuai dengan layar -->
    <!-- 4 div baris pertama -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
      @foreach($villages as $index => $village)
      <div
        class="border-2 rounded-lg border-gray-300 dark:border-gray-600 p-4 shadow-lg transform hover:scale-105 transition-transform duration-300">
        <h3 class="text-lg font-semibold mb-3 text-gray-800 dark:text-gray-200 text-center">{{ $village->village }}</h3>
        <div class="overflow-x-auto">
          <table class="w-full text-sm text-left text-gray-600 dark:text-gray-400">
            <thead class="text-xs text-gray-700 uppercase bg-gray-100 dark:bg-gray-700 dark:text-gray-400">
              <tr>
                <th scope="col" class="px-4 py-2">Jenjang</th>
                <th scope="col" class="px-4 py-2">L</th>
                <th scope="col" class="px-4 py-2">P</th>
                <th scope="col" class="px-4 py-2">Total</th>
              </tr>
            </thead>
            <tbody>
              @foreach($villageData[$index] as $level => $data)
              @if($level !== 'total')
              <tr class="bg-white border-b dark:bg-gray-800 dark:border-gray-700">
                <th scope="row" class="px-4 py-2 font-medium text-gray-900 whitespace-nowrap dark:text-white">
                  {{ $level }}
                </th>
                <td class="px-4 py-2">{{ $data['male'] }}</td>
                <td class="px-4 py-2">{{ $data['female'] }}</td>
                <td class="px-4 py-2">{{ $data['total'] }}</td>
              </tr>
              @endif
              @endforeach
              <tr class="bg-gray-100 dark:bg-gray-700">
                <th scope="row" class="px-4 py-2 font-medium text-gray-900 whitespace-nowrap dark:text-white">Total
                  Generus</th>
                <td colspan="3" class="px-4 py-2 text-center"><strong>{{ $villageData[$index]['total'] }}</strong>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
      @endforeach
    </div>

    <!-- 4 div baris kedua -->
    <div class="grid grid-cols-1 sm:grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
      <!-- BAR CHART -->
      <!-- Card 1: Jumlah Generus Sekolah per Desa -->
      <div
        class="border-2 rounded-lg border-gray-300 dark:border-gray-600 p-6 shadow-lg bg-white dark:bg-gray-800 transition-transform transform ">
        <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 text-center">
          Jumlah Generus Sekolah per Desa
        </h3>

        <div class="grid grid-cols-4 gap-4 py-3">
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">SD</dt>
            <dd class="text-xl font-bold text-green-500 dark:text-green-400" id="sd-count"></dd>
          </dl>
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">SMP</dt>
            <dd class="text-xl font-bold text-red-600 dark:text-red-500" id="smp-count"></dd>
          </dl>
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">SMA/SMK</dt>
            <dd class="text-xl font-bold text-blue-600 dark:text-blue-500" id="sma-smk-count"></dd>
          </dl>
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">Kuliah</dt>
            <dd class="text-xl font-bold text-yellow-600 dark:text-yellow-500" id="kuliah-count"></dd>
          </dl>
        </div>

        <div id="bar-chart" class="w-full h-48 mt-4"></div>
      </div>

      <!-- Card 2: Jumlah Generus Mondok/Tugas -->
      <div
        class="border-2 rounded-lg border-gray-300 dark:border-gray-600 p-6 shadow-lg bg-white dark:bg-gray-800 transition-transform transform ">
        <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 text-center">
          Jumlah Generus Mondok/Tugas
        </h3>
        <div class="grid grid-cols-3 gap-4 py-3">
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">Masih Mondok:</dt>
            <dd class="text-xl font-bold text-blue-600 dark:text-blue-500" id="mondok-count"></dd> <!-- Warna biru -->
          </dl>
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">Mondok HB:</dt>
            <dd class="text-xl font-bold text-[#34D399] dark:text-[#34D399]" id="hb-count"></dd>
            <!-- Warna hijau lembut -->
          </dl>
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">Tugas:</dt>
            <dd class="text-xl font-bold text-[#FDBA8C] dark:text-[#FDBA8C]" id="tugas-count"></dd>
            <!-- Warna krem kekuningan -->
          </dl>
        </div>

        <div id="column-chart" class="w-full h-48 mt-4"></div>

      </div>

      <!-- Content 3 -->
      <div
        class="border-2 rounded-lg border-gray-300 dark:border-gray-600 p-6 shadow-lg bg-white dark:bg-gray-800 transition-transform transform">
        <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-gray-200 text-center">
          Jumlah MT per Desa
        </h3>
        <div class="grid grid-cols-4 gap-4 py-3">
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">Desa Utara 1</dt>
            <dd class="text-xl font-bold text-blue-600 dark:text-blue-500" id="mtutara1-count"></dd>
          </dl>
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">Desa Utara 2</dt>
            <dd class="text-xl font-bold text-[#16BDCA] dark:text-[#16BDCA]" id="mtutara2-count"></dd>
          </dl>
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">Desa Baki</dt>
            <dd class="text-xl font-bold text-[#9061F9] dark:text-[#9061F9]" id="mtbaki-count"></dd>
          </dl>
          <dl class="text-center">
            <dt class="text-sm font-normal text-gray-500 dark:text-gray-400">Desa Selatan</dt>
            <dd class="text-xl font-bold text-[#F59E0B] dark:text-[#F59E0B]" id="mtselatan-count"></dd>
          </dl>
        </div>

        <div class="py-6" id="pie-chart"></div>

      </div>







      <!-- Container untuk data chart -->
      <div id="chart-container" data-chart="{{ json_encode($chartData) }}"></div>
      <div id="chart2-container" data-chart="{{ json_encode($chartData) }}"></div>
      <div id="chart3-container" data-chart="{{ json_encode($chartData) }}"></div>
    </div>
</x-apps>

<script>
  // Ambil data chart dari atribut data-*
  const chartDataElement3 = document.getElementById('chart3-container');
  const chartData3 = JSON.parse(chartDataElement3.dataset.chart);

  // Menghitung total "MT Active" untuk setiap desa (village)
  const villageNames3 = chartData3.map(village => village.village);
  const mtTotalsPerVillage = chartData3.map(village => village.MT_Active || 0);

  // Update jumlah MT Active per desa di HTML
  const updateMTCounts = () => {
    const villageIds = {
      'Utara 1': 'mtutara1-count',
      'Utara 2': 'mtutara2-count',
      'Baki': 'mtbaki-count',
      'Selatan': 'mtselatan-count'
    };

    chartData3.forEach(village => {
      const total = village.MT_Active || 0; // Hanya MT Active
      const element = document.getElementById(villageIds[village.village]);
      if (element) {
        element.textContent = total;
      }
    });
  };

  // Opsi Pie Chart
  const getPieChartOptions = () => {
    return {
      series: mtTotalsPerVillage,
      labels: villageNames3,
      colors: ["#1C64F2", "#16BDCA", "#9061F9", "#F59E0B"],
      chart: {
        height: 420,
        width: "100%",
        type: "pie",
      },
      stroke: {
        colors: ["white"],
      },
      plotOptions: {
        pie: {
          donut: {
            size: '100%',
          },
        },
      },
      dataLabels: {
        enabled: true,
        formatter: function(val, opts) {
          return opts.w.config.labels[opts.seriesIndex];
        },
        style: {
          fontFamily: "Inter, sans-serif",
          fontWeight: "bold",
        },
      },
      legend: {
        show: true,
        position: "bottom",
        fontFamily: "Inter, sans-serif",
      },
      tooltip: {
        y: {
          formatter: function(val) {
            return val + " MT Active";
          }
        }
      },
    };
  };

  // Render Pie Chart
  if (document.getElementById("pie-chart") && typeof ApexCharts !== 'undefined') {
    const pieChart = new ApexCharts(document.getElementById("pie-chart"), getPieChartOptions());
    pieChart.render();

    // Update jumlah MT Active per desa
    updateMTCounts();
  }
</script>



<script>
  // Ambil data chart dari atribut data-*
  const chartDataElement = document.getElementById('chart-container');
  const chartData = JSON.parse(chartDataElement.dataset.chart);

  // Menghitung total untuk setiap kategori
  const sdTotal = chartData.reduce((sum, village) => sum + village.SD, 0);
  const smpTotal = chartData.reduce((sum, village) => sum + village.SMP, 0);
  const smaTotalTotal = chartData.reduce((sum, village) => sum + village.SMA_SMK, 0);
  const kuliahTotal = chartData.reduce((sum, village) => sum + village.Kuliah, 0);


  // Memperbarui tampilan total
  document.getElementById('sd-count').textContent = sdTotal;
  document.getElementById('smp-count').textContent = smpTotal;
  document.getElementById('sma-smk-count').textContent = smaTotalTotal;
  document.getElementById('kuliah-count').textContent = kuliahTotal;


  const villageNames = chartData.map(village => village.village);
  const sdData = chartData.map(village => village.SD || 0);
  const smpData = chartData.map(village => village.SMP || 0);
  const smaData = chartData.map(village => village.SMA_SMK || 0);
  const kuliahData = chartData.map(village => village.Kuliah || 0);


  const options = {
    series: [{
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
      sparkline: {
        enabled: false,
      },
      type: "bar",
      width: "100%",
      height: 400,
      toolbar: {
        show: false,
      }
    },
    fill: {
      opacity: 1,
    },
    plotOptions: {
      bar: {
        horizontal: true,
        columnWidth: "100%",
        borderRadiusApplication: "end",
        borderRadius: 6,
        dataLabels: {
          position: "top",
        },
      },
    },
    legend: {
      show: true,
      position: "bottom",
    },
    dataLabels: {
      enabled: false,
    },
    tooltip: {
      shared: true,
      intersect: false,
      formatter: function(value) {
        return value;
      }
    },
    xaxis: {
      labels: {
        show: true,
        style: {
          fontFamily: "Inter, sans-serif",
          cssClass: 'text-xs font-normal fill-gray-500 dark:fill-gray-400'
        },
        formatter: function(value) {
          return value;
        }
      },
      categories: villageNames,
      axisTicks: {
        show: false,
      },
      axisBorder: {
        show: false,
      },
    },
    yaxis: {
      labels: {
        show: true,
        style: {
          fontFamily: "Inter, sans-serif",
          cssClass: 'text-xs font-normal fill-gray-500 dark:fill-gray-400'
        }
      }
    },
    grid: {
      show: true,
      strokeDashArray: 4,
      padding: {
        left: 30,
        right: 30,
        top: -20
      },
    },
    fill: {
      opacity: 1,
    }
  };

  if (document.getElementById("bar-chart") && typeof ApexCharts !== 'undefined') {
    const chart = new ApexCharts(document.getElementById("bar-chart"), options);
    chart.render();
  }
</script>

<!-- CHART GENERUS MONDOK , HB , TUGAS -->

<script>
  // Ambil data chart dari atribut data-*
  const chartDataElement2 = document.getElementById('chart2-container');
  const chartData2 = JSON.parse(chartDataElement2.dataset.chart);


  // Menghitung total untuk "Masih Mondok" dan "Tugas"
  const mondokTotal = chartData2.reduce((sum, village) => sum + (village.Masih_Mondok || 0), 0);
  const hbTotal = chartData2.reduce((sum, village) => sum + (village.Hadis_Besar || 0), 0);
  const tugasTotal = chartData2.reduce((sum, village) => sum + (village.Tugas || 0), 0);

  // Memperbarui tampilan total di halaman
  document.getElementById('mondok-count').textContent = mondokTotal;
  document.getElementById('hb-count').textContent = hbTotal;
  document.getElementById('tugas-count').textContent = tugasTotal;

  // Persiapan data untuk chart
  const mondokData = chartData2.map(village => village.Masih_Mondok || 0);
  const hbData = chartData2.map(village => village.Hadis_Besar || 0);
  const tugasData = chartData2.map(village => village.Tugas || 0);

  // Validasi dan mapping nama desa (village name)
  const villageNames2 = chartData2.map(village => {
    if (!village.village || village.village.trim() === "") {
      console.warn("Village name missing for entry:", village);
      return "Unknown";
    }
    return village.village;
  });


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
      height: "320px",
      fontFamily: "Inter, sans-serif",
      toolbar: {
        show: false,
      },
    },
    plotOptions: {
      bar: {
        horizontal: false,
        columnWidth: "70%",
        borderRadius: 8,
      },
    },
    xaxis: {
      categories: villageNames2,
      labels: {
        style: {
          fontFamily: "Inter, sans-serif",
          cssClass: 'text-xs font-normal fill-gray-500 dark:fill-gray-400'
        }
      }
    },
    yaxis: {
      labels: {
        style: {
          fontFamily: "Inter, sans-serif"
        }
      }
    },
    grid: {
      strokeDashArray: 4,
      padding: {
        left: 2,
        right: 2,
        top: -14
      }
    },
    tooltip: {
      shared: true,
      intersect: false,
      style: {
        fontFamily: "Inter, sans-serif"
      }
    },
    fill: {
      opacity: 1
    }
  };

  // Render chart jika elemen dengan ID "column-chart" ditemukan
  if (document.getElementById("column-chart") && typeof ApexCharts !== 'undefined') {
    const chart = new ApexCharts(document.getElementById("column-chart"), optionsMondok);
    chart.render();
  }
</script>