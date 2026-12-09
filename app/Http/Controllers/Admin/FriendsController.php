<?php

namespace App\Http\Controllers\Admin;

use App\Enums\FriendshipStatus;
use App\Http\Controllers\Controller;
use App\Models\Friendship;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class FriendsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $me = Auth::user();

        $users = $me->getAllFriendships()
            ->map(fn (Friendship $friendship) => $me->id === $friendship->sender_id
                ? $friendship->recipient_id
                : $friendship->sender_id)
            ->unique()
            ->map(fn (int $id) => User::find($id))
            ->filter()
            ->values();

        return view('admin.friends.index', compact('users'));
    }

    /** Send a friend request to user $id (GET, kept from the original routes). */
    public function create(int $id)
    {
        $user = User::findOrFail($id);
        abort_if($user->is(Auth::user()), 422, 'You cannot befriend yourself.');

        Auth::user()->befriend($user);

        return redirect()->route('admin.friends.index');
    }

    public function update(int $id, int $status)
    {
        $friendship = Friendship::findOrFail($id);
        $me = Auth::user();
        abort_unless($this->involves($friendship, $me), 403);

        $user = User::findOrFail($me->id === $friendship->sender_id ? $friendship->recipient_id : $friendship->sender_id);

        match (FriendshipStatus::tryFrom($status)) {
            FriendshipStatus::Blocked => $me->blockFriend($user),
            FriendshipStatus::Accepted => $me->acceptFriendRequest($user),
            FriendshipStatus::Denied => $me->denyFriendRequest($user),
            default => null,
        };

        return redirect()->route('admin.friends.index');
    }

    public function destroy(int $id)
    {
        $friendship = Friendship::findOrFail($id);
        abort_unless($this->involves($friendship, Auth::user()), 403);

        $friendship->delete();

        return redirect()->route('admin.friends.index');
    }

    private function involves(Friendship $friendship, User $user): bool
    {
        return in_array($user->id, [$friendship->sender_id, $friendship->recipient_id], true);
    }
}
