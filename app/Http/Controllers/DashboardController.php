<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\Borrowing;
use App\Models\Notification;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();
        
        if ($user->role === 'admin') {
            // Data untuk Admin
            $totalItems = Item::count();
            $availableItems = Item::where('status', 'tersedia')->count();
            $pendingBorrowings = Borrowing::where('status', 'pending')->count();
            $activeBorrowings = Borrowing::where('status', 'approved')->count();
            $totalBorrowings = Borrowing::count();
            $rejectedBorrowings = Borrowing::where('status', 'rejected')->count();
            
            $notifications = Notification::where('user_id', $user->id)
                ->where('is_read', false)
                ->latest()
                ->take(5)
                ->get();
                
            return view('dashboard', compact(
                'totalItems', 
                'availableItems',
                'pendingBorrowings', 
                'activeBorrowings',
                'totalBorrowings',
                'notifications',
                'rejectedBorrowings'
            ));
        } else {
            // Data untuk User Biasa
            $availableItems = Item::where('status', 'tersedia')->count();
            $myBorrowings = Borrowing::where('user_id', $user->id)->count();
            $pendingBorrowings = Borrowing::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count();
            $approvedBorrowings = Borrowing::where('user_id', $user->id)
                ->where('status', 'approved')
                ->count();
                
            $notifications = Notification::where('user_id', $user->id)
                ->where('is_read', false)
                ->latest()
                ->take(5)
                ->get();
            $userRejectedBorrowings = Borrowing::where('user_id', auth()->id())
                ->where('status', 'rejected')
                ->count();
                            
            return view('dashboard', compact(
                'availableItems', 
                'pendingBorrowings', 
                'myBorrowings',
                'approvedBorrowings',
                'notifications',
                'userRejectedBorrowings'
            ));
        }
    }
}