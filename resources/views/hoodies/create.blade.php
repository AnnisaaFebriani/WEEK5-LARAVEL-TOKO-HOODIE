<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Tambah Hoodie</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<main class="form">
    <h1 style="text-align: center">Tambah Produk</h1>
    @foreach($errors->all() as $error)
        <p class="error">{{ $error }}</p>
    @endforeach

    <form action="{{ route('hoodies.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        Nama: <input type="text" name="nama" value="{{ old('nama') }}" required>
        Ukuran:<select name="ukuran" required>
                @foreach(['S', 'M', 'L', 'XL'] as $u)
                    <option value="{{ $u }}" @selected(old('ukuran') == $u)>{{ $u }}</option>
                @endforeach
            </select>
        Harga: <input type="number" name="harga" value="{{ old('harga') }}" required>
        Stok: <input type="number" name="stok" value="{{ old('stok') }}" required>
        Foto: <input type="file" name="foto" accept="image/*">
        <button class="btn">Simpan</button>
        <a href="{{ route('hoodies.kelola') }}" class="btn hapus">Batal</a>
    </form>
</main>
</body>
</html>