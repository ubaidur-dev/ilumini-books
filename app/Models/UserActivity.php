<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\MorphTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Auth;

class UserActivity extends Model
{
    use SoftDeletes;

    protected $table = 'user_activity';

    protected $fillable = [
        'user_id',
        'action',
        'subject_type',
        'subject_id',
        'description',
        'properties',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'properties' => 'array',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function subject(): MorphTo
    {
        return $this->morphTo();
    }

    public static function log(string $action, string $description, mixed $subject = null, array $properties = []): self
    {
        return static::create([
            'user_id'      => Auth::id(),
            'action'       => $action,
            'subject_type' => $subject ? get_class($subject) : null,
            'subject_id'   => $subject?->getKey(),
            'description'  => $description,
            'properties'   => $properties ?: null,
            'ip_address'   => request()?->ip(),
            'user_agent'   => request()?->userAgent(),
        ]);
    }

    public static function actions(): array
    {
        return ['login', 'logout', 'register', 'create', 'update', 'delete', 'checkout'];
    }

    public function getActionBadgeClassAttribute(): string
    {
        return match ($this->action) {
            'login', 'register' => 'success',
            'logout'            => 'secondary',
            'create'            => 'primary',
            'update'            => 'warning',
            'delete'            => 'danger',
            'checkout'          => 'info',
            default             => 'dark',
        };
    }

    public function getSubjectLabelAttribute(): string
    {
        if (!$this->subject_type) {
            return '—';
        }
        $parts = explode('\\', $this->subject_type);
        return end($parts) . ' #' . $this->subject_id;
    }
}
