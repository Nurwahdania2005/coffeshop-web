@extends('layouts.app')

@section('title','Dashboard Admin')

@section('content')

<div class="wrap">

    <div class="page-heading">
        <h1>Dashboard Admin</h1>
        <p>Monitoring aktivitas Borcelle Coffee Shop.</p>
    </div>

    {{-- CARD --}}
    <div class="dashboard-cards">

        <div class="dashboard-card">
            <span>Pendapatan Hari Ini</span>

            <h2>
                Rp {{ number_format($pendapatanHariIni,0,',','.') }}
            </h2>
        </div>

        <div class="dashboard-card">
            <span>Transaksi Hari Ini</span>

            <h2>
                {{ $transaksiHariIni }}
            </h2>
        </div>

        <div class="dashboard-card">
            <span>Order Aktif</span>

            <h2>
                {{ $orderAktif }}
            </h2>
        </div>

        <div class="dashboard-card">
            <span>Menu Terjual</span>

            <h2>
                {{ $menuTerjual }}
            </h2>
        </div>

    </div>


    {{-- STATUS ORDER --}}

    <div class="dashboard-section">

        <h2>Status Pesanan</h2>

        <div class="status-grid">

            <div class="status-box warning">

                <h3>{{ $status['menunggu'] }}</h3>

                <p>Menunggu</p>

            </div>

            <div class="status-box info">

                <h3>{{ $status['diproses'] }}</h3>

                <p>Diproses</p>

            </div>

            <div class="status-box success">

                <h3>{{ $status['siap'] }}</h3>

                <p>Siap</p>

            </div>

            <div class="status-box done">

                <h3>{{ $status['selesai'] }}</h3>

                <p>Selesai</p>

            </div>

        </div>

    </div>


    {{-- TOP MENU --}}

    <div class="dashboard-section">

        <h2>Top 5 Menu Terlaris</h2>

        <table class="admin-table">

            <thead>

                <tr>

                    <th>No</th>

                    <th>Menu</th>

                    <th>Total Terjual</th>

                </tr>

            </thead>

            <tbody>

                @forelse($topMenu as $menu)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>{{ $menu->nama_menu }}</td>

                        <td>{{ $menu->total }}</td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="3">

                            Belum ada data.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    <div style="margin-top:30px;">

        <a

            href="{{ route('orders.index') }}"

            class="hero-cta"

        >

            Lihat Antrian Pesanan

        </a>

    </div>

</div>

@endsection