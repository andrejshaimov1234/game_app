<?php

namespace App\Http\Controllers\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Post\StorePostRequest;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::with('user', 'category', 'tags')->latest()->paginate(12);

        return view('pages.posts.index', compact('posts'));
    }

    public function create(): View
    {
        $categories = Category::all();
        $tags = Tag::all();

        return view('pages.posts.create', compact('categories', 'tags'));
    }

    public function store(StorePostRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request) {

            $post = Post::create($request->except('tags'));


            if ($request->has('tags')) {
                $post->tags()->attach($request->tags);
            }
        });

        return redirect()->route('posts.index')->with('success', 'Пост успешно создан!');
    }

    public function show(Post $post): View
    {
        $post->load('user', 'category', 'tags', 'comments');

        return view('pages.posts.show', compact('post'));
    }

    public function edit(Post $post): View
    {
        $categories = Category::all();
        $tags = Tag::all();


        $post->load('tags');

        return view('pages.posts.edit', compact('post', 'categories', 'tags'));
    }

    public function update(StorePostRequest $request, Post $post): RedirectResponse
    {
        DB::transaction(function () use ($request, $post) {
            $post->update($request->except('tags'));

            $post->tags()->sync($request->get('tags', []));
        });

        return redirect()->route('posts.show', $post)->with('success', 'Пост успешно обновлен!');
    }

    public function destroy(Post $post): RedirectResponse
    {

        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Пост успешно удален!');
    }
}
