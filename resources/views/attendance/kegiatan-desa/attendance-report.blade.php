<!DOCTYPE html>
<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Laporan Absensi</title>
  <style>
  body {
    font-family: Arial, sans-serif;
    padding: 20px;
  }

  .header {
    text-align: center;
    margin-bottom: 30px;
  }

  .header h2 {
    margin-bottom: 10px;
  }

  .section-header {
    margin-top: 30px;
    margin-bottom: 15px;
    font-size: 18px;
    font-weight: bold;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 20px;
    margin-bottom: 20px;
  }

  th,
  td {
    border: 1px solid #000;
    padding: 8px;
    text-align: center;
  }

  th {
    background-color: #f0f0f0;
  }

  .footer {
    margin-top: 30px;
    text-align: right;
    font-style: italic;
  }

  .total-row {
    font-weight: bold;
    background-color: #f0f0f0;
  }

  .group-name {
    text-align: left;
  }

  .page-break {
    page-break-before: always;
  }
  </style>
</head>

<body>
  <div class="header">
    <h2>Absensi {{ $activityName }}</h2>
    <p><strong>{{ $villageName }}</strong></p>
    <p>Tanggal: {{ $sessionDate }}</p>
  </div>

  <!-- Tabel Kehadiran -->
  <div class="section-header">Data Kehadiran</div>
  @if(count($presentGroupData) > 0)
  <table>
    <thead>
      <tr>
        <th>Kelompok</th>
        <th>Laki-laki (L)</th>
        <th>Perempuan (P)</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      @php
      $totalMalePresent = 0;
      $totalFemalePresent = 0;
      $grandTotalPresent = 0;
      @endphp

      @foreach($presentGroupData as $data)
      @php
      $totalMalePresent += $data['male'];
      $totalFemalePresent += $data['female'];
      $grandTotalPresent += $data['total'];
      @endphp
      <tr>
        <td class="group-name">{{ $data['group'] }}</td>
        <td>{{ $data['male'] }}</td>
        <td>{{ $data['female'] }}</td>
        <td>{{ $data['total'] }}</td>
      </tr>
      @endforeach

      <tr class="total-row">
        <td class="group-name">Total Hadir</td>
        <td>{{ $totalMalePresent }}</td>
        <td>{{ $totalFemalePresent }}</td>
        <td>{{ $grandTotalPresent }}</td>
      </tr>
    </tbody>
  </table>
  @else
  <p>Tidak ada data kehadiran</p>
  @endif

  <!-- Page Break -->
  <div class="page-break"></div>

  <!-- Tabel Izin -->
  <div class="section-header">Data Izin</div>
  @if(count($permittedGroupData) > 0)
  <table>
    <thead>
      <tr>
        <th>Kelompok</th>
        <th>Laki-laki (L)</th>
        <th>Perempuan (P)</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      @php
      $totalMalePermitted = 0;
      $totalFemalePermitted = 0;
      $grandTotalPermitted = 0;
      @endphp

      @foreach($permittedGroupData as $data)
      @php
      $totalMalePermitted += $data['male'];
      $totalFemalePermitted += $data['female'];
      $grandTotalPermitted += $data['total'];
      @endphp
      <tr>
        <td class="group-name">{{ $data['group'] }}</td>
        <td>{{ $data['male'] }}</td>
        <td>{{ $data['female'] }}</td>
        <td>{{ $data['total'] }}</td>
      </tr>
      @endforeach

      <tr class="total-row">
        <td class="group-name">Total Izin</td>
        <td>{{ $totalMalePermitted }}</td>
        <td>{{ $totalFemalePermitted }}</td>
        <td>{{ $grandTotalPermitted }}</td>
      </tr>
    </tbody>
  </table>
  @else
  <p>Tidak ada data izin</p>
  @endif

  <div class="footer">
    <p>Dicetak pada: {{ now()->format('d F Y H:i:s') }}</p>
  </div>
</body>

</html>