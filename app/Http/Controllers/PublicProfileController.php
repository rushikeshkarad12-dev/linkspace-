<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Http\Resources\LinkResource;
use Inertia\Inertia;

class PublicProfileController extends Controller
{
    public function show(string $username)
    {
        $user = User::where('username',$username)->with('links')->firstOrFail();

        return Inertia::render('PublicProfile',[
            'profile'=>[
                'links'=>(LinkResource::collection($user->links))->resolve(),
                'name'=>$user->name
            ]
        ]);
    }
}
