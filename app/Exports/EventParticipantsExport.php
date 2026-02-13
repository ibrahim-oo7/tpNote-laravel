<?php

namespace App\Exports;

use App\Models\Event;
use Maatwebsite\Excel\Concerns\FromArray;

class EventParticipantsExport implements FromArray
{
    protected $eventId;

    public function __construct($eventId)
    {
        $this->eventId = $eventId;
    }

    public function array(): array
    {
        $event = Event::with(['participants', 'speakers'])->findOrFail($this->eventId);

        $rows = [];

        
        $rows[] = ['Titre', $event->title];
        $rows[] = ['Description', $event->description];
        $rows[] = ['Date', $event->date];
        $rows[] = ['Lieu', $event->location];
        $rows[] = []; 
        
        $rows[] = ['Participants'];
        $rows[] = ['Prénom', 'Nom', 'Email', 'Téléphone', 'Registered At'];
        foreach ($event->participants as $p) {
            $rows[] = [
                $p->first_name,
                $p->last_name,
                $p->email,
                $p->phone ?? '-',
                $p->pivot->registered_at,
            ];
        }

        $rows[] = [];

       
        $rows[] = ['Speakers / Intervenants'];
        $rows[] = ['Nom', 'Email', 'Bio', 'Topic'];
        foreach ($event->speakers as $s) {
            $rows[] = [
                $s->name,
                $s->email,
                $s->bio ?? '-',
                $s->pivot->topic ?? '-',
            ];
        }

        return $rows;
    }
}
