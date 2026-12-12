<?php

namespace App\Models;
use App\Enums\ScrapeStatus;
use Illuminate\Database\Eloquent\Model;

class ScrapeExecution extends Model
{
    protected $fillable = [
        'status',
        'total_books',
        'processed_books',
        'started_at',
        'finished_at',
        'error_message',
        'batch_id'
    ];

    protected $casts = [
        'status' => ScrapeStatus::class,
        'total_books' => 'integer',
        'processed_books' => 'integer',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];

}
