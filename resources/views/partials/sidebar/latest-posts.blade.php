{{-- Section: SidebarLatestPosts --}}
<section class="sidebar-panel" aria-labelledby="sidebar-latest-title">
  <h2 id="sidebar-latest-title" class="sidebar-heading">Bài viết mới nhất</h2>
  <div class="sidebar-latest-posts">
    @forelse ($posts ?? [] as $post)
      @php
        $isDatabasePost = $post instanceof \App\Models\Post;
        $image = $isDatabasePost ? ($post->image ?: 'assets/images/Image-3.png') : 'assets/images/'.$post['image'];
        $date = $isDatabasePost ? $post->published_at : $post['date'];
      @endphp
      <article class="sidebar-post">
        <img src="{{ asset($image) }}" alt="" width="60" height="60" loading="lazy">
        <div>
          <h3>
            @if (!empty($post['href']))
              <a href="{{ $post['href'] }}">{{ $post['title'] }}</a>
            @else
              {{ $post['title'] }}
            @endif
          </h3>
          <time datetime="{{ \Illuminate\Support\Carbon::parse($date)->format('Y-m-d') }}">{{ \Illuminate\Support\Carbon::parse($date)->format('d/m/Y') }}</time>
        </div>
      </article>
    @empty
      <p>Bài viết đang được cập nhật.</p>
    @endforelse
  </div>
</section>
