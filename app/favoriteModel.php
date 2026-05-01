<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use App\UserModel;

class favoriteModel extends Model
{
    protected $table = 'favorites';

    protected $fillable = [
        'user_id', 'imdb_id', 'title', 'year', 'poster',
        '','',
    ];
    public function user()
    {
        return $this->belongsTo(UserModel::class);
    }
}
