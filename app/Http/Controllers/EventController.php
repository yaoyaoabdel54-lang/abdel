<?php

namespace App\Http\Controllers;

class EventController extends Controller
{
    private function events(): array
    {
        return [
            ['id' => 1, 'title' => 'Conférence Laravel', 'date' => '2026-12-20', 'location' => 'Abidjan', 'description' => 'Découverte de Laravel 12.'],
            ['id' => 2, 'title' => 'Atelier PHP', 'date' => '2026-12-22', 'location' => 'Yamoussoukro', 'description' => 'Pratique du PHP moderne.'],
            ['id' => 3, 'title' => 'Hackathon Web', 'date' => '2026-12-27', 'location' => 'Abidjan', 'description' => 'Créer une application en équipe.'],
            ['id' => 4, 'title' => 'Salon du Numérique', 'date' => '2027-01-05', 'location' => 'Bouaké', 'description' => 'Rencontre des acteurs du digital.'],
            ['id' => 5, 'title' => 'Formation MySQL', 'date' => '2027-01-10', 'location' => 'Abidjan', 'description' => 'Bases de données relationnelles.'],
        ];
    }

    public function index()
    {
        return view('events.index', ['events' => $this->events()]);
    }

    public function show(int $event)
    {
        $found = collect($this->events())->firstWhere('id', $event);

        abort_if(!$found, 404);

        return view('events.show', ['event' => $found]);
    }
}