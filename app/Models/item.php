<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\category;
use App\Models\Lendings;

class item extends Model
{
    use HasFactory;

     protected $fillable = [
        'category_id',
        'name',
        'total',
        'repair',
        'lending',
    ];

    /**
     * Relationship dengan Category
     */
    public function category()
    {
        return $this->belongsTo(category::class);
    }

    /**
     * Relationship dengan Lending
     */
    public function lendings()
    {
        return $this->hasMany(Lendings::class, 'item_id', 'id');
    }
}
