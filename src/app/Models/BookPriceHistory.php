<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookPriceHistory extends Model
{
    protected $fillable = [
        'book_id',
        'previous_price',
        'new_price',
    ];
}
