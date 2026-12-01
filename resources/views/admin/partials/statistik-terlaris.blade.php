@php
    $l = $insights['labels'];
    $maksJual = max(1, (int) ($insights['top']->max('qty') ?? 1));
@endphp

<section class="terlaris glass glass-strong" aria-labelledby="stat-terlaris">
    <header class="terlaris__head">
        <div>
            <h2 id="stat-terlaris">Terlaris bulan ini</h2>
            <p>Tiket dan paket sekolah dengan jumlah terjual terbanyak, dari pembayaran lunas bulan {{ $l['this_month'] }}.</p>
        </div>
    </header>

    @if ($insights['top']->isEmpty())
        <p class="terlaris__kosong">Belum ada penjualan lunas bulan ini.</p>
    @else
        <div class="terlaris__scroll">
            <table class="terlaris__tabel">
                <thead>
                    <tr>
                        <th scope="col">Produk</th>
                        <th scope="col">Jenis</th>
                        <th scope="col">Terjual</th>
                        <th scope="col" class="kanan">Pendapatan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($insights['top'] as $i => $p)
                        <tr>
                            <td>
                                <span class="terlaris__produk">
                                    <span class="terlaris__no">{{ $i + 1 }}</span>
                                    <strong>{{ $p->name }}</strong>
                                </span>
                            </td>
                            <td><x-badge :label="$p->kind" :tone="$p->kind === 'Tiket' ? 'navy' : 'leaf'" /></td>
                            <td>
                                <span class="terlaris__jual">
                                    <span class="terlaris__bar" aria-hidden="true"><i style="width: {{ max(6, ((int) $p->qty) / $maksJual * 100) }}%"></i></span>
                                    {{ number_format((int) $p->qty, 0, ',', '.') }} terjual
                                </span>
                            </td>
                            <td class="kanan"><strong>@rupiah($p->revenue)</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</section>

<style>
    .terlaris { --navy:#1b1f8f; --kuning:#ffc50f; --abu:#64748b; --garis:#e7e9f3;
                border-radius:22px; padding:22px 24px; }
    .terlaris__head h2 { margin:0; font-size:1.1rem; font-weight:700; color:var(--navy); }
    .terlaris__head p { margin:4px 0 0; font-size:.85rem; color:var(--abu); }
    .terlaris__kosong { margin:16px 0 0; padding:24px; text-align:center; color:var(--abu);
                        border:1px dashed #cbd5e1; border-radius:14px; }

    .terlaris__scroll { margin-top:14px; overflow-x:auto; }
    .terlaris__tabel { width:100%; min-width:560px; border-collapse:collapse; text-align:left; font-size:.92rem; }
    .terlaris__tabel thead th { padding:10px 12px; color:var(--abu); font-weight:600; font-size:.85rem;
                                border-top:1px solid var(--garis); border-bottom:1px solid var(--garis); }
    .terlaris__tabel td { padding:14px 12px; border-bottom:1px solid #f1f2f8; vertical-align:middle; }
    .terlaris__tabel tbody tr:last-child td { border-bottom:0; }
    .terlaris__tabel tbody tr:hover { background:rgba(255,255,255,.55); }
    .terlaris__tabel .kanan { text-align:right; white-space:nowrap; }

    .terlaris__produk { display:flex; align-items:center; gap:12px; min-width:0; }
    .terlaris__no { flex:none; width:32px; height:32px; border-radius:50%; display:grid; place-items:center;
                    background:var(--kuning); color:#14176b; font-weight:800; }
    .terlaris__jual { display:flex; align-items:center; gap:10px; color:#475569; white-space:nowrap; }
    .terlaris__bar { width:72px; height:8px; border-radius:999px; background:#eceefb; overflow:hidden; }
    .terlaris__bar i { display:block; height:100%; border-radius:999px; background:var(--navy); }

    @media (max-width:560px) { .terlaris { padding:18px; } }
</style>