<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ImportLog extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id',
        'status',
        'progress',
        'temp_file_path',
        'uploaded_at',
        'completed_at',
        'overwrite_records',
        'error_message',
        'note',
        'extras',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
        'completed_at' => 'datetime',
        'overwrite_records' => 'boolean',
        'progress' => 'integer',
        'extras' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function canBeRetried()
    {
        return $this->status === 'FAILED' &&
            \File::isDirectory(storage_path('app/private/' . $this->temp_file_path));
    }

}
