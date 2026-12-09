@php
    $me = Auth::user();
    $friendship = $me->getFriendship($user);
@endphp
<div>
    @if($me->isFriendWith($user))
        <div class="row">
            <div class="col-md-4">
                <div class="row">
                    <div class="col-md-2">
                        <form method="POST" action="{{ route('admin.friends.destroy', $friendship->id) }}">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-warning btn-xs">Unfriend</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @elseif($me->hasFriendRequestFrom($user))
        <div class="row">
            <div class="col-md-7">
                <div class="row">
                    <div class="col-md-2">
                        <form method="POST" action="{{ route('admin.friends.update', [$friendship->id, \App\Enums\FriendshipStatus::Accepted->value]) }}">
                            @csrf @method('PUT')
                            <button type="submit" class="btn btn-primary btn-xs">Accept Friend Request</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @elseif($user->hasFriendRequestFrom($me))
        <form method="POST" action="{{ route('admin.friends.destroy', $friendship->id) }}">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-warning btn-xs">Unrequest</button>
        </form>
    @elseif($user->hasBlocked($me))
        {{-- blocked by the other user: no action available --}}
    @elseif($me->hasBlocked($user))
        <form method="POST" action="{{ route('admin.friends.destroy', $friendship->id) }}">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-warning btn-xs">Unblock</button>
        </form>
    @else
        <a class="btn btn-primary btn-xs" href="{{ route('admin.friends.create', $user->id) }}" role="button">Friend Demand</a>
    @endif
</div>
