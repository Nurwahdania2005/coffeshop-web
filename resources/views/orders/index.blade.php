@extends('layouts.app')

@section('title','Antrian Pesanan')

@section('content')

<div class="wrap">

    <div class="page-heading">
        <h1>Antrian Pesanan</h1>
        <p>Kelola pesanan yang sedang berjalan.</p>
    </div>

    @if(session('status'))
        <div class="pos-alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if($orders->isEmpty())

        <div class="empty-menu">
            <h2>Tidak ada pesanan.</h2>
            <p>Semua pesanan sudah selesai.</p>
        </div>

    @else

        <div class="order-grid">

            @foreach($orders as $order)

                <div class="order-card">

                    <div class="order-header">

                        <div>

                            <h3>{{ $order->kode }}</h3>

                            <small>

                                {{ $order->created_at->format('d/m/Y H:i') }}

                            </small>

                        </div>

                        <span class="status-badge status-{{ $order->status }}">

                            {{ strtoupper(str_replace('_',' ',$order->status)) }}

                        </span>

                    </div>

                    <hr>

                    <p>

                        <strong>Customer :</strong>

                        {{ $order->customer->nama ?? 'Guest' }}

                    </p>

                    <p>

                        <strong>Kasir :</strong>

                        {{ $order->kasir->fullname }}

                    </p>

                    <p>

                        <strong>Tipe :</strong>

                        {{ $order->tipe_pesanan=='dine_in' ? 'Dine In' : 'Take Away' }}

                    </p>

                    @if($order->tipe_pesanan=='dine_in')

                        <p>

                            <strong>Meja :</strong>

                            {{ $order->nomor_meja }}

                        </p>

                    @endif

                    <hr>

                    <strong>Pesanan</strong>

                    <ul class="order-items">

                        @foreach($order->items as $item)

                            <li>

                                {{ $item->qty }} x {{ $item->nama_menu }}

                                @if(!empty($item->addons))

                                    <ul>

                                        @foreach($item->addons as $addon)

                                            <li>

                                                + {{ $addon['nama'] }}

                                            </li>

                                        @endforeach

                                    </ul>

                                @endif

                            </li>

                        @endforeach

                    </ul>

                    <div class="order-footer">

                        <strong>

                            Rp {{ number_format($order->total,0,',','.') }}

                        </strong>

                        @if($order->status!='selesai')

                            <form

                                method="POST"

                                action="{{ route('orders.updateStatus',$order) }}"

                            >

                                @csrf

                                @method('PATCH')

                                <button

                                    class="process-btn"

                                    type="submit"

                                >

                                    @switch($order->status)

                                        @case('menunggu')

                                            Proses

                                            @break

                                        @case('diproses')

                                            Siap

                                            @break

                                        @case('siap')

                                            Selesaikan

                                            @break

                                    @endswitch

                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            @endforeach

        </div>

    @endif

</div>

@endsection