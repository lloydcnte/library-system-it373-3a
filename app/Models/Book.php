<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;          // Laravel wrote this line - keep it

    protected $fillable = ['title', 'author', 'year', 'cover', 'category_id'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function loans()
    {
        return $this->hasMany(Loan::class);
    }

    public function activeLoan()
    {
        return $this->hasOne(Loan::class)->whereNull('returned_at');
    }

    /** Generated covers live in public/auto-covers; uploaded ones in storage/app/public. */
    public function coverUrl(): ?string
    {
        if (! $this->cover) {
            return null;
        }

        return str_starts_with($this->cover, 'auto-covers/')
            ? asset($this->cover)
            : asset('storage/' . $this->cover);
    }

    public function isAvailable(): bool
    {
        return $this->activeLoan === null;
    }
}
