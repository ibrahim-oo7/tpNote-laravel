<div>
    <!-- Simplicity is an acquired taste. - Katharine Gerould -->
       <center>
            <h2>Liste des événements</h2>

<a href="{{ route('events.create') }}">Ajouter événement</a>
<form method="GET" action="{{ route('events.search') }}">
    <input type="text" name="search" placeholder="Rechercher événement...">
    <button type="submit">Rechercher</button>
</form>


<table border="1">
    <tr>
        <th>Titre</th>
        <th>Date</th>
        <th>Actions</th>
    </tr>
    @foreach($events as $event)
    <tr>
        <td>{{ $event->title }}</td>
        <td>{{ $event->date }}</td>
        <td>
            <a href="{{ route('events.show', $event->id) }}">Voir</a>
            <a href="{{ route('events.edit', $event->id) }}">Modifier</a>

            <form action="{{ route('events.destroy', $event->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
       </center>


</div>
