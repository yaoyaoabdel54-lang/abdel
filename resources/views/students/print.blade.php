<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Fiche étudiant · {{ $student->fullName() }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="school-app print-page">
    <div class="print-toolbar">
        <a class="button button-ghost" href="{{ route('students.show', $student) }}">← Retour au dossier</a>
        <button class="button button-primary" type="button" onclick="window.print()">
            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M7 14h10v7H7zm10-4h.01"/></svg>
            Imprimer cette fiche
        </button>
    </div>
    <main class="print-sheet">
        <header class="print-header">
            <div class="print-brand"><span class="brand-mark">s</span><span><strong>scola</strong><small>GESTION SCOLAIRE</small></span></div>
            <div class="print-document-label"><span>ANNÉE ACADÉMIQUE</span><strong>{{ $student->academic_year }}</strong></div>
        </header>
        <div class="print-title"><span>FICHE D’INSCRIPTION</span><h1>{{ $student->fullName() }}</h1><p>Matricule : {{ $student->matricule }}</p></div>
        <div class="print-section">
            <h2>01 · Informations personnelles</h2>
            <dl class="print-fields">
                <div><dt>Nom</dt><dd>{{ $student->last_name }}</dd></div>
                <div><dt>Prénoms</dt><dd>{{ $student->first_names }}</dd></div>
                <div><dt>Sexe</dt><dd>{{ $student->sex }}</dd></div>
                <div><dt>Date de naissance</dt><dd>{{ $student->date_of_birth->format('d/m/Y') }}</dd></div>
                <div><dt>Lieu de naissance</dt><dd>{{ $student->birth_place }}</dd></div>
                <div><dt>Nationalité</dt><dd>{{ $student->nationality }}</dd></div>
                <div><dt>Téléphone</dt><dd>{{ $student->phone }}</dd></div>
                <div><dt>E-mail</dt><dd>{{ $student->email ?: 'Non renseigné' }}</dd></div>
                <div class="print-field-wide"><dt>Adresse</dt><dd>{{ $student->address }}</dd></div>
            </dl>
        </div>
        <div class="print-section">
            <h2>02 · Informations académiques</h2>
            <dl class="print-fields">
                <div class="print-field-wide"><dt>Établissement</dt><dd>{{ $student->establishment }}</dd></div>
                <div><dt>Filière</dt><dd>{{ $student->program }}</dd></div>
                <div><dt>Niveau</dt><dd>{{ $student->level }}</dd></div>
                <div><dt>Classe / groupe</dt><dd>{{ $student->class_name }}</dd></div>
                <div><dt>Statut</dt><dd>{{ $student->status }}</dd></div>
            </dl>
        </div>
        <div class="print-section">
            <h2>03 · Responsable légal</h2>
            <dl class="print-fields">
                <div><dt>Nom complet</dt><dd>{{ $student->guardian_name }}</dd></div>
                <div><dt>Téléphone</dt><dd>{{ $student->guardian_phone }}</dd></div>
                <div><dt>Profession</dt><dd>{{ $student->guardian_profession }}</dd></div>
                <div class="print-field-wide"><dt>Adresse</dt><dd>{{ $student->guardian_address }}</dd></div>
            </dl>
        </div>
        <div class="print-section">
            <h2>04 · Documents administratifs</h2>
            @if (count($student->administrative_documents ?? []))
                <ul class="print-documents">
                    @foreach ($student->administrative_documents as $document)
                        <li>{{ $document['name'] }}</li>
                    @endforeach
                </ul>
            @else
                <p class="print-no-documents">Aucun document joint.</p>
            @endif
        </div>
        <footer class="print-footer"><span>Document généré le {{ now()->format('d/m/Y') }}</span><span>Signature du responsable : __________________________</span></footer>
    </main>
    <script>window.addEventListener('load', () => window.print());</script>
</body>
</html>
