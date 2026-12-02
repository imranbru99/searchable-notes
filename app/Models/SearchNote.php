<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SearchNote extends Model
{
    protected $table = 'search_notes';

    protected $fillable = ['title', 'search_words', 'body', 'found_ok'];

    protected $casts = ['found_ok' => 'boolean'];
}
