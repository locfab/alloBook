<?php

namespace App\Concerns;

use App\Enums\FriendshipStatus;
use App\Models\Friendship;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphMany;

/**
 * Minimal in-house replacement of the abandoned hootlex/laravel-friendships package
 * (it only supports Laravel 5.x). Same method names as the original.
 */
trait Friendable
{
    public function friends(): MorphMany
    {
        return $this->morphMany(Friendship::class, 'sender');
    }

    public function befriend(Model $recipient): Friendship|false
    {
        if (! $this->canBefriend($recipient)) {
            return false;
        }

        // A previously denied request is replaced by the new one.
        $this->findFriendship($recipient)->delete();

        $friendship = (new Friendship)->fillRecipient($recipient)->fill([
            'status' => FriendshipStatus::Pending,
        ]);
        $this->friends()->save($friendship);

        return $friendship;
    }

    public function unfriend(Model $recipient): mixed
    {
        return $this->findFriendship($recipient)->delete();
    }

    public function hasFriendRequestFrom(Model $sender): bool
    {
        return $this->findFriendship($sender)
            ->whereSender($sender)
            ->where('status', FriendshipStatus::Pending->value)
            ->exists();
    }

    public function hasSentFriendRequestTo(Model $recipient): bool
    {
        return Friendship::whereRecipient($recipient)
            ->whereSender($this)
            ->where('status', FriendshipStatus::Pending->value)
            ->exists();
    }

    public function isFriendWith(Model $other): bool
    {
        return $this->findFriendship($other)
            ->where('status', FriendshipStatus::Accepted->value)
            ->exists();
    }

    public function acceptFriendRequest(Model $sender): int
    {
        return $this->findFriendship($sender)->whereRecipient($this)
            ->update(['status' => FriendshipStatus::Accepted->value]);
    }

    public function denyFriendRequest(Model $sender): int
    {
        return $this->findFriendship($sender)->whereRecipient($this)
            ->update(['status' => FriendshipStatus::Denied->value]);
    }

    public function blockFriend(Model $recipient): Friendship
    {
        if (! $this->isBlockedBy($recipient)) {
            $this->findFriendship($recipient)->delete();
        }

        $friendship = (new Friendship)->fillRecipient($recipient)->fill([
            'status' => FriendshipStatus::Blocked,
        ]);
        $this->friends()->save($friendship);

        return $friendship;
    }

    public function unblockFriend(Model $recipient): mixed
    {
        return $this->findFriendship($recipient)->whereSender($this)->delete();
    }

    public function getFriendship(Model $other): ?Friendship
    {
        return $this->findFriendship($other)->first();
    }

    /** @return Collection<int, Friendship> */
    public function getAllFriendships(): Collection
    {
        return Friendship::where(function (Builder $q) {
            $q->whereSender($this)->orWhere(fn (Builder $q2) => $q2->whereRecipient($this));
        })->get();
    }

    public function hasBlocked(Model $recipient): bool
    {
        return $this->friends()
            ->whereRecipient($recipient)
            ->where('status', FriendshipStatus::Blocked->value)
            ->exists();
    }

    public function isBlockedBy(Model $other): bool
    {
        return $other->hasBlocked($this);
    }

    public function canBefriend(Model $recipient): bool
    {
        if ($this->hasBlocked($recipient)) {
            $this->unblockFriend($recipient);

            return true;
        }

        $friendship = $this->getFriendship($recipient);

        return ! $friendship || $friendship->status === FriendshipStatus::Denied;
    }

    private function findFriendship(Model $other): Builder
    {
        return Friendship::betweenModels($this, $other);
    }
}
