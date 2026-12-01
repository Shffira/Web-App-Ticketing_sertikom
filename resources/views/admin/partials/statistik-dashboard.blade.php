@php
    $maks   = max(1, max($grafikNilai ?: [0]));
    $kosong = array_sum($grafikNilai) <= 0;
    $jam    = count($grafikLabel) === 24;   // grafik per jam
    $padat  = count($grafikLabel) > 12;     // banyak batang: jarangkan label
    $rp     = fn ($n) => 'Rp ' . number_format($n, 0, ',', '.');
    $ringkas = fn ($n) => $n >= 1000000 ? rtrim(rtrim(number_format($n / 1000000, 1, ',', '.'), '0'), ',') . ' jt'
                        : ($n >= 1000 ? round($n / 1000) . ' rb' : (string) $n);
    $donat  = 2 * M_PI * 34; // keliling lingkaran r=34
@endphp

<section class="stat">
    {{-- Filter periode --}}
    <div class="stat__bar">
        <div class="stat__tabs" role="tablist" aria-label="Periode statistik">
            @foreach (['hari' => 'Hari', 'minggu' => 'Minggu', 'bulan' => 'Bulan', 'tahun' => 'Tahun'] as $k => $v)
                <a href="{{ request()->fullUrlWithQuery(['periode' => $k]) }}"
                   class="stat__tab {{ $periode === $k ? 'is-active' : '' }}"
                   role="tab" aria-selected="{{ $periode === $k ? 'true' : 'false' }}">{{ $v }}</a>
            @endforeach
        </div>
        <div class="stat__range">{{ $rentangLabel }}</div>
    </div>

    {{-- Kartu ringkas --}}
    <div class="stat__cards">
        @foreach ($kartu as $k)
            <article class="kartu {{ !empty($k['gelap']) ? 'kartu--gelap glass-dark' : 'glass' }}">
                <p class="kartu__label">{{ $k['label'] }}</p>
                <p class="kartu__nilai">{{ $k['format'] === 'rupiah' ? $rp($k['nilai']) : number_format($k['nilai'], 0, ',', '.') }}</p>
                @if (array_key_exists('tren', $k) && $k['tren'] !== null)
                    <p class="kartu__tren {{ $k['tren'] >= 0 ? 'naik' : 'turun' }}">
                        <span aria-hidden="true">{{ $k['tren'] >= 0 ? '▲' : '▼' }}</span>
                        {{ number_format(abs($k['tren']), 1, ',', '.') }}%
                        <small>dari periode lalu</small>
                    </p>
                @else
                    <p class="kartu__tren netral"><small>Belum ada pembanding</small></p>
                @endif
            </article>
        @endforeach
    </div>

    {{-- Grafik + donat --}}
    <div class="stat__grid">
        <article class="panel glass glass-strong">
            <header class="panel__head">
                <h3>Statistik pendapatan</h3>
                <span class="panel__note">Dari pembayaran lunas</span>
            </header>

            <div class="chart" role="img" aria-label="Grafik batang pendapatan">
                <div class="chart__y {{ $kosong ? 'chart__y--kosong' : '' }}">
                    @if ($kosong)
                        <span>0</span>
                    @else
                        @foreach ([1, .75, .5, .25, 0] as $t)
                            <span>{{ $ringkas((int) round($maks * $t)) }}</span>
                        @endforeach
                    @endif
                </div>
                @if ($kosong)
                    <p class="chart__kosong">Belum ada pembayaran lunas pada periode ini.</p>
                @endif
                <div class="chart__plot" style="gap: {{ $padat ? '4px' : '10px' }}">
                    @foreach ($grafikLabel as $i => $label)
                        @php
                            $tinggi = $grafikNilai[$i] > 0 ? max(4, $grafikNilai[$i] / $maks * 100) : 0;
                            $tampil = ! $padat || ($jam ? $i % 3 === 0 : ($i === 0 || ($i + 1) % 5 === 0));
                        @endphp
                        <div class="chart__col {{ $i === $grafikAktif ? 'is-active' : '' }}">
                            <div class="chart__track">
                                <div class="chart__bar" style="height: {{ $tinggi }}%"
                                     title="{{ $label }}: {{ $rp($grafikNilai[$i]) }}"></div>
                            </div>
                            <span class="chart__x">{{ $tampil ? $label : '' }}</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </article>

        <article class="panel panel--donat glass glass-strong">
            <header class="panel__head"><h3>Pesanan lunas</h3></header>
            <div class="donat">
                <svg viewBox="0 0 80 80" width="132" height="132" aria-hidden="true">
                    <circle cx="40" cy="40" r="34" class="donat__bg"/>
                    @if ($pesananLunasPersen > 0)
                        <circle cx="40" cy="40" r="34" class="donat__fg"
                                stroke-dasharray="{{ $donat * $pesananLunasPersen / 100 }} {{ $donat }}"
                                transform="rotate(-90 40 40)"/>
                    @endif
                </svg>
                <strong class="donat__angka">{{ round($pesananLunasPersen) }}%</strong>
            </div>
            <p class="panel__note">dari semua pesanan periode ini sudah dibayar</p>
        </article>
    </div>
</section>

<style>
    .stat { --navy:#1b1f8f; --navy-gelap:#14176b; --kuning:#ffc50f; --hijau:#1f7a3a; --merah:#c0392b;
            --abu:#64748b; --garis:#e7e9f3; display:grid; gap:18px; margin-top:20px; }
    .chart { position:relative; }
    .chart .chart__y--kosong { justify-content:flex-end; }
    .chart__kosong { position:absolute; inset:0 0 26px 30px; display:grid; place-items:center; margin:0;
                     color:var(--abu); text-align:center; pointer-events:none; }
    .stat__bar { display:flex; flex-wrap:wrap; gap:12px; justify-content:space-between; align-items:center; }
    .stat__tabs { display:flex; gap:8px; flex-wrap:wrap; }
    .stat__tab { padding:8px 18px; border-radius:999px; background:rgba(255,255,255,.6); border:1px solid var(--glass-border, rgba(255,255,255,.72)); -webkit-backdrop-filter:blur(12px); backdrop-filter:blur(12px); color:var(--navy); font-weight:600;
                 text-decoration:none; transition:background .15s, color .15s; }
    .stat__tab:hover { background:rgba(255,255,255,.85); }
    .stat__tab.is-active { background:var(--navy); color:#fff; }
    .stat__range { padding:8px 18px; border-radius:999px; background:rgba(255,255,255,.6); border:1px solid var(--glass-border, rgba(255,255,255,.72)); -webkit-backdrop-filter:blur(12px); backdrop-filter:blur(12px); color:var(--abu); }

    .stat__cards { display:grid; grid-template-columns:repeat(4, 1fr); gap:14px; }
    .kartu { border-radius:22px; padding:20px 22px; }
    .kartu--gelap { color:#fff; }
    .kartu__label { margin:0; color:var(--abu); }
    .kartu--gelap .kartu__label { color:#c9cdf5; }
    .kartu__nilai { margin:10px 0 6px; font-size:1.9rem; font-weight:800; color:var(--navy); line-height:1.1; }
    .kartu--gelap .kartu__nilai { color:#fff; }
    .kartu__tren { margin:0; font-size:.85rem; font-weight:700; }
    .kartu__tren small { font-weight:400; color:var(--abu); margin-left:4px; }
    .kartu--gelap .kartu__tren small { color:#c9cdf5; }
    .kartu__tren.naik { color:var(--hijau); }
    .kartu--gelap .kartu__tren.naik { color:#7be39b; }
    .kartu__tren.turun { color:var(--merah); }
    .kartu__tren.netral { color:var(--abu); }

    .stat__grid { display:grid; grid-template-columns:minmax(0, 2fr) minmax(220px, 1fr); gap:14px; }
    .panel { border-radius:22px; padding:22px 24px; }
    .panel__head { display:flex; justify-content:space-between; align-items:baseline; gap:8px; margin-bottom:14px; }
    .panel__head h3 { margin:0; font-size:1.1rem; color:var(--navy); }
    .panel__note { color:var(--abu); font-size:.85rem; margin:0; }

    .chart { display:grid; grid-template-columns:auto 1fr; gap:10px; height:260px; }
    .chart__y { display:flex; flex-direction:column; justify-content:space-between; padding-bottom:26px;
                color:var(--abu); font-size:.75rem; text-align:right; }
    .chart__plot { display:grid; grid-auto-flow:column; grid-auto-columns:1fr; gap:10px; border-bottom:1px solid var(--garis); }
    .chart__col { display:flex; flex-direction:column; align-items:center; min-width:0; }
    .chart__track { flex:1; width:100%; max-width:46px; display:flex; align-items:flex-end; }
    .chart__bar { width:100%; border-radius:12px; background:var(--navy-gelap); opacity:.88;
                  transition:height .5s ease, opacity .15s; }
    .chart__col:hover .chart__bar { opacity:1; }
    .chart__col.is-active .chart__bar { background:var(--kuning); opacity:1; }
    .chart__x { height:26px; line-height:26px; font-size:.78rem; color:var(--abu); white-space:nowrap; }
    .chart__col.is-active .chart__x { color:var(--navy); font-weight:700; }

    .panel--donat { display:flex; flex-direction:column; align-items:center; text-align:center; }
    .panel--donat .panel__head { align-self:stretch; }
    .donat { position:relative; width:132px; height:132px; margin:6px 0 14px; }
    .donat svg { display:block; }
    .donat circle { fill:none; stroke-width:9; }
    .donat__bg { stroke:#eceefb; }
    .donat__fg { stroke:var(--navy); stroke-linecap:round; }
    .donat__angka { position:absolute; inset:0; display:grid; place-items:center; font-size:1.5rem; color:var(--navy); }

    @media (max-width:1100px) { .stat__cards { grid-template-columns:repeat(2, 1fr); } .stat__grid { grid-template-columns:1fr; } }
    @media (max-width:560px)  { .stat__cards { grid-template-columns:1fr; } .chart { height:220px; } }
    @media (prefers-reduced-motion:reduce) { .chart__bar { transition:none; } }
</style>

