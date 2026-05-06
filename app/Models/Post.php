<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Example tenant-scoped model.
 * Replace with your own domain models using the same pattern.
 *
 * @property int         $id
 * @property int         $tenant_id
 * @property int         $user_id
 * @property string      $title
 * @property string|null $body
 * @property string      $status
 * @property \Carbon\Carbon $created_at
 * @property \Carbon\Carbon $updated_at
 */
class Post extends Model
{
    use HasFactory, BelongsToTenant;

    protected $fillable = [
        'user_id',
        'title',
        'body',
        'status',
    ];

    protected $casts = [
        'status' => 'string',
    ];

    public const STATUS_DRAFT     = 'draft';
    public const STATUS_PUBLISHED = 'published';

    public const STATUSES = [
        self::STATUS_DRAFT     => 'Draft',
        self::STATUS_PUBLISHED => 'Published',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
