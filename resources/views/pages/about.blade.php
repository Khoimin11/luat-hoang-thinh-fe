@extends('layouts.app')

@section('title', 'Giới thiệu')

@section('content')
  <x-heroes.hero-page-1
    class="about-hero"
    title="Giới thiệu"
    heading-id="about-title"
    :image="asset($about->hero_image)"
  />

  <section class="about-intro-section" aria-labelledby="intro-title">
    <div class="about-intro">
      <div class="about-intro-copy">
        <p class="about-eyebrow"><span>Giới thiệu</span></p>
        <h2 id="intro-title" class="about-heading">{{ $about->intro_title }} <img class="about-intro-icon" src="{{ asset('assets/icons/2970777 1.svg') }}" alt="" width="32" height="32"></h2>
        <div class="about-prose">
          <h3 class="about-intro-lead">{{ $about->intro_subtitle }}</h3>
          @foreach ($about->intro_paragraphs as $paragraph)
            <p>{{ $paragraph }}</p>
          @endforeach
        </div>
        <div class="about-gallery">
          <img src="{{ asset('assets/images/about-client-meeting.png') }}" alt="Buổi làm việc và trao đổi hồ sơ pháp lý" loading="lazy" width="1280" height="720">
          <img src="{{ asset('assets/images/about-lawyer-at-desk.png') }}" alt="Luật sư làm việc tại văn phòng" loading="lazy" width="1280" height="720">
          <img src="{{ asset('assets/images/about-office-consultation.png') }}" alt="Trao đổi và tư vấn tại văn phòng Hoàng Thịnh Luật" loading="lazy" width="1536" height="1024">
        </div>
      </div>
      <figure class="about-director">
        <img src="{{ asset($about->director_image) }}" alt="{{ $about->director_image_alt }}" width="520" height="527" loading="lazy">
        <figcaption class="sr-only">{{ $about->director_caption }}</figcaption>
      </figure>
    </div>
  </section>

  <section id="gia-tri" class="about-values" aria-labelledby="values-title">
    <div class="about-values-background" aria-hidden="true">
      <img src="{{ asset('assets/images/about-values-background.png') }}" alt="" loading="lazy" width="1920" height="499">
    </div>
    <div class="about-container">
      <div class="about-mission">
        <div class="about-mission-portrait"><img src="{{ asset($about->mission_image) }}" alt="" loading="lazy" width="277" height="309"></div>
        <div class="about-mission-content">
          <div class="about-mission-title">
            <p class="about-eyebrow">Định hướng phát triển</p>
            <h2 id="values-title" class="about-heading">{{ $about->mission_heading }}</h2>
          </div>
          <div class="about-mission-description">
            <p class="about-motto">{{ $about->mission_tagline }}</p>
            <p class="about-mission-copy">{{ $about->mission_description }}</p>
          </div>
        </div>
      </div>
      <div class="about-value-carousel swiper" data-value-props-carousel role="region" aria-label="Tầm nhìn, Sứ mệnh và Giá trị cốt lõi" aria-roledescription="carousel" tabindex="0">
        <div class="about-value-grid swiper-wrapper">
          @foreach ([
            [$about->vision_icon, $about->vision_title, $about->vision_content],
            [$about->mission_icon, $about->mission_title, $about->mission_content],
            [$about->core_values_icon, $about->core_values_title, null],
          ] as [$icon, $title, $description])
            <article class="about-value-card swiper-slide">
              <img src="{{ asset($icon) }}" alt="" loading="lazy" width="1024" height="1024">
              <h3>{{ $title }}</h3>
              @if ($description)
                <p>{{ $description }}</p>
              @else
                <ul class="about-core-values">
                  @foreach (explode("\n", $about->core_values) as $value)
                    <li><span aria-hidden="true">✓</span><div>{{ $value }}</div></li>
                  @endforeach
                </ul>
              @endif
            </article>
          @endforeach
        </div>
        <div class="swiper-pagination"></div>
      </div>
    </div>
  </section>

  <section class="about-statistics" aria-label="Hoàng Thịnh Luật qua những con số">
    <div class="about-statistics-grid" style="--about-background: url('{{ asset('assets/images/about-statistics-bg.png') }}')">
      @foreach ([
        [$about->customers_count, '+', $about->customers_label],
        [number_format($about->consulted_cases_count, 0, ',', '.'), '+', $about->consulted_cases_label],
        [$about->practice_areas_count, '+', $about->practice_areas_label],
        [$about->satisfaction_rate, '%', $about->satisfaction_label],
      ] as [$number, $suffix, $label])
        @unless ($loop->first)
          <span class="about-statistic-separator" aria-hidden="true"></span>
        @endunless
        <div class="about-statistic-item"><p class="about-statistic-number">{{ $number }}<span>{{ $suffix }}</span></p><p class="about-statistic-label">{{ $label }}</p></div>
      @endforeach
    </div>
  </section>

  <section class="about-commitments-section" aria-labelledby="commitment-title">
    <div>
      <p class="about-eyebrow"><span>Tại sao chọn chúng tôi</span></p>
      <h2 id="commitment-title" class="about-heading">{{ $about->commitment_title }}</h2>
      <div class="about-commitment-grid">
        @foreach ($about->commitments as $commitment)
          <article class="about-commitment-card">
            <span aria-hidden="true"><img src="{{ asset($commitment['icon']) }}" alt="" width="32" height="32" loading="lazy"></span>
            <div><h3>{{ $commitment['title'] }}</h3><p>{{ $commitment['description'] }}</p></div>
          </article>
        @endforeach
      </div>
    </div>
    <div class="about-commitment-image"><img src="{{ asset('assets/images/about-commitment-team.png') }}" alt="Đội ngũ chuyên viên pháp lý" loading="lazy" width="1122" height="1402"></div>
  </section>

  {{-- <section id="doi-ngu" class="about-team about-section" aria-labelledby="team-title">
    <div class="about-team-container" data-team-carousel>
      <div class="about-team-header">
        <div>
          <p class="about-eyebrow"><span>Nhân sự</span></p>
          <h2 id="team-title" class="about-heading">Đội ngũ chủ chốt <img src="{{ asset('assets/icons/2970777 1.svg') }}" alt="" width="32" height="32"></h2>
        </div>
        <x-buttons.view-more-button :href="localized_route('team')" />
      </div>
      <div class="about-team-slider">
        <div class="about-team-viewport" tabindex="0" role="region" aria-label="Slider đội ngũ chủ chốt">
          <div id="about-team-cards" class="about-team-grid"> --}}
            {{-- Kinh nghiệm và chuyên môn bên dưới là dữ liệu mẫu để xem trước giao diện hover. --}}
            {{-- @foreach ([
              ['about-luat-su-1.png', 'Giám đốc', 'Ông Phan Minh Hoàng', '15 năm kinh nghiệm', 'Đất đai, BĐS, Xây dựng'],
              ['about-luat-su-2.png', 'Luật sư cộng sự', 'Bà Lê Thị Hồng', '12 năm kinh nghiệm', 'Dân sự, Hôn nhân gia đình'],
              ['about-luat-su-3.png', 'Luật sư cộng sự', 'Ông Phạm Văn Dũng', '10 năm kinh nghiệm', 'Doanh nghiệp, Hợp đồng'],
              ['about-luat-su-4.png', 'Luật sư cộng sự', 'Ông Hoàng Trung Nam', '8 năm kinh nghiệm', 'Hình sự, Lao động'],
            ] as [$photo, $role, $name, $experience, $specialties])
              <x-cards.profile-card
                :photo="asset('assets/images/'.$photo)"
                :role="$role"
                :name="$name"
                :experience="$experience"
                :specialties="$specialties"
                class="about-team-card"
              />
            @endforeach --}}
          {{-- </div>
        </div>
        <button class="about-team-arrow about-team-prev" type="button" aria-label="Xem nhân sự trước" aria-controls="about-team-cards" data-team-prev><img src="{{ asset('assets/icons/Frame 2147238982.svg') }}" alt="" width="64" height="64"></button>
        <button class="about-team-arrow about-team-next" type="button" aria-label="Xem nhân sự tiếp theo" aria-controls="about-team-cards" data-team-next><img src="{{ asset('assets/icons/Frame 2147238981.svg') }}" alt="" width="64" height="64"></button>
      </div>
    </div>
  </section> --}}

  @include('partials.contact-section')
@endsection
