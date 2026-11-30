@switch($name)
    @case('playground')
        <svg aria-hidden="true" viewBox="0 0 48 48" width="36" height="36" fill="none" stroke="#0B1030" stroke-width="3" stroke-linecap="round"><circle cx="14" cy="12" r="5"/><path d="M14 18v12M6 24h16M14 30l-6 12M14 30l6 12M30 40V14l12 26"/></svg>
        @break
    @case('zoo')
        <svg aria-hidden="true" viewBox="0 0 48 48" width="36" height="36" fill="none" stroke="#2E6B3A" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><path d="M8 28c0-8 6-14 14-14h8c6 0 10 4 10 10v8H8z"/><path d="M14 36v6M34 36v6M30 14l4-6M38 24h.01"/></svg>
        @break
    @default
        <svg aria-hidden="true" viewBox="0 0 48 48" width="36" height="36" fill="none" stroke="#1A1F8C" stroke-width="3" stroke-linecap="round"><path d="M6 38Q24 2 42 38"/><path d="M12 38Q24 12 36 38"/><path d="M18 38Q24 22 30 38"/></svg>
@endswitch
