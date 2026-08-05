<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $fillable = [
        'user_id', 'title','priority', 'done',
        'scheduled_date', 'deadline', 'reminder_sent'
        ];

        protected $casts = [
            'scheduled_date' => 'date',
            'deadline' => 'datetime',
        ];

        public function categories()
        {
            return $this->belongsToMany(Category::class, 'todo_category');
        }

        public function user()
        {
            return $this->belongsTo(User::class);
        }
}
