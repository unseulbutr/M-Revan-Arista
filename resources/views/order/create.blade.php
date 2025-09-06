@extends('welcome')

@section('container')
<h2>Buat Pesanan</h2>

<form action="{{ route('orders.store') }}" method="POST" id="orderForm">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="customer_name" class="form-label">Nama Pelanggan</label>
                <input type="text" class="form-control" id="customer_name" name="customer_name" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="table_number" class="form-label">Nomor Meja</label>
                <input type="number" class="form-control" id="table_number" name="table_number" required>
            </div>
        </div>
    </div>

    <h4>Pilih Menu</h4>
    <div id="menuItems">
        <div class="menu-item row mb-3">
            <div class="col-md-6">
                <select class="form-control menu-select" name="menus[0][menu_id]" required>
                    <option value="">Pilih Menu</option>
                    @foreach($menus as $menu)
                    <option value="{{ $menu->id }}" data-price="{{ $menu->price }}">{{ $menu->name }} - Rp {{ number_format($menu->price, 0, ',', '.') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <input type="number" class="form-control quantity" name="menus[0][quantity]" min="1" value="1" required>
            </div>
            <div class="col-md-2">
                <button type="button" class="btn btn-danger remove-item">Hapus</button>
            </div>
        </div>
    </div>

    <button type="button" class="btn btn-secondary mb-3" id="addItem">Tambah Item</button>

    <div class="mb-3">
        <h4>Total: Rp <span id="totalPrice">0</span></h4>
    </div>

    <button type="submit" class="btn btn-primary">Buat Pesanan</button>
    <a href="{{ route('orders.index') }}" class="btn btn-secondary">Kembali</a>
</form>

<script>
let itemCount = 1;

document.getElementById('addItem').addEventListener('click', function() {
    const menuItems = document.getElementById('menuItems');
    const newItem = document.querySelector('.menu-item').cloneNode(true);
    const selects = newItem.querySelectorAll('select, input');
    selects.forEach(select => {
        select.name = select.name.replace(/\[\d+\]/, '[' + itemCount + ']');
        if (select.tagName === 'SELECT') select.selectedIndex = 0;
        if (select.classList.contains('quantity')) select.value = 1;
    });
    menuItems.appendChild(newItem);
    itemCount++;
    updateTotal();
});

document.addEventListener('change', function(e) {
    if (e.target.classList.contains('menu-select') || e.target.classList.contains('quantity')) {
        updateTotal();
    }
});

document.addEventListener('click', function(e) {
    if (e.target.classList.contains('remove-item')) {
        if (document.querySelectorAll('.menu-item').length > 1) {
            e.target.closest('.menu-item').remove();
            updateTotal();
        }
    }
});

function updateTotal() {
    let total = 0;
    document.querySelectorAll('.menu-item').forEach(item => {
        const select = item.querySelector('.menu-select');
        const quantity = parseInt(item.querySelector('.quantity').value) || 0;
        const price = parseFloat(select.options[select.selectedIndex]?.getAttribute('data-price')) || 0;
        total += price * quantity;
    });
    document.getElementById('totalPrice').textContent = total.toLocaleString('id-ID');
}
</script>
@endsection
