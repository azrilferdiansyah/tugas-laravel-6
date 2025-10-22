<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Author extends Model
{
    use HasFactory;

    /**
     * Kolom yang boleh diisi (mass assignment).
     */
    protected $fillable = [
        'name',
        'biography',
        'birth_year',
        'nationality',
    ];

    /**
     * Relasi: 1 Author bisa punya banyak Book.
     */
    public function books()
    {
        return $this->hasMany(Book::class, 'author_id');
    }
}
