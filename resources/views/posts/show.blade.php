@extends('layouts.app')

@section('title', 'Detail Diskusi - ForumSiswa')

@section('content')
  <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8 w-full space-y-6">
    <div class="flex items-center justify-between">
      <nav aria-label="Breadcrumb" class="flex items-center gap-2 text-xs font-medium text-gray-500">
        <a href="{{ route('posts.index') }}" class="hover:text-brand-navy">Beranda</a>
        <span>&rsaquo;</span>
        @if($post->community)
          <a href="{{ route('communities.show', $post->community) }}" class="hover:text-brand-navy">{{ $post->community->name }}</a>
          <span>&rsaquo;</span>
        @endif
        <span class="text-brand-navy font-bold">Detail Diskusi</span>
      </nav>
      <a href="{{ route('posts.index') }}" class="text-sm font-semibold text-brand-navy hover:underline">
        &larr; Kembali ke Beranda
      </a>
    </div>

    <!-- Post Card -->
    <article class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
      <div class="flex items-start justify-between gap-4 mb-4">
        <div class="flex items-center gap-3">
          <div class="w-10 h-10 rounded-full bg-brand-navyLight text-brand-navy font-bold flex items-center justify-center text-sm">
            {{ strtoupper(substr($post->user->name ?? 'U', 0, 2)) }}
          </div>
          <div>
            <div class="flex items-center gap-2 flex-wrap">
              <span class="font-semibold text-gray-900">{{ $post->user->username ?? $post->user->name }}</span>
              <x-level-badge :level="$post->user->level ?? 1" />
            </div>
            <p class="text-xs text-gray-500">{{ $post->created_at->diffForHumans() }}</p>
          </div>
        </div>

        @if($post->community)
          <a href="{{ route('communities.show', $post->community) }}" class="inline-flex items-center gap-1.5 text-xs font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-700 hover:bg-gray-200 transition">
            <span>{{ $post->community->icon }}</span>
            <span>{{ $post->community->name }}</span>
          </a>
        @endif
      </div>

      <div class="text-gray-800 leading-relaxed whitespace-pre-line mb-6">{{ $post->content }}</div>

      <div class="flex items-center justify-between pt-4 border-t border-gray-100 flex-wrap gap-3">
        <div class="flex items-center gap-4">
          <form action="{{ route('posts.like', $post) }}" method="POST">
            @csrf
            <button type="submit" class="inline-flex items-center gap-1.5 text-sm font-medium {{ $post->liked_by_me ? 'text-amber-600' : 'text-gray-600 hover:text-amber-600' }} transition">
              <span>👍</span>
              <span>{{ $post->likes_count }} Suka</span>
            </button>
          </form>

          <span class="text-sm text-gray-500">💬 {{ $post->comments->count() }} Komentar</span>

          @can('delete', $post)
            <form action="{{ route('posts.destroy', $post) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus postingan ini?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="text-sm font-medium text-rose-600 hover:text-rose-700">Hapus</button>
            </form>
          @endcan
        </div>

        @can('report', $post)
          <form action="{{ route('posts.report', $post) }}" method="POST" class="flex items-center gap-2">
            @csrf
            <select name="reason" class="text-xs border border-gray-300 rounded-md px-2 py-1 text-gray-700">
              <option value="spam">Spam</option>
              <option value="hate_speech">Ujaran Kebencian</option>
              <option value="inappropriate">Konten Tidak Pantas</option>
              <option value="other">Lainnya</option>
            </select>
            <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-700 px-2.5 py-1 rounded-md border border-rose-200 hover:bg-rose-50 transition">
              🚩 Laporkan
            </button>
          </form>
        @endcan
      </div>
    </article>

    <!-- Add Comment Form -->
    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
      <h2 class="text-base font-semibold text-gray-900 mb-3">Tulis Komentar</h2>
      <form action="{{ route('comments.store', $post) }}" method="POST" class="space-y-3">
        @csrf
        <textarea name="content" rows="3" required maxlength="500" placeholder="Tulis tanggapanmu di sini..." class="w-full rounded-lg border border-gray-300 px-3.5 py-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-brand-navy focus:border-transparent">{{ old('content') }}</textarea>
        <div class="flex justify-end">
          <button type="submit" class="bg-brand-navy hover:bg-brand-navyDark text-white text-sm font-semibold px-4 py-2 rounded-lg transition">
            Kirim Komentar
          </button>
        </div>
      </form>
    </section>

    <!-- Comments List -->
    <section class="bg-white rounded-xl border border-gray-200 shadow-sm p-6">
      <h2 class="text-base font-semibold text-gray-900 mb-4">Komentar ({{ $post->comments->count() }})</h2>
      @if($post->comments->isEmpty())
        <p class="text-sm text-gray-500">Belum ada komentar. Jadilah yang pertama berkomentar!</p>
      @else
        <div class="divide-y divide-gray-100">
          @foreach($post->comments as $comment)
            <div class="py-4 first:pt-0 last:pb-0 flex items-start justify-between gap-4">
              <div class="space-y-1 flex-1">
                <div class="flex items-center gap-2">
                  <span class="text-sm font-semibold text-gray-900">{{ $comment->user->username ?? $comment->user->name }}</span>
                  <span class="text-xs text-gray-400">&bull; {{ $comment->created_at->diffForHumans() }}</span>
                </div>
                <p class="text-sm text-gray-700 whitespace-pre-line">{{ $comment->content }}</p>

                <div class="flex items-center mt-2 space-x-4">
                  <form action="{{ route('comments.like', $comment) }}" method="POST">
                    @csrf
                    <button type="submit" class="text-sm font-medium {{ $comment->likes->where('user_id', auth()->id())->count() ? 'text-blue-600' : 'text-gray-500 hover:text-blue-600' }}">
                      👍 {{ $comment->likes->count() }} Suka
                    </button>
                  </form>
                  <button type="button" onclick="document.getElementById('reply-form-{{ $comment->id }}').classList.toggle('hidden')" class="text-sm text-gray-500 hover:text-gray-700 font-medium">Balas</button>
                </div>

                <form action="{{ route('comments.store', $post) }}" method="POST" id="reply-form-{{ $comment->id }}" class="hidden mt-3 ml-4 border-l-2 border-gray-200 pl-4">
                  @csrf
                  <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                  <textarea name="content" rows="2" class="w-full text-sm rounded-md border-gray-300 shadow-sm" placeholder="Tulis balasan..."></textarea>
                  <button type="submit" class="mt-2 bg-blue-600 text-white px-3 py-1 rounded text-xs">Kirim Balasan</button>
                </form>

                @if($comment->replies->count() > 0)
                  <div class="mt-3 ml-6 border-l-2 border-gray-100 pl-4 space-y-3">
                    @foreach($comment->replies as $reply)
                      <div class="bg-gray-50 p-3 rounded">
                        <span class="font-bold text-sm">{{ $reply->user->name }}</span>
                        <p class="text-sm text-gray-700 mt-1">{{ $reply->content }}</p>
                        <form action="{{ route('comments.like', $reply) }}" method="POST" class="mt-2">
                          @csrf
                          <button type="submit" class="text-xs font-medium {{ $reply->likes->where('user_id', auth()->id())->count() ? 'text-blue-600' : 'text-gray-500' }}">
                            👍 {{ $reply->likes->count() }} Suka
                          </button>
                        </form>
                      </div>
                    @endforeach
                  </div>
                @endif
              </div>
              @can('delete', $comment)
                <form action="{{ route('comments.destroy', [$post, $comment]) }}" method="POST" onsubmit="return confirm('Hapus komentar ini?')">
                  @csrf
                  @method('DELETE')
                  <button type="submit" class="text-xs font-medium text-rose-600 hover:text-rose-700">Hapus</button>
                </form>
              @endcan
            </div>
          @endforeach
        </div>
      @endif
    </section>
  </div>
@endsection
