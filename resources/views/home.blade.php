@extends('layouts.public')

@section('title', config('park.name').' - Tiket online dan kunjungan sekolah')

@section('body')
@php
    $user = auth()->user();
    $isCustomer = $user && $user->role === 'customer';
    $dash = $user ? route($user->role === 'admin' ? 'admin.dashboard' : 'customer.dashboard') : null;
    $wa = preg_replace('/\D/', '', (string) config('park.whatsapp'));
    $email = (string) config('park.email');
    $ig = ltrim((string) config('park.instagram'), '@');
    $embed = (string) config('park.maps_embed');
    $embedOk = str_starts_with($embed, 'https://www.google.com/maps/embed');
    $mapsUrl = (string) config('park.maps_url');
    $mapsUrlOk = str_starts_with($mapsUrl, 'https://');
    $attractions = config('park.attractions');
    $tones = ['gold' => '#FFF4CF', 'green' => '#DDF1E1', 'indigo' => '#E5E8FA'];
    $info = array_values(array_filter([
        ['Jam operasional', config('park.opening_hours')],
        ['Ketentuan usia', config('park.age_rules')],
        ['Pembatalan', config('park.cancellation')],
        ['Fasilitas', config('park.facilities')],
    ], fn ($i) => filled($i[1])));
    $methods = collect(config('park.payment_methods'))->flatten();
    $schoolUrl = $isCustomer ? route('customer.applications.create') : ($user ? null : route('login'));
    $heroName = $user?->name ?? 'Nama pemesan';
    $heroDate = \Carbon\Carbon::parse($date)->translatedFormat('j F Y');
@endphp
<style>
    .pita {
        position: fixed; top: 0; left: 0; right: 0; z-index: 60;
        transform: translateY(-100%);
        transition: transform .35s cubic-bezier(.2, .8, .2, 1);
    }
    .pita.is-open { transform: translateY(0); }
    .pita.is-dragging { transition: none; }

    .pita__isi {
        background: #ffc50f; color: #1b1f8f;
        border-bottom: 4px solid #1b1f8f;
        padding: 14px 16px; text-align: center;
        font-weight: 800; letter-spacing: .08em; text-transform: uppercase;
        font-size: clamp(.78rem, 2.4vw, 1.05rem);
    }

    /* Gagang yang tetap terlihat saat pita tersembunyi */
    .pita__tarik {
        position: absolute; top: 100%; left: 50%; transform: translateX(-50%);
        width: 104px; height: 30px; padding: 0; cursor: grab; touch-action: none;
        background: #ffc50f; border: 4px solid #1b1f8f; border-top: 0;
        border-radius: 0 0 18px 18px;
        display: grid; place-items: center;
    }
    .pita__tarik:active { cursor: grabbing; }
    .pita__tarik:focus-visible { outline: 3px solid #1b1f8f; outline-offset: 3px; }
    .pita__grip { width: 38px; height: 5px; border-radius: 3px; background: #1b1f8f; }

    /* Isyarat kecil agar pengunjung tahu gagangnya bisa ditarik */
    .pita:not(.is-open):not(.is-dragging) .pita__tarik { animation: pita-goyang 2.8s ease-in-out 1.2s 3; }
    @keyframes pita-goyang { 0%, 100% { transform: translate(-50%, 0); } 50% { transform: translate(-50%, 6px); } }

    @media (prefers-reduced-motion: reduce) {
        .pita { transition: none; }
        .pita__tarik { animation: none !important; }
    }
</style>
<div id="pita" class="pita">
    <div class="pita__isi" id="pita-isi" aria-hidden="true">
    {{ config('park.announcement') ?: 'PLAYGROUND • MINI ZOO • E-TICKET QR • BAYAR ONLINE' }}
    </div>
    <button type="button" class="pita__tarik" aria-expanded="false" aria-controls="pita-isi"
            aria-label="Tarik ke bawah untuk menampilkan info">
        <span class="pita__grip"></span>
    </button>
</div>

<script>
    (() => {
        const pita = document.getElementById('pita');
        if (!pita) return;

        const isi = pita.querySelector('.pita__isi');
        const tarik = pita.querySelector('.pita__tarik');

        let terbuka = false, menarik = false, bergerak = false, awalY = 0, tinggi = 0;

        const atur = (buka) => {
            terbuka = buka;
            pita.classList.toggle('is-open', buka);
            pita.style.transform = '';
            tarik.setAttribute('aria-expanded', String(buka));
            isi.setAttribute('aria-hidden', String(!buka));
        };

        tarik.addEventListener('pointerdown', (e) => {
            menarik = true; bergerak = false;
            awalY = e.clientY; tinggi = isi.offsetHeight;
            pita.classList.add('is-dragging');
            tarik.setPointerCapture(e.pointerId);
        });

        tarik.addEventListener('pointermove', (e) => {
            if (!menarik) return;
            const dy = e.clientY - awalY;
            if (Math.abs(dy) > 4) bergerak = true;
            const dasar = terbuka ? 0 : -tinggi;
            const y = Math.min(0, Math.max(-tinggi, dasar + dy));
            pita.style.transform = `translateY(${y}px)`;
        });

        const lepas = (e) => {
            if (!menarik) return;
            menarik = false;
            pita.classList.remove('is-dragging');
            const dy = e.clientY - awalY;

            if (!bergerak) return atur(!terbuka);               // hanya diketuk
            if (terbuka) atur(dy > -tinggi * 0.3);               // ditarik ke atas = tutup
            else atur(dy > tinggi * 0.3);                        // ditarik ke bawah = buka
        };
        tarik.addEventListener('pointerup', lepas);
        tarik.addEventListener('pointercancel', lepas);

        // Keyboard (Enter / Spasi): klik tanpa pointer
        tarik.addEventListener('click', (e) => { if (e.detail === 0) atur(!terbuka); });

        // Esc menutup
        document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && terbuka) atur(false); });
    })();
</script>

<main id="main">
<section class="hero">
    <svg class="scene" aria-hidden="true" viewBox="0 0 1280 700" preserveAspectRatio="xMidYMax slice">
        <circle cx="1090" cy="170" r="76" fill="#FFC20E" stroke="#1A1F8C" stroke-width="3"/>
        <g fill="#fff" stroke="#1A1F8C" stroke-width="3"><path d="M120 190q10-34 48-30 18-26 54-8 34-6 42 24 30 4 24 34H120q-20-4 0-20z"/><path d="M640 130q8-26 38-22 14-20 42-6 26-4 32 18 22 3 18 26H640q-16-3 0-16z"/></g>
        <g fill="none" stroke="#1A1F8C" stroke-width="3" stroke-linecap="round"><path d="M420 120q12-12 24 0q12-12 24 0"/><path d="M490 160q10-10 20 0q10-10 20 0"/></g>
        <g fill="none" stroke-width="22"><path d="M560 600 Q800 120 1240 600" stroke="#EF4444"/><path d="M590 600 Q805 175 1210 600" stroke="#F59E0B"/><path d="M620 600 Q810 230 1180 600" stroke="#FFC20E"/><path d="M650 600 Q815 285 1150 600" stroke="#22C55E"/><path d="M680 600 Q820 340 1120 600" stroke="#3B82F6"/></g>
        <path d="M0 520 L170 360 L340 500 L540 330 L760 520 L960 400 L1280 540 V700 H0Z" fill="#6FBF73" stroke="#1A1F8C" stroke-width="3"/>
        <path d="M0 600 Q260 520 560 590 T1280 570 V700 H0Z" fill="#3F9E4F" stroke="#1A1F8C" stroke-width="3"/>
    </svg>

    <header class="pill hs">
        <a href="{{ route('home') }}"><img class="logo" alt="Logo {{ config('park.name') }}" src="{{ asset('images/logo.png') }}"></a>
        <nav class="nav-d" aria-label="Menu utama">
            <a href="#tiket">Tiket</a>
            @if (count($attractions))<a href="#seru">Yang seru</a>@endif
            <a href="#sekolah">Sekolah</a>
            <a href="#ketentuan">Ketentuan</a>
            <a href="#lokasi">Lokasi</a>
            <a href="#tanya">Tanya jawab</a>
        </nav>
        <div class="acts d-only">
            @if ($user)
                <a class="by sm" href="{{ $dash }}">Buka dashboard</a>
            @else
                <a class="lnk" href="{{ route('login') }}">Masuk</a>
                <a class="by sm" href="{{ route('register') }}">Daftar</a>
            @endif
        </div>
        <details class="nav-m">
            <summary>Menu</summary>
            <div class="panel">
                <a href="#tiket">Tiket</a>
                @if (count($attractions))<a href="#seru">Yang seru</a>@endif
                <a href="#sekolah">Sekolah</a>
                <a href="#ketentuan">Ketentuan</a>
                <a href="#lokasi">Lokasi</a>
                <a href="#tanya">Tanya jawab</a>
                @if ($user)
                    <a href="{{ $dash }}">Buka dashboard</a>
                @else
                    <a href="{{ route('login') }}">Masuk</a>
                    <a href="{{ route('register') }}">Daftar</a>
                @endif
            </div>
        </details>
    </header>

    <div class="hero-grid">
        <div>
            <h1 class="d h1">Hari <span class="mark">seru</span><br>di Rumpin!</h1>
            <p class="sub">Playground luas dan mini zoo untuk seluruh keluarga. Pesan tiketnya dari ponsel, masuk tinggal tunjukkan QR.</p>
            <div class="cta-row"><a href="#tiket" class="by">Beli tiket</a><a href="#sekolah" class="bn">Paket sekolah</a></div>
        </div>
        <div class="tix" role="group" aria-label="Contoh tampilan e-ticket">
            <div class="stub-card hs">
                <div class="l">
                    <p class="d" style="font-size:30px">TIKET MASUK</p>
                    <p style="margin:6px 0 14px;font-weight:800;color:var(--navy)">{{ config('park.name') }}</p>
                    <small>Atas nama</small><strong>{{ $heroName }}</strong>
                    <small>Tanggal kunjungan</small><strong style="margin:0">{{ $heroDate }}</strong>
                </div>
                <div class="r">
                    <svg role="img" aria-label="Contoh kode QR" viewBox="0 0 90 90" width="96" height="96" fill="#1A1F8C"><path fill-rule="evenodd" d="M0 0h28v28H0zM6 6v16h16V6zM62 0h28v28H62zM68 6v16h16V6zM0 62h28v28H0zM6 68v16h16V68z"/><rect x="11" y="11" width="6" height="6"/><rect x="73" y="11" width="6" height="6"/><rect x="11" y="73" width="6" height="6"/><rect x="34" y="4" width="6" height="6"/><rect x="46" y="10" width="6" height="12"/><rect x="34" y="34" width="12" height="6"/><rect x="52" y="34" width="6" height="18"/><rect x="66" y="40" width="12" height="6"/><rect x="34" y="52" width="6" height="12"/><rect x="46" y="58" width="12" height="6"/><rect x="66" y="58" width="18" height="6"/><rect x="40" y="72" width="12" height="6"/><rect x="62" y="74" width="6" height="12"/><rect x="76" y="74" width="12" height="6"/></svg>
                    <span style="font-family:Fredoka,sans-serif;font-weight:700;font-size:13px;color:var(--navy)">CONTOH</span>
                </div>
            </div>
            <span class="sticker badge-pay">Bayar aman lewat Midtrans</span>
        </div>
    </div>
</section>

<section id="tiket" class="wrap search-wrap">
    <form class="hs search" method="GET" action="{{ route('home') }}#tiket">
        <div><label class="fl" for="tanggal">Tanggal kunjungan</label><input class="in" id="tanggal" name="tanggal" type="date" value="{{ $date }}" min="{{ today()->toDateString() }}" max="{{ now()->addYear()->toDateString() }}"></div>
        <div><label class="fl" for="jumlah">Jumlah tiket</label><input class="in" id="jumlah" name="jumlah" type="number" min="1" max="50" value="{{ $quantity }}"></div>
        <div><label class="fl" for="jenis">Jenis tiket</label>
            <select class="in" id="jenis" name="jenis">
                <option value="">Semua jenis</option>
                @foreach ($tickets as $t)
                    <option value="{{ $t->id }}" @selected($typeId === $t->id)>{{ $t->name }}</option>
                @endforeach
            </select></div>
        <button class="by" type="submit">Cari tiket</button>
    </form>
    <div class="quick">
        <span class="fl">Pilih cepat:</span>
        @foreach ($quick as $label => $d)
            <a class="sticker" style="font-size:16px;padding:6px 14px" href="{{ route('home', ['tanggal' => $d, 'jumlah' => $quantity, 'jenis' => $typeId]) }}#tiket">{{ $label }}</a>
        @endforeach
    </div>

    <h2 class="d" style="font-size:clamp(30px,4.4vw,50px);margin:56px 0 8px">Tiket untuk {{ $dateLabel }}</h2>
    <p style="margin:0 0 26px;font-size:18px;font-weight:600;color:var(--muted)">Kuota dihitung per tanggal. Total akhir dihitung ulang oleh sistem saat Anda memesan.</p>

    @if ($searchErrors->any())<p class="alert" role="alert">{{ $searchErrors->first() }} Hasil di bawah memakai tanggal besok.</p>@endif
    @if ($errors->any())<p class="alert" role="alert">Pesanan belum berhasil: {{ $errors->first() }}</p>@endif

    <div class="results">
        @forelse ($rows as $r)
            @php $t = $r['ticket']; @endphp
            <div class="tk {{ $r['state'] === 'full' ? 'tk-off' : '' }}">
                <div class="i">
                    <p class="d tk-name">{{ $t->name }}</p>
                    @if ($t->description)<p class="tk-desc">{{ $t->description }}</p>@endif
                    @if ($r['state'] === 'full')
                        <span class="s-bad">Kuota habis untuk tanggal ini.</span> <a href="#tanggal" style="font-weight:700">Pilih tanggal lain</a>
                    @elseif ($r['state'] === 'short')
                        <span class="s-bad">Sisa {{ $r['left'] }}, tidak cukup untuk {{ $quantity }} tiket.</span>
                    @elseif ($r['left'] === null)
                        <span class="s-ok">Tersedia</span>
                    @else
                        <span class="s-ok">Sisa {{ $r['left'] }} tiket</span>
                    @endif
                </div>
                <p class="pr">@rupiah($t->price)</p>
                @if ($r['state'] !== 'ok')
                    <span class="st off">Tidak tersedia</span>
                @elseif ($isCustomer)
                    <form method="POST" action="{{ route('customer.orders.store') }}">
                        @csrf
                        <input type="hidden" name="visit_date" value="{{ $date }}">
                        <input type="hidden" name="quantities[{{ $t->id }}]" value="{{ $quantity }}">
                        <button class="st" type="submit">Pesan {{ $quantity }} tiket</button>
                    </form>
                @elseif ($user)
                    <span class="st off">Akun admin tidak memesan</span>
                @else
                    <a class="st" href="{{ route('login') }}">Masuk untuk memesan</a>
                @endif
            </div>
        @empty
            <p class="empty">Belum ada tiket yang tersedia untuk pilihan ini.</p>
        @endforelse
    </div>
</section>

@if (count($attractions))
<section id="seru" class="wrap sec seru">
    <div>
        <h2 class="d h2">Main sampai lupa waktu.</h2>
        <p class="lead">Area bermain ramah anak dan satwa yang bisa dilihat dari dekat, untuk seluruh keluarga.</p>
    </div>
    <div class="pols">
        @foreach ($attractions as $a)
            <figure class="pol" style="margin:0">
                <div class="ph" style="background:{{ $tones[$a['tone'] ?? 'indigo'] ?? '#E5E8FA' }}">
                    @if (! empty($a['photo']))
                        <img src="{{ asset($a['photo']) }}" alt="{{ $a['title'] }}" loading="lazy">
                    @else
                        <span style="transform:scale(2.4)">@include('partials.landing-icon', ['name' => $a['icon'] ?? 'rainbow'])</span>
                    @endif
                </div>
                <figcaption><p class="cap">{{ $a['title'] }}</p><p class="t">{{ $a['text'] }}</p></figcaption>
            </figure>
        @endforeach
    </div>
</section>
@endif

<section id="ketentuan" class="wrap sec">
    <h2 class="d h2">Ketentuan kunjungan</h2>
    <p class="lead" style="max-width:640px">Baca sebentar sebelum memesan, supaya kunjungan Anda lancar.</p>
    @if ($info)
        <div class="terms-grid">
            @foreach ($info as [$label, $value])
                <div class="term"><h3>{{ $label }}</h3><p>{{ $value }}</p></div>
            @endforeach
        </div>
    @endif
    <ul class="rules">
        <li>Tiket berlaku untuk tanggal kunjungan yang Anda pilih saat memesan.</li>
        <li>E-ticket terbit setelah pembayaran terverifikasi. Tunjukkan QR-nya di gerbang.</li>
        <li>Kuota tertahan selama pesanan menunggu pembayaran, jadi segera selesaikan pembayaran.</li>
        <li>Paket sekolah dibayar setelah pengajuan disetujui admin, dengan jumlah peserta minimal sesuai paket.</li>
    </ul>
</section>

<section id="sekolah" class="school">
    <svg class="wave" aria-hidden="true" viewBox="0 0 1280 60" preserveAspectRatio="none"><path d="M0 0H1280V20Q1200 60 1120 20T960 20 800 20 640 20 480 20 320 20 160 20 0 20Z" fill="#FFF9E8"/></svg>
    <div class="wrap">
        <h2 class="d h2" style="max-width:760px">Study tour yang bikin murid betah.</h2>
        <p class="lead">Ajukan dulu, admin yang meninjau, dan Anda baru membayar setelah disetujui.</p>
        <div class="steps3">
            <div><p class="big">1</p><h3>Ajukan</h3><p>Isi data sekolah, tanggal, dan jumlah peserta.</p></div>
            <div><p class="big">2</p><h3>Ditinjau admin</h3><p>Disetujui, atau ditolak dengan alasan yang jelas.</p></div>
            <div><p class="big">3</p><h3>Bayar dan masuk</h3><p>Pembayaran online, e-ticket terbit otomatis.</p></div>
        </div>

        @if ($packages->isNotEmpty())
            <div class="pk-grid">
                @foreach ($packages as $p)
                    @php $facilities = array_slice(array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $p->facilities)))), 0, 4); @endphp
                    <article class="pk">
                        <h3>{{ $p->name }}</h3>
                        @if ($p->description)<p style="margin:0;color:var(--muted)">{{ \Illuminate\Support\Str::limit($p->description, 110) }}</p>@endif
                        <p class="pp">@rupiah($p->price_per_person) <span>per peserta</span></p>
                        <p style="margin:0;font-weight:800;color:var(--green)">Minimal {{ $p->min_participants }} peserta</p>
                        @if ($facilities)<ul>@foreach ($facilities as $f)<li>{{ $f }}</li>@endforeach</ul>@endif
                        @if ($isCustomer)
                            <a class="by" href="{{ route('customer.applications.create', ['paket' => $p->id]) }}">Ajukan paket ini</a>
                        @elseif (! $user)
                            <a class="by" href="{{ route('login') }}">Masuk untuk mengajukan</a>
                        @endif
                    </article>
                @endforeach
            </div>
        @elseif ($schoolUrl)
            <p class="lead" style="margin-bottom:24px">Daftar paket sekolah segera tersedia.</p>
        @endif

        @if ($schoolUrl && $packages->isEmpty())
            <a href="{{ $schoolUrl }}" class="by">{{ $user ? 'Ajukan paket sekolah' : 'Masuk untuk mengajukan' }}</a>
        @endif
    </div>
</section>

<section id="bayar" class="pay">
    <div class="wrap pay-grid">
        <div>
            <h2 class="d h2" style="font-size:clamp(34px,4.6vw,56px)">Bayar pakai apa saja.</h2>
            <p style="margin:14px 0 0;font-weight:700;color:var(--navy)">Diproses aman oleh Midtrans. Metode pembayaran mengikuti yang aktif di akun taman.</p>
        </div>
        <div class="stickers">@foreach ($methods as $m)<span class="sticker">{{ $m }}</span>@endforeach</div>
    </div>
</section>

<section id="cara" class="wrap sec">
    <h2 class="d h2" style="font-size:clamp(32px,4.6vw,56px)">Empat langkah, langsung masuk.</h2>
    <div class="steps4">
        <div><p class="big">1</p><h3>Cari tiket</h3><p>Pilih tanggal dan jumlah.</p></div>
        <div><p class="big">2</p><h3>Bayar online</h3><p>Pilih metode favorit.</p></div>
        <div><p class="big">3</p><h3>Terima e-ticket</h3><p>Terbit setelah lunas.</p></div>
        <div><p class="big">4</p><h3>Tunjukkan QR</h3><p>Pindai di gerbang.</p></div>
    </div>
</section>

<section id="lokasi" class="wrap sec loc">
    <div>
        <h2 class="d h2">Di mana sih?</h2>
        <p class="addr">{{ config('park.address') }}</p>
        @if (config('park.travel_info'))<p style="margin:-10px 0 20px;color:var(--muted)">{{ config('park.travel_info') }}</p>@endif
        @if ($mapsUrlOk)<a href="{{ $mapsUrl }}" target="_blank" rel="noopener" class="bn">Buka petunjuk arah</a>@endif
    </div>
    <div class="hs map">
        @if ($embedOk)
            <iframe src="{{ $embed }}" title="Peta lokasi {{ config('park.name') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
        @else
            <svg aria-hidden="true" viewBox="0 0 600 380" preserveAspectRatio="xMidYMid slice" style="position:absolute;inset:0;width:100%;height:100%"><path d="M0 260 Q150 210 300 240 T600 200" stroke="#fff" stroke-width="20" fill="none"/><path d="M150 0 Q190 180 250 380" stroke="#fff" stroke-width="14" fill="none"/><path d="M430 0 Q390 160 460 380" stroke="#fff" stroke-width="10" fill="none"/><ellipse cx="90" cy="80" rx="70" ry="36" fill="#BFE3C6"/><ellipse cx="510" cy="300" rx="80" ry="38" fill="#BFE3C6"/><path d="M330 120C318 120 308 130 308 142c0 16 22 36 22 36s22-20 22-36c0-12-10-22-22-22z" fill="#EF4444" stroke="#1A1F8C" stroke-width="3"/><circle cx="330" cy="142" r="8" fill="#fff"/></svg>
        @endif
    </div>
</section>

<section id="tanya" class="wrap sec faq-wrap">
    <div>
        <h2 class="d h2">Tanya jawab.</h2>
        @if ($wa || $email)
            <p class="lead" style="margin-bottom:20px">Belum ketemu jawabannya? Hubungi kami.</p>
            @if ($wa)<a class="by" href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener" style="font-size:18px">Chat WhatsApp</a>@endif
            @if ($email)<p style="margin:16px 0 0;color:var(--muted)">Atau email: <a href="mailto:{{ $email }}">{{ $email }}</a></p>@endif
        @endif
    </div>
    <div class="fqs">
        @foreach (config('park.faqs') as [$q, $a])
            <details class="fq"><summary>{{ $q }}</summary><p>{{ $a }}</p></details>
        @endforeach
    </div>
</section>
</main>

<footer class="foot">
    <svg class="wave" aria-hidden="true" viewBox="0 0 1280 70" preserveAspectRatio="none" style="height:70px"><path d="M0 0H1280V40L1100 10 900 46 700 12 480 44 260 10 0 40Z" fill="#FFF9E8"/></svg>
    <div class="wrap">
        <p class="wm">{{ config('park.name') }}</p>
        <div class="foot-grid">
            <div><b>Alamat</b><p>{{ config('park.address') }}</p></div>
            <div>
                <b>Kontak</b>
                @if ($wa)<p><a href="https://wa.me/{{ $wa }}" target="_blank" rel="noopener">WhatsApp</a></p>@endif
                @if ($email)<p><a href="mailto:{{ $email }}">{{ $email }}</a></p>@endif
                @if ($ig)<p><a href="https://instagram.com/{{ $ig }}" target="_blank" rel="noopener">Instagram {{ '@'.$ig }}</a></p>@endif
                @if (! $wa && ! $email && ! $ig)<p>Hubungi pengelola di lokasi.</p>@endif
            </div>
            <div><b>Pembayaran</b><p>{{ $methods->implode(', ') }}. Diproses oleh Midtrans.</p></div>
        </div>
        <p class="foot-bar">© {{ now()->year }} {{ config('park.name') }}. Seluruh hak dilindungi.</p>
    </div>
</footer>

<div class="cta-bar"><a class="by" href="#tiket">Cari tiket</a></div>
@endsection
