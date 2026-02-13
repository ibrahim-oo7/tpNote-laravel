<div>
    <!-- An unexamined life is not worth living. - Socrates -->
     <h2>Ajouter événement</h2>

<form action="{{ route('events.store') }}" method="POST">
    @csrf

    <input type="text" name="title" placeholder="Titre"><br>
    <textarea name="description" placeholder="Description"></textarea><br>
    <input type="date" name="date"><br>
    <input type="text" name="location" placeholder="Lieu"><br>

    <label>Speakers :</label><br>
    <select name="speakers[]" multiple>
        @foreach($speakers as $speaker)
            <option value="{{ $speaker->id }}">
                {{ $speaker->name }}
            </option>
        @endforeach
    </select>
    <br><br>

    <button type="submit">Enregistrer</button>
</form>

</div>
