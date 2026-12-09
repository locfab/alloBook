<?php

namespace Tests\Feature;

use App\Enums\FriendshipStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FriendsTest extends TestCase
{
    use RefreshDatabase;

    public function test_friend_request_accept_and_unfriend_flow(): void
    {
        [$alice, $bob] = User::factory()->count(2)->create();

        $this->actingAs($alice)->get('/admin/users')->assertOk()->assertSee('Friend Demand');
        $this->actingAs($alice)->get('/admin/friends/'.$bob->id)->assertRedirect(route('admin.friends.index'));
        $this->assertTrue($bob->hasFriendRequestFrom($alice));

        $friendship = $alice->getFriendship($bob);
        $this->actingAs($bob)->get('/admin/users/'.$alice->id)->assertOk()->assertSee('Accept Friend Request');
        $this->actingAs($bob)->put('/admin/friends/'.$friendship->id.'/'.FriendshipStatus::Accepted->value)
            ->assertRedirect(route('admin.friends.index'));

        $this->assertTrue($alice->isFriendWith($bob));
        $this->actingAs($alice)->get('/admin/friends')->assertOk()->assertSee('Friend');

        $this->actingAs($alice)->delete('/admin/friends/'.$friendship->id)->assertRedirect(route('admin.friends.index'));
        $this->assertFalse($alice->isFriendWith($bob));
    }

    public function test_third_party_cannot_touch_a_friendship(): void
    {
        [$alice, $bob, $eve] = User::factory()->count(3)->create();
        $friendship = $alice->befriend($bob);

        $this->actingAs($eve)->delete('/admin/friends/'.$friendship->id)->assertForbidden();
    }
}
