@extends('layouts.app')

@section('title', 'Dashboard Admin - ForumSiswa')

@section('content')
  <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-brand-navy">Dashboard Administrator</h1>
        <p class="text-sm text-gray-600">Ringkasan aktivitas forum, pengguna, dan moderasi konten.</p>
      </div>

      <!-- Unduh Data (PDF) -->
      <div class="flex items-center gap-2 flex-wrap">
        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wide mr-1">Unduh Data:</span>
        @if(\Illuminate\Support\Facades\Route::has('reports.export.pdf'))
          <a href="{{ route('reports.export.pdf') }}" class="inline-flex items-center gap-1.5 bg-brand-navy hover:bg-brand-navyDark text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition shadow-sm">
            <span>📄</span>
            <span>Laporan Moderasi (PDF)</span>
          </a>
        @endif
        @if(\Illuminate\Support\Facades\Route::has('admin.export.users'))
          <a href="{{ route('admin.export.users') }}" class="inline-flex items-center gap-1.5 bg-yellow-500 hover:bg-yellow-600 text-brand-navy text-xs font-bold px-3.5 py-2 rounded-lg transition shadow-sm">
            <span>📄</span>
            <span>Data User (PDF)</span>
          </a>
        @endif
      </div>
    </div>

    <!-- 5 KPI Stat Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
      <x-stat-card label="Total User" :value="number_format($kpis['users'])" icon="👥" />
      <x-stat-card label="Total Post" :value="number_format($kpis['posts'])" icon="📝" />
      <x-stat-card label="Total Komunitas" :value="number_format($kpis['communities'])" icon="🏫" />
      <x-stat-card label="Laporan Pending" :value="number_format($kpis['pending_reports'])" icon="⏳" />
      <x-stat-card label="Post Diturunkan" :value="number_format($kpis['posts_taken_down'])" icon="🚫" />
    </div>

    <!-- Charts Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
      <x-chart-card title="Postingan per Hari (30 Hari Terakhir)" id="postsPerDayChart" class="lg:col-span-2" />
      <x-chart-card title="Laporan Aktif per Alasan" id="reportsByReasonChart" />
      <x-chart-card title="5 Komunitas Teraktif" id="topCommunitiesChart" />
      <x-chart-card title="Pengguna per Role" id="usersByRoleChart" />
      <x-chart-card title="Penyelesaian Laporan per Minggu (8 Minggu)" id="resolutionsPerWeekChart" />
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

      fetch(@json(route('admin.dashboard.charts')), {
        headers: { 'Accept': 'application/json' }
      })
        .then(res => {
          if (!res.ok) throw new Error('HTTP ' + res.status);
          return res.json();
        })
        .then(json => {
          // 1. Line chart: Posts per day
          if (!hasData(json.posts_per_day?.data)) {
            showEmpty('postsPerDayChart');
          } else {
            new Chart(document.getElementById('postsPerDayChart'), {
              type: 'line',
              data: {
                labels: json.posts_per_day.labels,
                datasets: [{
                  label: 'Jumlah Post',
                  data: json.posts_per_day.data,
                  borderColor: palette[0],
                  backgroundColor: 'rgba(30, 58, 138, 0.12)',
                  fill: true,
                  tension: 0.3
                }]
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
              }
            });
          }

          // 2. Doughnut: Reports by reason
          if (!hasData(json.reports_by_reason?.data)) {
            showEmpty('reportsByReasonChart');
          } else {
            new Chart(document.getElementById('reportsByReasonChart'), {
              type: 'doughnut',
              data: {
                labels: json.reports_by_reason.labels,
                datasets: [{
                  data: json.reports_by_reason.data,
                  backgroundColor: palette
                }]
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true, position: 'bottom' } }
              }
            });
          }

          // 3. Horizontal bar: Top communities
          if (!hasData(json.top_communities?.data)) {
            showEmpty('topCommunitiesChart');
          } else {
            new Chart(document.getElementById('topCommunitiesChart'), {
              type: 'bar',
              data: {
                labels: json.top_communities.labels,
                datasets: [{
                  label: 'Jumlah Post',
                  data: json.top_communities.data,
                  backgroundColor: palette[0]
                }]
              },
              options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true } },
                scales: { x: { beginAtZero: true, ticks: { precision: 0 } } }
              }
            });
          }

          // 4. Bar: Users by role
          if (!hasData(json.users_by_role?.data)) {
            showEmpty('usersByRoleChart');
          } else {
            new Chart(document.getElementById('usersByRoleChart'), {
              type: 'bar',
              data: {
                labels: json.users_by_role.labels,
                datasets: [{
                  label: 'Jumlah User',
                  data: json.users_by_role.data,
                  backgroundColor: [palette[0], palette[1], palette[2]]
                }]
              },
              options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: true } },
                scales: { y: { beginAtZero: true, ticks: { precision: 0 } } }
              }
            });
          }

          // 5. Stacked bar: Resolutions per week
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
          ['postsPerDayChart', 'reportsByReasonChart', 'topCommunitiesChart', 'usersByRoleChart', 'resolutionsPerWeekChart']
            .forEach(showError);
        });
    })();
  </script>
@endpush
