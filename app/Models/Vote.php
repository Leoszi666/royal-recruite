<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Polymorphic vote row. The counter lives on the voted model
// (forum_posts.upvotes); this table only stores who voted what.
class Vote extends Model
{
    protected $fillable = [
        'user_id',
        'votable_id',
        'votable_type',
        'value',
    ];
}
