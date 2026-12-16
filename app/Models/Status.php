<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['display_name'])]
class Status extends Model
{
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    protected function name(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->display_name);
    }
}
