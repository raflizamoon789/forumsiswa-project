@extends('layouts.app')

@section('title', 'Antrean Laporan - ForumSiswa')

@section('content')
  <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h1 class="text-2xl font-bold text-gray-900">Antrean Laporan</h1>
        <p class="text-sm text-gray-500">Tinjau laporan postingan dari siswa dan ambil tindakan.</p>
      </div>

      <div class="flex items-center gap-3 flex-wrap">
        <form method="GET" action="{{ route('reports.index') }}" class="flex items-center gap-2 flex-wrap">
          <select name="status" class="text-sm border border-gray-300 rounded-lg px-3 py-2 bg-white">
            <option value="">Semua Status</option>
            <option value="pending" @selected(request('status') === 'pending')>Pending</option>
            <option value="reviewed" @selected(request('status') === 'reviewed')>Reviewed</option>
            <option value="resolved" @selected(request('status') === 'resolved')>Resolved</option>
          </select>
          <select name="reason" class="text-sm border border-gray-300 rounded-lg px-3 py-2 bg-white">
            <option value="">Semua Alasan</option>
            <option value="spam" @selected(request('reason') === 'spam')>Spam</option>
            <option value="hate_speech" @selected(request('reason') === 'hate_speech')>Ujaran Kebencian</option>
            <option value="inappropriate" @selected(request('reason') === 'inappropriate')>Konten Tidak Pantas</option>
            <option value="other" @selected(request('reason') === 'other')>Lainnya</option>
          </select>
          <input type="date" name="from" value="{{ request('from') }}" class="text-sm border border-gray-300 rounded-lg px-3 py-2 bg-white" title="Tanggal mulai">
          <input type="date" name="to" value="{{ request('to') }}" class="text-sm border border-gray-300 rounded-lg px-3 py-2 bg-white" title="Tanggal akhir">
          <button type="submit" class="bg-brand-navy text-white text-sm font-semibold px-4 py-2 rounded-lg hover:bg-brand-navyDark transition">Filter</button>
        </form>

        <x-export-buttons :pdfRoute="route('reports.export.pdf')" />
      </div>
    </div>

    <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden">
      <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
          <thead class="bg-gray-50 text-left text-xs font-semibold text-gray-500 uppercase">
            <tr>
              <th class="px-4 py-3">Postingan</th>
              <th class="px-4 py-3">Pelapor</th>
              <th class="px-4 py-3">Alasan</th>
              <th class="px-4 py-3">Status</th>
              <th class="px-4 py-3">Aksi</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-gray-100">
            @forelse($reports as $report)
              <tr>
                <td class="px-4 py-3 max-w-md">
                  @if($report->post)
                    <p class="font-medium text-gray-900 line-clamp-2">{{ $report->post->content }}</p>
                    <p class="text-xs text-gray-500 mt-0.5">
                      Oleh {{ $report->post->user->name ?? '-' }} &bull; {{ $report->post->community->name ?? '-' }}
                    </p>
                  @else
                    <span class="text-xs italic text-gray-400">Postingan telah dihapus</span>
                  @endif
                </td>
                <td class="px-4 py-3 text-gray-700">{{ $report->reporter->name ?? '-' }}</td>
                <td class="px-4 py-3">
                  <span class="px-2 py-0.5 text-xs rounded-full bg-gray-100 text-gray-700">{{ $report->reason }}</span>
                </td>
                <td class="px-4 py-3">
                  <x-report-status-badge :status="$report->status" />
                </td>
                <td class="px-4 py-3">
                  @if($report->status !== 'resolved')
                    <div class="flex items-center gap-2">
                      <form action="{{ route('reports.resolve', $report) }}" method="POST">
                        @csrf
                        <input type="hidden" name="action" value="dismiss">
                        <button type="submit" class="text-xs font-medium px-2.5 py-1 rounded border border-gray-300 hover:bg-gray-50">Abaikan</button>
                      </form>
                      @if($report->post)
                        <form action="{{ route('reports.resolve', $report) }}" method="POST" onsubmit="return confirm('Takedown dan hapus postingan ini?')">
                          @csrf
                          <input type="hidden" name="action" value="takedown">
                          <button type="submit" class="text-xs font-medium px-2.5 py-1 rounded bg-rose-600 text-white hover:bg-rose-700">Takedown</button>
                        </form>
                      @endif
                    </div>
                  @else
                    <span class="text-xs text-gray-400">Ditangani {{ $report->handler->name ?? '-' }}</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-4 py-8 text-center text-gray-500">Tidak ada laporan.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>

    {{ $reports->links() }}
  </div>
@endsection
