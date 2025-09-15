<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8">
  <title>Data Generus</title>
  <style>
  body {
    font-family: Arial, sans-serif;
    font-size: 10px;
    line-height: 1.3;
  }

  .header {
    text-align: center;
    margin-bottom: 10px;
  }

  .header h2 {
    margin: 0;
    padding: 0;
    font-size: 14px;
  }

  .header p {
    margin: 5px 0;
    font-size: 11px;
  }

  table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 10px;
  }

  th,
  td {
    border: 0.5px solid #000;
    padding: 3px 4px;
    font-size: 9px;
  }

  th {
    background-color: #f0f0f0;
  }

  .village-header {
    background-color: #e0e0e0;
    padding: 5px;
    margin: 10px 0 5px 0;
    font-weight: bold;
    font-size: 11px;
  }

  .group-header {
    background-color: #f5f5f5;
    padding: 4px;
    margin: 5px 0;
    font-weight: bold;
    font-size: 10px;
  }

  .level-header {
    font-weight: bold;
    margin: 3px 0;
    font-size: 9px;
    color: #333;
  }

  .summary {
    margin-top: 5px;
    font-size: 9px;
  }
  </style>
</head>

<body>
  <div class="header">
    <h2>DATA GENERUS SUKOHARJO UTARA 1</h2>
    @if($selectedVillage)
    <p>Desa: {{ $selectedVillage->village }}</p>
    @if($selectedGroup)
    <p>Kelompok: {{ $selectedGroup->group }}</p>
    @endif
    @else
    <p>Seluruh Desa</p>
    @endif
    <p>Total Generus: {{ $totalGenerus }} Generus</p>
  </div>

  @foreach($organizedData as $villageData)
  <div class="village-header">
    DESA {{ strtoupper($villageData['village']->village) }}
  </div>

  @foreach($villageData['groups'] as $groupData)
  <div class="group-header">
    Kelompok: {{ $groupData['group']->group }}
  </div>

  @foreach($groupData['levels'] as $level => $generations)
  <div class="level-header">
    {{ $level }} ({{ $generations->count() }} orang)
  </div>

  <table>
    <thead>
      <tr>
        <th style="width: 3%">No</th>
        <th style="width: 10%">NIG</th>
        <th style="width: 20%">Nama</th>
        <th style="width: 10%">Tgl Lahir</th>
        <th style="width: 5%">Umur</th>
        <th style="width: 5%">JK</th>
        <th style="width: 10%">Jenjang</th>
        <th style="width: 12%">Status</th>
        <th style="width: 15%">Keterangan</th>
        <th style="width: 10%">No HP</th>
      </tr>
    </thead>
    <tbody>
      @foreach($generations as $index => $generation)
      <tr>
        <td style="text-align: center">{{ $index + 1 }}</td>
        <td>{{ $generation->NIG }}</td>
        <td>{{ $generation->name }}</td>
        <td>{{ $generation->born_date->format('d/m/Y') }}</td>
        <td style="text-align: center">{{ $generation->age }}</td>
        <td style="text-align: center">{{ $generation->gender }}</td>
        <td>{{ $generation->level->level }}</td>
        <td>{{ $generation->status->status }}</td>
        <td>{{ $generation->status->ket_status ?: '-' }}</td>
        <td>{{ $generation->whatsapp ?: '-' }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>
  @endforeach

  <div class="summary">
    Total Generus Kelompok {{ $groupData['group']->group }}: {{ $groupData['levels']->flatten()->count() }} Orang
  </div>
  @endforeach

  <div class="summary" style="margin-bottom: 15px">
    Total Generus Desa {{ $villageData['village']->village }}:
    {{ collect($villageData['groups'])->map(function($group) {
                return $group['levels']->flatten()->count();
            })->sum() }} Orang
  </div>
  @endforeach

  <div class="summary" style="margin-top: 20px; text-align: right">
    <p>Dicetak pada: {{ now()->format('d/m/Y H:i:s') }}</p>
  </div>
</body>

</html>