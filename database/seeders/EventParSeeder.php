<?php

namespace Database\Seeders;

use App\Models\Event;
use App\Models\Participant;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class EventParSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
      
    $events = Event::factory(5)->create();

    $participants = Participant::factory(10)->create();
 
    foreach ($events as $event) {
       
        $eventParticipants = $participants->random(rand(3,5));

        foreach ($eventParticipants as $participant) {
            $event->participants()->attach($participant->id, [
                'registered_at' => now()
            ]);
        }
    }
}

    }

