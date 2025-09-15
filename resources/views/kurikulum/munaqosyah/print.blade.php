<!DOCTYPE html>
<html lang="id">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Data Hasil Munaqosyah - Semester {{ $selectedSemester == '1' ? 'Ganjil' : 'Genap' }} {{ $currentTahunAjaran }}
  </title>
  <style>
  * {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
  }

  body {
    font-family: 'Times New Roman', Times, serif;
    font-size: 12px;
    line-height: 1.4;
    color: #333;
  }

  .header {
    text-align: center;
    margin-bottom: 30px;
    border-bottom: 2px solid #333;
    padding-bottom: 20px;
  }

  .header h1 {
    font-size: 18px;
    font-weight: bold;
    margin-bottom: 5px;
  }

  .header h2 {
    font-size: 16px;
    margin-bottom: 5px;
  }

  .header h3 {
    font-size: 14px;
    margin-bottom: 10px;
  }

  .info-section {
    margin-bottom: 20px;
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
  }

  .info-left,
  .info-right {
    flex: 1;
  }

  .info-right {
    text-align: right;
  }

  .summary-stats {
    background-color: #f8f9fa;
    border: 1px solid #ddd;
    border-radius: 5px;
    padding: 15px;
    margin-bottom: 20px;
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 15px;
  }

  .stat-item {
    text-align: center;
  }

  .stat-value {
    font-size: 18px;
    font-weight: bold;
    color: #2563eb;
    display: block;
  }

  .stat-label {
    font-size: 11px;
    color: #6b7280;
    margin-top: 3px;
  }

  .results-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 20px;
  }

  .results-table th,
  .results-table td {
    border: 1px solid #333;
    padding: 8px;
    text-align: left;
    vertical-align: top;
  }

  .results-table th {
    background-color: #f8f9fa;
    font-weight: bold;
    text-align: center;
    font-size: 11px;
  }

  .results-table td {
    font-size: 10px;
  }

  .score-bar {
    width: 100%;
    height: 15px;
    background-color: #e5e7eb;
    border-radius: 7px;
    overflow: hidden;
    margin-top: 2px;
  }

  .score-fill {
    height: 100%;
    background-color: #3b82f6;
    transition: width 0.3s ease;
  }

  .adjusted-badge {
    background-color: #f59e0b;
    color: white;
    padding: 2px 6px;
    border-radius: 10px;
    font-size: 9px;
    font-weight: bold;
  }

  .normal-badge {
    background-color: #10b981;
    color: white;
    padding: 2px 6px;
    border-radius: 10px;
    font-size: 9px;
    font-weight: bold;
  }

  .elevated-badge {
    background-color: #3B82F6;
    color: white;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 10px;
    font-weight: bold;
  }

  .footer {
    margin-top: 40px;
    display: flex;
    justify-content: space-between;
  }

  .signature-box {
    text-align: center;
    width: 200px;
  }

  .signature-line {
    margin-top: 60px;
    border-top: 1px solid #333;
    padding-top: 5px;
  }

  .page-break {
    page-break-before: always;
  }

  @media print {
    body {
      font-size: 10px;
    }

    .no-print {
      display: none;
    }

    .results-table th,
    .results-table td {
      padding: 4px;
    }
  }

  .print-controls {
    position: fixed;
    top: 20px;
    right: 20px;
    z-index: 1000;
  }

  .btn {
    background-color: #3b82f6;
    color: white;
    padding: 10px 20px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    margin-left: 10px;
  }

  .btn:hover {
    background-color: #2563eb;
  }

  .btn-secondary {
    background-color: #6b7280;
  }

  .btn-secondary:hover {
    background-color: #4b5563;
  }
  </style>
</head>

<body>
  <!-- Print Controls -->
  <div class="print-controls no-print">
    <button class="btn btn-secondary" onclick="window.close()">Tutup</button>
    <button class="btn" onclick="window.print()">🖨️ Print</button>
  </div>

  <!-- Header -->
  <div class="header">
    <h1>GENERASI MUDA SUKOHARJO</h1>
    <h2>DATA HASIL MUNAQOSYAH</h2>
    <h3>YAYASAN IBNU HARUN ROSYID</h3>
    <h4>SEMESTER {{ $selectedSemester == '1' ? 'GANJIL' : 'GENAP' }} TAHUN AJARAN {{ $currentTahunAjaran }}</h4>
  </div>

  <!-- Info Section -->
  <div class="info-section">
    <div class="info-left">
      <strong>Periode Munaqosyah:</strong><br>
      @if($currentSession)
      {{ $currentSession->start_date->format('d M Y') }} - {{ $currentSession->end_date->format('d M Y') }}<br>
      @endif
      <br>
      <strong>Filter yang Diterapkan:</strong><br>
      @if(request('search'))
      • Pencarian: "{{ request('search') }}"<br>
      @endif
      @if(request('village_id'))
      • Desa: {{ \App\Models\Village::find(request('village_id'))->village ?? 'Unknown' }}<br>
      @endif
      @if(request('group_id'))
      • Kelompok: {{ \App\Models\Group::find(request('group_id'))->group ?? 'Unknown' }}<br>
      @endif
      @if(request('level_id'))
      • Jenjang: {{ \App\Models\Level::find(request('level_id'))->level ?? 'Unknown' }}<br>
      @endif
      @unless(request('search') || request('village_id') || request('group_id') || request('level_id'))
      • Tidak ada filter khusus (semua data)
      @endunless
    </div>
    <div class="info-right">
      <strong>Dicetak oleh:</strong> {{ $user->name }}<br>
      <strong>Tanggal Cetak:</strong> {{ now()->format('d M Y H:i') }}<br>
      <strong>Role:</strong> {{ $user->getRoleDisplayName() }}
    </div>
  </div>

  <!-- Summary Statistics -->
  @if(isset($summary) && $summary['total_participants'] > 0)
  <div class="summary-stats">
    <div class="stat-item">
      <span class="stat-value">{{ $summary['total_participants'] }}</span>
      <div class="stat-label">Total Peserta</div>
    </div>
    <div class="stat-item">
      <span class="stat-value">{{ number_format($summary['average_score'], 1) }}%</span>
      <div class="stat-label">Rata-rata Nilai</div>
    </div>
    <div class="stat-item">
      <span class="stat-value">{{ number_format($summary['highest_score'], 1) }}%</span>
      <div class="stat-label">Nilai Tertinggi</div>
    </div>
    <div class="stat-item">
      <span class="stat-value">{{ $summary['total_adjusted'] }}</span>
      <div class="stat-label">Materi Diturunkan</div>
    </div>
  </div>
  @endif

  <!-- Results Table -->
  @if($results->count() > 0)
  <table class="results-table">
    <thead>
      <tr>
        <th style="width: 5%;">No</th>
        <th style="width: 15%;">NIG</th>
        <th style="width: 20%;">Nama Generus</th>
        <th style="width: 10%;">Jenjang</th>
        <th style="width: 15%;">Desa - Kelompok</th>
        <th style="width: 10%;">Kelas Asli</th>
        <th style="width: 10%;">Penyesuaian</th>
        <th style="width: 15%;">Nilai</th>
      </tr>
    </thead>
    <tbody>
      @foreach($results as $index => $result)
      <tr>
        <td style="text-align: center;">{{ $index + 1 }}</td>
        <td>{{ $result->generation->NIG }}</td>
        <td><strong>{{ $result->generation->name }}</strong></td>
        <td>{{ $result->generation->level->level ?? '-' }}</td>
        <td>{{ $result->generation->village->village ?? '-' }} - {{ $result->generation->group->group ?? '-' }}</td>
        <td>{{ $result->generation->getCurrentClass() ?: 'Belum Ditentukan' }}</td>
        <td style="text-align: center;">
          @php
          $adjustmentStatus = $result->adjustment_status;
          $badgeClass = '';

          switch($adjustmentStatus) {
          case 'Sesuai':
          $badgeClass = 'normal-badge';
          break;
          case 'Ditingkatkan':
          $badgeClass = 'elevated-badge';
          break;
          case 'Diturunkan':
          $badgeClass = 'adjusted-badge';
          break;
          default:
          $badgeClass = 'normal-badge';
          }
          @endphp

          <span class="{{ $badgeClass }}">{{ strtoupper($adjustmentStatus) }}</span>
        </td>
        <td>
          <div style="display: flex; align-items: center; justify-content: space-between;">
            <strong>{{ number_format($result->average_score, 1) }}%</strong>
          </div>
          <div class="score-bar">
            <div class="score-fill" style="width: {{ $result->average_score }}%;"></div>
          </div>
        </td>
      </tr>
      @endforeach
    </tbody>
  </table>
  @else
  <div style="text-align: center; padding: 40px; border: 1px solid #ddd; background-color: #f8f9fa;">
    <h3>Tidak Ada Data</h3>
    <p>Belum ada data hasil munaqosyah untuk kriteria yang dipilih.</p>
  </div>
  @endif

  <!-- Detailed Score Breakdown (Optional, only for small datasets) -->
  @if($results->count() > 0 && $results->count() <= 10) <div class="page-break">
    </div>
    <div class="header">
      <h2>RINCIAN NILAI PER KATEGORI</h2>
    </div>

    @foreach($results as $result)
    <div style="margin-bottom: 30px; border: 1px solid #ddd; padding: 15px;">
      <h3>{{ $result->generation->name }} ({{ $result->generation->NIG }})</h3>
      <p><strong>Nilai Keseluruhan:</strong> {{ number_format($result->average_score, 1) }}%</p>

      @if($result->score_details)
      <table style="width: 100%; margin-top: 10px; border-collapse: collapse;">
        <thead>
          <tr style="background-color: #f8f9fa;">
            <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Kategori</th>
            <th style="border: 1px solid #ddd; padding: 5px; text-align: left;">Item</th>
            <th style="border: 1px solid #ddd; padding: 5px; text-align: center;">Nilai</th>
          </tr>
        </thead>
        <tbody>
          @foreach($result->score_details as $category => $items)
          @foreach($items as $item)
          <tr>
            <td style="border: 1px solid #ddd; padding: 5px;">{{ ucfirst(str_replace('_', ' ', $category)) }}</td>
            <td style="border: 1px solid #ddd; padding: 5px;">{{ $item['item_name'] }}</td>
            <td style="border: 1px solid #ddd; padding: 5px; text-align: center;">
              @if($item['assessment_type'] === 'rating')
              {{ $item['rating'] ?? '-' }} ({{ $item['percentage'] }}%)
              @else
              {{ $item['completed_pages'] ?? 0 }}/{{ $item['total_pages'] ?? 0 }}
              ({{ number_format($item['percentage'], 1) }}%)
              @endif
            </td>
          </tr>
          @endforeach
          @endforeach
        </tbody>
      </table>
      @endif
    </div>
    @endforeach
    @endif

    <!-- Footer / Signatures -->
    <div class="footer">
      <div class="signature-box">
        <div>Mengetahui,</div>
        <div style="font-weight: bold;">Kepala Yayasan</div>
        <div class="signature-line">
          (&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)
        </div>
      </div>

      <div class="signature-box">
        <div>{{ now()->format('d M Y') }}</div>
        <div style="font-weight: bold;">Pengajar</div>
        <div class="signature-line">
          (&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;)
        </div>
      </div>
    </div>

    <script>
    // Auto print pada saat halaman dimuat (opsional)
    // window.onload = function() { window.print(); }
    </script>
</body>

</html>