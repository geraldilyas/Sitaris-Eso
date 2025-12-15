@extends('layouts.app')

@section('title', 'Daftar Inventaris')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Daftar Inventaris Tersedia</h1>
    @if(auth()->user()->role === 'admin')
    <a href="{{ route('items.index') }}" class="btn btn-primary">
        <i class="fas fa-cog me-2"></i>Kelola Inventaris
    </a>
    @endif
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="row">
    @forelse($items as $item)
    <div class="col-md-4 mb-4">
        <div class="card h-100 shadow-sm">
            <!-- Gambar Barang -->
            <div class="card-img-top" style="height: 200px; overflow: hidden; background: #f8f9fa;">
                <img src="{{ $item->image_url }}" 
                     class="w-100 h-100"
                     alt="{{ $item->name }}"
                     style="object-fit: cover;"
                     onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}'">
            </div>
            
            <div class="card-body d-flex flex-column">
                <h5 class="card-title">{{ $item->name }}</h5>
                
                @if($item->description)
                <p class="card-text text-muted small">
                    {{ Str::limit($item->description, 100) }}
                </p>
                @endif
                
                <div class="mt-auto">
                    <div class="row mb-2">
                        <div class="col-6">
                            <small class="text-muted">Harga:</small>
                            <div class="fw-bold text-primary">Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Stok:</small>
                            <div class="fw-bold">{{ $item->available_quantity }}</div>
                        </div>
                    </div>
                    
                    <div class="row mb-3">
                        <div class="col-6">
                            <small class="text-muted">Kondisi:</small>
                            <div>
                                @if($item->condition == 'baik')
                                <span class="badge bg-success">Baik</span>
                                @elseif($item->condition == 'rusak_ringan')
                                <span class="badge bg-warning">Rusak Ringan</span>
                                @else
                                <span class="badge bg-danger">Rusak Berat</span>
                                @endif
                            </div>
                        </div>
                        <div class="col-6">
                            <small class="text-muted">Status:</small>
                            <div>
                                @if($item->status == 'tersedia')
                                <span class="badge bg-success">Tersedia</span>
                                @else
                                <span class="badge bg-danger">Tidak Tersedia</span>
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <!-- Tombol untuk Admin vs User -->
                    @if(auth()->user()->role === 'admin')
                    <!-- Admin: Tombol Edit dan Kelola -->
                    <div class="btn-group w-100" role="group">
                        <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-1"></i>Edit
                        </a>
                        <a href="{{ route('items.index') }}" class="btn btn-info">
                            <i class="fas fa-cog me-1"></i>Kelola
                        </a>
                    </div>
                    @else
                    <!-- User: Tombol Pinjam -->
                    @if($item->status == 'tersedia' && $item->available_quantity > 0)
                    <a href="{{ route('borrowings.create') }}?item_id={{ $item->id }}" class="btn btn-primary w-100">
                        <i class="fas fa-handshake me-2"></i>Pinjam
                    </a>
                    @else
                    <button class="btn btn-secondary w-100" disabled>
                        <i class="fas fa-times me-2"></i>Tidak Tersedia
                    </button>
                    @endif
                    @endif
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12">
        <div class="alert alert-info text-center">
            <i class="fas fa-info-circle me-2"></i>
            Tidak ada inventaris yang tersedia saat ini.
        </div>
    </div>
    @endforelse
</div>
@endsection