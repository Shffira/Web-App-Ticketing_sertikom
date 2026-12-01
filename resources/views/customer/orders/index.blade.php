@extends('layouts.dashboard')

@section('title', 'Riwayat pesanan - The Nice Park Rumpin')

@section('content')

<div class="max-w-5xl" data-vs-switch="orders">

    <h1 class="font-display text-3xl font-semibold text-navy">Riwayat pesanan</h1>

    @if ($orders->count())
        {{-- Tombol pergantian tampilan --}}
        <div class="mt-5 flex flex-wrap gap-2">
            <button type="button"
                data-vs-toggle="table"
                class="rounded-xl bg-navy px-4 py-2 font-bold text-white">
                Tabel
            </button>

            <button type="button"
                data-vs-toggle="cards"
                class="rounded-xl border border-slate-200 bg-white px-4 py-2 font-bold text-slate-700 hover:bg-slate-50">
                Kartu besar
            </button>
        </div>

        {{-- Tampilan tabel --}}
        <div data-view="table" class="mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white p-6">
            <table class="w-full text-left text-sm">
                <thead class="text-slate-500">
                    <tr>
                        <th class="py-2 pr-3 font-semibold">Kode</th>
                        <th class="py-2 pr-3 font-semibold">Isi pesanan</th>
                        <th class="py-2 pr-3 font-semibold">Kunjungan</th>
                        <th class="py-2 pr-3 font-semibold">Total</th>
                        <th class="py-2 pr-3 font-semibold">Status</th>
                        <th class="py-2 font-semibold"><span class="sr-only">Tindakan</span></th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-slate-100">
                    @foreach ($orders as $o)
                        <tr>
                            <td class="py-3 pr-3 font-bold">{{ $o->order_code }}</td>
                            <td class="py-3 pr-3">
                                {{ $o->items->map(fn ($i) => $i->quantity.' x '.$i->itemName())->join(', ') }}
                            </td>
                            <td class="py-3 pr-3">{{ $o->visit_date->translatedFormat('j M Y') }}</td>
                            <td class="py-3 pr-3">@rupiah($o->total_amount)</td>
                            <td class="py-3 pr-3">
                                <x-badge :label="$o->statusLabel()" :tone="$o->statusTone()" />
                            </td>
                            <td class="py-3 whitespace-nowrap">
                                <a href="{{ route('customer.orders.show', $o) }}"
                                    class="font-bold text-navy underline underline-offset-2">
                                    {{ $o->isPending() ? 'Bayar' : 'Detail' }}
                                </a>

                                @if ($o->eTicket)
                                    <a href="{{ route('customer.etickets.show', $o->eTicket) }}"
                                        class="ml-3 font-bold text-leaf underline underline-offset-2">
                                        E-ticket
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="mt-4">{{ $orders->links() }}</div>
        </div>

        {{-- Tampilan kartu --}}
        <div data-view="cards" class="mt-6 hidden space-y-4">
            @foreach ($orders as $o)
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <p class="text-sm text-slate-500">Kode pesanan</p>
                            <h2 class="mt-1 font-bold text-navy">{{ $o->order_code }}</h2>
                        </div>

                        <x-badge :label="$o->statusLabel()" :tone="$o->statusTone()" />
                    </div>

                    <div class="mt-4 space-y-2 text-sm text-slate-700">
                        <p>
                            <span class="font-semibold">Isi pesanan:</span>
                            {{ $o->items->map(fn ($i) => $i->quantity.' x '.$i->itemName())->join(', ') }}
                        </p>

                        <p>
                            <span class="font-semibold">Tanggal kunjungan:</span>
                            {{ $o->visit_date->translatedFormat('j M Y') }}
                        </p>

                        <p>
                            <span class="font-semibold">Total:</span>
                            @rupiah($o->total_amount)
                        </p>
                    </div>

                    <div class="mt-5 flex flex-wrap gap-3">
                        <a href="{{ route('customer.orders.show', $o) }}"
                            class="rounded-xl bg-navy px-4 py-2 font-bold text-white">
                            {{ $o->isPending() ? 'Bayar' : 'Detail pesanan' }}
                        </a>

                        @if ($o->eTicket)
                            <a href="{{ route('customer.etickets.show', $o->eTicket) }}"
                                class="rounded-xl border border-leaf px-4 py-2 font-bold text-leaf">
                                E-ticket
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach

            <div>{{ $orders->links() }}</div>
        </div>

    @else
        <div class="mt-6 rounded-2xl border border-dashed border-slate-300 bg-white p-8 text-center text-slate-500">
            Anda belum punya pesanan.
        </div>
    @endif

</div>
@endsection
