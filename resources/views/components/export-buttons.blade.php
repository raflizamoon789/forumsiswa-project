@props(['pdfRoute'])

<form method="GET" action="{{ $pdfRoute }}" class="inline-flex items-center gap-2 flex-wrap">
  <input type="hidden" name="status" value="{{ request('status') }}">
  <input type="hidden" name="reason" value="{{ request('reason') }}">
  <input type="hidden" name="from" value="{{ request('from') }}">
  <input type="hidden" name="to" value="{{ request('to') }}">

  <button type="submit" class="inline-flex items-center gap-1.5 bg-rose-600 hover:bg-rose-700 text-white text-xs font-semibold px-3.5 py-2 rounded-lg transition shadow-sm">
    <span>📄</span>
    <span>Export PDF</span>
  </button>
  <a href="{{ route('reports.export.csv', request()->query()) }}" class="bg-green-600 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm transition ml-2">Export CSV</a>
</form>
