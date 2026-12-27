<aside class="st-side no-print">
    <div class="st-logo"><img alt="ST G-ERP" src="/assets/images/brand/logo.png"/></div>
    <nav>
        @foreach (collect(config('menu.top'))->filter(fn ($l) => auth()->user()->canScreen(screen_for($l['url']))) as $link)
            <a class="st-top-link {{ request()->is($link['url']) ? 'on' : '' }}" href="/{{ $link['url'] }}" style="--d:{{ $link['color'] }}"><em><i class="{{ $link['icon'] }}"></i></em><span>{{ $link['label'] }}</span></a>
        @endforeach

        @foreach (config('menu.groups') as $group)
            @php($group['links'] = array_filter($group['links'], fn ($l) => auth()->user()->canScreen(screen_for($l['url']))))
            @continue(! $group['links'])
            <section class="st-g {{ collect($group['links'])->contains(fn ($l) => request()->is($l['url'])) ? 'open' : '' }}" style="--d:{{ $group['color'] }}">
                <button type="button"><em><i class="{{ $group['icon'] }}"></i></em><span>{{ $group['label'] }}</span><b></b></button>
                <div>
                    @foreach ($group['links'] as $link)
                        <a class="{{ request()->is($link['url']) ? 'on' : '' }}" href="/{{ $link['url'] }}"><em><i class="{{ $link['icon'] }}"></i></em><span>{{ $link['label'] }}</span></a>
                    @endforeach
                </div>
            </section>
        @endforeach
    </nav>
</aside>
