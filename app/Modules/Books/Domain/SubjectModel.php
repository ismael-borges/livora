<?php

declare(strict_types=1);

namespace App\Modules\Books\Domain;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class SubjectModel extends Model
{
    protected $table = 'subjects';

    public $timestamps = false;

    protected $fillable = ['description'];

    public function books(): BelongsToMany
    {
        return $this->belongsToMany(BookModel::class, 'book_subject', 'subject_id', 'book_id');
    }
}
