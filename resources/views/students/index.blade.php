<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Inscriptions étudiantes · Scola</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="school-app">
    <div class="app-shell">
        <aside class="sidebar">
            <a class="brand" href="{{ route('students.index') }}" aria-label="Scola, accueil">
                <span class="brand-mark">s</span>
                <span class="brand-copy"><strong>scola</strong><small>GESTION SCOLAIRE</small></span>
            </a>

            <div class="sidebar-label">ESPACE DE GESTION</div>
            <nav class="side-nav" aria-label="Navigation principale">
                <a class="side-link" href="{{ route('students.index') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="3.5" width="7" height="7" rx="1.5"/><rect x="3.5" y="13.5" width="7" height="7" rx="1.5"/><rect x="13.5" y="13.5" width="7" height="7" rx="1.5"/></svg>
                    <span>Tableau de bord</span>
                </a>
                <a class="side-link active" href="{{ route('students.index') }}" aria-current="page">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3 20v-1.5a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5V20M17 11h5m-2.5-2.5v5"/></svg>
                    <span>Étudiants</span>
                    <span class="nav-count">{{ $stats['total'] }}</span>
                </a>
                <a class="side-link" href="{{ route('profile.edit') }}">
                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="m19.4 15 .1.1 1.1.9-1.2 2.1-1.4-.5a7.6 7.6 0 0 1-1.3.8l-.3 1.5h-2.4l-.3-1.5a7.6 7.6 0 0 1-1.3-.8l-1.4.5-1.2-2.1 1.1-.9a7 7 0 0 1 0-1.6l-1.1-.9 1.2-2.1 1.4.5a7.6 7.6 0 0 1 1.3-.8l.3-1.5h2.4l.3 1.5a7.6 7.6 0 0 1 1.3.8l1.4-.5 1.2 2.1-1.1.9a7 7 0 0 1 0 1.6Z"/></svg>
                    <span>Mon compte</span>
                </a>
            </nav>

            <div class="sidebar-bottom">
                <div class="help-card">
                    <span class="help-icon">?</span>
                    <strong>Besoin d’aide ?</strong>
                    <p>Votre espace de gestion, simplement.</p>
                </div>
                <div class="sidebar-user">
                    <span class="user-avatar">{{ mb_strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="user-details"><strong>{{ auth()->user()->name }}</strong><small>Administrateur</small></span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="logout-button" type="submit" aria-label="Se déconnecter" title="Se déconnecter">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M10 17l5-5-5-5m5 5H3m9-9h6a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2h-6"/></svg>
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div class="main-shell">
            <header class="topbar">
                <div class="breadcrumbs"><span>Administration</span><span class="crumb-divider">/</span><strong>Étudiants</strong></div>
                <div class="topbar-meta"><span class="online-dot"></span><span>Votre espace est à jour</span><span class="topbar-divider"></span><span>{{ now()->locale('fr')->translatedFormat('l d F Y') }}</span></div>
            </header>

            <main class="page-content">
                @if (session('success'))
                    <div class="flash-message" role="status">
                        <span class="flash-check">✓</span>
                        <span>{{ session('success') }}</span>
                        <button type="button" class="flash-close" data-dismiss-flash aria-label="Fermer">×</button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="validation-summary" role="alert">
                        <strong>Vérifiez les informations saisies.</strong>
                        <span>{{ $errors->first() }}</span>
                    </div>
                @endif

                <section class="page-heading">
                    <div>
                        <div class="eyebrow"><span class="eyebrow-line"></span> VOTRE ÉTABLISSEMENT, EN UN COUP D’ŒIL</div>
                        <h1>Gestion des étudiants</h1>
                        <p>Organisez les inscriptions et suivez chaque parcours scolaire en toute simplicité.</p>
                    </div>
                    <a class="button button-primary heading-action" href="#student-form">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 5v14m-7-7h14"/></svg>
                        Nouvelle inscription
                    </a>
                </section>

                <section class="stats-grid" aria-label="Résumé des inscriptions">
                    <article class="stat-card">
                        <span class="stat-icon stat-icon-blue">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3 20v-1.5a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5V20m2-9h5m-2.5-2.5v5"/></svg>
                        </span>
                        <div class="stat-copy"><span>Étudiants inscrits</span><strong>{{ number_format($stats['total'], 0, ',', ' ') }}</strong><small>Dans votre établissement</small></div>
                        <span class="stat-trend">Total</span>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon-green">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m5 12 4 4L19 6"/></svg>
                        </span>
                        <div class="stat-copy"><span>Inscriptions actives</span><strong>{{ number_format($stats['active'], 0, ',', ' ') }}</strong><small>Étudiants en cours</small></div>
                        <span class="stat-trend trend-green">Actifs</span>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon-amber">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="8.5"/><path d="M12 7v5l3 2"/></svg>
                        </span>
                        <div class="stat-copy"><span>À finaliser</span><strong>{{ number_format($stats['pending'], 0, ',', ' ') }}</strong><small>Dossiers en attente</small></div>
                        <span class="stat-trend trend-amber">À suivre</span>
                    </article>
                    <article class="stat-card">
                        <span class="stat-icon stat-icon-violet">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 3v18m-6-6 6 6 6-6M6 7l6-4 6 4"/></svg>
                        </span>
                        <div class="stat-copy"><span>Nouveaux dossiers</span><strong>{{ number_format($stats['new_this_month'], 0, ',', ' ') }}</strong><small>Ce mois-ci</small></div>
                        <span class="stat-trend trend-violet">Ce mois</span>
                    </article>
                </section>

                <section class="form-card" id="student-form">
                    <div class="card-heading form-heading">
                        <div class="card-title-wrap">
                            <span class="section-icon">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6M8 13h8m-8 4h8"/></svg>
                            </span>
                            <div>
                                <h2>{{ $student ? 'Modifier le dossier' : 'Nouvelle inscription' }}</h2>
                                <p>{{ $student ? 'Mettez à jour les informations de l’étudiant.' : 'Complétez les informations pour créer un dossier étudiant.' }}</p>
                            </div>
                        </div>
                        <span class="required-note"><span>*</span> Champs obligatoires</span>
                    </div>

                    <form
                        class="student-form"
                        method="POST"
                        action="{{ $student ? route('students.update', $student) : route('students.store') }}"
                        enctype="multipart/form-data"
                    >
                        @csrf
                        @if ($student)
                            @method('PUT')
                        @endif

                        <section class="form-section">
                            <div class="form-section-heading">
                                <span class="section-number">01</span>
                                <div><h3>Informations personnelles</h3><p>Les informations d’identité de l’étudiant</p></div>
                            </div>
                            <div class="field-grid">
                                <div class="field-group">
                                    <label for="matricule">Matricule</label>
                                    <div class="input-with-icon">
                                        <input class="field-control readonly-control" id="matricule" type="text" value="{{ $student?->matricule ?? 'Attribué automatiquement après validation' }}" readonly>
                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 8v4l2.5 2.5m5.5-2.5a8 8 0 1 1-16 0 8 8 0 0 1 16 0Z"/></svg>
                                    </div>
                                    <small class="field-hint">Généré automatiquement à l’enregistrement</small>
                                </div>
                                <div class="field-group">
                                    <label for="last_name">Nom <span class="required">*</span></label>
                                    <input class="field-control @error('last_name') is-invalid @enderror" id="last_name" name="last_name" value="{{ old('last_name', $student?->last_name) }}" autocomplete="family-name" required>
                                    @error('last_name')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="first_names">Prénoms <span class="required">*</span></label>
                                    <input class="field-control @error('first_names') is-invalid @enderror" id="first_names" name="first_names" value="{{ old('first_names', $student?->first_names) }}" autocomplete="given-name" required>
                                    @error('first_names')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="sex">Sexe <span class="required">*</span></label>
                                    <select class="field-control @error('sex') is-invalid @enderror" id="sex" name="sex" required>
                                        <option value="">Sélectionner</option>
                                        @foreach (['Femme', 'Homme'] as $sex)
                                            <option value="{{ $sex }}" @selected(old('sex', $student?->sex) === $sex)>{{ $sex }}</option>
                                        @endforeach
                                    </select>
                                    @error('sex')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="date_of_birth">Date de naissance <span class="required">*</span></label>
                                    <input class="field-control @error('date_of_birth') is-invalid @enderror" id="date_of_birth" name="date_of_birth" type="date" value="{{ old('date_of_birth', $student?->date_of_birth?->format('Y-m-d')) }}" required>
                                    @error('date_of_birth')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="birth_place">Lieu de naissance <span class="required">*</span></label>
                                    <input class="field-control @error('birth_place') is-invalid @enderror" id="birth_place" name="birth_place" value="{{ old('birth_place', $student?->birth_place) }}" required>
                                    @error('birth_place')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="nationality">Nationalité <span class="required">*</span></label>
                                    <select class="field-control @error('nationality') is-invalid @enderror" id="nationality" name="nationality" required>
                                        <option value="">Sélectionner une nationalité</option>
                                        @foreach (['Ivoirienne', 'Béninoise', 'Burkinabè', 'Camerounaise', 'Française', 'Ghanéenne', 'Guinéenne', 'Malienne', 'Nigérienne', 'Sénégalaise', 'Togolaise', 'Autre'] as $nationality)
                                            <option value="{{ $nationality }}" @selected(old('nationality', $student?->nationality) === $nationality)>{{ $nationality }}</option>
                                        @endforeach
                                    </select>
                                    @error('nationality')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="phone">Téléphone <span class="required">*</span></label>
                                    <input class="field-control @error('phone') is-invalid @enderror" id="phone" name="phone" type="tel" value="{{ old('phone', $student?->phone) }}" autocomplete="tel" placeholder="+225 07 00 00 00 00" required>
                                    @error('phone')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="email">Adresse e-mail</label>
                                    <input class="field-control @error('email') is-invalid @enderror" id="email" name="email" type="email" value="{{ old('email', $student?->email) }}" autocomplete="email" placeholder="nom@exemple.com">
                                    @error('email')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group field-span-2">
                                    <label for="address">Adresse de résidence <span class="required">*</span></label>
                                    <textarea class="field-control field-textarea @error('address') is-invalid @enderror" id="address" name="address" rows="2" autocomplete="street-address" required>{{ old('address', $student?->address) }}</textarea>
                                    @error('address')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group field-span-2 photo-upload-group">
                                    <label for="photo">Photo de l’étudiant</label>
                                    <div class="photo-upload">
                                        <div class="photo-preview-wrap">
                                            <img
                                                id="photo-preview"
                                                class="photo-preview"
                                                src="{{ $student?->photo_path ? route('students.photo', $student) : '' }}"
                                                alt="Aperçu de la photo de l’étudiant"
                                                @if (! $student?->photo_path) hidden @endif
                                            >
                                            <span id="photo-placeholder" class="photo-placeholder" @if ($student?->photo_path) hidden @endif>
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="8" r="3.5"/><path d="M4.5 21a7.5 7.5 0 0 1 15 0"/></svg>
                                            </span>
                                        </div>
                                        <div class="photo-upload-copy">
                                            <strong>Ajoutez une photo de profil</strong>
                                            <span>JPG, PNG ou WEBP · 2 Mo maximum</span>
                                            <label class="button button-outline upload-button" for="photo">Choisir une photo</label>
                                        </div>
                                        <input class="visually-hidden" id="photo" name="photo" type="file" accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp" data-photo-input>
                                    </div>
                                    @error('photo')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                            </div>
                        </section>

                        <section class="form-section">
                            <div class="form-section-heading">
                                <span class="section-number">02</span>
                                <div><h3>Informations académiques</h3><p>Le parcours et l’affectation de l’étudiant</p></div>
                            </div>
                            <div class="field-grid">
                                <div class="field-group">
                                    <label for="academic_year">Année académique <span class="required">*</span></label>
                                    <select class="field-control @error('academic_year') is-invalid @enderror" id="academic_year" name="academic_year" required>
                                        <option value="">Sélectionner</option>
                                        @foreach (range((int) now()->year - 1, (int) now()->year + 2) as $year)
                                            @php($yearValue = $year.'/'.($year + 1))
                                            <option value="{{ $yearValue }}" @selected(old('academic_year', $student?->academic_year ?? now()->year.'/'.(now()->year + 1)) === $yearValue)>{{ $yearValue }}</option>
                                        @endforeach
                                    </select>
                                    @error('academic_year')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="establishment">Établissement <span class="required">*</span></label>
                                    <input class="field-control @error('establishment') is-invalid @enderror" id="establishment" name="establishment" list="establishment-options" value="{{ old('establishment', $student?->establishment) }}" placeholder="Nom de l’établissement" required>
                                    <datalist id="establishment-options">
                                        <option value="Université Félix Houphouët-Boigny">
                                        <option value="Institut National Polytechnique Félix Houphouët-Boigny">
                                        <option value="Université Nangui Abrogoua">
                                        <option value="Université Alassane Ouattara">
                                    </datalist>
                                    @error('establishment')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="program">Filière <span class="required">*</span></label>
                                    <input class="field-control @error('program') is-invalid @enderror" id="program" name="program" list="program-options" value="{{ old('program', $student?->program) }}" placeholder="Ex. Informatique" required>
                                    <datalist id="program-options">
                                        <option value="Informatique">
                                        <option value="Gestion et administration">
                                        <option value="Droit">
                                        <option value="Sciences économiques">
                                        <option value="Lettres modernes">
                                        <option value="Sciences de la santé">
                                    </datalist>
                                    @error('program')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="level">Niveau <span class="required">*</span></label>
                                    <input class="field-control @error('level') is-invalid @enderror" id="level" name="level" list="level-options" value="{{ old('level', $student?->level) }}" placeholder="Ex. Licence 1" required>
                                    <datalist id="level-options">
                                        <option value="Licence 1"><option value="Licence 2"><option value="Licence 3">
                                        <option value="Master 1"><option value="Master 2"><option value="Doctorat">
                                    </datalist>
                                    @error('level')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="class_name">Classe / Groupe <span class="required">*</span></label>
                                    <input class="field-control @error('class_name') is-invalid @enderror" id="class_name" name="class_name" value="{{ old('class_name', $student?->class_name) }}" placeholder="Ex. L1 Informatique — Groupe A" required>
                                    @error('class_name')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="status">Statut de l’inscription <span class="required">*</span></label>
                                    <select class="field-control @error('status') is-invalid @enderror" id="status" name="status" required>
                                        @foreach ($statuses as $status)
                                            <option value="{{ $status }}" @selected(old('status', $student?->status ?? 'Actif') === $status)>{{ $status }}</option>
                                        @endforeach
                                    </select>
                                    @error('status')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                            </div>
                        </section>

                        <section class="form-section">
                            <div class="form-section-heading">
                                <span class="section-number">03</span>
                                <div><h3>Responsable légal</h3><p>La personne à contacter en cas de besoin</p></div>
                            </div>
                            <div class="field-grid">
                                <div class="field-group">
                                    <label for="guardian_name">Nom complet <span class="required">*</span></label>
                                    <input class="field-control @error('guardian_name') is-invalid @enderror" id="guardian_name" name="guardian_name" value="{{ old('guardian_name', $student?->guardian_name) }}" required>
                                    @error('guardian_name')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="guardian_phone">Téléphone <span class="required">*</span></label>
                                    <input class="field-control @error('guardian_phone') is-invalid @enderror" id="guardian_phone" name="guardian_phone" type="tel" value="{{ old('guardian_phone', $student?->guardian_phone) }}" required>
                                    @error('guardian_phone')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="guardian_profession">Profession <span class="required">*</span></label>
                                    <input class="field-control @error('guardian_profession') is-invalid @enderror" id="guardian_profession" name="guardian_profession" value="{{ old('guardian_profession', $student?->guardian_profession) }}" required>
                                    @error('guardian_profession')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                                <div class="field-group">
                                    <label for="guardian_address">Adresse <span class="required">*</span></label>
                                    <input class="field-control @error('guardian_address') is-invalid @enderror" id="guardian_address" name="guardian_address" value="{{ old('guardian_address', $student?->guardian_address) }}" required>
                                    @error('guardian_address')<small class="field-error">{{ $message }}</small>@enderror
                                </div>
                            </div>
                        </section>

                        <section class="form-section documents-section">
                            <div class="form-section-heading">
                                <span class="section-number">04</span>
                                <div><h3>Documents administratifs</h3><p>Joignez les pièces nécessaires au dossier</p></div>
                            </div>
                            <label class="document-dropzone" for="documents">
                                <span class="document-upload-icon">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 16V4m-5 5 5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"/></svg>
                                </span>
                                <span class="document-upload-copy"><strong>Glissez vos documents ici</strong><small>ou <span>parcourez vos fichiers</span> · PDF, JPG ou PNG · 10 Mo max. par fichier</small></span>
                                <input class="visually-hidden" id="documents" name="documents[]" type="file" accept=".pdf,.jpg,.jpeg,.png,application/pdf,image/jpeg,image/png" multiple data-documents-input>
                            </label>
                            <p class="selected-files" data-selected-files aria-live="polite"></p>
                            @error('documents')<small class="field-error">{{ $message }}</small>@enderror
                            @error('documents.*')<small class="field-error">{{ $message }}</small>@enderror

                            @if ($student && count($student->administrative_documents ?? []))
                                <div class="existing-documents">
                                    <strong class="existing-documents-title">Documents déjà ajoutés</strong>
                                    @foreach ($student->administrative_documents as $document)
                                        <label class="existing-document">
                                            <span class="document-file-icon">
                                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><path d="M14 2v6h6m-10 5h4m-4 4h4"/></svg>
                                            </span>
                                            <a href="{{ route('students.documents.download', [$student, $document['id']]) }}">{{ $document['name'] }}</a>
                                            <span class="remove-document"><input type="checkbox" name="remove_documents[]" value="{{ $document['id'] }}"> Retirer</span>
                                        </label>
                                    @endforeach
                                </div>
                            @endif
                        </section>

                        <div class="form-footer">
                            <p><span class="required">*</span> Les champs marqués sont obligatoires.</p>
                            <div class="form-actions">
                                @if ($student)
                                    <a class="button button-ghost" href="{{ route('students.index') }}">Annuler</a>
                                @else
                                    <a class="button button-ghost" href="{{ route('students.create') }}">Réinitialiser</a>
                                @endif
                                <button class="button button-primary" type="submit">
                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M19 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11l5 5v11a2 2 0 0 1-2 2Z"/><path d="M17 21v-8H7v8M7 3v5h8"/></svg>
                                    {{ $student ? 'Enregistrer les modifications' : 'Enregistrer l’étudiant' }}
                                </button>
                            </div>
                        </div>
                    </form>
                </section>

                <section class="list-card" id="students-list">
                    <div class="card-heading list-heading">
                        <div class="card-title-wrap">
                            <span class="section-icon section-icon-list">
                                <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                            </span>
                            <div>
                                <h2>Répertoire des étudiants</h2>
                                <p>{{ $students->total() }} {{ $students->total() > 1 ? 'dossiers' : 'dossier' }} enregistré{{ $students->total() > 1 ? 's' : '' }}</p>
                            </div>
                        </div>
                        <span class="list-updated"><span class="online-dot"></span> Mis à jour en temps réel</span>
                    </div>

                    <form class="search-toolbar" method="GET" action="{{ route('students.index') }}">
                        <label class="search-field" for="search">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                            <input id="search" name="search" type="search" value="{{ request('search') }}" placeholder="Rechercher par nom, matricule, filière…" aria-label="Rechercher un étudiant">
                        </label>
                        <label class="filter-field">
                            <span class="visually-hidden">Filtrer par statut</span>
                            <select class="field-control" name="status">
                                <option value="">Tous les statuts</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status }}</option>
                                @endforeach
                            </select>
                        </label>
                        <button class="button button-search" type="submit">
                            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="10.8" cy="10.8" r="6.8"/><path d="m16 16 4.5 4.5"/></svg>
                            Rechercher
                        </button>
                        @if (request()->filled('search') || request()->filled('status'))
                            <a class="clear-filters" href="{{ route('students.index') }}">Effacer</a>
                        @endif
                    </form>

                    <div class="table-wrap">
                        <table class="student-table">
                            <thead>
                                <tr>
                                    <th scope="col">Étudiant</th>
                                    <th scope="col">Filière &amp; classe</th>
                                    <th scope="col">Coordonnées</th>
                                    <th scope="col">Statut</th>
                                    <th scope="col">Inscription</th>
                                    <th scope="col"><span class="visually-hidden">Actions</span></th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($students as $row)
                                    <tr>
                                        <td>
                                            <div class="student-identity">
                                                @if ($row->photo_path)
                                                    <img class="student-avatar" src="{{ route('students.photo', $row) }}" alt="" loading="lazy">
                                                @else
                                                    <span class="student-avatar avatar-fallback">{{ mb_strtoupper(mb_substr($row->first_names, 0, 1).mb_substr($row->last_name, 0, 1)) }}</span>
                                                @endif
                                                <span class="student-name">
                                                    <a href="{{ route('students.show', $row) }}">{{ $row->fullName() }}</a>
                                                    <small>{{ $row->matricule }}</small>
                                                </span>
                                            </div>
                                        </td>
                                        <td><span class="table-primary">{{ $row->program }}</span><small class="table-secondary">{{ $row->class_name }}</small></td>
                                        <td><span class="table-primary">{{ $row->phone }}</span><small class="table-secondary">{{ $row->email ?: 'Aucun e-mail' }}</small></td>
                                        <td><span class="status-badge status-{{ \Illuminate\Support\Str::slug($row->status) }}">{{ $row->status }}</span></td>
                                        <td><span class="table-primary">{{ $row->created_at->format('d/m/Y') }}</span><small class="table-secondary">{{ $row->academic_year }}</small></td>
                                        <td>
                                            <div class="row-actions">
                                                <a class="icon-action" href="{{ route('students.show', $row) }}" title="Consulter le dossier de {{ $row->fullName() }}" aria-label="Consulter {{ $row->fullName() }}">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>
                                                </a>
                                                <a class="icon-action" href="{{ route('students.edit', $row) }}" title="Modifier le dossier de {{ $row->fullName() }}" aria-label="Modifier {{ $row->fullName() }}">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><path d="m14 5 5 5M4 20l4.5-1 10-10a2.1 2.1 0 0 0-3-3l-10 10L4 20Z"/></svg>
                                                </a>
                                                <form method="POST" action="{{ route('students.destroy', $row) }}" data-confirm-delete="{{ $row->fullName() }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="icon-action icon-action-danger" type="submit" title="Supprimer le dossier de {{ $row->fullName() }}" aria-label="Supprimer {{ $row->fullName() }}">
                                                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M3 6h18m-2 0-.9 14H5.9L5 6m4 0V4h6v2m-5 4v6m4-6v6"/></svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6">
                                            <div class="empty-state">
                                                <span class="empty-icon">
                                                    <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="9" cy="8" r="3.5"/><path d="M3 20v-1.5a5 5 0 0 1 5-5h2a5 5 0 0 1 5 5V20m2-9h5m-2.5-2.5v5"/></svg>
                                                </span>
                                                <strong>{{ request()->filled('search') || request()->filled('status') ? 'Aucun résultat trouvé' : 'Aucun étudiant pour le moment' }}</strong>
                                                <span>{{ request()->filled('search') || request()->filled('status') ? 'Essayez de modifier vos critères de recherche.' : 'Les inscriptions enregistrées apparaîtront dans ce répertoire.' }}</span>
                                            </div>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if ($students->hasPages())
                        <div class="pagination-wrap">{{ $students->links() }}</div>
                    @endif
                </section>

                <footer class="page-footer"><span>© {{ now()->year }} Scola</span><span>Un espace serein pour mieux accompagner la réussite.</span></footer>
            </main>
        </div>
    </div>
</body>
</html>
