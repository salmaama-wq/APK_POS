<!-- memanggil file app.blade.php -->
@extends('layouts.app')

<!-- mengirimkan nilai ke title untuk ditampilkan -->
@section('title', 'Login')

<!-- batas awal isi konten -->
@section('content')

@include('layouts.navbar')

<div class="text-center">
    <h1>
        Ringkasan Hari Ini 
        <small class="text-muted">
            ({{  $tanggalHariIni->translatedFormat('1, d F Y') }})
        </small>
    </h1>
    <div class="row">
        @can('viewAny', App\Models\User::class)
        <div class="col-md-12">
            <h1>Today's Sales</h1>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                total nilai penjualan hari ini
            </div>
            <div class="card-body">
                <h5 class="card-tittle">Rp {{ number_format($ringkasan['total_penjualan']) }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-6">
        <div class="card">
            <div class="card-header">
                jumlah transaksi hari ini
            </div>
            <div class="card-body">
                <h5 class="card-tittle">{{ $ringkasan['total_penjualan'] }}</h5>
            </div>
        </div>
    </div>
    </div>
    <div class="row">
    <div class="col-md-12">
    <h1>Cash & Payment Status</h1>
    </div>
    <div class="col-md-6">
    <div class="card">
            <div class="card-header">
                total pembayaran tunai
            </div>
            <div class="card-body">
                <h5 class="card-tittle">Rp {{ number_format($ringkasan['total_cash']) }}</h5>
            </div>
        </div>
    </div>
    <div class="col-md-6">
    <div class="card">
            <div class="card-header">
                total nilai pembayaran non tunai
            </div>
            <div class="card-body">
                <h5 class="card-tittle">Rp {{ number_format($ringkasan['total_non_tunai']) }}</h5>
            </div>
        </div>
    </div>
    </div>
    @endcan
    <div class="row">
    <div class="col-md-12">
    <h1>Critical Inventory Status</h1>
    </div>
    <div class="col-md-6">
    <h3>Daftar produk stok rendah</h3>
    <table class="table">
    <thead>
    <tr>
        <th scope="col">#</th>
        <th scope="col">nama</th>
        <th scope="col">stok</th>
    </tr>
    </thead>
    <tbody>
        @forelse ($produkStokRendah as $index => $produk)
    <tr>
        <td>{{ $produkStokRendah->firstItem() + $index }}</td>
        <td>{{ $produk->nama }}</td>
        <td>{{ $produk->stok }}</td>
    </tr>
    @empty
    <tr>
        <td colspan="3" class="text-muted text-center">
            seluruh produk berada dalam kondisi stok aman.
        </td>
    </tr>
    @endforelse
    </tbody>
</table>
    </div>
    <div class="col-md-6">
    <h3>Produk habis stok</h3>
    <table class="table">
        <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">nama</th>
                <th scope="col">stok</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produkStokHabis as $index => $produk)
            <tr>
                <td>{{ $produkStokHabis->firstItem() + $index }}</td>
                <td>{{ $produk->nama }}</td>
                <td>{{ $produk->stok }}</td>
            </tr>
            @empty
            <tr>
                <td cosplan="3" class="text-muted text-center">
                    seluruh produk ada dalam stok aman
                </td>
            </tr>
            @endforelse
            <tbody>
            </table>
            {{  $produkStokHabis->links() }}
    </div>
    </div>
    <div class="row">
    <div class="col-md-12">
        <h1>Best Seller Products</h1>
    </div>
    <div class="col-md-12">
    </div>
    <div class="col-md-12">
    <table class="table">
        <thead>
            <tr>
                <th scope="col">Nama</th>
                <th scope="col">Stok</th>
                <th scope="col">Unit Terjual</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($produkTerlaris as $produk)
                <tr>
                    <td>{{ $produk->nama }}</td>
                    <td>{{ $produk->stok }}</td>
                    <td>{{ $produk->total_terjual }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-muted text-center">
                        Seluruh produk berada dalam kondisi stok aman.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
</div>
</div>

<!-- batas akhir isi konten -->
@endsection