@extends('layouts.app')

@section('title', $kost->nama_kost . ' - Rentify.id')

@section('content')
<div class="container" style="margin-top: 50px;">
    <div class="detail-container">

        <!-- IMAGE GALLERY -->
        <div class="image-gallery">
            <div class="main-image">
                @if($kost->photos->count() > 0)
                    <img 
                        src="{{ asset('storage/' . $kost->photos->first()->photo_path) }}" 
                        alt="{{ $kost->nama_kost }}" 
                        id="mainImage">
                @else
                    <img 
                        src="https://via.placeholder.com/700x500?text=No+Image" 
                        alt="No Image" 
                        id="mainImage">
                @endif
            </div>

            @if($kost->photos->count() > 1)
                <div class="thumbnail-gallery">
                    @foreach($kost->photos->take(4) as $photo)
                        <img 
                            src="{{ asset('storage/' . $photo->photo_path) }}"
                            alt="{{ $kost->nama_kost }}"
                            class="thumbnail"
                            data-image="{{ asset('storage/' . $photo->photo_path) }}"
                            onclick="changeImage(this)">
                    @endforeach
                </div>
            @endif
        </div>

        <!-- DETAIL INFO -->
        <div class="detail-info">
            <h1 class="detail-title">{{ $kost->nama_kost }}</h1>

            <div class="info-row">
                <strong>Alamat:</strong> {{ $kost->alamat }}
            </div>

            <div class="info-row">
                <strong>Jenis:</strong>
                Kost {{ ucfirst($kost->jenis) }}
            </div>

            <div class="info-row">
                <strong>Kamar:</strong>
                {{ $kost->jumlah_kamar }} tersedia | Ukuran {{ $kost->ukuran_kamar }}
            </div>

            <div class="info-section">
                <strong>Fasilitas:</strong>
                <p>{{ $kost->fasilitas }}</p>
            </div>

            <div class="info-row">
                <strong>Harga:</strong>
                <span class="price">
                    Rp {{ number_format($kost->harga_per_bulan, 0, ',', '.') }} / Bulan
                </span>
            </div>

            @if($kost->peraturan)
                <div class="info-section">
                    <strong>Peraturan:</strong>
                    <p>{{ $kost->peraturan }}</p>
                </div>
            @endif

            <div class="info-section">
                <strong>Kontak:</strong>
                <p>
                    Bapak {{ $kost->kontak_nama }} – {{ $kost->kontak_telepon }}
                </p>
            </div>

            <a 
                href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $kost->kontak_telepon) }}?text=Halo, saya tertarik dengan {{ $kost->nama_kost }}" 
                target="_blank" 
                class="btn-contact">
                Pesan Sekarang
            </a>
        </div>

    </div>
</div>
@endsection


@push('styles')
<style>
.detail-container {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 50px;
    background: #fff;
    padding: 40px;
    border-radius: 10px;
    box-shadow: 0 2px 10px rgba(0,0,0,.1);
}

.main-image {
    height: 500px;
    overflow: hidden;
    border-radius: 10px;
}

.main-image img {
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.thumbnail-gallery {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 10px;
    margin-top: 15px;
}

.thumbnail {
    height: 100px;
    object-fit: cover;
    cursor: pointer;
    border-radius: 5px;
    transition: .3s;
}

.thumbnail:hover {
    transform: scale(1.05);
}

.thumbnail.active {
    border: 3px solid #2196F3;
}

.detail-title {
    font-size: 32px;
    margin-bottom: 20px;
}

.info-row {
    padding: 15px 0;
    border-bottom: 1px solid #eee;
}

.info-section {
    padding: 15px 0;
}

.price {
    font-size: 24px;
    font-weight: bold;
    color: #2196F3;
}

.btn-contact {
    display: block;
    margin-top: 30px;
    padding: 18px;
    background: #64B5F6;
    color: #fff;
    text-align: center;
    border-radius: 5px;
    font-size: 18px;
    font-weight: bold;
    text-decoration: none;
}

.btn-contact:hover {
    background: #42A5F5;
}

@media (max-width: 768px) {
    .detail-container {
        grid-template-columns: 1fr;
    }
}
</style>
@endpush


@push('scripts')
<script>
function changeImage(element) {
    const mainImage = document.getElementById('mainImage');
    mainImage.src = element.dataset.image;

    document.querySelectorAll('.thumbnail').forEach(img => {
        img.classList.remove('active');
    });

    element.classList.add('active');
}
</script>
@endpush
