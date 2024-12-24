<!-- resources/views/pdf/attendance-report.blade.php -->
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

  .village-name {
    text-align: left;
  }
  </style>
</head>

<body>
  <div class="header">
    <h2>Absensi {{ $activityName }}</h2>
    <p>Tanggal: {{ $sessionDate }}</p>
  </div>

  <table>
    <thead>
      <tr>
        <th>Desa</th>
        <th>Laki-laki (L)</th>
        <th>Perempuan (P)</th>
        <th>Total</th>
      </tr>
    </thead>
    <tbody>
      @php
      $totalMale = 0;
      $totalFemale = 0;
      $grandTotal = 0;
      @endphp

      @foreach($villageData as $data)
      @php
      $totalMale += $data['male'];
      $totalFemale += $data['female'];
      $grandTotal += $data['total'];
      @endphp
      <tr>
        <td class="village-name">{{ $data['village'] }}</td>
        <td>{{ $data['male'] }}</td>
        <td>{{ $data['female'] }}</td>
        <td>{{ $data['total'] }}</td>
      </tr>
      @endforeach

      <tr class="total-row">
        <td class="village-name">Total</td>
        <td>{{ $totalMale }}</td>
        <td>{{ $totalFemale }}</td>
        <td>{{ $grandTotal }}</td>
      </tr>
    </tbody>
  </table>

  <div class="footer">
    <p>Dicetak pada: {{ now()->format('d F Y H:i:s') }}</p>
  </div>
</body>

</html>