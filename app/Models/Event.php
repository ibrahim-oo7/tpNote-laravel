<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;
     public function user() {
        return $this->belongsTo(User::class);
    }

    public function participants() {
        return $this->belongsToMany(Participant::class, 'event_participant')
                    ->withPivot('registered_at');
    }

    public function speakers() {
        return $this->belongsToMany(Speaker::class, 'event_speaker')
                    ->withPivot('topic');
    }
}
