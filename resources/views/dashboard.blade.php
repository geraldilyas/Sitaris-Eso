@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<style>
    :root {
        --sage-primary: #4CAF50;
        --sage-secondary: #66BB6A;
        --sage-light: #81C784;
        --sage-lighter: #A5D6A7;
        --sage-dark: #388E3C;
        --sage-darker: #1B5E20;
        --accent-orange: #FF9800;
        --accent-orange-light: #FFB74D;
        --accent-orange-dark: #F57C00;
        --rejected-red: #F44336;
        --rejected-red-light: #EF5350;
    }
    
    .dashboard-card-primary {
        background: linear-gradient(135deg, var(--sage-primary) 0%, var(--sage-dark) 100%) !important;
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(76, 175, 80, 0.2);
        transition: all 0.3s ease;
    }
    
    .dashboard-card-success {
        background: linear-gradient(135deg, var(--sage-secondary) 0%, var(--sage-light) 100%) !important;
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(102, 187, 106, 0.2);
        transition: all 0.3s ease;
    }
    
    .dashboard-card-warning {
        background: linear-gradient(135deg, var(--accent-orange) 0%, var(--accent-orange-light) 100%) !important;
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(255, 152, 0, 0.2);
        transition: all 0.3s ease;
    }
    
    .dashboard-card-info {
        background: linear-gradient(135deg, var(--sage-light) 0%, var(--sage-lighter) 100%) !important;
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(129, 199, 132, 0.2);
        transition: all 0.3s ease;
    }
    
    .dashboard-card-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #868e96 100%) !important;
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(125, 110, 108, 0.2);
        transition: all 0.3s ease;
    }
    
    .dashboard-card-danger {
        background: linear-gradient(135deg, var(--rejected-red) 0%, var(--rejected-red-light) 100%) !important;
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(244, 67, 54, 0.2);
        transition: all 0.3s ease;
    }
    
    .dashboard-card-primary:hover,
    .dashboard-card-success:hover,
    .dashboard-card-warning:hover,
    .dashboard-card-info:hover,
    .dashboard-card-secondary:hover,
    .dashboard-card-danger:hover {
        transform: translateY(-5px);
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.15);
    }
    
    .btn-outline-primary {
        border-color: var(--sage-primary);
        color: var(--sage-primary);
        border-radius: 8px;
        font-weight: 600;
        transition: all 0.3s ease;
    }
    
    .btn-outline-primary:hover {
        background-color: var(--sage-primary);
        border-color: var(--sage-primary);
        color: white;
        transform: translateY(-2px);
        box-shadow: 0 4px 12px rgba(76, 175, 80, 0.3);
    }
    
    .border-bottom {
        border-bottom-color: var(--sage-lighter) !important;
    }
    
    .notification-card {
        border: none;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        border-left: 4px solid var(--sage-primary);
    }
    
    .notification-card .card-header {
        background: white;
        border-bottom: 1px solid #E8F5E9;
        color: var(--sage-dark);
        font-weight: 600;
    }
    
    .notification-card .card-header h5 i {
        color: var(--accent-orange);
    }
    
    .list-group-item {
        border: none;
        border-bottom: 1px solid #E8F5E9;
        transition: all 0.3s ease;
    }
    
    .list-group-item:hover {
        background-color: #F1F8E9;
        transform: translateX(5px);
    }
    
    .list-group-item:last-child {
        border-bottom: none;
    }
    
    .list-group-item h6 {
        color: var(--sage-dark);
        font-weight: 600;
    }

    /* Responsive adjustments for more cards */
    @media (max-width: 1400px) {
        .col-md-2 {
            flex: 0 0 25%;
            max-width: 25%;
        }
    }
    
    @media (max-width: 1200px) {
        .col-md-2 {
            flex: 0 0 33.333%;
            max-width: 33.333%;
        }
    }
    
    @media (max-width: 768px) {
        .col-md-2 {
            flex: 0 0 50%;
            max-width: 50%;
        }
    }
    
    @media (max-width: 576px) {
        .col-md-2 {
            flex: 0 0 100%;
            max-width: 100%;
        }
    }
</style>

<div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
    <h1 class="h2">Dashboard</h1>
    <div class="btn-toolbar mb-2 mb-md-0">
        <div class="btn-group me-2">
            @if(auth()->user()->isAdmin())
            <a href="{{ route('items.create') }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-plus me-1"></i>Tambah Barang
            </a>
            @else
            <a href="{{ route('borrowings.create') }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-handshake me-1"></i>Ajukan Peminjaman
            </a>
            @endif
        </div>
    </div>
</div>

@if(auth()->user()->isAdmin())
<!-- Admin Dashboard -->
<div class="row">
    <div class="col-md-2 mb-4">
        <div class="card text-white dashboard-card-primary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $totalItems }}</h4>
                        <p>Total Inventaris</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-boxes fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-4">
        <div class="card text-white dashboard-card-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $availableItems }}</h4>
                        <p>Tersedia</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-4">
        <div class="card text-white dashboard-card-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $pendingBorrowings }}</h4>
                        <p>Menunggu</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-4">
        <div class="card text-white dashboard-card-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $activeBorrowings }}</h4>
                        <p>Dipinjam</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-handshake fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-4">
        <div class="card text-white dashboard-card-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $rejectedBorrowings }}</h4>
                        <p>Ditolak</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-times-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-2 mb-4">
        <div class="card text-white dashboard-card-secondary">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $totalBorrowings }}</h4>
                        <p>Total Pinjam</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-list fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@else
<!-- User Dashboard -->
<div class="row">
    <div class="col-md-3 mb-4">
        <div class="card text-white dashboard-card-info">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $availableItems }}</h4>
                        <p>Barang Tersedia</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-boxes fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white dashboard-card-warning">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $pendingBorrowings }}</h4>
                        <p>Menunggu Konfirmasi</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white dashboard-card-success">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $approvedBorrowings }}</h4>
                        <p>Disetujui</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card text-white dashboard-card-danger">
            <div class="card-body">
                <div class="d-flex justify-content-between">
                    <div>
                        <h4>{{ $userRejectedBorrowings }}</h4>
                        <p>Ditolak</p>
                    </div>
                    <div class="align-self-center">
                        <i class="fas fa-times-circle fa-2x"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endif

<!-- Recent Notifications -->
<div class="row mt-4">
    <div class="col-12">
        <div class="card notification-card">
            <div class="card-header">
                <h5><i class="fas fa-bell me-2"></i>Notifikasi Terbaru</h5>
            </div>
            <div class="card-body">
                @if($notifications->count() > 0)
                <div class="list-group">
                    @foreach($notifications as $notification)
                    <div class="list-group-item list-group-item-action">
                        <div class="d-flex w-100 justify-content-between">
                            <h6 class="mb-1">{{ $notification->title }}</h6>
                            <small>{{ $notification->created_at->diffForHumans() }}</small>
                        </div>
                        <p class="mb-1">{{ $notification->message }}</p>
                    </div>
                    @endforeach
                </div>
                @else
                <p class="text-muted text-center">Tidak ada notifikasi.</p>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection