<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Item;
use App\Models\User;

class lendings extends Model
{
    use HasFactory;

    protected $fillable = [
        'item_id',
        'name',
        'total',
        'keterangan',
        'date',
        'returned_date',
        'returned',
        'edited_by',
    ];

    public function item()
    {
        return $this->belongsTo(Item::class, 'item_id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'edited_by');
    }
}