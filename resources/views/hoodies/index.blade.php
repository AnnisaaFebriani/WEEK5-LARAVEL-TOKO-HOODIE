<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Toko Hoodie</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('img/logo.jpg') }}" style="border-radius: 50%">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
<main>

    <header class="atas">
        <b> Toko Hoodie.</b>
        <div>
            <a href="#produk">Produk</a>
            <a href="{{ route('hoodies.kelola') }}">Kelola</a>
        </div>
    </header>

    <section class="hero">
        <div>
            <h1>Koleksi streetwear harian</h1>
            <p>Bahan tebal, potongan santai, dan nyaman dipakai seharian.</p>
            <a class="btn lihat" href="#produk">Lihat produk</a>
        </div>
        <div class="model">
                <img src="{{ asset('img/hoodieindex.jpg') }}" alt="utama">
        </div>
    </section>

    <section class="blok">
        <div>
            <h2>Desain Simpel</h2>
            <p>Warna yang gampang dipadukan.</p>
        </div>
        <div class="gelap">
            <h2>Ukuran Lengkap</h2>
            <p>Dari S sampai XL.</p>
        </div>
    </section>

    <h2 class="judul" id="produk">Produk</h2>
    <div class="grid">
        @forelse($hoodies as $h)
        <div class="card">
            @if($h->foto)
                <img src="{{ asset('storage/' . $h->foto) }}" alt="{{ $h->nama }}">
            @else
                <div class="kosong">Belum ada foto</div>
            @endif
            <h3>{{ $h->nama }}</h3>
            <p class="harga">Rp. {{ number_format($h->harga, 0, ',', '.') }}</p>
            <p>Ukuran <b>{{ $h->ukuran }}</b>, Stok <b>{{ $h->stok }}</b></p>        
            </form>
        </div>
        @empty
            <p>Belum ada produk.</p>
        @endforelse
    </div>
    <div class="footer">
        <p>&copy; 2026 Toko Hoodie. All rights reserved.</p>
    </div>
</main>
</body>
</html>

