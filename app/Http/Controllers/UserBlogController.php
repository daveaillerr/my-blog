<?php

namespace App\Http\Controllers;

use App\Http\Requests\BlogRequest;
use App\Http\Requests\CommentRequest;
use App\Http\Requests\UserRequest;
use App\Models\Blogs;
use App\Models\Comment;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class UserBlogController extends Controller
{
    public function showCount(Request $request)
    {
        $q = $request->string('q')->trim()->toString();
        $status_id = $request->filled('status_id') ? $request->integer('status_id') : null;

        $users = User::withCount('blogs')->with('status')
            ->when($q !== '', function ($query) use ($q) {
                $term = '%'.mb_strtolower($q).'%';
                $query->where(function ($inner) use ($term) {
                    $inner->whereRaw('LOWER(full_name) LIKE ?', [$term])
                        ->orWhereRaw('LOWER(email) LIKE ?', [$term]);
                });
            })
            ->when($status_id, fn ($query) => $query->where('status_id', $status_id))
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $statuses = Status::query()->orderBy('id')->get();

        return view('users', compact('users', 'statuses', 'q', 'status_id'));
    }

    public function addUser(UserRequest $request)
    {
        DB::table('users')->insert([
            'full_name' => $request->input('full_name'),
            'name' => $request->input('full_name'),
            'email' => $request->input('email'),
            'status_id' => $request->input('status_id'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect('/users')->with('status', 'User saved');
    }

    public function createBlog(BlogRequest $request)
    {
        $id = DB::table('blogs')->insertGetId([
            'title' => $request->input('title'),
            'description' => $request->input('description') ?: null,
            'author' => $request->input('author'),
            'user_id' => $request->input('author'),
            'category_id' => $request->input('category_id'),
            'body' => $request->input('body'),
            'created' => $request->input('created') ?? date('F j, Y'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $blog = Blogs::query()->find($id);
        $blog->tags()->sync($request->validated('tags') ?? []);

        return redirect('/blogs/'.$id)->with('status', 'Blog published');
    }

    public function updateUser(UserRequest $request, $id)
    {
        $user = User::query()->findOrFail($id);
        $data = $request->safe()->only(['full_name', 'email', 'status_id']);
        $data['name'] = $data['full_name'];
        $user->update($data);

        return redirect('/users')->with('status', 'User updated');
    }

    public function deleteUser($id)
    {
        $user = User::query()->findOrFail($id);
        $user->delete();

        return redirect('/users')->with('status', 'User moved to trash');
    }

    public function updateBlog(BlogRequest $request, $id)
    {
        $blog = Blogs::query()->findOrFail($id);
        $data = $request->safe()->only(['author', 'category_id', 'title', 'description', 'body']);
        $data['user_id'] = $data['author'];
        $data['description'] = $data['description'] ?: null;

        if (blank($blog->created)) {
            $data['created'] = now()->format('F j, Y');
        }

        $blog->update($data);
        $blog->tags()->sync($request->validated('tags') ?? []);

        return redirect('/blogs/'.$blog->id)->with('status', 'Blog updated');
    }

    public function deleteBlog($id)
    {
        $blog = Blogs::query()->findOrFail($id);
        $blog->delete();

        return redirect('/blogs')->with('status', 'Blog moved to trash');
    }

    public function addComment(CommentRequest $request, $id)
    {
        $blog = Blogs::query()->findOrFail($id);
        $blog->comments()->create($request->safe()->only(['user_id', 'body']));

        return redirect('/blogs/'.$blog->id)->with('status', 'Comment posted');
    }

    public function deleteComment($id)
    {
        $comment = Comment::query()->findOrFail($id);
        $blogId = $comment->blog_id;
        $comment->forceDelete();

        return redirect('/blogs/'.$blogId)->with('status', 'Comment deleted');
    }

    public function restoreUser($id)
    {
        User::onlyTrashed()->findOrFail($id)->restore();

        return redirect('/trash')->with('status', 'User restored');
    }

    public function forceDestroyUser($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);

        $blogIds = Blogs::withTrashed()->where('author', $user->id)->pluck('id');

        Comment::withTrashed()
            ->where(function ($query) use ($user, $blogIds) {
                $query->where('user_id', $user->id)
                    ->orWhereIn('blog_id', $blogIds);
            })
            ->forceDelete();

        Blogs::withTrashed()->where('author', $user->id)->get()->each(function (Blogs $blog) {
            $blog->tags()->detach();
            $blog->forceDelete();
        });

        $user->forceDelete();

        return redirect('/trash')->with('status', 'User permanently deleted');
    }

    public function restoreBlog($id)
    {
        Blogs::onlyTrashed()->findOrFail($id)->restore();

        return redirect('/trash')->with('status', 'Blog restored');
    }

    public function forceDestroyBlog($id)
    {
        $blog = Blogs::onlyTrashed()->findOrFail($id);

        Comment::withTrashed()->where('blog_id', $blog->id)->forceDelete();
        $blog->tags()->detach();
        $blog->forceDelete();

        return redirect('/trash')->with('status', 'Blog permanently deleted');
    }
}
