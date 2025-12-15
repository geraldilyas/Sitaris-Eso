@extends('layouts.app')

@section('title', 'Tambah Item Inventaris')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Tambah Item Inventaris</h1>
    <a href="{{ route('items.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<!-- PASTIKAN ada enctype="multipart/form-data" -->
<form method="POST" action="{{ route('items.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="name" class="form-label">Nama Barang</label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
            </div>

            <div class="mb-3">
                <label for="price" class="form-label">Harga</label>
                <input type="number" class="form-control" id="price" name="price" value="{{ old('price') }}" min="0" required>
            </div>

            <div class="mb-3">
                <label for="quantity" class="form-label">Jumlah Stok</label>
                <input type="number" class="form-control" id="quantity" name="quantity" value="{{ old('quantity') }}" min="1" required>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label for="condition" class="form-label">Kondisi</label>
                <select class="form-select" id="condition" name="condition" required>
                    <option value="">Pilih Kondisi</option>
                    <option value="baik">Baik</option>
                    <option value="rusak_ringan">Rusak Ringan</option>
                    <option value="rusak_berat">Rusak Berat</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="">Pilih Status</option>
                    <option value="tersedia">Tersedia</option>
                    <option value="tidak_tersedia">Tidak Tersedia</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="image" class="form-label">Gambar Barang</label>
                <input type="file" class="form-control" id="image" name="image" accept="image/*">
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea class="form-control" id="description" name="description" rows="3">{{ old('description') }}</textarea>
    </div>

    <button type="submit" class="btn btn-primary">Simpan</button>
    <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
</form>
@endsection