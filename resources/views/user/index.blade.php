@extends('layouts.app')

@section('content')
    <!-- Profil Section -->
    <section id="profil">
        <div class="profil-container">
            <div class="profil-image">
                <!-- Placeholder for Store Image, maybe a nice architectural or building material image -->
                <img src="https://images.unsplash.com/photo-1541888086225-ee5e93df1a17?auto=format&fit=crop&q=80&w=800" alt="Karya Indah Jaya">
            </div>
            <div class="profil-content">
                <h1>Pusat Material <span>Berkualitas</span> Untuk Bangunan Anda</h1>
                <p>
                    <strong>Karya Indah Jaya</strong> adalah toko bahan bangunan terlengkap dan terpercaya yang siap memenuhi segala kebutuhan konstruksi dan renovasi Anda. Kami menyediakan berbagai macam material berkualitas tinggi dengan harga yang kompetitif.
                </p>
                <p>
                    Komitmen kami adalah memberikan pelayanan terbaik, pengiriman yang cepat, dan produk yang terjamin mutunya untuk mewujudkan bangunan impian Anda.
                </p>
                <a href="#produk" class="btn btn-orange">
                    Lihat Produk Kami <i class="fas fa-arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- Produk Section -->
    <section id="produk">
        <h2 class="section-title">Katalog <span>Produk</span></h2>
        
        <div class="grid-container">
            @forelse ($barangs as $barang)
                <div class="product-card">
                    <div class="img-wrapper">
                        @if($barang->gambar)
                            <img src="{{ asset('storage/' . $barang->gambar) }}" alt="{{ $barang->nama_barang }}">
                        @else
                            Gambar
                        @endif
                    </div>
                    <h3>{{ $barang->nama_barang }}</h3>
                    <p class="price">Rp. {{ number_format($barang->harga_barang, 0, ',', '.') }} <span>/ {{ $barang->satuan }}</span></p>
                    
                    @php
                        $waMessage = "Halo Karya Indah Jaya, saya ingin memesan barang berikut:%0A%0ABarang: {$barang->nama_barang}%0AHarga: Rp. " . number_format($barang->harga_barang, 0, ',', '.') . " / {$barang->satuan}%0A%0AMohon info ketersediaannya.";
                    @endphp

                    <a href="https://wa.me/087872928553?text={{ $waMessage }}" target="_blank" class="btn btn-orange" style="width: 100%; justify-content: center;">
                        <i class="fab fa-whatsapp"></i> Pesan Barang
                    </a>
                </div>
            @empty
                <div style="grid-column: 1 / -1; text-align: center; color: var(--text-light);">
                    <p>Belum ada produk yang tersedia saat ini.</p>
                </div>
            @endforelse
        </div>
    </section>
@endsection
