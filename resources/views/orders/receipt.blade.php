@extends('layouts.app')

@section('title', 'Struk - '.$order->kode)

@section('content')

<div class="wrap page-heading">

    <h1>Struk Transaksi</h1>

    <p>

        Kode :

        {{ $order->kode }}

        &middot;

        {{ $order->created_at->format('d M Y H:i') }}

    </p>

</div>

<div class="wrap" style="max-width:650px;">

    <div class="receipt-card">

        {{-- STATUS PESANAN --}}

        @if($order->status=='menunggu')

            <div class="pos-alert-warning">

                <h3>🟡 Pesanan Sedang Diproses</h3>

                <p>

                    Terima kasih telah melakukan pemesanan.

                    Pesanan Anda berhasil diterima dan saat ini

                    sedang menunggu diproses oleh barista.

                </p>

            </div>

        @elseif($order->status=='diproses')

            <div class="pos-alert-info">

                <h3>🟠 Pesanan Sedang Dibuat</h3>

                <p>

                    Barista sedang menyiapkan pesanan Anda.

                    Mohon menunggu sebentar.

                </p>

            </div>

        @elseif($order->status=='siap')

            <div class="pos-alert-success">

                <h3>🟢 Pesanan Siap Diambil</h3>

                <p>

                    Pesanan Anda telah selesai dibuat.

                    Silakan menuju kasir untuk mengambil pesanan.

                </p>

            </div>

        @elseif($order->status=='selesai')

            <div class="pos-alert-success">

                <h3>✅ Pesanan Selesai</h3>

                <p>

                    Terima kasih telah berbelanja di

                    Borcelle Coffee Shop.

                </p>

            </div>

        @endif


        <hr>

        <p>

            <strong>Kasir :</strong>

            {{ $order->kasir->fullname }}

        </p>

        <p>

            <strong>Pelanggan :</strong>

            {{ $order->customer->nama ?? 'Umum' }}

        </p>

        <p>

            <strong>Tipe Pesanan :</strong>

            {{ $order->tipe_pesanan=='dine_in' ? 'Dine In' : 'Take Away' }}

        </p>

        @if($order->tipe_pesanan=='dine_in')

            <p>

                <strong>Nomor Meja :</strong>

                {{ $order->nomor_meja }}

            </p>

        @endif

        <p>

            <strong>Metode Pembayaran :</strong>

            {{ strtoupper($order->metode_bayar) }}

        </p>

        <hr>

        <table class="admin-table">

            <thead>

                <tr>

                    <th>Item</th>

                    <th>Qty</th>

                    <th>Subtotal</th>

                </tr>

            </thead>

            <tbody>

                @foreach($order->items as $item)

                    <tr>

                        <td>

                            {{ $item->nama_menu }}

                            @foreach($item->addons ?? [] as $addon)

                                <br>

                                <small>

                                    + {{ $addon['nama'] }}

                                </small>

                            @endforeach

                        </td>

                        <td>

                            {{ $item->qty }}

                        </td>

                        <td>

                            Rp {{ number_format($item->subtotal(),0,',','.') }}

                        </td>

                    </tr>

                @endforeach

            </tbody>

        </table>

        <div class="cart-summary" style="margin-top:20px;">

            <div class="summary-row">

                <span>Subtotal</span>

                <span>

                    Rp {{ number_format($order->subtotal,0,',','.') }}

                </span>

            </div>

            <div class="summary-row">

                <span>Pajak</span>

                <span>

                    Rp {{ number_format($order->pajak,0,',','.') }}

                </span>

            </div>

            <div class="summary-row total-row">

                <span>Total</span>

                <span>

                    Rp {{ number_format($order->total,0,',','.') }}

                </span>

            </div>

        </div>

        <div style="margin-top:25px;display:flex;gap:15px;flex-wrap:wrap;">

            <a

                href="{{ route('orders.history') }}"

                class="hero-cta"

            >

                Riwayat Pesanan

            </a>

            <a

                href="{{ route('menu.index') }}"

                class="hero-cta"

            >

                Pesan Lagi

            </a>

        </div>

    </div>

</div>

@endsection