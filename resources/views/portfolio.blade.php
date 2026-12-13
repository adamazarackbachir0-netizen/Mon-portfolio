<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Portfolio d’Adam Mahamat, étudiant en génie informatique et développeur web.">
    <meta name="theme-color" content="#0b1412">
    <title>Adam Mahamat · Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css" referrerpolicy="no-referrer">
    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v={{ filemtime(public_path('css/site.css')) }}">
</head>
<body>
    <header class="portfolio-nav">
        <div class="container-portfolio nav-inner">
            <a class="portfolio-brand" href="#accueil" aria-label="Adam Mahamat, accueil">
                <span class="brand-monogram"><i class="fa-solid fa-house" aria-hidden="true"></i></span>
                <span>Adam Mahamat Azarack</span>
            </a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="primaryNavigation" aria-label="Ouvrir le menu">
                <span class="nav-toggle-icon" aria-hidden="true"><i></i><i></i><i></i></span>
                <span class="nav-toggle-label">Menu</span>
            </button>
            <nav class="nav-links" id="primaryNavigation" aria-label="Navigation principale">
                <a class="nav-home" href="#accueil" aria-current="page">Accueil</a>
                <a href="#apropos">Qui suis-je ?</a>
                <a href="#parcours">Parcours</a>
                <a href="#experiences">Expériences</a>
                <a href="#projets">Projets</a>
                <a href="#competences">Compétences</a>
                <a href="#contact">Contact</a>
            </nav>
            <a class="nav-cta" href="#contact">Me contacter <span aria-hidden="true">↗</span></a>
        </div>
    </header>

    <main>
        <section class="hero-section" id="accueil">
            <div class="hero-grid-pattern" aria-hidden="true"></div>
            <div class="container-portfolio hero-layout">
                <div class="hero-copy">
                    <p class="eyebrow"><span class="status-dot"></span> Étudiant en génie informatique</p>
                    <h1>Portfolio</h1>
                    <h2>Adam Mahamat <span class="hero-divider">·</span> Développeur web</h2>
                </div>
                <div class="hero-visual" aria-label="Portrait d’Adam Mahamat">
                    <div class="portrait-stage">
                        <span class="portrait-orbit portrait-orbit-inner" aria-hidden="true"></span>
                        <span class="portrait-orbit portrait-orbit-outer" aria-hidden="true"></span>
                        <div class="portrait-frame">
                            <div class="portrait-backdrop" aria-hidden="true"></div>
                            @if (file_exists(public_path('images/Adam.jpg.jpeg')))
                                <img class="portrait-image" src="{{ asset('images/Adam.jpg.jpeg') }}" alt="Portrait d’Adam Mahamat" fetchpriority="high">
                            @else
                                <div class="portrait-placeholder">
                                    <span>AM</span>
                                    <small>Portrait à ajouter</small>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="hero-contact-panel" aria-label="Liens rapides">
                    <a class="hero-pill" href="#projets">
                        <span class="hero-pill-icon" aria-hidden="true">&lt;/&gt;</span>
                        <span><small>Mes réalisations</small><strong>Découvrir mes projets</strong></span>
                        <span class="hero-pill-arrow" aria-hidden="true">↗</span>
                    </a>
                    <a class="hero-pill" href="#contact">
                        <span class="hero-pill-icon" aria-hidden="true">✉</span>
                        <span><small>Une idée ou une question ?</small><strong>Me contacter</strong></span>
                        <span class="hero-pill-arrow" aria-hidden="true">↗</span>
                    </a>
                </div>
                <p class="hero-note">Curiosité <span>·</span> Créativité <span>·</span> Code</p>
            </div>
        </section>

        <section class="section-space" id="apropos">
            <div class="container-portfolio">
                <div class="section-heading-wrap">
                    <p class="section-kicker"><span>01</span> Qui suis-je ?</p>
                    <h2>Comprendre. Concevoir.<br><span>Donner vie aux idées.</span></h2>
                </div>
                <div class="profile-layout">
                    <div class="profile-intro">
                        <p class="profile-lead">{{ $settings->about_intro }}</p>
                        <p>{{ $settings->about_body }}</p>
                    </div>
                    <div class="profile-cards">
                        <div class="info-card"><span class="info-icon" aria-hidden="true">⌘</span><div><small>Formation</small><strong>Génie informatique</strong></div><span class="info-arrow" aria-hidden="true">↗</span></div>
                        <div class="info-card"><span class="info-icon" aria-hidden="true">⌖</span><div><small>Localisation</small><strong>Essaouira, Maroc</strong></div><span class="info-arrow" aria-hidden="true">↗</span></div>
                        <div class="info-card"><span class="info-icon" aria-hidden="true">&lt;/&gt;</span><div><small>Centre d’intérêt</small><strong>Développement web</strong></div><span class="info-arrow" aria-hidden="true">↗</span></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="section-space section-tinted" id="parcours">
            <div class="container-portfolio">
                <div class="section-heading-wrap section-heading-row">
                    <div><p class="section-kicker"><span>02</span> Formation</p><h2>Mon parcours</h2></div>
                    <p class="section-aside">Les étapes qui construisent<br>mon chemin dans l’informatique.</p>
                </div>
                <div class="education-grid">
                    @forelse ($parcours as $item)
                        <article class="education-card">
                            <div class="education-image-wrap">
                                @if ($item->image && file_exists(public_path($item->image)))
                                    <img class="education-image" src="{{ asset($item->image) }}" alt="Photo de {{ $item->etablissement }}" loading="lazy">
                                @else
                                    <div class="education-image-placeholder">
                                        <span class="education-image-icon" aria-hidden="true">▤</span>
                                        <strong>Ajoute une photo</strong>
                                        <small>{{ $item->image ?? 'images/photo-etablissement.jpg' }}</small>
                                    </div>
                                @endif
                                <span class="education-image-badge">Formation 0{{ $loop->iteration }}</span>
                            </div>
                            <div class="education-card-content">
                                <p class="education-period">{{ $item->annee }}</p>
                                <h3>{{ $item->diplome }}</h3>
                                <p class="education-school"><span aria-hidden="true">⌖</span>{{ $item->etablissement }}</p>
                                @if ($item->description)<p class="education-description">{{ $item->description }}</p>@endif
                            </div>
                        </article>
                    @empty
                        <p class="empty-state">Les informations de formation seront bientôt disponibles.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="section-space" id="experiences">
            <div class="container-portfolio">
                <div class="section-heading-wrap section-heading-row">
                    <div><p class="section-kicker"><span>03</span> Expérience</p><h2>Apprendre sur le terrain</h2></div>
                    <p class="section-aside">Des expériences qui m’ont appris<br>à collaborer et à créer.</p>
                </div>
                <div class="experience-list">
                    @forelse ($experiences as $experience)
                        <article class="timeline-card experience-card{{ $experience->image && file_exists(public_path($experience->image)) ? ' has-image' : '' }}">
                            <div class="experience-number">0{{ $loop->iteration }}</div>
                            <div class="experience-main">
                                <div class="experience-heading">
                                    <div><h3>{{ $experience->poste }}</h3><p>{{ $experience->entreprise }} <span>·</span> {{ $experience->lieu }}</p></div>
                                    <span class="type-badge">{{ $experience->type }}</span>
                                </div>
                                <p class="experience-period">{{ $experience->periode }}</p>
                                @if ($experience->description)<p class="timeline-description">{{ $experience->description }}</p>@endif
                            </div>
                            @if ($experience->image && file_exists(public_path($experience->image)))
                                <figure class="experience-photo">
                                    <img src="{{ asset($experience->image) }}" alt="Photo de {{ $experience->entreprise }}" loading="lazy">
                                </figure>
                            @endif
                        </article>
                    @empty
                        <p class="empty-state">Les expériences seront ajoutées ici.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="section-space section-projects" id="projets">
            <div class="container-portfolio">
                <div class="section-heading-wrap section-heading-row">
                    <div><p class="section-kicker section-kicker-light"><span>04</span> Réalisations</p><h2>Des idées mises<br>en pratique.</h2></div>
                    <p class="section-aside">Une sélection de projets réalisés<br>en cours ou par curiosité.</p>
                </div>
                <div class="project-grid">
                    @forelse ($projets as $projet)
                        <article class="project-card">
                            <div class="project-preview" aria-hidden="true">
                                <div class="project-visual project-visual-{{ $loop->iteration % 2 ? 'home' : 'code' }}">
                                    <span class="visual-orbit orbit-one"></span><span class="visual-orbit orbit-two"></span>
                                    <span class="project-visual-index">0{{ $loop->iteration }}</span>
                                    <span class="project-visual-title">{{ $loop->iteration % 2 ? 'Habiter autrement' : 'Accès maîtrisés' }}</span>
                                    <span class="project-visual-mark">{{ $loop->iteration % 2 ? '⌂' : '{ }' }}</span>
                                </div>
                            </div>
                            <div class="project-content">
                                <p class="project-index">Projet {{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                                <h3>{{ $projet->titre }}</h3>
                                <p class="project-description">{{ $projet->description }}</p>
                                <div class="tech-list">
                                    @foreach (explode(',', $projet->technologies) as $technology)
                                        <span>{{ trim($technology) }}</span>
                                    @endforeach
                                </div>
                                @if ($projet->lien_demo)
                                    <a class="project-link" href="{{ $projet->lien_demo }}" target="_blank" rel="noopener noreferrer">Visiter le site <span aria-hidden="true">↗</span></a>
                                @endif
                                @if ($projet->lien_github)
                                    <a class="project-link" href="{{ $projet->lien_github }}" target="_blank" rel="noopener noreferrer">Code source <span aria-hidden="true">↗</span></a>
                                @endif
                            </div>
                        </article>
                    @empty
                        <p class="empty-state">Les projets seront présentés ici prochainement.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="section-space" id="competences">
            <div class="container-portfolio">
                <div class="section-heading-wrap"><p class="section-kicker"><span>05</span> Compétences</p><h2>Mes outils au quotidien</h2></div>
                <div class="skills-grid">
                    <article class="skill-card"><span class="skill-icon">&lt;/&gt;</span><h3>Développement web</h3><p>HTML · CSS · JavaScript · PHP · Laravel</p></article>
                    <article class="skill-card"><span class="skill-icon">▤</span><h3>Données</h3><p>MySQL · PostgreSQL · modélisation</p></article>
                    <article class="skill-card"><span class="skill-icon">⌘</span><h3>Outils & méthodes</h3><p>Git · GitHub · VS Code · méthodes agiles</p></article>
                </div>
            </div>
        </section>

        <section class="section-space section-contact" id="contact">
            @php
                $whatsappNumber = preg_replace('/\D+/', '', (string) $settings->contact_whatsapp);
                $phoneNumber = preg_replace('/\D+/', '', (string) $settings->contact_phone);
            @endphp
            <div class="container-portfolio contact-layout">
                <div class="contact-copy">
                    <p class="section-kicker"><span>06</span> Contact</p>
                    <h2>Une idée en tête ?<br><span>Parlons-en.</span></h2>
                    <p>Une question, une idée ou une opportunité ? Envoyez-moi un message, je serai ravi d’échanger.</p>
                    <p class="contact-note"><span class="status-dot"></span> Formulaire de contact disponible ci-contre</p>
                    @if ($settings->contact_email || $whatsappNumber || $phoneNumber)
                        <div class="contact-actions" aria-label="Me contacter directement">
                            @if ($settings->contact_email)
                                <a class="contact-channel" href="mailto:{{ $settings->contact_email }}">
                                    <i class="fa-solid fa-envelope" aria-hidden="true"></i> E-mail
                                </a>
                            @endif
                            @if ($whatsappNumber)
                                <a class="contact-channel" href="https://wa.me/{{ $whatsappNumber }}" target="_blank" rel="noopener noreferrer">
                                    <i class="fa-brands fa-whatsapp" aria-hidden="true"></i> WhatsApp
                                </a>
                            @endif
                            @if ($phoneNumber)
                                <a class="contact-channel" href="tel:+{{ $phoneNumber }}">
                                    <i class="fa-solid fa-phone" aria-hidden="true"></i> Appeler
                                </a>
                            @endif
                        </div>
                    @endif
                </div>
                <div class="contact-form-card">
                    @if (session('success'))<div class="notice notice-success" role="status">{{ session('success') }}</div>@endif
                    @if (session('error'))<div class="notice notice-error" role="alert">{{ session('error') }}</div>@endif
                    @if ($errors->any())
                        <div class="notice notice-error" role="alert">Merci de vérifier les informations saisies.</div>
                    @endif
                    <form action="{{ route('portfolio.contact') }}" method="POST" id="contactForm">
                        @csrf
                        <div class="form-row-grid">
                            <div class="form-field"><label for="nom">Nom</label><input id="nom" name="nom" value="{{ old('nom') }}" required maxlength="100" autocomplete="name" placeholder="Votre nom"></div>
                            <div class="form-field"><label for="email">E-mail</label><input id="email" name="email" type="email" value="{{ old('email') }}" required maxlength="150" autocomplete="email" placeholder="vous@exemple.com"></div>
                        </div>
                        <div class="form-field"><label for="sujet">Sujet</label><input id="sujet" name="sujet" value="{{ old('sujet') }}" required maxlength="150" placeholder="De quoi souhaitez-vous parler ?"></div>
                        <div class="form-field"><label for="contenu">Message</label><textarea id="contenu" name="contenu" rows="5" required maxlength="5000" placeholder="Écrivez votre message ici...">{{ old('contenu') }}</textarea></div>
                        <button class="btn-primary-portfolio submit-button" type="submit">Envoyer le message <span aria-hidden="true">↗</span></button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="portfolio-footer">
        <div class="container-portfolio footer-layout">
            <p>Portfolio personnel · {{ date('Y') }}</p>
            <a href="{{ route('admin.login') }}">Administration</a>
        </div>
    </footer>
    <script>
        const navToggle = document.querySelector('.nav-toggle');
        const primaryNavigation = document.querySelector('#primaryNavigation');
        const navToggleLabel = navToggle ? navToggle.querySelector('.nav-toggle-label') : null;
        const pageSections = Array.from(document.querySelectorAll('main > section[id]'));

        const setNavigationOpen = (isOpen) => {
            if (navToggle && primaryNavigation) {
                navToggle.setAttribute('aria-expanded', String(isOpen));
                navToggle.setAttribute('aria-label', isOpen ? 'Fermer le menu' : 'Ouvrir le menu');
                primaryNavigation.classList.toggle('is-open', isOpen);

                if (navToggleLabel) {
                    navToggleLabel.textContent = isOpen ? 'Fermer' : 'Menu';
                }
            }
        };

        if (navToggle) {
            navToggle.addEventListener('click', () => {
                setNavigationOpen(navToggle.getAttribute('aria-expanded') !== 'true');
            });
        }

        if (primaryNavigation) {
            primaryNavigation.addEventListener('click', (event) => {
                if (event.target instanceof Element && event.target.closest('a')) {
                    setNavigationOpen(false);
                }
            });
        }

        document.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                setNavigationOpen(false);
            }
        });

        const setActivePage = (pageId, updateHistory = true) => {
            const activeSection = pageSections.find((section) => section.id === pageId);

            if (!activeSection) {
                return;
            }

            pageSections.forEach((section) => {
                const isActive = section === activeSection;
                section.classList.toggle('is-active', isActive);
                section.setAttribute('aria-hidden', String(!isActive));
            });

            document.body.classList.add('single-page-mode');
            document.body.classList.toggle('is-home', pageId === 'accueil');

            document.querySelectorAll('#primaryNavigation a[href^="#"]').forEach((link) => {
                if (link.getAttribute('href') === `#${pageId}`) {
                    link.setAttribute('aria-current', 'page');
                } else {
                    link.removeAttribute('aria-current');
                }
            });

            setNavigationOpen(false);

            if (updateHistory && window.location.hash !== `#${pageId}`) {
                window.history.pushState({ pageId }, '', `#${pageId}`);
            }

            window.scrollTo(0, 0);
        };

        document.addEventListener('click', (event) => {
            if (!(event.target instanceof Element)) {
                return;
            }

            const link = event.target.closest('a[href^="#"]');

            if (!link || event.defaultPrevented || event.button !== 0 || event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return;
            }

            const pageId = link.getAttribute('href').slice(1);

            if (!pageSections.some((section) => section.id === pageId)) {
                return;
            }

            event.preventDefault();
            setActivePage(pageId);
        });

        window.addEventListener('popstate', () => {
            setActivePage(window.location.hash.slice(1) || 'accueil', false);
        });

        const hasContactNotice = Boolean(document.querySelector('#contact .notice'));
        const initialPage = hasContactNotice ? 'contact' : 'accueil';

        if (!hasContactNotice && window.location.hash) {
            window.history.replaceState(null, '', window.location.pathname + window.location.search);
        }

        setActivePage(initialPage, false);
    </script>
</body>
</html>
