@extends('layouts.dashboard')

@section('title', 'E-ticket saya - The Nice Park Rumpin')

@section('content')

<div class="max-w-5xl">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="font-display text-3xl font-semibold text-navy">E-ticket saya</h1>
        @if ($etickets->isNotEmpty())<x-view-switcher name="etickets" default="large" />@endif
    </div>

    @if ($etickets->isEmpty())
        <p class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">Belum ada e-ticket. E-ticket terbit setelah pembayaran terverifikasi.</p>
    @else
        <div class="vs mt-6" data-vs-target="etickets" data-view="large">
            <div class="vs-items">
                @foreach ($etickets as $t)
                    @php $summary = $t->order->items->map(fn ($i) => $i->quantity.' x '.$i->itemName())->join(', '); @endphp
                    <article class="vs-item">
                        <p class="vs-code">{{ $t->ticket_code }}</p>
                        <p class="vs-title">{{ $summary }}</p>
                        <p class="vs-meta">Kunjungan {{ $t->order->visit_date->translatedFormat('j F Y') }}</p>
                        <div class="vs-act"><a class="vs-btn" href="{{ route('customer.etickets.show', $t) }}">Buka e-ticket</a></div>
                    </article>
                @endforeach
            </div>

            <div class="vs-table">
                <table class="w-full text-left text-sm">
                    <thead class="text-slate-500"><tr>
                        <th class="py-2 pr-3 font-semibold">Kode e-ticket</th>
                        <th class="py-2 pr-3 font-semibold">Isi tiket</th>
                        <th class="py-2 pr-3 font-semibold">Kunjungan</th>
                        <th class="py-2 pr-3 font-semibold">Kode pesanan</th>
                        <th class="py-2 font-semibold"><span class="sr-only">Tindakan</span></th>
                    </tr></thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($etickets as $t)
                            <tr>
                                <td class="py-3 pr-3 font-bold">{{ $t->ticket_code }}</td>
                                <td class="py-3 pr-3">{{ $t->order->items->map(fn ($i) => $i->quantity.' x '.$i->itemName())->join(', ') }}</td>
                                <td class="py-3 pr-3">{{ $t->order->visit_date->translatedFormat('j M Y') }}</td>
                                <td class="py-3 pr-3">{{ $t->order->order_code }}</td>
                                <td class="py-3"><a href="{{ route('customer.etickets.show', $t) }}" class="font-bold text-navy underline underline-offset-2">Buka e-ticket</a></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif

    <div class="mt-4">{{ $etickets->links() }}</div>
</div>
@endsection
