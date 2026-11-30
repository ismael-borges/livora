<?php

declare(strict_types=1);

namespace App\Modules\Books\Domain;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class AuthorModel extends Model
{
    protected $table = 'authors';

    public $timestamps = false;

    protected $fillable = ['name'];

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(BookModel::class, 'book_author', 'author_id', 'book_id');
    }
}
