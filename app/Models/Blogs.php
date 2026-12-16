<?php

namespace App\Models;

use App\Support\BlogHtmlSanitizer;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable(['author', 'user_id', 'category_id', 'title', 'description', 'body', 'created'])]
class Blogs extends Model
{
    use SoftDeletes;

    protected $table = 'blogs';

    protected function casts(): array
    {
        return [
            'deleted_at' => 'datetime',
        ];
    }

    public function users()
    {
        return $this->belongsTo(User::class, 'author', 'id')->withTrashed()->withDefault(['full_name' => 'no author']);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function tags()
    {
        return $this->belongsToMany(Tag::class, 'blog_tag', 'blog_id', 'tag_id');
    }

    public function comments()
    {
        return $this->hasMany(Comment::class, 'blog_id');
    }

    protected function safeBody(): Attribute
    {
        return Attribute::get(
            fn (): string => app(BlogHtmlSanitizer::class)->sanitize((string) ($this->attributes['body'] ?? ''))
        );
    }
}
