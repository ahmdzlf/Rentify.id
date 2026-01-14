@extends('layouts.admin')

@section('title', 'Edit Kamar - Admin Rentify.id')
@section('page-title', 'Edit Kamar')

@section('content')
<form action="{{ route('admin.kost.update', $kost->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    
    <div class="form-grid">
        <!-- Informasi Dasar -->
        <div class="form-section">
            <h3>Informasi Dasar</h3>
            
            <div class="form-group">
                <label for="nama_kost">Nama Kost <span class="required">*</span></label>
                <input type="text" id="nama_kost" name="nama_kost" value="{{ old('nama_kost', $kost->nama_kost) }}" required>
            </div>

            <div class="form-group">
                <label for="alamat">Alamat Lengkap <span class="required">*</span></label>
                <textarea id="alamat" name="alamat" rows="3" required>{{ old('alamat', $kost->alamat) }}</textarea>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label for="jenis">Jenis Kost <span class="required">*</span></label>
                    <select id="jenis" name="jenis" required>
                        <option value="">Pilih Jenis</option>
                        <option value="putra" {{ old('jenis', $kost->jenis) === 'putra' ? 'selected' : '' }}>Putra</option>
                        <option value="putri" {{ old('jenis', $kost->jenis) === 'putri' ? 'selected' : '' }}>Putri</option>
                        <option value="campur" {{ old('jenis', $kost->jenis) === 'campur' ? 'selected' : '' }}>Campur</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="status">Status <span class="required">*</span></label>
                    <select id="status" name="status" required>
                        <option value="tersedia" {{ old('status', $kost->status) === 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                        <option value="penuh" {{ old('status', $kost->status) === 'penuh' ? 'selected' : '' }}>Penuh</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Detail Kamar -->
        <div class="form-section">
            <h3>Detail Kamar</h3>

            <div class="form-row">
                <div class="form-group">
                    <label for="jumlah_kamar">Jumlah Kamar <span class="required">*</span></label>
                    <input type="number" id="jumlah_kamar" name="jumlah_kamar" value="{{ old('jumlah_kamar', $kost->jumlah_kamar) }}" min="1" required>
                </div>

                <div class="form-group">
                    <label for="ukuran_kamar">Ukuran Kamar <span class="required">*</span></label>
                    <input type="text" id="ukuran_kamar" name="ukuran_kamar" value="{{ old('ukuran_kamar', $kost->ukuran_kamar) }}" placeholder="contoh: 3x4 M" required>
                </div>
            </div>

            <div class="form-group">
                <label for="harga_per_bulan">Harga per Bulan (Rp) <span class="required">*</span></label>
                <input type="number" id="harga_per_bulan" name="harga_per_bulan" value="{{ old('harga_per_bulan', $kost->harga_per_bulan) }}" min="0" required>
            </div>

            <div class="form-group">
                <label for="fasilitas">Fasilitas <span class="required">*</span></label>
                <textarea id="fasilitas" name="fasilitas" rows="3" placeholder="contoh: AC, WiFi, Kamar Mandi Dalam, Parkir, Laundry" required>{{ old('fasilitas', $kost->fasilitas) }}</textarea>
            </div>

            <div class="form-group">
                <label for="peraturan">Peraturan</label>
                <textarea id="peraturan" name="peraturan" rows="3" placeholder="contoh: Tidak Bawa Hewan, Jam Malam 23.00">{{ old('peraturan', $kost->peraturan) }}</textarea>
            </div>
        </div>

        <!-- Kontak -->
        <div class="form-section">
            <h3>Informasi Kontak</h3>

            <div class="form-group">
                <label for="kontak_nama">Nama Pemilik/PIC <span class="required">*</span></label>
                <input type="text" id="kontak_nama" name="kontak_nama" value="{{ old('kontak_nama', $kost->kontak_nama) }}" required>
            </div>

            <div class="form-group">
                <label for="kontak_telepon">Nomor Telepon <span class="required">*</span></label>
                <input type="text" id="kontak_telepon" name="kontak_telepon" value="{{ old('kontak_telepon', $kost->kontak_telepon) }}" placeholder="contoh: 0812-3456-7890" required>
            </div>
        </div>

        <!-- Foto Existing -->
        @if($kost->photos->count() > 0)
            <div class="form-section">
                <h3>Foto Kost Saat Ini</h3>
                
                <div class="existing-photos">
                    @foreach($kost->photos as $photo)
                        <div class="photo-item">
                            <img src="{{ asset('storage/' . $photo->photo_path) }}" alt="Foto Kost">
                            @if($photo->is_primary)
                                <span class="primary-badge">Foto Utama</span>
                            @endif
                            <form action="{{ route('admin.kost.photo.delete', $photo->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus foto ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn-delete-photo">Hapus</button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif

        <!-- Upload Foto Baru -->
        <div class="form-section">
            <h3>Tambah Foto Baru</h3>
            
            <div class="form-group">
                <label for="photos">Upload Foto Tambahan (Maksimal 5 foto)</label>
                <input type="file" id="photos" name="photos[]" multiple accept="image/*" onchange="previewImages(event)">
                <small>Format: JPG, PNG. Maksimal 2MB per foto.</small>
            </div>

            <div id="imagePreview" class="image-preview"></div>
        </div>
    </div>

    <div class="form-actions">
        <a href="{{ route('admin.kost.index') }}" class="btn-cancel">Batal</a>
        <button type="submit" class="btn-submit">Update Kamar</button>
    </div>
</form>

@push('styles')
<style>
    .form-grid {
        display: flex;
        flex-direction: column;
        gap: 30px;
    }

    .form-section {
        background: #f9f9f9;
        padding: 25px;
        border-radius: 8px;
    }

    .form-section h3 {
        font-size: 20px;
        color: #333;
        margin-bottom: 20px;
        padding-bottom: 10px;
        border-bottom: 2px solid #5c6f8c;
    }

    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
    }

    .form-group {
        margin-bottom: 20px;
    }

    .form-group label {
        display: block;
        margin-bottom: 8px;
        color: #333;
        font-weight: 500;
    }

    .required {
        color: #f44336;
    }

    .form-group input,
    .form-group select,
    .form-group textarea {
        width: 100%;
        padding: 12px;
        border: 1px solid #ddd;
        border-radius: 5px;
        font-size: 15px;
        font-family: inherit;
    }

    .form-group textarea {
        resize: vertical;
    }

    .form-group input:focus,
    .form-group select:focus,
    .form-group textarea:focus {
        outline: none;
        border-color: #2196F3;
    }

    .form-group small {
        display: block;
        margin-top: 5px;
        color: #666;
        font-size: 13px;
    }

    .existing-photos {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 20px;
    }

    .photo-item {
        position: relative;
        border-radius: 8px;
        overflow: hidden;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }

    .photo-item img {
        width: 100%;
        height: 200px;
        object-fit: cover;
    }

    .primary-badge {
        position: absolute;
        top: 10px;
        left: 10px;
        background: #4CAF50;
        color: white;
        padding: 5px 10px;
        border-radius: 5px;
        font-size: 12px;
    }

    .btn-delete-photo {
        position: absolute;
        bottom: 10px;
        right: 10px;
        background: #f44336;
        color: white;
        border: none;
        padding: 8px 15px;
        border-radius: 5px;
        cursor: pointer;
        font-size: 13px;
        transition: background 0.3s;
    }

    .btn-delete-photo:hover {
        background: #d32f2f;
    }

    .image-preview {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
        gap: 15px;
        margin-top: 15px;
    }

    .preview-item {
        position: relative;
        width: 100%;
        height: 150px;
        border-radius: 5px;
        overflow: hidden;
    }

    .preview-item img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .form-actions {
        display: flex;
        gap: 15px;
        justify-content: flex-end;
        margin-top: 30px;
        padding-top: 20px;
        border-top: 1px solid #ddd;
    }

    .btn-cancel {
        padding: 12px 30px;
        background: #999;
        color: white;
        text-decoration: none;
        border-radius: 5px;
        transition: background 0.3s;
    }

    .btn-cancel:hover {
        background: #777;
    }

    .btn-submit {
        padding: 12px 30px;
        background: #2196F3;
        color: white;
        border: none;
        border-radius: 5px;
        font-size: 16px;
        cursor: pointer;
        transition: background 0.3s;
    }

    .btn-submit:hover {
        background: #1976D2;
    }

    @media (max-width: 768px) {
        .form-row {
            grid-template-columns: 1fr;
        }
    }
</style>
@endpush

@push('scripts')
<script>
    function previewImages(event) {
        const preview = document.getElementById('imagePreview');
        preview.innerHTML = '';
        
        const files = event.target.files;
        
        if (files.length > 5) {
            alert('Maksimal 5 foto!');
            event.target.value = '';
            return;
        }
        
        for (let i = 0; i < files.length; i++) {
            const file = files[i];
            
            if (file.size > 2048000) {
                alert('Ukuran file ' + file.name + ' terlalu besar! Maksimal 2MB');
                continue;
            }
            
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const div = document.createElement('div');
                div.className = 'preview-item';
                
                const img = document.createElement('img');
                img.src = e.target.result;
                
                div.appendChild(img);
                preview.appendChild(div);
            }
            
            reader.readAsDataURL(file);
        }
    }
</script>
@endpush
@endsection