@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('content')
<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">
        <i class="fas fa-history me-2"></i>{{ $title }}
    </h1>
    <div>
        <a href="{{ route('borrowings.index') }}" class="btn btn-warning">
            <i class="fas fa-clock me-2"></i>Peminjaman Menunggu
        </a>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle me-2"></i>
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<!-- Filter Status -->
<div class="row mb-4">
    <div class="col-md-12">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="text-success">
                                <i class="fas fa-check-circle fa-2x mb-2"></i>
                                <h5>{{ $borrowings->where('status', 'approved')->count() }}</h5>
                                <small>Disetujui</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="text-danger">
                                <i class="fas fa-times-circle fa-2x mb-2"></i>
                                <h5>{{ $borrowings->where('status', 'rejected')->count() }}</h5>
                                <small>Ditolak</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="text-info">
                                <i class="fas fa-undo fa-2x mb-2"></i>
                                <h5>{{ $borrowings->where('status', 'returned')->count() }}</h5>
                                <small>Dikembalikan</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="text-center">
                            <div class="text-secondary">
                                <i class="fas fa-list fa-2x mb-2"></i>
                                <h5>{{ $borrowings->count() }}</h5>
                                <small>Total Riwayat</small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>#</th>
                <th>Peminjam</th>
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
                <td>
                    <strong>{{ $borrowing->name }}</strong><br>
                    <small class="text-muted">{{ $borrowing->npm }}</small><br>
                    <small class="text-muted">{{ $borrowing->institution }}</small>
                </td>
                <td>{{ $borrowing->item_name }}</td>
                <td>{{ $borrowing->borrow_date->format('d/m/Y') }}</td>
                <td>{{ $borrowing->return_date->format('d/m/Y') }}</td>
                <td>
                    @if($borrowing->status == 'approved')
                    <span class="badge bg-success">Disetujui</span>
                    @elseif($borrowing->status == 'rejected')
                    <span class="badge bg-danger">Ditolak</span>
                    @else
                    <span class="badge bg-info">Dikembalikan</span>
                    @endif
                </td>
                <td>
                    <div class="btn-group" role="group">
                        <!-- Tombol Detail -->
                        <button type="button" class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detailModal{{ $borrowing->id }}" title="Lihat Detail">
                            <i class="fas fa-eye"></i>
                        </button>

                        <!-- Tombol Tandai Dikembalikan untuk yang approved -->
                        @if($borrowing->status == 'approved')
                        <form action="{{ route('borrowings.return', $borrowing->id) }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-secondary btn-sm" title="Tandai Dikembalikan">
                                <i class="fas fa-undo"></i>
                            </button>
                        </form>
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
                                                @if($borrowing->status == 'approved')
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

                                    <!-- Dokumen Upload -->
                                    <div class="row mt-4">
                                        <div class="col-12">
                                            <h6 class="border-bottom pb-2 mb-3">Dokumen Pendukung</h6>
                                            <div class="row">
                                                <div class="col-md-4 text-center">
                                                    <div class="card h-100">
                                                        <div class="card-body d-flex flex-column">
                                                            <i class="fas fa-id-card fa-2x text-primary mb-2"></i>
                                                            <h6>KTM</h6>
                                                            <div class="mt-auto">
                                                                <a href="{{ asset('storage/' . $borrowing->ktm_file) }}" 
                                                                   target="_blank" 
                                                                   class="btn btn-outline-primary btn-sm w-100">
                                                                    <i class="fas fa-download me-1"></i>Download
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
                                                            <div class="mt-auto">
                                                                <a href="{{ asset('storage/' . $borrowing->borrow_letter_file) }}" 
                                                                   target="_blank" 
                                                                   class="btn btn-outline-success btn-sm w-100">
                                                                    <i class="fas fa-download me-1"></i>Download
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
                                                            <div class="mt-auto">
                                                                <a href="{{ asset('storage/' . $borrowing->payment_proof_file) }}" 
                                                                   target="_blank" 
                                                                   class="btn btn-outline-info btn-sm w-100">
                                                                    <i class="fas fa-download me-1"></i>Download
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </div>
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
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Belum ada riwayat peminjaman.
                    </div>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection