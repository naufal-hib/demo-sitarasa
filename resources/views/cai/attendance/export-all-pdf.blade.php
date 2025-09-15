<!DOCTYPE html>
<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Absensi {{ $activity->name }} - Keseluruhan</title>
  <style>
    @page {
      size: A4 landscape;
      margin: 5mm;
    }

    body {
      font-family: Arial, sans-serif;
      font-size: 8px;
      line-height: 1.3;
      margin: 0;
    }

    .header {
      text-align: center;
      margin-bottom: 25px;
    }

    .header h2 {
      margin: 0;
      font-size: 16px;
      font-weight: bold;
    }

    .header h3 {
      margin: 5px 0;
      font-size: 12px;
      font-weight: normal;
    }

    .header p {
      margin: 5px 0;
      font-size: 10px;
    }

    .attendance-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 8px;
      table-layout: fixed;
    }

    .attendance-table th,
    .attendance-table td {
      border: 1px solid #000;
      padding: 3px;
      text-align: center;
      word-wrap: break-word;
    }

    .attendance-table th {
      background-color: #e0e0e0;
      font-weight: bold;
      font-size: 8px;
    }

    .attendance-table .no-col {
      width: 25px;
    }

    .attendance-table .name-col {
      text-align: left;
      width: 180px;
      padding-left: 8px;
      word-wrap: break-word;
    }

    .attendance-table .origin-col {
      text-align: left;
      width: 60px;
    }

    .attendance-table .session-col {
      width: 30px;
    }

    .attendance-table .total-col {
      width: 40px;
      font-weight: bold;
    }

    .day-header {
      background-color: #d0d0d0;
      font-weight: bold;
    }

    .date-header {
      background-color: #f0f0f0;
      font-size: 7px;
    }

    .status-hadir {
      color: green;
      font-weight: bold;
      font-size: 7px;
    }

    .status-izin {
      color: orange;
      font-weight: bold;
      font-size: 7px;
    }

    .status-tidak-hadir {
      color: red;
      font-weight: bold;
      font-size: 7px;
    }

    .footer {
      margin-top: 20px;
      text-align: right;
      font-size: 8px;
    }
  </style>
</head>

<body>
  <div class="header">
    <h2>ABSENSI {{ strtoupper($activity->name) }}</h2>
    <h3>
      @if(!empty($selectedDays) && count($selectedDays) < $config->total_days)
        Hari {{ implode(', ', $selectedDays) }}
        @else
        Keseluruhan
        @endif
    </h3>
    @php
    $dates = $sessionsByDay->map(function($sessions) {
    return $sessions->first()->date;
    })->sort();

    $startDate = $dates->first() ? \Carbon\Carbon::parse($dates->first())->locale('id')->isoFormat('D MMMM Y') : '-';
    $endDate = $dates->last() ? \Carbon\Carbon::parse($dates->last())->locale('id')->isoFormat('D MMMM Y') : '-';
    @endphp
    <p>Tanggal Pelaksanaan: {{ $startDate }} - {{ $endDate }}</p>
  </div>

  <table class="attendance-table">
    <thead>
      <tr>
        <th rowspan="3" class="no-col">No</th>
        <th rowspan="3" class="name-col">Nama</th>
        <th rowspan="3" class="origin-col">Kiriman/<br>Dapukan</th>
        @foreach($sessionsByDay as $dayNumber => $daySessions)
        <th colspan="{{ count($daySessions) }}" class="day-header">
          HARI {{ $dayNumber }}
          @if($daySessions->first()->date)
          @php
          $dayName = strtoupper(\Carbon\Carbon::parse($daySessions->first()->date)->locale('id')->isoFormat('dddd'));
          @endphp
          , {{ $dayName }}
          @endif
        </th>
        @endforeach
        <th rowspan="3" class="total-col">Total<br>Hadir</th>
      </tr>
      <tr>
        @foreach($sessionsByDay as $dayNumber => $daySessions)
        <th colspan="{{ count($daySessions) }}" class="date-header">
          @if($daySessions->first()->date)
          {{ \Carbon\Carbon::parse($daySessions->first()->date)->locale('id')->isoFormat('D MMMM Y') }}
          @else
          -
          @endif
        </th>
        @endforeach
      </tr>
      <tr>
        @foreach($sessionsByDay as $dayNumber => $daySessions)
        @foreach($daySessions as $session)
        <th class="session-col">
          @if($session->session_name)
          {{ Str::limit($session->session_name, 8) }}
          @else
          Sesi {{ $session->session_number }}
          @endif
        </th>
        @endforeach
        @endforeach
      </tr>
    </thead>
    <tbody>
      @php $no = 1; @endphp
      @foreach($attendanceMatrix as $data)
      @php
      $participant = $data['participant'];
      $totalHadir = 0;
      $totalSessions = 0;
      @endphp
      <tr>
        <td>{{ $no++ }}</td>
        <td class="name-col">{{ $participant->name }}</td>
        <td class="origin-col">{{ $participant->origin }}</td>
        @foreach($sessionsByDay as $dayNumber => $daySessions)
        @foreach($daySessions as $session)
        @php
        $totalSessions++;
        $attendance = $data['attendance'][$session->id] ?? null;
        @endphp
        <td class="session-col">
          @if($attendance)
          @if($attendance->status === 'hadir')
          <span class="status-hadir">Hadir</span>
          @php $totalHadir++; @endphp
          @else
          <span class="status-izin">Izin</span>
          @endif
          @else
          @if($session->status === 'closed')
          <span class="status-tidak-hadir">Tidak Hadir</span>
          @else
          -
          @endif
          @endif
        </td>
        @endforeach
        @endforeach
        <td class="total-col">{{ $totalHadir }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <div class="footer">
    <p>
      <strong>Keterangan:</strong><br>
      <span class="status-hadir">Hadir</span> (hijau),
      <span class="status-izin">Izin</span> (orange),
      <span class="status-tidak-hadir">Tidak Hadir</span> (merah),
      - (belum dibuka/selesai)
    </p>
    <p>Dicetak pada: {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y HH:mm') }} WIB</p>
    <p>{{ $activity->name }} - Sistem Absensi CAI</p>
  </div>
</body>

</html>