@if(session('success'))
  <div id="flash-toast" role="status" class="fixed bottom-5 right-5 z-50 flex items-center gap-3 bg-emerald-600 text-white px-4 py-3 rounded-lg shadow-lg transition-opacity duration-300">
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
    </svg>
    <span class="text-sm font-medium">{{ session('success') }}</span>
    <button type="button" onclick="this.parentElement.remove()" class="text-emerald-200 hover:text-white text-sm ml-2">&times;</button>
  </div>
@endif

@if(session('status'))
  <div id="flash-toast-status" role="status" class="fixed bottom-5 right-5 z-50 flex items-center gap-3 bg-blue-900 text-white px-4 py-3 rounded-lg shadow-lg transition-opacity duration-300">
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
    </svg>
    <span class="text-sm font-medium">{{ session('status') }}</span>
    <button type="button" onclick="this.parentElement.remove()" class="text-blue-200 hover:text-white text-sm ml-2">&times;</button>
  </div>
@endif

@if(session('error') || $errors->any())
  <div id="flash-toast-err" role="alert" class="fixed bottom-5 right-5 z-50 flex items-center gap-3 bg-rose-600 text-white px-4 py-3 rounded-lg shadow-lg transition-opacity duration-300 max-w-md">
    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
    </svg>
    <div class="text-sm font-medium">
      @if(session('error'))
        <p>{{ session('error') }}</p>
      @else
        @if(count($errors->all()) === 1)
          <p>{{ $errors->first() }}</p>
        @else
          <ul class="list-disc list-inside space-y-0.5 text-xs">
            @foreach($errors->all() as $err)
              <li>{{ $err }}</li>
            @endforeach
          </ul>
        @endif
      @endif
    </div>
    <button type="button" onclick="this.parentElement.remove()" class="text-rose-200 hover:text-white text-sm ml-2">&times;</button>
  </div>
@endif

@once
  @push('scripts')
    <script>
      setTimeout(() => {
        ['flash-toast', 'flash-toast-status', 'flash-toast-err'].forEach(id => {
          const el = document.getElementById(id);
          if (el) el.remove();
        });
      }, 4500);
    </script>
  @endpush
@endonce
