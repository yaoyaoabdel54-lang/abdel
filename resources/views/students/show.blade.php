<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $student->fullName() }} · Dossier étudiant</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="school-app">
    <div class="detail-shell">
        <header class="detail-topbar">
            <a class="brand brand-light" href="{{ route('students.index') }}">
                <span class="brand-mark">s</span>
                <span class="brand-copy"><strong>scola</strong><small>GESTION SCOLAIRE</small></span>
            </a>
            <a class="button button-ghost" href="{{ route('students.index') }}">← Retour au répertoire</a>
        </header>

        <main class="detail-content">
            @if (session('success'))
                <div class="flash-message" role="status"><span class="flash-check">✓</span>{{ session('success') }}</div>
            @endif
            <section class="detail-hero">
                <div class="detail-person">
                    @if ($student->photo_path)
                        <img class="detail-avatar" src="{{ route('students.photo', $student) }}" alt="Photo de {{ $student->fullName() }}">
                    @else
                        <span class="detail-avatar detail-avatar-fallback">{{ mb_strtoupper(mb_substr($student->first_names, 0, 1).mb_substr($student->last_name, 0, 1)) }}</span>
                    @endif
                    <div>
                        <span class="eyebrow"><span class="eyebrow-line"></span> DOSSIER ÉTUDIANT</span>
                        <h1>{{ $student->fullName() }}</h1>
                        <p>{{ $student->matricule }} <span class="detail-dot">·</span> Inscrit le {{ $student->created_at->format('d/m/Y') }}</p>
                    </div>
                </div>
                <div class="detail-actions">
                    <a class="button button-outline" href="{{ route('students.print', $student) }}" target="_blank" rel="noopener">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M7 8V3h10v5M7 17H5a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><path d="M7 14h10v7H7zm10-4h.01"/></svg>
                        Imprimer la fiche
                    </a>
                    <a class="button button-primary" href="{{ route('students.edit', $student) }}">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 5 5 5M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"/></svg>
                        Modifier
                    </a>
                </div>
            </section>

            <section class="detail-status-bar">
                <span>Statut de l’inscription</span>
                <span class="status-badge status-{{ \Illuminate\Support\Str::slug($student->status) }}">{{ $student->status }}</span>
                <span class="detail-status-divider"></span>
                <span>Année académique <strong>{{ $student->academic_year }}</strong></span>
            </section>

            <div class="detail-grid">
                <section class="detail-card">
                    <div class="detail-card-heading"><span class="section-number">01</span><div><h2>Informations personnelles</h2><p>Identité et coordonnées</p></div></div>
                    <dl class="detail-fields">
                        <div><dt>Nom complet</dt><dd>{{ $student->fullName() }}</dd></div>
                        <div><dt>Sexe</dt><dd>{{ $student->sex }}</dd></div>
                        <div><dt>Date de naissance</dt><dd>{{ $student->date_of_birth->format('d/m/Y') }}</dd></div>
                        <div><dt>Lieu de naissance</dt><dd>{{ $student->birth_place }}</dd></div>
                        <div><dt>Nationalité</dt><dd>{{ $student->nationality }}</dd></div>
                        <div><dt>Téléphone</dt><dd>{{ $student->phone }}</dd></div>
                        <div><dt>E-mail</dt><dd>{{ $student->email ?: 'Non renseigné' }}</dd></div>
                        <div class="detail-field-wide"><dt>Adresse</dt><dd>{{ $student->address }}</dd></div>
                    </dl>
                </section>

                <section class="detail-card">
                    <div class="detail-card-heading"><span class="section-number">02</span><div><h2>Informations académiques</h2><p>Établissement et parcours</p></div></div>
                    <dl class="detail-fields">
                        <div class="detail-field-wide"><dt>Établissement</dt><dd>{{ $student->establishment }}</dd></div>
                        <div><dt>Filière</dt><dd>{{ $student->program }}</dd></div>
                        <div><dt>Niveau</dt><dd>{{ $student->level }}</dd></div>
                        <div><dt>Classe / groupe</dt><dd>{{ $student->class_name }}</dd></div>
                        <div><dt>Année académique</dt><dd>{{ $student->academic_year }}</dd></div>
                    </dl>
                </section>

                <section class="detail-card">
                    <div class="detail-card-heading"><span class="section-number">03</span><div><h2>Responsable légal</h2><p>Personne à contacter</p></div></div>
                    <dl class="detail-fields">
                        <div><dt>Nom complet</dt><dd>{{ $student->guardian_name }}</dd></div>
                        <div><dt>Téléphone</dt><dd>{{ $student->guardian_phone }}</dd></div>
                        <div><dt>Profession</dt><dd>{{ $student->guardian_profession }}</dd></div>
                        <div class="detail-field-wide"><dt>Adresse</dt><dd>{{ $student->guardian_address }}</dd></div>
                    </dl>
                </section>

                <section class="detail-card">
                    <div class="detail-card-heading"><span class="section-number">04</span><div><h2>Documents administratifs</h2><p>Pièces jointes au dossier</p></div></div>
                    @if (count($student->administrative_documents ?? []))
                        <div class="detail-documents">
                            @foreach ($student->administrative_documents as $document)
                                <div class="detail-document-row">
                                    <span class="document-file-icon"><svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6m-10 5h4m-4 4h4"/></svg></span>
                                    <a href="{{ route('students.documents.download', [$student, $document['id']]) }}">{{ $document['name'] }}</a>
                                    <form method="POST" action="{{ route('students.documents.destroy', [$student, $document['id']]) }}" data-confirm-delete="{{ $document['name'] }}">
                                        @csrf
                                        @method('DELETE')
                                        <button class="icon-action icon-action-danger" type="submit" title="Supprimer le document" aria-label="Supprimer {{ $document['name'] }}">
                                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18m-2 0-.9 14H5.9L5 6m4 0V4h6v2m-5 4v6m4-6v6"/></svg>
                                        </button>
                                    </form>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="detail-empty">Aucun document n’a été ajouté à ce dossier.</p>
                    @endif
                </section>
            </div>
            <footer class="page-footer"><span>© {{ now()->year }} Scola</span><span>Informations enregistrées dans la base de données de l’établissement.</span></footer>
        </main>
    </div>
</body>
</html>
