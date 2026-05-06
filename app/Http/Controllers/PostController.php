<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

/**
 * Example resource controller demonstrating the tenant-scoped CRUD pattern.
 * Replace Post with your own domain model.
 */
class PostController extends Controller
{
    public function index(): Response
    {
        $posts = Post::query()
            ->with('user:id,name')
            ->latest()
            ->paginate(15);

        return Inertia::render('Posts/Index', [
            'posts'    => $posts,
            'statuses' => Post::STATUSES,
        ]);
    }

    public function create(): Response
    {
        return Inertia::render('Posts/Create', [
            'statuses' => Post::STATUSES,
        ]);
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        $request->user()->posts()->create($request->validated());

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post created.');
    }

    public function show(Post $post): Response
    {
        $this->authorize('view', $post);

        return Inertia::render('Posts/Show', [
            'post' => $post->load('user:id,name'),
        ]);
    }

    public function edit(Post $post): Response
    {
        $this->authorize('update', $post);

        return Inertia::render('Posts/Edit', [
            'post'     => $post,
            'statuses' => Post::STATUSES,
        ]);
    }

    public function update(UpdatePostRequest $request, Post $post): RedirectResponse
    {
        $post->update($request->validated());

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post updated.');
    }

    public function destroy(Post $post): RedirectResponse
    {
        $this->authorize('delete', $post);

        $post->delete();

        return redirect()
            ->route('posts.index')
            ->with('success', 'Post deleted.');
    }
}
