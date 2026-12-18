<div id="practice-menu" class="header-practice-panel" aria-labelledby="practice-menu-link" data-practice-panel hidden>
  <div class="header-practice-grid">
    @foreach ($menuGroups as $group)
      <section class="header-practice-group" aria-labelledby="practice-group-{{ $loop->index }}">
        <h2 id="practice-group-{{ $loop->index }}">{{ $group->name }}</h2>
        <ul>
          @foreach ($group->areas as $item)
            <li><a class="header-practice-item" href="{{ localized_route('practice-areas.show', ['slug' => $item->slug]) }}">{{ $item->menu_label ?: $item->name }}</a></li>
          @endforeach
        </ul>
      </section>
    @endforeach
  </div>
</div>
