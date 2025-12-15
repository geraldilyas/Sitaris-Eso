@extends('layouts.app')

@section('title', 'Edit Item Inventaris')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Edit Item: {{ $item->name }}</h1>
    <div>
        <a href="{{ route('items.public') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali ke Daftar
        </a>
        <a href="{{ route('items.index') }}" class="btn btn-info">
            <i class="fas fa-list me-2"></i>Kelola Inventaris
        </a>
    </div>
</div>

<form method="POST" action="{{ route('items.update', $item->id) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $item->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Harga <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="price" name="price" value="{{ old('price', $item->price) }}" min="0" required>
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Jumlah Stok <span class="text-danger">*</span></label>
                <input type="number" class="form-control" id="quantity" name="quantity" value="{{ old('quantity', $item->quantity) }}" min="0" required>
            </div>

            <div class="mb-3">
                <label for="condition" class="form-label">Kondisi <span class="text-danger">*</span></label>
                <select class="form-select" id="condition" name="condition" required>
                    <option value="">Pilih Kondisi</option>
                    <option value="baik" {{ old('condition', $item->condition) == 'baik' ? 'selected' : '' }}>Baik</option>
                    <option value="rusak_ringan" {{ old('condition', $item->condition) == 'rusak_ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                    <option value="rusak_berat" {{ old('condition', $item->condition) == 'rusak_berat' ? 'selected' : '' }}>Rusak Berat</option>
                </select>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                <select class="form-select" id="status" name="status" required>
                    <option value="">Pilih Status</option>
                    <option value="tersedia" {{ old('status', $item->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                    <option value="tidak_tersedia" {{ old('status', $item->status) == 'tidak_tersedia' ? 'selected' : '' }}>Tidak Tersedia</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Gambar Barang</label>
                
                <!-- Gambar Saat Ini -->
                @if($item->image)
                <div class="mb-2">
                    <p class="text-muted mb-1">Gambar saat ini:</p>
                    <img src="{{ $item->image_url }}" 
                         alt="{{ $item->name }}" 
                         style="max-width: 200px;" 
                         class="img-thumbnail"
                         onerror="this.src='{{ asset('images/no-image.png') }}'">
                </div>
                @endif
                
                <input type="file" class="form-control" id="image" name="image" accept="image/*" onchange="previewImage(this)">
                <small class="form-text text-muted">Biarkan kosong jika tidak ingin mengubah gambar</small>
                
                <!-- Preview Gambar Baru -->
                <div class="mt-2">
                    <img id="imagePreview" src="#" alt="Preview" style="max-width: 200px; display: none;" class="img-thumbnail">
                </div>
            </div>

            <div class="mb-3">
                <label for="description" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="description" name="description" rows="4" placeholder="Deskripsi barang...">{{ old('description', $item->description) }}</textarea>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <button type="submit" class="btn btn-primary">
                <i class="fas fa-save me-2"></i>Update Item
            </button>
            <a href="{{ route('items.public') }}" class="btn btn-secondary">
                <i class="fas fa-times me-2"></i>Batal
            </a>
        </div>
    </div>
</form>

<script>
function previewImage(input) {
    const preview = document.getElementById('imagePreview');
    const file = input.files[0];
    
    if (file) {
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            preview.style.display = 'block';
        }
        
        reader.readAsDataURL(file);
    } else {
        preview.style.display = 'none';
    }
}
</script>
@endsection