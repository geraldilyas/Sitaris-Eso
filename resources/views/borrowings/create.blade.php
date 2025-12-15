@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Ajukan Peminjaman Barang</h1>
    <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">
        <i class="fas fa-arrow-left me-2"></i>Kembali
    </a>
</div>

<!-- Info Template Surat -->
<div class="alert alert-info">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <i class="fas fa-info-circle me-2"></i>
            <strong>Download template surat peminjaman terlebih dahulu!</strong>
            <p class="mb-0 mt-1">Edit template dengan data Anda, lalu upload file yang sudah diedit.</p>
        </div>
        <a href="{{ route('template.download') }}" class="btn btn-success">
            <i class="fas fa-download me-2"></i>Download Template Surat
        </a>
    </div>
</div>

<form method="POST" action="{{ route('borrowings.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="item_id" class="form-label">Pilih Barang <span class="text-danger">*</span></label>
                <select class="form-select" id="item_id" name="item_id" required>
                    <option value="">Pilih Barang</option>
                    @foreach($items as $item)
                    <option value="{{ $item->id }}" {{ old('item_id') == $item->id ? 'selected' : '' }}>
                        {{ $item->name }} - Rp {{ number_format($item->price, 0, ',', '.') }} (Stok: {{ $item->quantity }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="name" name="name" value="{{ old('name', auth()->user()->name) }}" required>
            </div>

            <div class="mb-3">
                <label for="npm" class="form-label">NPM <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="npm" name="npm" value="{{ old('npm', auth()->user()->npm) }}" required>
            </div>

            <div class="mb-3">
                <label for="phone" class="form-label">No. Telepon <span class="text-danger">*</span></label>
                <input type="tel" class="form-control" id="phone" name="phone" value="{{ old('phone', auth()->user()->phone) }}" required>
            </div>
        </div>

        <div class="col-md-6">
            <div class="mb-3">
                <label for="institution" class="form-label">Institusi <span class="text-danger">*</span></label>
                <input type="text" class="form-control" id="institution" name="institution" value="{{ old('institution', auth()->user()->institution) }}" required>
            </div>

            <div class="mb-3">
                <label for="borrow_date" class="form-label">Tanggal Pinjam <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="borrow_date" name="borrow_date" value="{{ old('borrow_date') }}" min="{{ date('Y-m-d') }}" required>
            </div>

            <div class="mb-3">
                <label for="return_date" class="form-label">Tanggal Kembali <span class="text-danger">*</span></label>
                <input type="date" class="form-control" id="return_date" name="return_date" value="{{ old('return_date') }}" required>
            </div>
        </div>
    </div>

    <!-- Upload Dokumen Section -->
    <div class="row mt-4">
        <div class="col-12">
            <h5 class="border-bottom pb-2 mb-3">
                <i class="fas fa-file-upload me-2"></i>Upload Dokumen
            </h5>
        </div>
        
        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <i class="fas fa-id-card me-2"></i>KTM
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="ktm_file" class="form-label">Upload KTM <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="ktm_file" name="ktm_file" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="form-text text-muted">Format: PDF, JPG, JPEG, PNG (Maks. 2MB)</small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header bg-success text-white">
                    <i class="fas fa-file-contract me-2"></i>Surat Peminjaman
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="borrow_letter_file" class="form-label">Upload Surat Peminjaman <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="borrow_letter_file" name="borrow_letter_file" accept=".pdf,.doc,.docx" required>
                        <small class="form-text text-muted">
                            Format: PDF, DOC, DOCX (Maks. 2MB)<br>
                            <a href="{{ route('template.download') }}" class="text-success">
                                <i class="fas fa-download me-1"></i>Download Template
                            </a>
                        </small>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100">
                <div class="card-header bg-info text-white">
                    <i class="fas fa-receipt me-2"></i>Bukti Pembayaran
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <label for="payment_proof_file" class="form-label">Upload Bukti Pembayaran <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" id="payment_proof_file" name="payment_proof_file" accept=".pdf,.jpg,.jpeg,.png" required>
                        <small class="form-text text-muted">Format: PDF, JPG, JPEG, PNG (Maks. 2MB)</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-12">
            <div class="alert alert-warning">
                <i class="fas fa-exclamation-triangle me-2"></i>
                <strong>Pastikan semua data dan dokumen sudah lengkap sebelum mengajukan peminjaman.</strong>
                <ul class="mb-0 mt-2">
                    <li>Download dan edit template surat peminjaman</li>
                    <li>Upload KTM yang masih berlaku</li>
                    <li>Upload surat peminjaman yang sudah diedit</li>
                    <li>Upload bukti pembayaran</li>
                </ul>
            </div>
        </div>
    </div>

    <div class="row mt-3">
        <div class="col-12">
            <button type="submit" class="btn btn-primary btn-lg">
                <i class="fas fa-paper-plane me-2"></i>Ajukan Peminjaman
            </button>
            <a href="{{ route('borrowings.index') }}" class="btn btn-secondary">
                <i class="fas fa-times me-2"></i>Batal
            </a>
        </div>
    </div>
</form>

<script>
    // Set min date for return date based on borrow date
    document.getElementById('borrow_date').addEventListener('change', function() {
        const borrowDate = this.value;
        const returnDateInput = document.getElementById('return_date');
        returnDateInput.min = borrowDate;
        
        if (returnDateInput.value && returnDateInput.value < borrowDate) {
            returnDateInput.value = '';
        }
    });
</script>

<style>
.card {
    transition: transform 0.2s;
}
.card:hover {
    transform: translateY(-2px);
}
</style>
@endsection