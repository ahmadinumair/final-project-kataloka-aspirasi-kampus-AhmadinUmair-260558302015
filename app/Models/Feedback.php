<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class Feedback extends Model
{
    protected $table = 'feedbacks';

    protected static function booted(): void
    {
        static::deleted(function (Feedback $feedback): void {
            if (! $feedback->image_path) {
                return;
            }

            foreach (['local', 'public'] as $disk) {
                $storage = Storage::disk($disk);

                if ($storage->exists($feedback->image_path) && ! $storage->delete($feedback->image_path)) {
                    throw new RuntimeException("Unable to delete feedback image from the {$disk} disk.");
                }
            }
        });
    }

    protected $fillable = [
        'user_id',
        'type_id',
        'category_id',
        'title',
        'description',
        'image_path',
        'status',
        'is_anonymous',
        'is_public',
        'urgency',
        'ai_summary',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'is_public' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function feedbackType(): BelongsTo
    {
        return $this->belongsTo(FeedbackType::class, 'type_id');
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function responses(): HasMany
    {
        return $this->hasMany(Response::class);
    }

    public function upvotes(): HasMany
    {
        return $this->hasMany(FeedbackUpvote::class);
    }

    public function isUpvotedBy(?User $user): bool
    {
        if (! $user) {
            return false;
        }

        if ($this->relationLoaded('upvotes')) {
            return $this->upvotes->contains('user_id', $user->id);
        }

        return $this->upvotes()->where('user_id', $user->id)->exists();
    }
}
