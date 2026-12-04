@extends('layouts.app')

@section('title', 'Dashboard Moderator - ForumSiswa')

@section('content')
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-brand-navy">Dashboard Moderasi</h1>
        <p class="text-sm text-gray-600">Pantau antrean laporan dan statistik penindakan konten.</p>
      </div>
      <a href="{{ route('reports.index') }}" class="inline-flex items-center gap-1.5 bg-brand-navy hover:bg-brand-navyDark text-white text-xs font-semibold px-4 py-2 rounded-lg transition shadow-sm shrink-0">
        <span>🚩</span>
        <span>Lihat Semua Antrean Laporan</span>
      </a>
    </div>

    <!-- 4 KPI Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
      <x-stat-card label="Laporan Pending" :value="number_format($kpis['pending'])" icon="⏳" />
      <x-stat-card label="Sedang Ditinjau" :value="number_format($kpis['reviewed'])" icon="🔍" />
      <x-stat-card label="Ditangani Hari Ini (Saya)" :value="number_format($kpis['handled_today'])" icon="✅" />
      <x-stat-card label="Post Diturunkan" :value="number_format($kpis['posts_taken_down'])" icon="🚫" />
    </div>

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <x-chart-card title="Status Laporan" id="reportsByStatusChart" />
      <x-chart-card title="Penyelesaian Laporan per Minggu (8 Minggu)" id="resolutionsPerWeekChart" />
    </div>

    <!-- 5 Oldest Pending Reports -->
    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
      <div class="px-6 py-4 border-b border-gray-100 flex items-center justify-between">
        <div>
          <h2 class="text-base font-bold text-brand-navy">5 Laporan Pending Terlama</h2>
          <p class="text-xs text-gray-500">Prioritaskan penanganan laporan yang paling lama menunggu.</p>
        </div>
      </div>

      @if($oldestPending->isEmpty())
        <div class="p-10 text-center text-sm text-gray-500">
          Tidak ada laporan pending saat ini.
        </div>
      @else
        <div class="overflow-x-auto">
          <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase">
              <tr>
                <th class="px-4 py-3">Komunitas</th>
                <th class="px-4 py-3">Cuplikan Isi</th>
                <th class="px-4 py-3">Alasan</th>
                <th class="px-4 py-3">Pelapor</th>
                <th class="px-4 py-3">Tanggal</th>
                <th class="px-4 py-3 text-right">Aksi</th>
              </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
              @foreach($oldestPending as $report)
                <tr class="hover:bg-gray-50 transition">
                  <td class="px-4 py-3 text-gray-700 font-medium">
                    {{ $report->post?->community?->name ?? '-' }}
                  </td>
                  <td class="px-4 py-3 max-w-md text-gray-800">
                    {{ $report->post ? \Illuminate\Support\Str::limit($report->post->content, 80) : '-' }}
                  </td>
                  <td class="px-4 py-3">
                    <span class="px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-700">{{ $report->reason }}</span>
                  </td>
                  <td class="px-4 py-3 text-gray-700">{{ $report->reporter?->name ?? '-' }}</td>
                  <td class="px-4 py-3 text-xs text-gray-500">{{ $report->created_at?->format('d M Y') ?? '-' }}</td>
                  <td class="px-4 py-3 text-right">
                    <div class="inline-flex items-center gap-2">
                      <form action="{{ route('reports.resolve', $report) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="dismiss">
                        <button type="submit" class="text-xs font-medium px-2.5 py-1 rounded border border-gray-300 hover:bg-gray-100">Tolak</button>
                      </form>
                      @if($report->post)
                        <form action="{{ route('reports.resolve', $report) }}" method="POST" onsubmit="return confirm('Yakin ingin menurunkan postingan ini?')">
                          @csrf
                          <input type="hidden" name="action" value="takedown">
                          <button type="submit" class="text-xs font-medium px-2.5 py-1 rounded bg-rose-600 text-white hover:bg-rose-700">Turunkan</button>
                        </form>
                      @endif
                    </div>
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @endif
    </div>
  </div>
@endsection

@push('scripts')
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script>
    (function () {
      const palette = ['#1E3A8A', '#F59E0B', '#10B981', '#E11D48'];

      function showEmpty(id) {
        const canvas = document.getElementById(id);
        const empty = document.getElementById(id + '-empty');
        if (canvas) canvas.classList.add('hidden');
        if (empty) empty.classList.remove('hidden');
      }

      function showError(id) {
        const canvas = document.getElementById(id);
        const err = document.getElementById(id + '-error');
        if (canvas) canvas.classList.add('hidden');
        if (err) err.classList.remove('hidden');
      }

      function hasData(arr) {
        return Array.isArray(arr) && arr.some(v => Number(v) > 0);
      }

      fetch(@json(route('moderator.dashboard.charts')), {
        headers: { 'Accept': 'application/json' }
      })
        .then(res => {
          if (!res.ok) throw new Error('HTTP ' + res.status);
          return res.json();
        })
        .then(json => {
          // 1. Doughnut: Reports by status
          if (!hasData(json.reports_by_status?.data)) {
            showEmpty('reportsByStatusChart');
          } else {
            new Chart(document.getElementById('reportsByStatusChart'), {
              type: 'doughnut',
              data: {
                labels: json.reports_by_status.labels,
                datasets: [{
                  data: json.reports_by_status.data,
                  backgroundColor: [palette[1], palette[0], palette[2], palette[3]]
                }]
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'bottom' } }
              }
            });
          }

          // 2. Stacked bar: Resolutions per week
          const resData = json.resolutions_per_week;
          if (!hasData(resData?.dismiss) && !hasData(resData?.takedown)) {
            showEmpty('resolutionsPerWeekChart');
          } else {
            new Chart(document.getElementById('resolutionsPerWeekChart'), {
              type: 'bar',
              data: {
                labels: resData.labels,
                datasets: [
                  {
                    label: 'Tolak (Dismiss)',
                    data: resData.dismiss,
                    backgroundColor: palette[2]
                  },
                  {
                    label: 'Turunkan (Takedown)',
                    data: resData.takedown,
                    backgroundColor: palette[3]
                  }
                ]
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true } },
                scales: {
                  x: { stacked: true },
                  y: { stacked: true, beginAtZero: true, ticks: { precision: 0 } }
                }
              }
            });
          }
        })
        .catch(() => {
          ['reportsByStatusChart', 'resolutionsPerWeekChart'].forEach(showError);
        });
    })();
  </script>
@endpush
