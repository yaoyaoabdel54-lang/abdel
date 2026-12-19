<x-layout :title="$event['title']">
    <h1>{{ $event['title'] }}</h1>
    <p><strong>Date :</strong> {{ $event['date'] }}</p>
    <p><strong>Lieu :</strong> {{ $event['location'] }}</p>
    <p>{{ $event['description'] }}</p>

    <a href="{{ route('events.index') }}">Retour à la liste</a>
</x-layout>