@extends('welcome')
@section('container')
<h2>Daftar Pesanan</h2>

<main>
    <section>
        @foreach ($orders as $order)
            <div class="card mb-3">
                <div class="card-body">
                    <h5 class="card-title">Pesanan #{{ $order->id }}</h5>
                    <p>Nama Pelanggan: {{ $order->customer_name }}</p>
                    <p>Nomor Meja: {{ $order->table_number }}</p>
                    <p>Total Harga: Rp {{ number_format($order->total_price, 2, ',', '.') }}</p>
                    <a href="{{ route('orders.print', $order->id) }}" class="btn btn-primary">Cetak Struk</a>
                    <form action="{{ route('orders.destroy', $order->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus pesanan ini?')">Hapus Pesanan</button>
                    </form>
                </div>
            </div>
        @endforeach
    </section>
</main>
@endsection
