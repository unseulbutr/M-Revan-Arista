@extends('welcome')

@section('container')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>Daftar Menu</h2>
    <a href="{{ route('menus.create') }}" class="btn btn-primary">Tambah Menu</a>
</div>

<div class="row">
    @foreach($menus as $menu)
    <div class="col-md-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">{{ $menu->name }}</h5>
                <p class="card-text">{{ $menu->description }}</p>
                <p class="card-text"><strong>Kategori:</strong> {{ ucfirst($menu->category) }}</p>
                <p class="card-text"><strong>Harga:</strong> Rp {{ number_format($menu->price, 0, ',', '.') }}</p>
            </div>
            <div class="card-footer">
                <a href="{{ route('orders.create') }}" class="btn btn-success">Pesan</a>
                <a href="{{ route('menus.edit', $menu) }}" class="btn btn-warning">Edit</a>
                <form action="{{ route('menus.destroy', $menu) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" onclick="return confirm('Apakah Anda yakin?')">Hapus</button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection
