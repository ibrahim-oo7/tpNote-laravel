<div>
    <!-- It is never too late to be what you might have been. - George Eliot -->
<head>
    <meta charset="utf-8">
    <title>Détails de l'événement</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        h2, h3 { text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        table, th, td { border: 1px solid black; }
        th, td { padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
    </style>
</head>
<body>

    <h2>Détails de l'événement</h2>

    <table>
        <tr>
            <th>Titre</th>
            <td>{{ $event->title }}</td>
        </tr>
        <tr>
            <th>Description</th>
            <td>{{ $event->description }}</td>
        </tr>
        <tr>
            <th>Date</th>
            <td>{{ $event->date }}</td>
        </tr>
        <tr>
            <th>Lieu</th>
            <td>{{ $event->location }}</td>
        </tr>
    </table>

   
    <h3>Participants</h3>
    <table>
        <thead>
            <tr>
                <th>Prénom</th>
                <th>Nom</th>
                <th>Email</th>
                <th>Téléphone</th>
            </tr>
        </thead>
        <tbody>
            @if($event->participants->count() > 0)
                @foreach($event->participants as $participant)
                    <tr>
                        <td>{{ $participant->first_name }}</td>
                        <td>{{ $participant->last_name }}</td>
                        <td>{{ $participant->email }}</td>
                        <td>{{ $participant->phone ?? '-' }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="4" style="text-align: center;">Aucun participant inscrit</td>
                </tr>
            @endif
        </tbody>
    </table>

   
    <h3>Speakers / Intervenants</h3>
    <table>
        <thead>
            <tr>
                <th>Nom</th>
                <th>Email</th>
                <th>Bio</th>
            </tr>
        </thead>
        <tbody>
            @if($event->speakers->count() > 0)
                @foreach($event->speakers as $speaker)
                    <tr>
                        <td>{{ $speaker->name }}</td>
                        <td>{{ $speaker->email }}</td>
                        <td>{{ $speaker->bio ?? '-' }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="3" style="text-align: center;">Aucun speaker associé</td>
                </tr>
            @endif
        </tbody>
    </table>


</div>
