<div>
    <!-- No surplus words or unnecessary actions. - Marcus Aurelius -->
     <h2>Détails de l'événement</h2>


<div>
    <p><strong>Titre:</strong> {{ $event->title }}</p>
    <p><strong>Description:</strong> {{ $event->description }}</p>
    <p><strong>Date:</strong> {{ $event->date }}</p>
    <p><strong>Lieu:</strong> {{ $event->location }}</p>
</div>

<hr>


<div>
    <h3>Participants</h3>
    @if($event->participants->count() > 0)
        <ul>
            @foreach($event->participants as $participant)
                <li>{{ $participant->first_name }} {{ $participant->last_name }} - {{ $participant->email }}</li>
            @endforeach
        </ul>
    @else
        <p>Aucun participant inscrit.</p>
    @endif
</div>

<hr>


<div>
    <h3>Speakers / Intervenants</h3>
    @if($event->speakers->count() > 0)
        <ul>
            @foreach($event->speakers as $speaker)
                <li>{{ $speaker->name }} - {{ $speaker->email }}</li>
            @endforeach
        </ul>
    @else
        <p>Aucun speaker associé.</p>
    @endif
</div>

<hr>

<div>
    <a href="{{ route('events.pdf', $event->id) }}">
        <button>Générer PDF</button>
    </a>
</div>
<a href="{{ route('events.export-excel', $event->id) }}">
    <button>Exporter Excel</button>
</a>


</div>
