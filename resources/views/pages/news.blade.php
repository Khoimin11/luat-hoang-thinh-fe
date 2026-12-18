@extends('layouts.app')

@section('title', $category?->name ?? 'Kiến thức pháp lý')

@section('content')
  {{-- Section: Hero --}}
  <x-heroes.hero-page-1
    class="news-hero"
    :title="$category?->name ?? 'Kiến thức pháp lý'"
    heading-id="news-title"
    :image="asset('assets/images/hero-img-news.png')"
    :breadcrumbs="$breadcrumbs"
  />

  {{-- Section: Content --}}
  <section class="practice-detail" aria-labelledby="news-posts-title">
    <div class="practice-detail-layout">
      {{-- Section: Articles --}}
      <div class="practice-detail-main">
        <h2 id="news-posts-title" class="practice-detail-heading">Bài viết</h2>
        <div class="practice-detail-posts">
          @forelse ($posts as $post)
            <x-cards.blog-card
              :image="asset($post->image ?: 'assets/images/Image-3.png')"
              :image-alt="$post->image_alt ?? $post->title"
              :title="$post->title"
              :description="$post->excerpt"
              :date="$post->published_at"
              :href="localized_route('post-detail', ['slug' => $post->slug])"
            />
          @empty
            <p>Bài viết đang được cập nhật.</p>
          @endforelse
        </div>

        {{-- Section: Pagination --}}
        <x-navigation.pagination
          :current-page="$posts->currentPage()"
          :last-page="$posts->lastPage()"
          :page-urls="$posts->getUrlRange(1, $posts->lastPage())"
        />
      </div>

      {{-- Section: Sidebar --}}
      <aside class="practice-detail-sidebar" aria-label="Danh mục và bài viết liên quan">
        @include('partials.sidebar.categories')
        @include('partials.sidebar.latest-posts', ['posts' => $latestPosts])
        @include('partials.sidebar.consultation')
      </aside>
    </div>
  </section>

  {{-- Section: Contact --}}
  @include('partials.contact-section')
@endsection
