<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang Belanja - ShopEase</title>
</head>
<body>
    <h1>Keranjang Belanja</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    @if ($items->isEmpty())
        <p>Keranjang masih kosong.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
                <tr>
                    <th>Produk</th>
                    <th>Harga Satuan</th>
                    <th>Jumlah</th>
                    <th>Subtotal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    @php
                        $product = $item->product;
                        $isUnavailable = ! $product || $product->trashed();
                        $subtotal = $isUnavailable ? 0 : (float) $product->harga * (int) $item->jumlah;
                    @endphp
                    <tr>
                        <td>
                            @if ($isUnavailable)
                                <span>Produk tidak tersedia / sudah dihapus</span>
                            @else
                                {{ $product->nama_produk }} (Stok: {{ $product->stok }})
                            @endif
                        </td>
                        <td>
                            Rp {{ number_format($isUnavailable ? 0 : (float) $product->harga, 0, ',', '.') }}
                        </td>
                        <td>
                            @if (! $isUnavailable)
                                <form action="{{ route('cart.update', $item) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="jumlah" value="{{ $item->jumlah }}" min="1" max="{{ $product->stok }}">
                                    <button type="submit">Ubah</button>
                                </form>
                            @else
                                {{ $item->jumlah }}
                            @endif
                        </td>
                        <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                        <td>
                            <form action="{{ route('cart.destroy', $item) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p><strong>Total Belanja: Rp {{ number_format($totalBelanja, 0, ',', '.') }}</strong></p>

        @if (\Illuminate\Support\Facades\Route::has('checkout.show'))
            <a href="{{ route('checkout.show') }}">Lanjut ke Checkout</a>
        @endif
    @endif

    <p><a href="{{ route('catalog.index') }}">Kembali ke Katalog</a></p>
</body>
</html>