@extends('layouts.app')

@section('title', 'Semua Laporan (Admin) - ForumSiswa')

@section('content')
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Semua Laporan</h1>
        <p class="text-sm text-gray-500">Riwayat seluruh laporan konten di ForumSiswa.</p>
      </div>
      <x-export-buttons :pdfRoute="route('reports.export.pdf')" />
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase">
            <tr>
              <th class="px-4 py-3">Postingan</th>
              <th class="px-4 py-3">Komunitas</th>
              <th class="px-4 py-3">Pelapor</th>
              <th class="px-4 py-3">Alasan</th>
              <th class="px-4 py-3">Status</th>
              <th class="px-4 py-3">Penindak</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @forelse($reports as $report)
              <tr>
                <td class="px-4 py-3 max-w-md">
                  @if($report->post)
                    <p class="font-medium text-gray-900 line-clamp-2">{{ $report->post->content }}</p>
                  @else
                    <span class="text-xs italic text-gray-400">Postingan telah dihapus</span>
                  @endif
                </td>
                <td class="px-4 py-3 text-gray-700">{{ $report->post->community->name ?? '-' }}</td>
                <td class="px-4 py-3 text-gray-700">{{ $report->reporter->name ?? '-' }}</td>
                <td class="px-4 py-3">
                  <span class="px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-700">{{ $report->reason }}</span>
                </td>
                <td class="px-4 py-3">
                  <x-report-status-badge :status="$report->status" />
                </td>
                <td class="px-4 py-3 text-gray-700">{{ $report->handler->name ?? '-' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada laporan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{ $reports->links() }}
  </div>
@endsection
