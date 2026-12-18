{{-- Section: SidebarServices --}}
<section class="sidebar-panel" aria-labelledby="sidebar-services-title">
  <h2 id="sidebar-services-title" class="sidebar-heading">Dịch vụ luật</h2>
  <ul class="sidebar-services">
    @foreach ($practiceAreas as $service)
      <li>
        <a href="{{ localized_route('practice-areas.show', ['slug' => $service->slug]) }}" @if(request()->routeIs('practice-areas.show', 'en.practice-areas.show') && request()->route('slug') === $service->slug) aria-current="page" @endif><span aria-hidden="true">›</span> {{ $service->name }}</a>
      </li>
    @endforeach
  </ul>
</section>
