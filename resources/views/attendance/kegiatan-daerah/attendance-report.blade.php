<!DOCTYPE html>
<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Laporan Kehadiran</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      padding: 20px 30px;
      color: #2d3436;
      line-height: 1.5;
      font-size: 12px;
    }

    .header {
      text-align: center;
      margin-bottom: 25px;
      padding-bottom: 15px;
      border-bottom: 1px solid #ddd;
    }

    .header h2 {
      margin: 0 0 5px 0;
      font-size: 16px;
      color: #2c3e50;
    }

    .summary-table {
      width: 100%;
      margin: 15px 0;
      border-collapse: collapse;
      font-size: 11px;
    }

    .summary-table th,
    .summary-table td {
      padding: 8px 10px;
      border-bottom: 1px solid #eee;
      text-align: left;
    }

    .summary-table th {
      background-color: #f8f9fa;
      font-weight: 500;
    }

    .village-section {
      margin: 25px 0;
    }

    .village-header {
      font-size: 13px;
      font-weight: 500;
      color: #2c3e50;
      padding: 8px;
      background-color: #f8f9fa;
      border-left: 3px solid #3498db;
      margin-bottom: 12px;
    }

    .village-subtitle {
      font-size: 11px;
      color: #7f8c8d;
      margin-top: 3px;
    }

    .group-section {
      margin: 18px 0;
      page-break-inside: avoid;
    }

    .group-header {
      font-size: 12px;
      margin-bottom: 10px;
      padding: 6px;
      background-color: #e3f2fd;
      border-radius: 4px;
    }

    .group-title {
      font-weight: 500;
    }

    .group-subtitle {
      font-size: 11px;
      color: #666;
      margin-top: 3px;
    }

    .status-section {
      margin: 12px 0;
      padding: 8px;
      border-radius: 4px;
    }

    .hadir-section {
      border: 1px solid #c8e6c9;
      background-color: #f1f8e9;
    }

    .izin-section {
      border: 1px solid #fff3cd;
      background-color: #fff9e6;
      margin-top: 15px;
    }

    .gender-table {
      width: 100%;
      margin: 8px 0;
      border-collapse: collapse;
    }

    .gender-table th,
    .gender-table td {
      padding: 6px 8px;
      border-bottom: 1px solid #eee;
      text-align: left;
      font-size: 11px;
    }

    .gender-table th {
      background-color: rgba(0, 0, 0, 0.03);
    }

    .number-col {
      width: 25px;
      text-align: center;
    }

    .footer {
      margin-top: 30px;
      padding-top: 12px;
      color: #7f8c8d;
      font-size: 10px;
      text-align: center;
      border-top: 1px solid #eee;
    }
  </style>
</head>

<body>
  <div class="header">
    <h2>LAPORAN KEHADIRAN {{ strtoupper($activityName) }}</h2>
    <p style="font-size: 11px;">
      Tanggal: {{ $sessionDate }} |
      Total Hadir: {{ $total_hadir_male + $total_hadir_female }}
      (L: {{ $total_hadir_male }} | P: {{ $total_hadir_female }}) |
      Izin: {{ $total_izin_male + $total_izin_female }}
    </p>
  </div>

  <!-- Tabel Summary -->
  <table class="summary-table">
    <thead>
      <tr>
        <th>Desa</th>
        <th>L (Hadir)</th>
        <th>P (Hadir)</th>
        <th>Total Hadir</th>
        <th>Izin</th>
      </tr>
    </thead>
    <tbody>
      @foreach($villageData as $village)
      <tr>
        <td>{{ $village['village'] }}</td>
        <td>{{ $village['hadir_male'] }}</td>
        <td>{{ $village['hadir_female'] }}</td>
        <td>{{ $village['hadir_male'] + $village['hadir_female'] }}</td>
        <td>{{ $village['izin_male'] + $village['izin_female'] }}</td>
      </tr>
      @endforeach
      <tr style="background-color: #f8f9fa;">
        <td><strong>Total</strong></td>
        <td><strong>{{ $total_hadir_male }}</strong></td>
        <td><strong>{{ $total_hadir_female }}</strong></td>
        <td><strong>{{ $total_hadir_male + $total_hadir_female }}</strong></td>
        <td><strong>{{ $total_izin_male + $total_izin_female }}</strong></td>
      </tr>
    </tbody>
  </table>

  <!-- Detail Desa -->
  <div class="detail-section">
    @foreach($villageData as $village)
    <div class="village-section">
      <div class="village-header">
        DESA {{ strtoupper($village['village']) }}
        <div class="village-subtitle">
          Daftar Kelompok: {{ count($village['groups']) }} Kelompok |
          Hadir: {{ $village['hadir_male'] + $village['hadir_female'] }} (L: {{ $village['hadir_male'] }} | P:
          {{ $village['hadir_female'] }}) |
          Izin: {{ $village['izin_male'] + $village['izin_female'] }}
        </div>
      </div>

      @foreach($village['groups'] as $group)
      <div class="group-section">
        <div class="group-header">
          <div class="group-title">KELOMPOK {{ strtoupper($group['group_name']) }}</div>
          <div class="group-subtitle">
            Total Generus: {{ $group['hadir_male'] + $group['hadir_female'] + $group['total_izin'] }} |
            Hadir: {{ $group['hadir_male'] + $group['hadir_female'] }} (L: {{ $group['hadir_male'] }} | P:
            {{ $group['hadir_female'] }}) |
            Izin: {{ $group['total_izin'] }}
          </div>
        </div>

        <!-- Hadir -->
        <div class="status-section hadir-section">
          <div style="margin-bottom: 8px; font-weight: 500; color: #2e7d32;">Daftar Hadir</div>

          @if(count($group['hadir_male_list']) > 0)
          <table class="gender-table">
            <thead>
              <tr>
                <th colspan="3">Laki-laki</th>
              </tr>
            </thead>
            <tbody>
              @foreach($group['hadir_male_list'] as $index => $participant)
              <tr>
                <td class="number-col">{{ $index + 1 }}</td>
                <td>{{ $participant['name'] }}</td>
                <td>{{ $participant['level'] }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
          @endif

          @if(count($group['hadir_female_list']) > 0)
          <table class="gender-table">
            <thead>
              <tr>
                <th colspan="3">Perempuan</th>
              </tr>
            </thead>
            <tbody>
              @foreach($group['hadir_female_list'] as $index => $participant)
              <tr>
                <td class="number-col">{{ $index + 1 }}</td>
                <td>{{ $participant['name'] }}</td>
                <td>{{ $participant['level'] }}</td>
              </tr>
              @endforeach
            </tbody>
          </table>
          @endif
        </div>

        <!-- Izin -->
        @if(count($group['izin_list']) > 0)
        <div class="status-section izin-section">
          <div style="margin-bottom: 8px; font-weight: 500; color: #d84315;">Daftar Izin</div>
          <table class="gender-table">
            <tbody>
              @foreach($group['izin_list'] as $index => $participant)
              <tr>
                <td class="number-col">{{ $index + 1 }}</td>
                <td>{{ $participant['name'] }}</td>
                <td>{{ $participant['level'] }}</td>
                <td>({{ $participant['gender'] == 'L' ? 'Laki-laki' : 'Perempuan' }})</td>
              </tr>
              @endforeach
            </tbody>
          </table>
        </div>
        @endif
      </div>
      @endforeach
    </div>
    @endforeach
  </div>

  <div class="footer">
    Dicetak pada {{ now()->format('d/m/Y H:i') }} - Sistem Informasi Sukoharjo Utara 1 - Sitarasa.id
  </div>
</body>

</html>