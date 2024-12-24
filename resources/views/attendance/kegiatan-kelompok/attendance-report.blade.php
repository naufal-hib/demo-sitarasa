<!DOCTYPE html>
<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Laporan Absensi Kegiatan Kelompok</title>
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
      text-align: left;
    }

    th {
      background-color: #f0f0f0;
    }

    .footer {
      margin-top: 30px;
      text-align: right;
      font-style: italic;
    }

    .page-break {
      page-break-before: always;
    }
  </style>
</head>

<body>
  <div class="header">
    <h2>{{ $activityName }} {{ $groupName }}</h2>
    <p>Tanggal: {{ $sessionDate }}</p>
  </div>

  <!-- Daftar Generus Hadir -->
  <div class="section-header">Generus Hadir</div>
  @if($presentGenerus->count() > 0)
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Generus</th>
        <th>Jenis Kelamin</th>
      </tr>
    </thead>
    <tbody>
      @foreach($presentGenerus as $index => $attendance)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $attendance->generation->name }}</td>
        <td>{{ $attendance->generation->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  @else
  <p>Tidak ada generus yang hadir</p>
  @endif

  <div class="page-break"></div>

  <!-- Daftar Generus Izin -->
  <div class="section-header">Generus Izin</div>
  @if($permittedGenerus->count() > 0)
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>Nama Generus</th>
        <th>Jenis Kelamin</th>
      </tr>
    </thead>
    <tbody>
      @foreach($permittedGenerus as $index => $attendance)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $attendance->generation->name }}</td>
        <td>{{ $attendance->generation->gender === 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  @else
  <p>Tidak ada generus yang izin</p>
  @endif

  <div class="footer">
    <p>Dicetak pada: {{ $printedAt }}</p>
  </div>
</body>

</html>