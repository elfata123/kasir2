<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id',
        'transaction_date',
        'total',
        'paid',
        'change'
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $last = Transaction::latest()->first();
            $nextNumber = $last ? $last->id + 1 : 1;
            $model->code = 'TRX-' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);
        });
    }

    public function items()
    {
        return $this->hasMany(TransactionItem::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
