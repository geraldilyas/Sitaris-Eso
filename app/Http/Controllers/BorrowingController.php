<?php

namespace App\Http\Controllers;

use App\Models\Borrowing;
use App\Models\Item;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BorrowingController extends Controller
{
    // Helper function untuk check admin
    private function checkAdmin()
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Akses ditolak. Hanya admin yang bisa mengakses halaman ini.');
        }
    }

    // Untuk semua user - riwayat peminjaman pribadi
    public function index()
    {
        $user = auth()->user();
        
        if ($user->role === 'admin') {
            // Admin: Menampilkan peminjaman yang menunggu verifikasi
            $this->checkAdmin();
            $borrowings = Borrowing::where('status', 'pending')
                ->with('user', 'item')
                ->latest()
                ->get();
            $title = 'Peminjaman Menunggu Verifikasi';
        } else {
            // User: Menampilkan semua riwayat peminjaman pribadi
            $borrowings = Borrowing::where('user_id', $user->id)
                ->with('item')
                ->latest()
                ->get();
            $title = 'Riwayat Peminjaman Saya';
        }

        return view('borrowings.index', compact('borrowings', 'title'));
    }

    // Untuk admin - riwayat semua peminjaman (selesai)
    public function history()
    {
        $this->checkAdmin();
        
        $borrowings = Borrowing::whereIn('status', ['approved', 'rejected', 'returned'])
            ->with('user', 'item')
            ->latest()
            ->get();
        $title = 'Riwayat Semua Peminjaman';

        return view('borrowings.history', compact('borrowings', 'title'));
    }

    public function create()
    {
        $items = Item::where('status', 'tersedia')->get();
        return view('borrowings.create', compact('items'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'name' => 'required|string|max:255',
            'npm' => 'required|string|max:20',
            'phone' => 'required|string|max:15',
            'institution' => 'required|string|max:255',
            'borrow_date' => 'required|date',
            'return_date' => 'required|date|after:borrow_date',
            'ktm_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'borrow_letter_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
            'payment_proof_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:2048',
        ]);

        $item = Item::findOrFail($request->item_id);

        // Upload file
        $ktmPath = $request->file('ktm_file')->store('borrowings/ktm', 'public');
        $borrowLetterPath = $request->file('borrow_letter_file')->store('borrowings/letters', 'public');
        $paymentProofPath = $request->file('payment_proof_file')->store('borrowings/payments', 'public');

        $borrowing = Borrowing::create([
            'user_id' => auth()->id(),
            'item_id' => $request->item_id,
            'name' => $request->name,
            'npm' => $request->npm,
            'phone' => $request->phone,
            'institution' => $request->institution,
            'item_name' => $item->name,
            'borrow_date' => $request->borrow_date,
            'return_date' => $request->return_date,
            'ktm_file' => $ktmPath,
            'borrow_letter_file' => $borrowLetterPath,
            'payment_proof_file' => $paymentProofPath,
            'status' => 'pending',
        ]);

        // Buat notifikasi untuk admin
        $admins = \App\Models\User::where('role', 'admin')->get();
        foreach ($admins as $admin) {
            Notification::create([
                'user_id' => $admin->id,
                'title' => 'Permohonan Peminjaman Baru',
                'message' => 'Ada permohonan peminjaman baru dari ' . $request->name,
                'type' => 'info',
            ]);
        }

        return redirect()->route('borrowings.index')->with('success', 'Permohonan peminjaman berhasil diajukan.');
    }

    public function approve(Borrowing $borrowing)
    {
        $this->checkAdmin();
        $borrowing->update(['status' => 'approved']);

        Notification::create([
            'user_id' => $borrowing->user_id,
            'title' => 'Peminjaman Disetujui',
            'message' => 'Permohonan peminjaman Anda untuk ' . $borrowing->item_name . ' telah disetujui.',
            'type' => 'success',
        ]);

        return redirect()->back()->with('success', 'Peminjaman berhasil disetujui.');
    }

    public function reject(Request $request, Borrowing $borrowing)
    {
        $this->checkAdmin();
        
        $request->validate([
            'admin_notes' => 'required|string',
        ]);

        $borrowing->update([
            'status' => 'rejected',
            'admin_notes' => $request->admin_notes,
        ]);

        Notification::create([
            'user_id' => $borrowing->user_id,
            'title' => 'Peminjaman Ditolak',
            'message' => 'Permohonan peminjaman Anda untuk ' . $borrowing->item_name . ' ditolak. Alasan: ' . $request->admin_notes,
            'type' => 'error',
        ]);

        return redirect()->back()->with('success', 'Peminjaman berhasil ditolak.');
    }

    public function markAsReturned(Borrowing $borrowing)
    {
        $this->checkAdmin();
        $borrowing->update(['status' => 'returned']);

        return redirect()->back()->with('success', 'Barang berhasil ditandai sebagai dikembalikan.');
    }
}