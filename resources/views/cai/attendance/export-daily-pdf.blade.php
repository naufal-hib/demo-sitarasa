<!DOCTYPE html>
<html>

<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
  <title>Absensi {{ $activity->name }} - Hari {{ $day }}</title>
  <style>
    @page {
      size: A4;
      margin: 15mm;
    }

    body {
      font-family: Arial, sans-serif;
      font-size: 10px;
      line-height: 1.5;
      margin: 0;
    }

    .header {
      text-align: center;
      margin-bottom: 20px;
    }

    .header h2 {
      margin: 0;
      font-size: 18px;
      font-weight: bold;
    }

    .header h3 {
      margin: 5px 0;
      font-size: 14px;
      font-weight: normal;
    }

    .info {
      margin-bottom: 15px;
      font-size: 12px;
    }

    .attendance-table {
      width: 100%;
      border-collapse: collapse;
      margin-top: 15px;
    }

    .attendance-table th,
    .attendance-table td {
      border: 1px solid #000;
      padding: 4px;
      text-align: center;
      word-wrap: break-word;
      font-size: 9px;
    }

    .attendance-table th {
      background-color: #f0f0f0;
      font-weight: bold;
      font-size: 9px;
    }

    .attendance-table .no-col {
      width: 25px;
    }

    .attendance-table .name-col {
      text-align: left;
      width: 120px;
    }

    .attendance-table .origin-col {
      text-align: left;
      width: 80px;
    }

    .attendance-table .session-col {
      width: 40px;
    }

    .attendance-table .time-col {
      width: 50px;
      font-size: 8px;
    }

    .attendance-table .total-col {
      width: 50px;
    }

    .status-hadir {
      color: green;
      font-weight: bold;
    }

    .status-izin {
      color: orange;
      font-weight: bold;
    }

    .status-tidak-hadir {
      color: red;
      font-weight: bold;
    }

    .time-text {
      color: #666;
      font-size: 8px;
    }

    .footer {
      margin-top: 30px;
      text-align: right;
      font-size: 10px;
    }
  </style>
</head>

<body>
  <div class="header">
    <h2>ABSENSI {{ strtoupper($activity->name) }}</h2>
    <h3>HARI {{ $day }} - {{ strtoupper(\Carbon\Carbon::parse($date)->locale('id')->isoFormat('dddd, D MMMM Y')) }}</h3>
  </div>

  <div class="info">
    <strong>Total Peserta Hadir:</strong>
    @php
    $totalHadir = 0;
    foreach($attendanceData as $data) {
    $hasAttendance = false;
    foreach($data['sessions'] as $attendance) {
    if($attendance && $attendance->status === 'hadir') {
    $hasAttendance = true;
    break;
    }
    }
    if($hasAttendance) $totalHadir++;
    }
    @endphp
    {{ $totalHadir }} dari {{ count($attendanceData) }} peserta
    <br>
    <strong>Urutan:</strong> Berdasarkan waktu absen terawal (yang belum absen di akhir)
  </div>

  <table class="attendance-table">
    <thead>
      <tr>
        <th rowspan="2" class="no-col">No</th>
        <th rowspan="2" class="name-col">Nama</th>
        <th rowspan="2" class="origin-col">Kiriman</th>
        @foreach($sessions as $session)
        <th colspan="2" class="session-col">
          Sesi {{ $session->session_number }}
          <br>
          <small style="font-size: 7px;">{{ $session->session_name ?: 'Sesi '.$session->session_number }}</small>
        </th>
        @endforeach
        <th rowspan="2" class="total-col">Total Kehadiran</th>
      </tr>
      <tr>
        @foreach($sessions as $session)
        <th class="session-col">Status</th>
        <th class="time-col">Waktu</th>
        @endforeach
      </tr>
    </thead>
    <tbody>
      @php $no = 1; @endphp
      @foreach($attendanceData as $data)
      <tr>
        <td class="no-col">{{ $no++ }}</td>
        <td class="name-col">{{ $data['participant']->name }}</td>
        <td class="origin-col">{{ $data['participant']->origin }}</td>

        @php $hadirCount = 0; @endphp
        @foreach($sessions as $session)
        @php
        $attendance = $data['sessions'][$session->id] ?? null;
        @endphp

        <!-- Status Column -->
        <td class="session-col">
          @if($attendance)
          @if($attendance->status === 'hadir')
          <span class="status-hadir">Hadir</span>
          @php $hadirCount++; @endphp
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

        <!-- Time Column -->
        <td class="time-col">
          @if($attendance && $attendance->attendance_time)
          <span class="time-text">
            {{ \Carbon\Carbon::parse($attendance->attendance_time)->format('H:i') }}
          </span>
          @else
          <span class="time-text">-</span>
          @endif
        </td>
        @endforeach

        <td class="total-col">{{ $hadirCount }}/{{ count($sessions) }}</td>
      </tr>
      @endforeach
    </tbody>
  </table>

  <div class="footer">
    <p>
      <strong>Keterangan:</strong><br>
      Status: Hadir (hijau), Izin (orange), Tidak Hadir (merah)<br>
      Waktu: Jam kehadiran saat absensi (format 24 jam)<br>
      Urutan: Peserta diurutkan berdasarkan waktu absen terawal, yang belum absen ditaruh di akhir<br>
      Dicetak pada: {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y - HH:mm') }} WIB
    </p>
  </div>
</body>

</html>