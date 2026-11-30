@extends('layouts.dashboard')

@section('title', 'E-ticket '.$eticket->ticket_code)

@section('content')
<div class="mx-auto max-w-md">
    <a href="{{ route('customer.etickets.index') }}" class="text-sm font-bold text-navy underline underline-offset-2 print:hidden">Kembali</a>

    <article class="mt-3 overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-lg">
        <header class="flex items-center gap-4 bg-sun-soft p-5">
            <img src="{{ asset('images/logo.png') }}" alt="The Nice Park Rumpin" class="h-20 w-20 rounded-xl bg-white p-1">
            <div>
                <p class="font-display text-xl font-semibold text-navy">E-ticket</p>
                <p class="text-sm text-slate-600">The Nice Park Rumpin</p>
            </div>
        </header>

        <div class="flex flex-col items-center border-y-2 border-dashed border-slate-300 p-6">
            <div id="qr" class="rounded-xl bg-white p-2" aria-label="Kode QR {{ $eticket->ticket_code }}"></div>
            <p class="mt-3 font-display text-2xl font-semibold tracking-wide text-navy">{{ $eticket->ticket_code }}</p>
        </div>

        <dl class="space-y-3 p-6 text-sm">
            <div><dt class="text-slate-500">Atas nama</dt><dd class="font-bold">{{ $eticket->order->user->name }}</dd></div>
            <div><dt class="text-slate-500">Tanggal kunjungan</dt><dd class="font-bold">{{ $eticket->order->visit_date->translatedFormat('l, j F Y') }}</dd></div>
            <div><dt class="text-slate-500">Isi tiket</dt><dd class="font-bold">{{ $eticket->order->items->map(fn ($i) => $i->quantity.' x '.$i->itemName())->join(', ') }}</dd></div>
            <div><dt class="text-slate-500">Kode pesanan</dt><dd class="font-bold">{{ $eticket->order->order_code }}</dd></div>
            <div><dt class="text-slate-500">Terbit</dt><dd class="font-bold">{{ $eticket->issued_at->translatedFormat('j M Y, H:i') }}</dd></div>
        </dl>
    </article>

    <button onclick="window.print()" class="mt-4 w-full rounded-xl bg-navy px-6 py-3 font-display text-lg font-semibold text-white hover:bg-navy-dark print:hidden">Cetak e-ticket</button>
</div>
@endsection

@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
    new QRCode(document.getElementById('qr'), { text: @json($eticket->ticket_code), width: 190, height: 190 });
</script>
@endpush
