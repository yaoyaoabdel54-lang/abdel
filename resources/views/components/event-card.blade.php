@props(['event'])

<article class="card">
    <h2>
        <a href="{{ route('events.show', $event['id']) }}">
            {{ $event['title'] }}
        </a>
    </h2>
    <p class="meta">📅 {{ $event['date'] }} &nbsp; 📍 {{ $event['location'] }}</p>
    <p>{{ $event['description'] }}</p>
</article>