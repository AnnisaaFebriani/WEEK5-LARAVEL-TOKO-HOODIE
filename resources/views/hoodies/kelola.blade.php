<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Kelola Produk</title>
    <link rel="icon" href="{{ asset('img/logo.jpg') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<main>
    <header class="atas">
        <b>Toko Hoodie.</b>
        <div>
            <a href="{{ route('hoodies.index') }}">Produk</a>
            <a href="{{ route('hoodies.kelola') }}" class="aktif">Kelola</a>
        </div>
    </header>

    <div class="bar" style="display: flex; justify-content: space-between; align-items: center; margin: 20px 0;">
        <h1>Kelola produk</h1>
        <a class="btn" href="{{ route('hoodies.create') }}">Tambah produk</a>
    </div>

    <div class="tabel-container" style="max-width: 1000px; margin: 0 auto; padding: 0;">
        <h4  style="color: #354653; margin-top:5px;"> Total produk : {{ $hoodies->count() }}</h4>
        <table class="tabel" style="margin: 0 auto; border-collapse: collapse; width: 100%;">
            <tr>
                <th>Foto</th><th>Nama</th><th>Harga</th>
                <th>Ukuran</th><th>Stok</th><th>Aksi</th>
            </tr>
            @forelse($hoodies as $h)
            <tr>
                <td>
                    @if($h->foto)
                        <img src="{{ asset('storage/' . $h->foto) }}" alt="{{ $h->nama }}" style="max-width: 100px; max-height: 100px;">
                    @else
                        Belum ada foto
                    @endif
                </td>
                <td>{{ $h->nama }}</td>
                <td>Rp {{ number_format($h->harga, 0, ',', '.') }}</td>
                <td>{{ $h->ukuran }}</td>
                <td>{{ $h->stok }}</td>
                <td>
                    <div class="aksi" style="display: flex; gap: 8px; justify-content: center;">
                        <a class="btn" href="{{ route('hoodies.edit', $h) }}">Edit</a>
                        <form action="{{ route('hoodies.destroy', $h) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn hapus" onclick="return confirm('Hapus?')">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="6">Belum ada produk.</td></tr>
            @endforelse
        </table>
    </div>
</main>
</body>
</html>