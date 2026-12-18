{{-- Section: SidebarLatestPosts --}}
<section class="sidebar-panel" aria-labelledby="sidebar-latest-title">
  <h2 id="sidebar-latest-title" class="sidebar-heading">Bài viết mới nhất</h2>
  <div class="sidebar-latest-posts">
    @forelse ($posts ?? [] as $post)
      <article class="sidebar-post">
        <img src="{{ asset($post->image ?: 'assets/images/Image-3.png') }}" alt="{{ $post->image_alt ?? '' }}" width="60" height="60" loading="lazy">
        <div>
          <h3>
            <a href="{{ localized_route('post-detail', ['slug' => $post->slug]) }}">{{ $post->title }}</a>
          </h3>
          <time datetime="{{ $post->published_at->format('Y-m-d') }}">{{ $post->published_at->format('d/m/Y') }}</time>
        </div>
      </article>
    @empty
      <p>Bài viết đang được cập nhật.</p>
    @endforelse
  </div>
</section>
