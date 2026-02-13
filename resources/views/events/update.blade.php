<div>
    <!-- Be present above all else. - Naval Ravikant -->
     <h2>Modifier événement</h2>

<form action="{{ route('events.update', $event->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="text" name="title" value="{{ $event->title }}"><br>
    <textarea name="description">{{ $event->description }}</textarea><br>
    <input type="date" name="date" value="{{ $event->date }}"><br>
    <input type="text" name="location" value="{{ $event->location }}"><br>

    <label>Speakers :</label><br>
    <select name="speakers[]" multiple>
        @foreach($speakers as $speaker)
            <option value="{{ $speaker->id }}"
                @if($event->speakers->contains($speaker->id)) selected @endif>
                {{ $speaker->name }}
            </option>
        @endforeach
    </select>
    <br><br>

    <button type="submit">Modifier</button>
</form>

</div>
