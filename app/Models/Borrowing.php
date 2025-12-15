<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Borrowing extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'item_id',
        'name',
        'npm',
        'phone',
        'institution',
        'item_name',
        'borrow_date',
        'return_date',
        'ktm_file',
        'borrow_letter_file',
        'payment_proof_file',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'borrow_date' => 'date',
        'return_date' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function item()
    {
        return $this->belongsTo(Item::class);
    }

    public function getKtmFileUrlAttribute()
    {
        return asset('storage/' . $this->ktm_file);
    }

    public function getBorrowLetterFileUrlAttribute()
    {
        return asset('storage/' . $this->borrow_letter_file);
    }

    public function getPaymentProofFileUrlAttribute()
    {
        return asset('storage/' . $this->payment_proof_file);
    }
}