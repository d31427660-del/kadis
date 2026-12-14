<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizResult extends Model
{
    protected $table = 'quiz_results';

    protected $fillable = [
        'user_id',
        'session_id',
        'skin_type',
        'skin_goal',
        'skin_concern',
        'email',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
