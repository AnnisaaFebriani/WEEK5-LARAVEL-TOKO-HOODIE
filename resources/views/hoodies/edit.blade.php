<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Edit Hoodie</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<main class="form">
        <h1 style="text-align: center">Edit Produk</h1>
        @foreach($errors->all() as $error)
            <p class="error">{{ $error }}</p>
        @endforeach

        <form action="{{ route('hoodies.update', $hoodie) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            Nama: <input type="text" name="nama" value="{{ old('nama', $hoodie->nama) }}" required>
            Ukuran:
            <select name="ukuran" required>
                @foreach(['S', 'M', 'L', 'XL'] as $u)
                    <option value="{{ $u }}" @selected(old('ukuran', $hoodie->ukuran) == $u)>{{ $u }}</option>
                @endforeach
            </select>
            Harga: <input type="number" name="harga" value="{{ old('harga', $hoodie->harga) }}" required>
            Stok: <input type="number" name="stok" value="{{ old('stok', $hoodie->stok) }}" required>
            Foto baru (opsional): <input type="file" name="foto" accept="image/*">
            <button class="btn">Update</button>
            <a class="btn hapus" href="{{ route('hoodies.kelola') }}">Batal</a>
        </form>
</main>
</body>
</html>