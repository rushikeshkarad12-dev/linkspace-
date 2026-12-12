<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLinkRequest;
use App\Http\Requests\UpdateLinkRequest;
use App\Http\Resources\LinkResource;
use App\Models\Link;
use Inertia\Inertia;

class LinkController extends Controller
{
    public function index()
    {
        return Inertia::render('Dashboard', [
            'links' => (LinkResource::collection(auth()->user()->links()->latest()->get()))->resolve(),
            'username' => auth()->user()->username,
        ]);
    }

    public function store(StoreLinkRequest $request)
    {
        if ($request->filled('username') && $request->user()->username !== $request->username) {
            $request->user()->update(['username' => $request->username]);
        }

        $request->user()->links()->create($request->validated());

        return redirect()->back();
    }

    public function update(UpdateLinkRequest $request, Link $link)
    {
        $this->authorize('update', $link);
        $link->update($request->validated());

        return redirect()->back();
    }

    public function destroy(Link $link)
    {
        $this->authorize('delete', $link);
        $link->delete();

        return redirect()->back();
    }
}
