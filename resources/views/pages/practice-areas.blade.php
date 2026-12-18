@extends('layouts.app')

@section('title', 'Lĩnh vực hoạt động')

@section('content')
  {{-- Section: PageHero --}}
  <x-heroes.hero-page-1
    class="practice-areas-hero"
    title="Lĩnh vực hoạt động"
    :image="asset('assets/images/hero-img-practice-areas.png')"
  />

  {{-- Section: PracticeAreas --}}
  <section class="practice-areas-section" aria-label="Các lĩnh vực tư vấn và dịch vụ pháp lý">
    <p class="practice-areas-intro">Khám phá {{ $practiceAreas->count() }} lĩnh vực tư vấn và dịch vụ pháp lý của Hoàng Thịnh Luật dành cho cá nhân và doanh nghiệp.</p>
    <div class="practice-areas-grid">
      @forelse ($practiceAreas as $area)
        <x-cards.practice-area-card
          :href="localized_route('practice-areas.show', ['slug' => $area->slug])"
          :image="asset($area->image)"
          :icon="$area->icon ? asset($area->icon) : null"
          :title="$area->name"
          :description="$area->description"
        />
      @empty
        <p>Thông tin lĩnh vực đang được cập nhật.</p>
      @endforelse
    </div>
  </section>

  {{-- Section: Contact --}}
  @include('partials.contact-section')
@endsection
