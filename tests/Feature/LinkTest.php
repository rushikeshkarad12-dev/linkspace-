<?php

use App\Models\Link;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('allows a user to create a link and set a username', function () {

    $user =User::factory()->create(); 

    $response = $this->actingAs($user)->post("/links",[
        'title' => 'My GitHub',
        'url' => 'https://github.com/rushikeshkarad12-dev',
        'username' => 'rushikesh'
    ]);

    $response->assertRedirect();

    $this->assertDatabaseHas('links',['title' => 'My GitHub']);

    $this->assertDatabaseHas('users',['username'=>'rushikesh']);

});

test('prevents a user from deleting another users link', function ()
{
    $userA = User::factory()->create();
    $userB = User::factory()->create();

    $link = $userA->links()->create([
        'user'=>$userA->id,
        'title'=> 'Private Link', 
        'url' => 'https://example.com'
    ]);

    $response = $this->actingAs($userB)->delete("/links/{$link->id}");

    $response->assertForbidden();
    $this->assertDatabaseHas('links',['id'=>$link->id]);
});
