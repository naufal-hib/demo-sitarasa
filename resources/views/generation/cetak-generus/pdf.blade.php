<!DOCTYPE html>
<html>

<head>
  <title>Data Generus</title>
  <style>
  body {
    font-family: Arial, sans-serif;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
  }

  th,
  td {
    border: 1px solid black;
    padding: 8px;
    text-align: left;
  }

  th {
    background-color: #f2f2f2;
  }

  .header {
    text-align: center;
    margin-bottom: 20px;
  }

  .sub-header {
    margin-bottom: 10px;
  }

  .level-header {
    font-weight: bold;
    margin-top: 20px;
    margin-bottom: 10px;
  }

  .total {
    margin-top: 10px;
    margin-bottom: 20px;
    font-weight: bold;
  }

  .page-break {
    page-break-after: always;
  }
  </style>
</head>

<body>
  <div class="header">
    <h2>Data Generus</h2>
    <div class="sub-header">
      <p>{{ $village->village }}</p>
      <p>Kelompok: {{ $group->group }}</p>
    </div>
  </div>

  <div class="total">TOTAL GENERUS: {{ $totalGenerus }}</div>


  @foreach($groupedGenerations as $level => $generations)
  @if(!$loop->first)
  <div class="page-break"></div>
  @endif

  <div class="level-header">
    {{ $level }}: {{ $levelTotals[$level] }}
  </div>
  <table>
    <thead>
      <tr>
        <th>No</th>
        <th>NIG</th>
        <th>Nama</th>
        <th>Tanggal Lahir</th>
        <th>Jenis Kelamin</th>
        <th>Umur</th>
        <th>Status</th>
      </tr>
    </thead>
    <tbody class="text-sm">
      @foreach($generations as $index => $generus)
      <tr>
        <td>{{ $index + 1 }}</td>
        <td>{{ $generus->NIG }}</td>
        <td>{{ $generus->name }}</td>
        <td>{{ \Carbon\Carbon::parse($generus->born_date)->format('d F Y') }}</td>
        <td>{{ $generus->gender == 'L' ? 'Laki-laki' : 'Perempuan' }}</td>
        <td>{{ $generus->age }}</td>
        <td>{{ $generus->status->status }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  @endforeach
</body>

</html>