<x-layout title="Événements - EventHub">
    <h1>Liste des événements</h1>

    @foreach($events as $event)
        <x-event-card :event="$event" />
    @endforeach
</x-layout>