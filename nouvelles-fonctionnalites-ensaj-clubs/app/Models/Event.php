<?php

namespace App\Models;

use App\Enums\Status;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Event extends Model
{
    // club_id, author_id et status sont fixés par les contrôleurs, jamais par un formulaire.
    protected $fillable = ['title', 'description', 'location', 'starts_at', 'ends_at'];

    protected function casts(): array
    {
        return [
            'status' => Status::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'validated_at' => 'datetime',
        ];
    }

    public function club(): BelongsTo
    {
        return $this->belongsTo(Club::class);
    }

    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeApproved(Builder $q): Builder
    {
        return $q->where('status', Status::Approved->value);
    }

    public function scopePending(Builder $q): Builder
    {
        return $q->where('status', Status::Pending->value);
    }

    /** Événements pas encore terminés (ou commencés aujourd'hui sans date de fin). */
    public function scopeUpcoming(Builder $q): Builder
    {
        return $q->where(function (Builder $w) {
            $w->where('starts_at', '>=', now()->startOfDay())
                ->orWhere('ends_at', '>=', now());
        });
    }
}
