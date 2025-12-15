@extends('layouts.app')

@section('title', 'Kelola Inventaris')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Kelola Inventaris</h1>
    <a href="{{ route('items.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Tambah Item
    </a>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Gambar</th>
                <th>Nama Barang</th>
                <th>Harga</th>
                <th>Stok</th>
                <th>Kondisi</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($items as $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>
                    <div style="width: 60px; height: 60px; overflow: hidden; border-radius: 8px; background: #f8f9fa;">
                        <img src="{{ $item->image_url }}" 
                             alt="{{ $item->name }}"
                             style="width: 100%; height: 100%; object-fit: cover;"
                             onerror="this.onerror=null; this.src='{{ asset('images/no-image.png') }}'">
                    </div>
                </td>
                <td>
                    <strong>{{ $item->name }}</strong>
                    @if($item->description)
                    <br>
                    <small class="text-muted">{{ Str::limit($item->description, 50) }}</small>
                    @endif
                </td>
                <td>Rp {{ number_format($item->price, 0, ',', '.') }}</td>
                <td>{{ $item->quantity }}</td>
                <td>
                    @if($item->condition == 'baik')
                    <span class="badge bg-success">Baik</span>
                    @elseif($item->condition == 'rusak_ringan')
                    <span class="badge bg-warning">Rusak Ringan</span>
                    @else
                    <span class="badge bg-danger">Rusak Berat</span>
                    @endif
                </td>
                <td>
                    @if($item->status == 'tersedia')
                    <span class="badge bg-success">Tersedia</span>
                    @else
                    <span class="badge bg-danger">Tidak Tersedia</span>
                    @endif
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <a href="{{ route('items.edit', $item->id) }}" class="btn btn-warning btn-sm">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('items.destroy', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus item ini?')">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Belum ada data inventaris.
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection