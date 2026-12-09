<?php

namespace App\Models;

use App\Enums\FriendshipStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class Friendship extends Model
{
    protected $guarded = ['id', 'created_at', 'updated_at'];

    protected function casts(): array
    {
        return ['status' => FriendshipStatus::class];
    }

    public function sender(): MorphTo
    {
        return $this->morphTo('sender');
    }

    public function recipient(): MorphTo
    {
        return $this->morphTo('recipient');
    }

    public function fillRecipient(Model $recipient): static
    {
        return $this->fill([
            'recipient_id' => $recipient->getKey(),
            'recipient_type' => $recipient->getMorphClass(),
        ]);
    }

    public function scopeWhereRecipient(Builder $query, Model $model): Builder
    {
        return $query->where('recipient_id', $model->getKey())
            ->where('recipient_type', $model->getMorphClass());
    }

    public function scopeWhereSender(Builder $query, Model $model): Builder
    {
        return $query->where('sender_id', $model->getKey())
            ->where('sender_type', $model->getMorphClass());
    }

    public function scopeBetweenModels(Builder $query, Model $a, Model $b): Builder
    {
        return $query->where(function (Builder $outer) use ($a, $b) {
            $outer->where(fn (Builder $q) => $q->whereSender($a)->whereRecipient($b))
                ->orWhere(fn (Builder $q) => $q->whereSender($b)->whereRecipient($a));
        });
    }
}
