@extends('layouts.app')

@section('title', 'Kelola Peminjaman')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        @if(auth()->user()->role === 'admin')
        Kelola Peminjaman
        @else
        Riwayat Peminjaman Saya
        @endif
    </h1>
    @if(!auth()->user()->isAdmin())
    <a href="{{ route('borrowings.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Ajukan Peminjaman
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

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                @if(auth()->user()->role === 'admin')
                <th>Peminjam</th>
                @endif
                <th>Barang</th>
                <th>Tanggal Pinjam</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($borrowings as $borrowing)
            <tr>
                <td>{{ $loop->iteration }}</td>
                @if(auth()->user()->role === 'admin')
                <td>
                    <strong>{{ $borrowing->name }}</strong><br>
                    <small class="text-muted">{{ $borrowing->npm }}</small><br>
                    <small class="text-muted">{{ $borrowing->institution }}</small>
                </td>
                @endif
                <td>{{ $borrowing->item_name }}</td>
                <td>{{ $borrowing->borrow_date->format('d/m/Y') }}</td>
                <td>{{ $borrowing->return_date->format('d/m/Y') }}</td>
                <td>
                    @if($borrowing->status == 'pending')
                    <span class="badge bg-warning">Menunggu</span>
                    @elseif($borrowing->status == 'approved')
                    <span class="badge bg-success">Disetujui</span>
                    @elseif($borrowing->status == 'rejected')
                    <span class="badge bg-danger">Ditolak</span>
                    @else
                    <span class="badge bg-info">Dikembalikan</span>
                    @endif
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <!-- Tombol Detail untuk Semua -->
                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal{{ $borrowing->id }}" title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                        </button>

                        @if(auth()->user()->role === 'admin')
                            @if($borrowing->status == 'pending')
                            <form action="{{ route('borrowings.approve', $borrowing->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success btn-sm" title="Setujui">
                                    <i class="fas fa-check"></i>
                                </button>
                            </form>
                            <button type="button" class="btn btn-danger btn-sm" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $borrowing->id }}" title="Tolak">
                                <i class="fas fa-times"></i>
                            </button>
                            @endif
                            
                            @if($borrowing->status == 'approved')
                            <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-secondary btn-sm" title="Tandai Dikembalikan">
                                    <i class="fas fa-undo"></i>
                                </button>
                            </form>
                            @endif
                        @else
                        <!-- Tombol Download Dokumen untuk User -->
                        <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#documentsModal{{ $borrowing->id }}" title="Download Dokumen">
                            <i class="fas fa-download"></i>
                        </button>
                        @endif
                    </div>

                    <!-- Modal Detail -->
                    <div class="modal fade" id="detailModal{{ $borrowing->id }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $borrowing->id }}" aria-hidden="true">
                        <div class="modal-dialog modal-lg">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="detailModalLabel{{ $borrowing->id }}">
                                        <i class="fas fa-file-alt me-2"></i>Detail Peminjaman
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <div class="row">
                                        <!-- Data Peminjam -->
                                        <div class="col-md-6">
                                            <h6 class="border-bottom pb-2 mb-3">Data Peminjam</h6>
                                            <div class="mb-3">
                                                <strong>Nama Lengkap:</strong><br>
                                                {{ $borrowing->name }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>NPM:</strong><br>
                                                {{ $borrowing->npm }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>No. Telepon:</strong><br>
                                                {{ $borrowing->phone }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>Institusi:</strong><br>
                                                {{ $borrowing->institution }}
                                            </div>
                                        </div>

                                        <!-- Data Peminjaman -->
                                        <div class="col-md-6">
                                            <h6 class="border-bottom pb-2 mb-3">Data Peminjaman</h6>
                                            <div class="mb-3">
                                                <strong>Barang:</strong><br>
                                                {{ $borrowing->item_name }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>Tanggal Pinjam:</strong><br>
                                                {{ $borrowing->borrow_date->format('d F Y') }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>Tanggal Kembali:</strong><br>
                                                {{ $borrowing->return_date->format('d F Y') }}
                                            </div>
                                            <div class="mb-3">
                                                <strong>Status:</strong><br>
                                                @if($borrowing->status == 'pending')
                                                <span class="badge bg-warning">Menunggu Persetujuan</span>
                                                @elseif($borrowing->status == 'approved')
                                                <span class="badge bg-success">Disetujui</span>
                                                @elseif($borrowing->status == 'rejected')
                                                <span class="badge bg-danger">Ditolak</span>
                                                @else
                                                <span class="badge bg-info">Dikembalikan</span>
                                                @endif
                                            </div>
                                            @if($borrowing->admin_notes)
                                            <div class="mb-3">
                                                <strong>Catatan Admin:</strong><br>
                                                <span class="text-danger">{{ $borrowing->admin_notes }}</span>
                                            </div>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Dokumen Upload (Hanya untuk Admin) -->
                                    @if(auth()->user()->role === 'admin')
                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <h6 class="border-bottom pb-2 mb-3">Dokumen Pendukung</h6>
                                            <div class="row">
                                                <div class="col-md-4 text-center">
                                                    <div class="card h-100">
                                                        <div class="card-body d-flex flex-column">
                                                            <i class="fas fa-id-card fa-2x text-primary mb-2"></i>
                                                            <h6>Kartu Tanda Mahasiswa</h6>
                                                            <p class="text-muted small">File KTM peminjam</p>
                                                            <div class="mt-auto">
                                                                <a href="{{ asset('storage/' . $borrowing->ktm_file) }}" 
                                                                   target="_blank" 
                                                                   class="btn btn-outline-primary btn-sm w-100">
                                                                    <i class="fas fa-download me-1"></i>Download KTM
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 text-center">
                                                    <div class="card h-100">
                                                        <div class="card-body d-flex flex-column">
                                                            <i class="fas fa-file-contract fa-2x text-success mb-2"></i>
                                                            <h6>Surat Peminjaman</h6>
                                                            <p class="text-muted small">Surat resmi peminjaman</p>
                                                            <div class="mt-auto">
                                                                <a href="{{ asset('storage/' . $borrowing->borrow_letter_file) }}" 
                                                                   target="_blank" 
                                                                   class="btn btn-outline-success btn-sm w-100">
                                                                    <i class="fas fa-download me-1"></i>Download Surat
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col-md-4 text-center">
                                                    <div class="card h-100">
                                                        <div class="card-body d-flex flex-column">
                                                            <i class="fas fa-receipt fa-2x text-info mb-2"></i>
                                                            <h6>Bukti Pembayaran</h6>
                                                            <p class="text-muted small">Bukti pembayaran sewa</p>
                                                            <div class="mt-auto">
                                                                <a href="{{ asset('storage/' . $borrowing->payment_proof_file) }}" 
                                                                   target="_blank" 
                                                                   class="btn btn-outline-info btn-sm w-100">
                                                                    <i class="fas fa-download me-1"></i>Download Bukti
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    @if(auth()->user()->role === 'admin' && $borrowing->status == 'pending')
                                    <form action="{{ route('borrowings.approve', $borrowing->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-success">
                                            <i class="fas fa-check me-1"></i>Setujui
                                        </button>
                                    </form>
                                    <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal{{ $borrowing->id }}">
                                        <i class="fas fa-times me-1"></i>Tolak
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Modal Dokumen untuk User -->
                    @if(!auth()->user()->isAdmin())
                    <div class="modal fade" id="documentsModal{{ $borrowing->id }}" tabindex="-1" aria-labelledby="documentsModalLabel{{ $borrowing->id }}" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title" id="documentsModalLabel{{ $borrowing->id }}">
                                        <i class="fas fa-file-download me-2"></i>Download Dokumen
                                    </h5>
                                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                </div>
                                <div class="modal-body">
                                    <p class="text-muted mb-4">Download dokumen pendukung peminjaman Anda:</p>
                                    
                                    <div class="row g-3">
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-id-card fa-2x text-primary mb-3"></i>
                                                    <h6>Kartu Tanda Mahasiswa</h6>
                                                    <p class="text-muted small mb-3">Dokumen KTM yang Anda upload</p>
                                                    <a href="{{ asset('storage/' . $borrowing->ktm_file) }}" 
                                                       target="_blank" 
                                                       class="btn btn-outline-primary w-100">
                                                        <i class="fas fa-download me-2"></i>Download KTM
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-file-contract fa-2x text-success mb-3"></i>
                                                    <h6>Surat Peminjaman</h6>
                                                    <p class="text-muted small mb-3">Surat resmi peminjaman</p>
                                                    <a href="{{ asset('storage/' . $borrowing->borrow_letter_file) }}" 
                                                       target="_blank" 
                                                       class="btn btn-outline-success w-100">
                                                        <i class="fas fa-download me-2"></i>Download Surat
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="col-12">
                                            <div class="card">
                                                <div class="card-body text-center">
                                                    <i class="fas fa-receipt fa-2x text-info mb-3"></i>
                                                    <h6>Bukti Pembayaran</h6>
                                                    <p class="text-muted small mb-3">Bukti pembayaran sewa</p>
                                                    <a href="{{ asset('storage/' . $borrowing->payment_proof_file) }}" 
                                                       target="_blank" 
                                                       class="btn btn-outline-info w-100">
                                                        <i class="fas fa-download me-2"></i>Download Bukti
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    <!-- Modal Tolak untuk Admin -->
                    @if(auth()->user()->role === 'admin')
                    <div class="modal fade" id="rejectModal{{ $borrowing->id }}" tabindex="-1">
                        <div class="modal-dialog">
                            <div class="modal-content">
                                <form action="{{ route('borrowings.reject', $borrowing->id) }}" method="POST">
                                    @csrf
                                    <div class="modal-header">
                                        <h5 class="modal-title">Tolak Peminjaman</h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <p>Anda akan menolak peminjaman dari <strong>{{ $borrowing->name }}</strong> untuk barang <strong>{{ $borrowing->item_name }}</strong>.</p>
                                        <div class="mb-3">
                                            <label for="admin_notes" class="form-label">Alasan Penolakan <span class="text-danger">*</span></label>
                                            <textarea class="form-control" id="admin_notes" name="admin_notes" rows="3" required placeholder="Berikan alasan penolakan..."></textarea>
                                        </div>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                        <button type="submit" class="btn btn-danger">Tolak Peminjaman</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="{{ auth()->user()->role === 'admin' ? '7' : '6' }}" class="text-center">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        @if(auth()->user()->role === 'admin')
                        Belum ada permohonan peminjaman.
                        @else
                        Belum ada riwayat peminjaman.
                        @endif
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

<style>
.card {
    transition: transform 0.2s;
}
.card:hover {
    transform: translateY(-2px);
}
</style>
@endsection