<?php

declare(strict_types=1);

namespace App\Modules\Books\Domain;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class BookModel extends Model
{
    protected $table = 'books';

    public $timestamps = false;

    protected $fillable = ['title', 'publisher', 'edition', 'publication_year', 'price'];

    protected function casts(): array
    {
        return [
            'edition' => 'integer',
            'price' => 'decimal:2',
        ];
    }

    public function authors(): BelongsToMany
    {
        return $this->belongsToMany(AuthorModel::class, 'book_author', 'book_id', 'author_id')
            ->orderBy('name');
    }

    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(SubjectModel::class, 'book_subject', 'book_id', 'subject_id')
            ->orderBy('description');
    }
}
