<?php

namespace App\Http\Controllers;

use App\Http\Resources\LinkResource;
use App\Models\User;
use Inertia\Inertia;

class PublicProfileController extends Controller
{
    public function show(string $username)
    {
        $user = User::where('username', $username)->with('links')->firstOrFail();

        return Inertia::render('PublicProfile', [
            'profile' => [
                'links' => (LinkResource::collection($user->links))->resolve(),
                'name' => $user->name,
            ],
        ]);
    }
}
