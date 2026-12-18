@extends('layouts.app')

@section('title', 'Hoàng Thịnh Luật')

@section('content')
  {{-- Section: HomeHero --}}
  @php
    $slides = [
      'assets/images/home-hero-slider-1.png',
      'assets/images/home-hero-slider-2.png',
      'assets/images/home-hero-slider-3.png',
    ];
  @endphp
  
  <section class="home-hero" aria-labelledby="home-hero-title" data-home-slider>
    <div class="home-hero-viewport swiper" aria-hidden="true">
      <div class="home-hero-track swiper-wrapper">
        @foreach ($slides as $image)
          <div class="home-hero-slide swiper-slide">
            <img src="{{ asset($image) }}" alt="" width="1832" height="859" loading="{{ $loop->first ? 'eager' : 'lazy' }}" @if ($loop->first) fetchpriority="high" @endif>
          </div>
        @endforeach
      </div>
    </div>
    <div class="home-hero-shade" aria-hidden="true"></div>
    <div class="home-hero-container">
      <div class="home-hero-copy">
        <div class="home-hero-brand">
          <p class="home-hero-eyebrow">Công ty Luật</p>
          <h1 id="home-hero-title">Hoàng Thịnh Luật</h1>
          <p class="home-hero-tagline">Vững pháp lý - vững niềm tin</p>
        </div>
        <p class="home-hero-description">Pháp lý chuyên sâu - Bảo vệ tối đa quyền và lợi ích của khách hàng</p>
        <div class="home-hero-actions">
          <a class="home-hero-booking" href="{{ localized_route('contact') }}#contact-message-title">Đặt lịch tư vấn</a>
          <a class="home-hero-contact" href="tel:0913849072">Gọi ngay luật sư tư vấn: 0913.849.072</a>
        </div>
      </div>
    </div>
  </section>

  {{-- Section: ValuePropsImages --}}
  <section class="home-value-images" aria-label="Giá trị đồng hành của Hoàng Thịnh Luật">
    <div class="home-value-images-carousel swiper" data-value-props-carousel role="region" aria-label="Giá trị đồng hành" aria-roledescription="carousel">
      <div class="home-value-images-grid swiper-wrapper">
      @foreach ([
        ['value-props-1.png', 'Pháp lý chuyên sâu — Bảo vệ tối đa quyền và lợi ích hợp pháp của khách hàng'],
        ['value-props-2.png', 'Điểm tựa pháp lý tin cậy của khách hàng'],
        ['value-props-3.png', 'Đồng hành với khách hàng kiến tạo giá trị bền vững'],
      ] as [$image, $description])
        <div class="swiper-slide">
          <img src="{{ asset('assets/images/'.$image) }}" alt="{{ $description }}" width="1448" height="1086" loading="lazy">
        </div>
      @endforeach
      </div>
      <div class="swiper-pagination"></div>
    </div>
  </section>
  {{-- Section: PracticeAreas --}}
  <section class="home-practice" aria-labelledby="home-practice-title">
    <div class="home-practice-container">
      <div class="home-practice-header">
        <div>
          <p class="home-practice-eyebrow"><span>Dịch Vụ Pháp Lý</span></p>
          <h2 id="home-practice-title">Lĩnh vực hoạt động chính <img src="{{ asset('assets/icons/2970777 1.svg') }}" alt="" width="32" height="32" loading="lazy"></h2>
        </div>
        <x-buttons.view-more-button :href="localized_route('practice-areas')" />
      </div>
      <div class="home-practice-layout">
        <div class="home-practice-grid">
          @forelse ($practiceAreas as $area)
            <x-cards.practice-area-card
              :href="localized_route('practice-areas.show', ['slug' => $area->slug])"
              :image="asset($area->image)"
              :icon="$area->icon ? asset($area->icon) : null"
              :title="$area->home_title ?? $area->name"
              :description="$area->description"
            />
          @empty
            <p>Thông tin lĩnh vực đang được cập nhật.</p>
          @endforelse
          <x-buttons.view-more-button class="cards-view-more" :href="localized_route('practice-areas')" />
        </div>
        <aside class="home-practice-reasons" aria-labelledby="home-practice-reasons-title" style="--practice-background: url('{{ asset('assets/images/home-practice-reason-bg-img.png') }}')">
          <p class="home-practice-reasons-eyebrow">Vì sao chọn</p>
          <h3 id="home-practice-reasons-title">Hoàng Thịnh Luật?</h3>
          <ul>
            @foreach ([
              'Đội ngũ luật sư, chuyên viên pháp lý giàu kinh nghiệm thực chiến.',
              'Tư vấn chiến lược, giải pháp pháp lý tối ưu diện rộng.',
              'Bảo mật thông tin khách hàng tuyệt đối.',
              'Chi phí hợp lý, minh bạch, không phát sinh bất ngờ.',
              'Luôn đặt lợi ích hợp pháp của khách hàng lên hàng đầu.',
            ] as $reason)
              <li><span aria-hidden="true"><img src="{{ asset('assets/icons/check.svg') }}" alt="" width="12" height="12" loading="lazy"></span>{{ $reason }}</li>
            @endforeach
          </ul>
          <a class="home-practice-contact" href="{{ localized_route('about') }}#tu-van">Liên hệ ngay <img src="{{ asset('assets/icons/arrow-right.svg') }}" alt="" width="16" height="16" loading="lazy"></a>
        </aside>
      </div>
    </div>
  </section>
  {{-- Section: NewsArticles --}}
  <section class="home-news" aria-labelledby="home-news-title">
    <div class="home-news-container">
      <div class="home-news-header">
        <div>
          <p class="home-news-eyebrow"><span>Tin tức & Bài viết</span></p>
          <h2 id="home-news-title">Cập nhật pháp luật, đồng hành cùng bạn <img src="{{ asset('assets/icons/2970777 1.svg') }}" alt="" width="32" height="32" loading="lazy"></h2>
        </div>
        <x-buttons.view-more-button :href="localized_route('news')" />
      </div>
      <div class="home-news-grid">
        @forelse ($featuredPosts as $post)
          <x-cards.blog-card
            :image="$post->image ? asset($post->image) : asset('assets/images/Image-3.png')"
            :image-alt="$post->image_alt ?? $post->title"
            :title="$post->title"
            :description="$post->excerpt"
            :date="$post->published_at"
            :href="localized_route('post-detail', ['slug' => $post->slug])"
          />
        @empty
          <p>Bài viết đang được cập nhật.</p>
        @endforelse
        <x-buttons.view-more-button class="cards-view-more" :href="localized_route('news')" />
      </div>
    </div>
  </section>
@endsection
