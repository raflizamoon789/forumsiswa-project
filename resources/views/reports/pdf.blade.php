<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Moderasi ForumSiswa</title>
  <style>
    body {
      font-family: "DejaVu Sans", sans-serif;
      font-size: 11px;
      color: #1f2937;
      margin: 20px;
    }
    h1 {
      font-size: 18px;
      color: #1E3A8A;
      margin: 0 0 4px 0;
    }
    .meta {
      font-size: 10px;
      color: #4b5563;
      margin-bottom: 14px;
    }
    .summary {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 16px;
    }
    .summary td {
      border: 1px solid #d1d5db;
      padding: 6px 10px;
      background-color: #f8fafc;
    }
    .summary .label {
      font-size: 9px;
      color: #6b7280;
      text-transform: uppercase;
    }
    .summary .val {
      font-size: 13px;
      font-weight: bold;
      color: #1E3A8A;
    }
    table.data {
      width: 100%;
      border-collapse: collapse;
      margin-bottom: 12px;
    }
    table.data th {
      background-color: #1E3A8A;
      color: #ffffff;
      text-align: left;
      padding: 6px 8px;
      font-size: 10px;
      border: 1px solid #1E3A8A;
    }
    table.data td {
      border: 1px solid #d1d5db;
      padding: 6px 8px;
      vertical-align: top;
      font-size: 10px;
    }
    table.data tr:nth-child(even) td {
      background-color: #f9fafb;
    }
    .note {
      font-size: 10px;
      color: #b91c1c;
      margin-bottom: 12px;
      font-style: italic;
    }
    .signature {
      margin-top: 28px;
      width: 240px;
      margin-left: auto;
      text-align: center;
      font-size: 11px;
    }
    .signature .line {
      margin-top: 52px;
      border-top: 1px solid #374151;
      padding-top: 4px;
      font-weight: bold;
    }
  </style>
</head>
<body>
  <h1>Laporan Moderasi ForumSiswa</h1>
  <div class="meta">
    Periode: <strong>{{ $periodLabel }}</strong> |
    Tanggal cetak: <strong>{{ $printedAt }}</strong> |
    Dicetak oleh: <strong>{{ $printedBy }}</strong>
  </div>

  <table class="summary">
    <tr>
      <td>
        <div class="label">Total Laporan Aktif</div>
        <div class="val">{{ $totalReports }}</div>
      </td>
      <td>
        <div class="label">Pending / Reviewed / Resolved</div>
        <div class="val">
          {{ $statusCounts['pending'] ?? 0 }} /
          {{ $statusCounts['reviewed'] ?? 0 }} /
          {{ $statusCounts['resolved'] ?? 0 }}
        </div>
      </td>
      <td>
        <div class="label">Alasan Terbanyak</div>
        <div class="val">{{ $topReason }}</div>
      </td>
      <td>
        <div class="label">Penyelesaian (Audit Log)</div>
        <div class="val">Dismiss: {{ $dismissCount }} | Takedown: {{ $takedownCount }}</div>
      </td>
    </tr>
  </table>

  @if($totalReports > 500)
    <p class="note">Menampilkan 500 dari {{ $totalReports }} laporan.</p>
  @endif

  <table class="data">
    <thead>
      <tr>
        <th style="width: 40px;">ID</th>
        <th style="width: 95px;">Tanggal</th>
        <th style="width: 110px;">Pelapor</th>
        <th style="width: 110px;">Penulis Post</th>
        <th style="width: 100px;">Komunitas</th>
        <th>Cuplikan Isi</th>
        <th style="width: 95px;">Alasan</th>
        <th style="width: 65px;">Status</th>
        <th style="width: 100px;">Penangan</th>
      </tr>
    </thead>
    <tbody>
      @forelse($reports as $report)
        <tr>
          <td>{{ $report->id }}</td>
          <td>{{ $report->created_at?->format('d/m/Y H:i') ?? '-' }}</td>
          <td>{{ $report->reporter?->name ?? '-' }}</td>
          <td>{{ $report->post?->user?->name ?? '-' }}</td>
          <td>{{ $report->post?->community?->name ?? '-' }}</td>
          <td>{{ $report->post ? \Illuminate\Support\Str::limit($report->post->content, 100) : 'Postingan telah dihapus' }}</td>
          <td>{{ $reasonLabels[$report->reason] ?? $report->reason }}</td>
          <td>{{ $report->status }}</td>
          <td>{{ $report->handler?->name ?? '-' }}</td>
        </tr>
      @empty
        <tr>
          <td colspan="9" style="text-align: center; color: #6b7280;">Tidak ada laporan aktif pada filter ini (data penyelesaian tercatat di ringkasan audit log).</td>
        </tr>
      @endforelse
    </tbody>
  </table>

  <div class="signature">
    <div>Mengetahui,</div>
    <div class="line">{{ $printedBy }}</div>
  </div>
</body>
</html>
