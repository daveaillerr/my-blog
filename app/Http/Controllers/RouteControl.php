<?php

namespace App\Http\Controllers;

use App\Models\Blogs;
use App\Models\Category;
use App\Models\Status;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RouteControl extends Controller
{
    public function GoToCreate()
    {
        $users = DB::table('users')->whereNull('deleted_at')->orderBy('full_name')->get();
        $categories = Category::query()->orderBy('name')->get();
        $tags = Tag::query()->orderBy('name')->get();
        $selectedTagIds = old('tags', []);

        return view('create', compact('users', 'categories', 'tags', 'selectedTagIds'));
    }

    public function GoToBlog(Request $request)
    {
        $q = $request->string('q')->trim()->toString();
        $author = $request->filled('author') ? $request->integer('author') : null;
        $category_id = $request->filled('category_id') ? $request->integer('category_id') : null;
        $tag_id = $request->filled('tag_id') ? $request->integer('tag_id') : null;

        $blogs = Blogs::with('users')->with(['category', 'tags'])
            ->when($q !== '', function ($query) use ($q) {
                $term = '%'.mb_strtolower($q).'%';
                $query->whereRaw('LOWER(title) LIKE ?', [$term]);
            })
            ->when($author, fn ($query) => $query->where('author', $author))
            ->when($category_id, fn ($query) => $query->where('category_id', $category_id))
            ->when($tag_id, fn ($query) => $query->whereHas('tags', fn ($tags) => $tags->where('tags.id', $tag_id)))
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(9)
            ->withQueryString();

        $authors = User::query()->orderBy('full_name')->get();
        $categories = Category::query()->orderBy('name')->get();
        $tags = Tag::query()->orderBy('name')->get();

        return view('blog', compact('blogs', 'authors', 'categories', 'tags', 'q', 'author', 'category_id', 'tag_id'));
    }

    public function GoToShow($id)
    {
        $blog = Blogs::with('users')->with([
            'category',
            'tags',
            'comments' => fn ($query) => $query->with('user')->latest(),
        ])->findOrFail($id);

        $users = User::query()->orderBy('full_name')->get();

        return view('blogs.show', compact('blog', 'users'));
    }

    public function GoToEditBlog($id)
    {
        $blog = Blogs::with('tags')->findOrFail($id);
        $users = User::query()->orderBy('full_name')->get();
        $categories = Category::query()->orderBy('name')->get();
        $tags = Tag::query()->orderBy('name')->get();
        $selectedTagIds = old('tags', $blog->tags->pluck('id')->all());

        return view('blogs.edit', compact('blog', 'users', 'categories', 'tags', 'selectedTagIds'));
    }

    public function GoToCreateUser()
    {
        $statuses = Status::query()->orderBy('id')->get();

        return view('users.create', compact('statuses'));
    }

    public function GoToEditUser($id)
    {
        $user = User::query()->findOrFail($id);
        $statuses = Status::query()->orderBy('id')->get();

        return view('users.edit', compact('user', 'statuses'));
    }

    public function GoToTrash()
    {
        $trashedUsers = User::onlyTrashed()->orderByDesc('deleted_at')->get();
        $trashedBlogs = Blogs::onlyTrashed()
            ->with(['users'])
            ->orderByDesc('deleted_at')
            ->get();

        return view('trash.index', compact('trashedUsers', 'trashedBlogs'));
    }
}
